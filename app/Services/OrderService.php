<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderService
{
    public function __construct(
        protected StockService $stockService,
        protected CartService $cartService
    ) {}

    /**
     * Generate format nomor pesanan unik per hari: JP-YYMMDD-NN (BR-12).
     */
    public function generateOrderNumber(): string
    {
        $today = now()->format('ymd');
        $prefix = "JP-{$today}-";

        // Ambil nomor urut terakhir hari ini dengan row lock agar aman saat transaksi bersamaan
        $lastOrder = Order::where('order_no', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->lockForUpdate()
            ->first();

        $nextSeq = 1;
        if ($lastOrder) {
            $parts = explode('-', $lastOrder->order_no);
            if (isset($parts[2])) {
                $nextSeq = intval($parts[2]) + 1;
            }
        }

        return $prefix . str_pad($nextSeq, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Buat pesanan baru dari keranjang belanja.
     */
    public function createFromCart(array $validatedData, ?User $user = null): Order
    {
        $cartItems = $this->cartService->all();
        if (empty($cartItems)) {
            throw new Exception('Keranjang belanja masih kosong.');
        }

        $timeoutMinutes = (int) StoreSetting::get('payment_timeout_minutes', 30);

        return DB::transaction(function () use ($validatedData, $user, $cartItems, $timeoutMinutes) {
            // Validasi & hitung ulang harga live dari DB (cegah harga kadaluarsa / produk dinonaktifkan saat masih di keranjang)
            $productIds = collect($cartItems)->pluck('product_id')->unique()->all();
            $liveProducts = Product::with(['category', 'addOns' => fn ($q) => $q->where('is_active', true)])
                ->whereIn('id', $productIds)
                ->where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('is_active', true))
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $product = $liveProducts->get($item['product_id']);
                if (!$product) {
                    throw new Exception("Menu \"{$item['product_name']}\" sudah tidak tersedia atau dinonaktifkan. Silakan perbarui keranjang Anda.");
                }

                $qty = max(1, (int) $item['qty']);
                $liveUnitPrice = (int) $product->price;
                $lineSubtotal = $liveUnitPrice * $qty;
                $subtotal += $lineSubtotal;

                $preparedAddons = [];
                if (!empty($item['add_ons'])) {
                    $addonLookup = $product->addOns->keyBy('id');
                    foreach ($item['add_ons'] as $addOn) {
                        $liveAddon = $addonLookup->get($addOn['product_id']);
                        if (!$liveAddon) {
                            throw new Exception("Tambahan \"{$addOn['name']}\" untuk {$product->name} sudah tidak tersedia.");
                        }
                        $addonUnit = (int) $liveAddon->price;
                        $addonSub = $addonUnit * $qty;
                        $subtotal += $addonSub;
                        $preparedAddons[] = [
                            'product_id' => $liveAddon->id,
                            'product_name' => $liveAddon->name,
                            'unit_price' => $addonUnit,
                            'subtotal' => $addonSub,
                        ];
                    }
                }

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'variant' => $item['variant'] ?? null,
                    'options' => $item['options'] ?? null,
                    'qty' => $qty,
                    'unit_price' => $liveUnitPrice,
                    'subtotal' => $lineSubtotal,
                    'note' => $item['note'] ?? null,
                    'add_ons' => $preparedAddons,
                ];
            }

            $total = $subtotal;

            $order = Order::create([
                'order_no' => $this->generateOrderNumber(),
                'user_id' => $user?->id,
                'customer_name' => $validatedData['customer_name'],
                'table_no' => $validatedData['table_no'] ?? null,
                'channel' => $validatedData['channel'] ?? 'self_order',
                'status' => 'menunggu_verifikasi',
                'payment_method' => $validatedData['payment_method'], // 'qris' atau 'pay_at_counter'
                'subtotal' => $subtotal,
                'total' => $total,
                'expired_at' => now()->addMinutes($timeoutMinutes),
            ]);

            // Simpan setiap item belanja dan add-on-nya
            foreach ($preparedItems as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'parent_id' => null,
                    'product_name' => $item['product_name'],
                    'variant' => $item['variant'],
                    'options' => $item['options'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'note' => $item['note'],
                ]);

                // Simpan add-ons sebagai child item jika ada
                foreach ($item['add_ons'] as $addOn) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $addOn['product_id'],
                        'parent_id' => $orderItem->id,
                        'product_name' => $addOn['product_name'],
                        'variant' => 'all',
                        'qty' => $item['qty'], // ikut jumlah minuman induk
                        'unit_price' => $addOn['unit_price'],
                        'subtotal' => $addOn['subtotal'],
                        'note' => null,
                    ]);
                }
            }

            // Validasi ketersediaan stok sebelum checkout disetujui (BR-06)
            [$isAvailable, $missingItems] = $this->stockService->checkAvailability($order);
            if (!$isAvailable) {
                $names = implode(', ', array_column($missingItems, 'name'));
                throw new Exception("Maaf, stok bahan baku tidak mencukupi untuk: {$names}.");
            }

            // Kosongkan keranjang setelah order berhasil tersimpan
            $this->cartService->clear();

            return $order;
        });
    }

    /**
     * Simpan file bukti transfer pembayaran QRIS dari pelanggan (BR-16).
     */
    public function attachPaymentProof(Order $order, $file): void
    {
        if (!$order->isMenungguVerifikasi()) {
            throw new Exception('Bukti bayar hanya dapat diunggah untuk pesanan yang masih menunggu verifikasi.');
        }

        $oldProof = $order->payment_proof;
        // Simpan file ke storage public/payment_proofs
        $path = $file->store('payment_proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'status' => 'menunggu_verifikasi',
        ]);

        if ($oldProof && $oldProof !== $path) {
            Storage::disk('public')->delete($oldProof);
        }
    }

    /**
     * Ringkasan versi & jumlah antrean menunggu verifikasi untuk polling ringan kasir.
     */
    public function waitingNotificationState(): array
    {
        $summary = Order::where('status', 'menunggu_verifikasi')
            ->selectRaw('COUNT(*) as cnt, COALESCE(MAX(id), 0) as max_id, MAX(updated_at) as max_updated')
            ->first();

        $waitingCount = (int) ($summary->cnt ?? 0);
        $latestId = (int) ($summary->max_id ?? 0);
        $version = "{$waitingCount}:{$latestId}:" . ($summary->max_updated ?? '');

        return [
            'version' => $version,
            'waiting_count' => $waitingCount,
            'latest_order_id' => $latestId,
        ];
    }

    /**
     * Daftar ringkas pesanan terbaru yang menunggu verifikasi untuk dropdown notifikasi kasir.
     */
    public function waitingNotificationOrders(int $limit = 5): array
    {
        return Order::where('status', 'menunggu_verifikasi')
            ->latest('id')
            ->limit($limit)
            ->get(['id', 'order_no', 'customer_name', 'table_no', 'total', 'payment_proof', 'created_at'])
            ->map(fn (Order $order) => [
                'id' => $order->id,
                'order_no' => $order->order_no,
                'customer_name' => $order->customer_name,
                'table_no' => $order->table_no ?: 'Takeaway',
                'total' => (int) $order->total,
                'has_proof' => !empty($order->payment_proof),
                'created_at_human' => $order->created_at?->diffForHumans() ?? '',
            ])
            ->values()
            ->all();
    }
}
