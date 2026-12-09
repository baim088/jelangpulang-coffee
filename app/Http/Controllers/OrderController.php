<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreSetting;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function payment(string $order_no)
    {
        $order = Order::where('order_no', $order_no)
            ->with(['items.product', 'items.addOns.product'])
            ->firstOrFail();

        $this->authorizeOrderAccess($order);

        // Jika sudah diproses atau selesai, langsung ke status
        if ($order->isDiproses() || $order->isSelesai()) {
            return redirect()->route('order.status', $order->order_no);
        }

        $qrisImage = StoreSetting::get('qris_image', '/images/qris-jelangpulang.webp');

        return view('customer.payment', compact('order', 'qrisImage'));
    }

    public function uploadProof(Request $request, string $order_no)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048', // maks 2 MB (BR-16)
        ]);

        $order = Order::where('order_no', $order_no)->firstOrFail();
        $this->authorizeOrderAccess($order);

        try {
            $this->orderService->attachPaymentProof($order, $request->file('payment_proof'));

            return redirect()->route('order.status', $order->order_no)
                ->with('success', 'Bukti bayar berhasil diunggah. Kasir sedang memverifikasi pesanan Anda.');
        } catch (Exception $e) {
            return back()->withErrors(['payment_proof' => $e->getMessage()]);
        }
    }

    public function status(string $order_no)
    {
        $order = Order::where('order_no', $order_no)
            ->with(['items.product', 'items.addOns.product'])
            ->firstOrFail();

        $this->authorizeOrderAccess($order);

        return view('customer.status', compact('order'));
    }

    public function apiStatus(string $order_no)
    {
        $order = Order::where('order_no', $order_no)->first();
        if (!$order) {
            return response()->json(['error' => 'Pesanan tidak ditemukan'], 404);
        }

        $this->authorizeOrderAccess($order);

        $labels = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diproses' => 'Sedang Diracik',
            'selesai' => 'Siap Diambil / Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        return response()->json([
            'order_no' => $order->order_no,
            'status' => $order->status,
            'status_label' => $labels[$order->status] ?? $order->status,
            'has_proof' => !empty($order->payment_proof),
            'cancel_reason' => $order->cancel_reason,
            'is_expired' => $order->expired_at && now()->greaterThan($order->expired_at),
        ]);
    }

    public function history()
    {
        // Riwayat pesanan hanya untuk akun pelanggan (role: user)
        if (auth()->user()->role !== 'user') {
            $redirectRoute = auth()->user()->isAdmin() ? 'admin.dashboard' : 'kasir.antrean';

            return redirect()->route($redirectRoute)->with('error', 'Halaman riwayat pesanan pelanggan hanya untuk akun pelanggan.');
        }

        $orders = Order::where('user_id', auth()->id())
            ->with(['items:id,order_id,parent_id,product_name'])
            ->latest()
            ->paginate(10);

        return view('customer.history', compact('orders'));
    }

    /**
     * Cegah IDOR: order akun terdaftar hanya dapat dibuka pemiliknya; order tamu hanya oleh sesi pembuatnya (selain admin/kasir).
     */
    private function authorizeOrderAccess(Order $order): void
    {
        if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isKasir())) {
            return;
        }

        if ($order->user_id !== null) {
            if (!auth()->check() || (int) auth()->id() !== (int) $order->user_id) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }

            return;
        }

        $guestOrders = session()->get('jp_guest_orders', []);
        if (!in_array($order->order_no, $guestOrders, true)) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }
}
