<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService
    ) {}

    public function index()
    {
        // Kasir dan Admin tidak diperkenankan melakukan self-order pelanggan
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun admin tidak dapat membuat self-order pelanggan.');
        }

        if (auth()->check() && auth()->user()->isKasir()) {
            return redirect()->route('kasir.pos')->with('error', 'Akun kasir tidak dapat membuat self-order pelanggan. Silakan gunakan sistem POS Kasir.');
        }

        $items = $this->cartService->all();
        if (empty($items)) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang Anda masih kosong. Silakan pilih menu terlebih dahulu.');
        }

        $subtotal = $this->cartService->subtotal();
        $total = $this->cartService->total();

        return view('customer.checkout', compact('items', 'subtotal', 'total'));
    }

    public function store(Request $request)
    {
        // Kasir dan Admin tidak diperkenankan melakukan self-order pelanggan
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun admin tidak dapat membuat self-order pelanggan.');
        }

        if (auth()->check() && auth()->user()->isKasir()) {
            return redirect()->route('kasir.pos')->with('error', 'Akun kasir tidak dapat membuat self-order pelanggan. Silakan gunakan sistem POS Kasir.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:60',
            'order_type' => 'required|in:dinein,takeaway',
            'table_no' => [
                'nullable',
                'required_if:order_type,dinein',
                Rule::when($request->input('order_type') === 'dinein', ['digits_between:1,3']),
            ],
            'payment_method' => 'required|in:qris,pay_at_counter',
        ], [
            'table_no.required_if' => 'Nomor meja wajib diisi untuk pesanan Dine-in (Di Tempat).',
            'table_no.digits_between' => 'Nomor meja hanya boleh berisi angka (maksimal 3 digit).',
        ]);

        // Simpan null untuk takeaway; dine-in menyimpan digit meja terformat (mis. "04")
        $rawTable = trim((string) ($validated['table_no'] ?? ''));
        $tableNo = $validated['order_type'] === 'takeaway'
            ? null
            : str_pad($rawTable, 2, '0', STR_PAD_LEFT);

        try {
            $order = $this->orderService->createFromCart([
                'customer_name' => $validated['customer_name'],
                'table_no' => $tableNo,
                'channel' => 'self_order',
                'payment_method' => $validated['payment_method'],
            ], auth()->user());

            if (!auth()->check()) {
                $guestOrders = session()->get('jp_guest_orders', []);
                $guestOrders[] = $order->order_no;
                session()->put('jp_guest_orders', array_values(array_unique($guestOrders)));
            }

            if ($order->payment_method === 'qris') {
                return redirect()->route('order.payment', $order->order_no)
                    ->with('success', 'Pesanan dibuat. Silakan selesaikan pembayaran QRIS.');
            }

            return redirect()->route('order.status', $order->order_no)
                ->with('success', 'Pesanan dibuat. Silakan lakukan pembayaran di kasir.');
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['order' => $e->getMessage()]);
        }
    }
}
