<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Restock;
use App\Models\StockAdjustment;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoOperationsSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::exists() || Restock::exists()) {
            return;
        }

        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $mainCustomer = User::where('role', 'user')->firstOrFail();
        $stockService = app(StockService::class);

        // 1. Pengguna tambahan (untuk menguji pagination & filter peran)
        User::firstOrCreate(['email' => 'budi.kasir@jelangpulang.test'], [
            'name' => 'Budi Santoso (Kasir)',
            'phone' => '081200000010',
            'role' => 'kasir',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $demoCustomers = [
            ['Raka Pratama', 'raka@jelangpulang.test', '081211110001'],
            ['Nadia Putri', 'nadia@jelangpulang.test', '081211110002'],
            ['Fajar Ramadhan', 'fajar@jelangpulang.test', '081211110003'],
            ['Gita Permata', 'gita@jelangpulang.test', '081211110004'],
            ['Bagas Saputra', 'bagas@jelangpulang.test', '081211110005'],
            ['Tari Melati', 'tari@jelangpulang.test', '081211110006'],
            ['Arya Wijaya', 'arya@jelangpulang.test', '081211110007'],
            ['Cindy Lestari', 'cindy@jelangpulang.test', '081211110008'],
            ['Kevin Gunawan', 'kevin@jelangpulang.test', '081211110009'],
            ['Maya Kusuma', 'maya@jelangpulang.test', '081211110010'],
        ];

        $customerUsers = [$mainCustomer];
        foreach ($demoCustomers as [$name, $email, $phone]) {
            $customerUsers[] = User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'phone' => $phone,
                'role' => 'user',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]);
        }

        // 2. Draft produk racikan tanpa BoM (untuk memicu alert Resep BoM Kosong)
        $signatureCat = Category::where('slug', 'signature')->first();
        if ($signatureCat) {
            Product::firstOrCreate(['slug' => 'es-kopi-rempah-sore'], [
                'category_id' => $signatureCat->id,
                'name' => 'Es Kopi Rempah Sore (Draft)',
                'description' => 'Menu musiman yang sedang disiapkan takaran resepnya.',
                'price' => 25000,
                'type' => 'racikan',
                'has_hot' => true,
                'has_ice' => true,
                'ice_price_delta' => 0,
                'is_featured' => false,
                'is_active' => false,
            ]);
        }

        // 3. Data Restock Pembelian (Tahap 3)
        $bijiBlend = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $susuUht = StockItem::where('name', 'Susu UHT Full Cream')->firstOrFail();
        $cupIce = StockItem::where('name', 'Cup Dingin 12oz (Ice)')->firstOrFail();
        $lidIce = StockItem::where('name', 'Lid Cup Dingin')->firstOrFail();
        $singleOrigin = StockItem::where('name', 'Biji Kopi Single Origin')->firstOrFail();
        $croissantStock = StockItem::where('name', 'Butter Croissant')->firstOrFail();

        $restockDefinitions = [
            [
                'code' => 'RST-' . now()->subDays(9)->format('ymd') . '-01',
                'days_ago' => 9,
                'supplier' => 'Roastery Senja Nusantara · Nota #SN-102',
                'lines' => [
                    [$bijiBlend, 'kg', 2, 1000, 360000],
                    [$susuUht, 'liter', 5, 1000, 100000],
                ],
            ],
            [
                'code' => 'RST-' . now()->subDays(5)->format('ymd') . '-01',
                'days_ago' => 5,
                'supplier' => 'CV Kemasan Prima · Nota #KP-441',
                'lines' => [
                    [$cupIce, 'slop', 4, 50, 120000],
                    [$lidIce, 'slop', 4, 50, 40000],
                ],
            ],
            [
                'code' => 'RST-' . now()->subDays(2)->format('ymd') . '-01',
                'days_ago' => 2,
                'supplier' => 'Supplier Pastry & Single Origin · #PO-019',
                'lines' => [
                    [$singleOrigin, 'kg', 1, 1000, 260000],
                    [$croissantStock, 'pcs', 20, 1, 180000],
                ],
            ],
        ];

        foreach ($restockDefinitions as $def) {
            $occurredAt = now()->subDays($def['days_ago'])->setTime(11, 30);
            $totalCost = collect($def['lines'])->sum(fn ($l) => $l[4]);

            $restock = Restock::create([
                'code' => $def['code'],
                'restock_date' => $occurredAt,
                'supplier_note' => $def['supplier'],
                'total_cost' => $totalCost,
                'created_by' => $admin->id,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);

            foreach ($def['lines'] as [$stockItem, $pUnit, $pQty, $factor, $subCost]) {
                $baseQty = round($pQty * $factor, 2);
                $unitCost = (int) round($subCost / $baseQty);

                $restock->items()->create([
                    'stock_item_id' => $stockItem->id,
                    'purchase_unit' => $pUnit,
                    'purchase_qty' => $pQty,
                    'conversion_factor' => $factor,
                    'qty_in_base_unit' => $baseQty,
                    'unit_cost' => $unitCost,
                    'subtotal_cost' => $subCost,
                ]);
            }

            $stockService->addFromRestock($restock);
            StockMovement::where('source_type', 'restock')
                ->where('source_id', $restock->id)
                ->update(['occurred_at' => $occurredAt, 'created_at' => $occurredAt]);
        }

        // 4. Data Stock Opname (Tahap 3)
        $matcha = StockItem::where('name', 'Bubuk Pure Matcha')->firstOrFail();
        $filterV60 = StockItem::where('name', 'Kertas Filter V60')->firstOrFail();

        $opnameEntries = [
            [$matcha, -15, 'Tumpah saat pengisian ulang toples bar', 3],
            [$filterV60, 5, 'Selisih hitung fisik rak kemasan', 1],
        ];

        foreach ($opnameEntries as [$item, $delta, $reason, $daysAgo]) {
            $item->refresh();
            $sysQty = (float) $item->current_stock;
            $physQty = max(0, $sysQty + $delta);
            $occurredAt = now()->subDays($daysAgo)->setTime(21, 15);

            $adj = StockAdjustment::create([
                'stock_item_id' => $item->id,
                'system_qty' => $sysQty,
                'physical_qty' => $physQty,
                'diff_qty' => round($physQty - $sysQty, 2),
                'reason' => $reason,
                'created_by' => $admin->id,
                'created_at' => $occurredAt,
                'updated_at' => $occurredAt,
            ]);

            $stockService->adjustFromOpname($adj);
            StockMovement::where('source_type', 'adjustment')
                ->where('source_id', $adj->id)
                ->update(['occurred_at' => $occurredAt, 'created_at' => $occurredAt]);
        }

        // 5. Simulasi item stok menipis & habis untuk Low Stock Alert & Notifikasi Admin
        $sunkist = StockItem::where('name', 'Perasan Jeruk Sunkist')->first();
        if ($sunkist) {
            $sunkist->update(['current_stock' => 350]);
        }
        $hojicha = StockItem::where('name', 'Bubuk Hojicha')->first();
        if ($hojicha) {
            $hojicha->update(['current_stock' => 180]);
        }
        $sereh = StockItem::where('name', 'Batang Sereh Segar')->first();
        if ($sereh) {
            $sereh->update(['current_stock' => 0]);
        }

        // 6. Transaksi Lintas 7 Hari (Dashboard chart & persiapan Laporan Tahap 4)
        $kopiJp = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();
        $latte = Product::where('slug', 'caffe-latte')->firstOrFail();
        $americano = Product::where('slug', 'americano-long-black')->firstOrFail();
        $matchaLatte = Product::where('slug', 'matcha-latte')->firstOrFail();
        $croissant = Product::where('slug', 'butter-croissant')->firstOrFail();
        $pisang = Product::where('slug', 'pisang-goreng-gula-aren-keju')->firstOrFail();
        $oatmilk = Product::where('slug', 'oatmilk')->firstOrFail();

        $todayCode = now()->format('ymd');

        $sampleOrders = [
            ['JP-' . now()->subDays(6)->format('ymd') . '-01', 6, 'walk_in', 'selesai', 'cash', [[$kopiJp, 'ice', 2, []], [$croissant, null, 1, []]]],
            ['JP-' . now()->subDays(5)->format('ymd') . '-01', 5, 'self_order', 'selesai', 'qris', [[$latte, 'hot', 1, [$oatmilk]], [$pisang, null, 1, []]]],
            ['JP-' . now()->subDays(4)->format('ymd') . '-01', 4, 'walk_in', 'selesai', 'qris', [[$americano, 'ice', 2, []], [$matchaLatte, 'ice', 1, []]]],
            ['JP-' . now()->subDays(3)->format('ymd') . '-01', 3, 'self_order', 'selesai', 'qris', [[$kopiJp, 'ice', 3, []]]],
            ['JP-' . now()->subDays(2)->format('ymd') . '-01', 2, 'walk_in', 'selesai', 'cash', [[$latte, 'ice', 2, []], [$croissant, null, 2, []]]],
            ['JP-' . now()->subDays(1)->format('ymd') . '-01', 1, 'self_order', 'selesai', 'qris', [[$kopiJp, 'hot', 2, [$oatmilk]]]],
            ["JP-{$todayCode}-01", 0, 'walk_in', 'selesai', 'cash', [[$kopiJp, 'ice', 2, []], [$pisang, null, 1, []]]],
            ["JP-{$todayCode}-02", 0, 'self_order', 'diproses', 'qris', [[$matchaLatte, 'ice', 1, []], [$croissant, null, 1, []]]],
        ];

        foreach ($sampleOrders as $idx => [$orderNo, $daysAgo, $channel, $status, $method, $lines]) {
            $orderTime = now()->subDays($daysAgo)->setTime(16 + ($idx % 4), 10 + $idx);
            $customer = $customerUsers[$idx % count($customerUsers)];

            $subtotal = 0;
            foreach ($lines as [$prod, $var, $qty, $addons]) {
                $subtotal += ($prod->price * $qty);
                foreach ($addons as $ao) {
                    $subtotal += ($ao->price * $qty);
                }
            }

            $order = Order::create([
                'order_no' => $orderNo,
                'user_id' => $channel === 'self_order' ? $customer->id : null,
                'customer_name' => $customer->name,
                'table_no' => $channel === 'self_order' ? '0' . (($idx % 5) + 1) : null,
                'channel' => $channel,
                'status' => $status,
                'payment_method' => $method,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'cash_received' => $method === 'cash' ? $subtotal : null,
                'change_amount' => $method === 'cash' ? 0 : null,
                'paid_at' => $orderTime,
                'processed_by' => $kasir->id,
                'created_at' => $orderTime,
                'updated_at' => $orderTime,
            ]);

            foreach ($lines as [$prod, $var, $qty, $addons]) {
                $parent = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'variant' => $var,
                    'qty' => $qty,
                    'unit_price' => $prod->price,
                    'subtotal' => $prod->price * $qty,
                ]);
                foreach ($addons as $ao) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $ao->id,
                        'parent_id' => $parent->id,
                        'product_name' => $ao->name,
                        'variant' => 'all',
                        'qty' => $qty,
                        'unit_price' => $ao->price,
                        'subtotal' => $ao->price * $qty,
                    ]);
                }
            }

            $stockService->deductForOrder($order, $kasir);
            StockMovement::where('source_type', 'order')
                ->where('source_id', $order->id)
                ->update(['occurred_at' => $orderTime, 'created_at' => $orderTime]);
        }

        // 7. Pesanan menunggu verifikasi melewati batas waktu (alert Admin)
        $expOrder = Order::create([
            'order_no' => "JP-{$todayCode}-03",
            'user_id' => $mainCustomer->id,
            'customer_name' => $mainCustomer->name,
            'table_no' => '04',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
            'expired_at' => now()->subMinutes(8),
        ]);
        OrderItem::create([
            'order_id' => $expOrder->id,
            'product_id' => $kopiJp->id,
            'product_name' => $kopiJp->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
        ]);

        // 8. Contoh Void + Refund Selesai & Refund Diajukan (alert Admin)
        $voidOrder = Order::create([
            'order_no' => "JP-{$todayCode}-04",
            'user_id' => $mainCustomer->id,
            'customer_name' => 'Raka Pratama',
            'table_no' => null,
            'channel' => 'walk_in',
            'status' => 'dibatalkan',
            'payment_method' => 'cash',
            'subtotal' => 18000,
            'total' => 18000,
            'cancel_reason' => 'Pelanggan membatalkan sebelum minuman diracik',
            'paid_at' => now()->subHours(4),
            'processed_by' => $admin->id,
        ]);
        OrderItem::create([
            'order_id' => $voidOrder->id,
            'product_id' => $americano->id,
            'product_name' => $americano->name,
            'variant' => 'hot',
            'qty' => 1,
            'unit_price' => 18000,
            'subtotal' => 18000,
        ]);
        Refund::create([
            'order_id' => $voidOrder->id,
            'amount' => 18000,
            'reason' => 'Pengembalian tunai pesanan dibatalkan sebelum diracik',
            'method' => 'tunai',
            'status' => 'selesai',
            'stok_action' => 'void',
            'requested_by' => $kasir->id,
            'processed_by' => $admin->id,
        ]);

        $pendingRefundOrder = Order::create([
            'order_no' => "JP-{$todayCode}-05",
            'user_id' => $mainCustomer->id,
            'customer_name' => 'Nadia Putri',
            'table_no' => '02',
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 21000,
            'total' => 21000,
            'paid_at' => now()->subHours(2),
            'processed_by' => $kasir->id,
        ]);
        OrderItem::create([
            'order_id' => $pendingRefundOrder->id,
            'product_id' => $latte->id,
            'product_name' => $latte->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => 21000,
            'subtotal' => 21000,
        ]);
        $stockService->deductForOrder($pendingRefundOrder, $kasir);

        Refund::create([
            'order_id' => $pendingRefundOrder->id,
            'amount' => 21000,
            'reason' => 'Pelanggan keliru memilih pembayaran QRIS ganda, ajukan refund transfer',
            'method' => 'transfer',
            'status' => 'diajukan',
            'stok_action' => 'none',
            'requested_by' => $kasir->id,
        ]);

        // 9. Log aktivitas 24 jam terakhir (Info Aktivitas Admin)
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'stock_opname',
            'subject_type' => StockAdjustment::class,
            'subject_id' => null,
            'meta' => ['diff_qty' => -15],
        ]);
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'void_order',
            'subject_type' => Order::class,
            'subject_id' => $voidOrder->id,
            'meta' => ['order_no' => $voidOrder->order_no],
        ]);
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'process_refund',
            'subject_type' => Refund::class,
            'subject_id' => null,
            'meta' => ['order_no' => $voidOrder->order_no, 'status' => 'selesai'],
        ]);
    }
}
