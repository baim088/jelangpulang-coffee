<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Refund;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Daftar pesanan untuk kontrol Void (BR-07) dan Pencatatan Refund Admin (BR-18, FR-D20).
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));
        $method = $request->query('method', 'all');

        $query = Order::query()
            ->with(['items.addOns', 'refund.requester', 'refund.processor', 'processor'])
            ->latest('id');

        if (in_array($status, ['menunggu_verifikasi', 'diproses', 'selesai', 'dibatalkan'], true)) {
            $query->where('status', $status);
        }

        if (in_array($method, ['qris', 'cash', 'pay_at_counter'], true)) {
            $query->where('payment_method', $method);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $statusCounts = Order::selectRaw('status, COUNT(*) as cnt')->groupBy('status')->pluck('cnt', 'status');
        $counts = [
            'all' => (int) $statusCounts->sum(),
            'menunggu_verifikasi' => (int) ($statusCounts['menunggu_verifikasi'] ?? 0),
            'diproses' => (int) ($statusCounts['diproses'] ?? 0),
            'selesai' => (int) ($statusCounts['selesai'] ?? 0),
            'dibatalkan' => (int) ($statusCounts['dibatalkan'] ?? 0),
        ];

        return view('admin.orders', compact('orders', 'status', 'search', 'method', 'counts'));
    }

    /**
     * BR-07: Pembatalan / Void pesanan oleh Admin dengan alasan wajib & pilihan pengembalian stok.
     */
    public function voidOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
            'stock_action' => ['nullable', Rule::in(['void', 'waste', 'none'])],
            'create_refund' => ['nullable', 'boolean'],
            'refund_amount' => ['nullable', 'integer', 'min:1', 'max:' . max(1, (int) $order->total)],
            'refund_method' => ['nullable', Rule::in(['tunai', 'transfer'])],
        ], [
            'cancel_reason.required' => 'Alasan pembatalan / void wajib diisi.',
            'refund_amount.max' => 'Nominal refund tidak boleh melebihi total pesanan.',
        ]);

        if ($order->isDibatalkan()) {
            return redirect()->back()->with('error', "Pesanan {$order->order_no} sudah berstatus dibatalkan.");
        }

        $stockDeducted = in_array($order->status, ['diproses', 'selesai'], true);
        $stockAction = $stockDeducted ? ($validated['stock_action'] ?? 'void') : 'none';
        if ($stockDeducted && !in_array($stockAction, ['void', 'waste'], true)) {
            return redirect()->back()->withErrors(['stock_action' => 'Pilih tindakan stok (kembalikan ke stok atau anggap terbuang) untuk pesanan yang sudah diproses.']);
        }

        DB::transaction(function () use ($order, $validated, $stockDeducted, $stockAction, $request) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->isDibatalkan()) {
                return;
            }

            if ($stockDeducted && $stockAction === 'void') {
                $this->stockService->returnStockForVoidOrder($lockedOrder, auth()->user());
            }

            $lockedOrder->update([
                'status' => 'dibatalkan',
                'cancel_reason' => trim($validated['cancel_reason']),
                'processed_by' => auth()->id(),
            ]);

            if ($request->boolean('create_refund') && !empty($validated['refund_amount'])) {
                Refund::updateOrCreate(
                    ['order_id' => $lockedOrder->id],
                    [
                        'amount' => (int) $validated['refund_amount'],
                        'reason' => trim($validated['cancel_reason']),
                        'method' => $validated['refund_method'] ?? 'tunai',
                        'status' => 'selesai',
                        'stok_action' => $stockAction,
                        'requested_by' => auth()->id(),
                        'processed_by' => auth()->id(),
                    ]
                );
            }
        });

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'void_order',
            'subject_type' => Order::class,
            'subject_id' => $order->id,
            'meta' => [
                'order_no' => $order->order_no,
                'stock_action' => $stockAction,
                'reason' => trim($validated['cancel_reason']),
            ],
        ]);

        return redirect()->route('admin.orders')->with('success', "Pesanan {$order->order_no} berhasil dibatalkan (tindakan stok: {$stockAction}).");
    }

    /**
     * FR-D20 & BR-18: Catat / proses status refund manual oleh Admin.
     */
    public function storeRefund(Request $request, Order $order)
    {
        if ($order->isMenungguVerifikasi()) {
            return redirect()->back()->with('error', "Pesanan {$order->order_no} belum diverifikasi pembayarannya sehingga belum dapat dicatat sebagai refund.");
        }

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:' . max(1, (int) $order->total)],
            'method' => ['required', Rule::in(['tunai', 'transfer'])],
            'status' => ['required', Rule::in(['disetujui', 'selesai', 'ditolak'])],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'amount.required' => 'Nominal refund wajib diisi.',
            'amount.max' => 'Nominal refund tidak boleh melebihi total pesanan.',
            'reason.required' => 'Alasan refund wajib diisi.',
        ]);

        $refund = Refund::updateOrCreate(
            ['order_id' => $order->id],
            [
                'amount' => (int) $validated['amount'],
                'method' => $validated['method'],
                'status' => $validated['status'],
                'reason' => trim($validated['reason']),
                'stok_action' => $order->refund?->stok_action ?? 'none',
                'requested_by' => $order->refund?->requested_by ?? auth()->id(),
                'processed_by' => auth()->id(),
            ]
        );

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'process_refund',
            'subject_type' => Refund::class,
            'subject_id' => $refund->id,
            'meta' => [
                'order_no' => $order->order_no,
                'amount' => $refund->amount,
                'method' => $refund->method,
                'status' => $refund->status,
            ],
        ]);

        return redirect()->route('admin.orders')->with('success', "Data refund untuk pesanan {$order->order_no} berhasil disimpan ({$refund->status}).");
    }
}
