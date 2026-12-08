<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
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
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPhaseThreeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_halaman_inventaris_dan_pesanan_tahap_3_khusus_admin(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($kasir)->get(route('admin.restocks'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.opname'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.stock_movements'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.orders'))->assertStatus(403);

        $this->actingAs($admin)->get(route('admin.restocks'))
            ->assertOk()
            ->assertSee('Transaksi &amp; Kontrol', false)
            ->assertSee('Riwayat Restock Pembelian');
        $this->actingAs($admin)->get(route('admin.opname'))
            ->assertOk()
            ->assertSee('Riwayat Penyesuaian Stock Opname');
        $this->actingAs($admin)->get(route('admin.stock_movements'))
            ->assertOk()
            ->assertSee('Navigasi halaman tabel');
        $this->actingAs($admin)->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('Daftar Pesanan');
    }

    public function test_admin_dapat_mencatat_restock_dengan_konversi_satuan_dan_mutasi_in(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $cupIce = StockItem::where('name', 'Cup Dingin 12oz (Ice)')->firstOrFail();

        $initKopi = $bijiKopi->current_stock;
        $initCup = $cupIce->current_stock;

        $res = $this->actingAs($admin)->post(route('admin.restocks.store'), [
            'restock_date' => '2026-12-09',
            'supplier_note' => 'Roastery Nusantara #INV-12',
            'items' => [
                [
                    'stock_item_id' => $bijiKopi->id,
                    'purchase_unit' => 'kg',
                    'purchase_qty' => 2,
                    'conversion_factor' => 1000,
                    'subtotal_cost' => 380000,
                ],
                [
                    'stock_item_id' => $cupIce->id,
                    'purchase_unit' => 'slop',
                    'purchase_qty' => 3,
                    'conversion_factor' => 50,
                    'subtotal_cost' => 90000,
                ],
            ],
        ]);

        $res->assertRedirect(route('admin.restocks'))->assertSessionHas('success');

        $this->assertEquals($initKopi + 2000, $bijiKopi->fresh()->current_stock);
        $this->assertSame(190, $bijiKopi->fresh()->last_purchase_cost);
        $this->assertEquals($initCup + 150, $cupIce->fresh()->current_stock);
        $this->assertSame(600, $cupIce->fresh()->last_purchase_cost);

        $restock = Restock::latest('id')->firstOrFail();
        $this->assertSame(470000, $restock->total_cost);
        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $bijiKopi->id,
            'direction' => 'IN',
            'source_type' => 'restock',
            'source_id' => $restock->id,
            'qty' => 2000,
        ]);

        $this->actingAs($admin)->get(route('admin.stock_movements', ['source_type' => 'restock']))
            ->assertOk()
            ->assertSee($bijiKopi->name);
    }

    public function test_admin_dapat_mencatat_stock_opname_dan_jurnal_mutasi(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $initKopi = $bijiKopi->current_stock; // 5000

        $res = $this->actingAs($admin)->post(route('admin.opname.store'), [
            'stock_item_id' => $bijiKopi->id,
            'physical_qty' => $initKopi - 50,
            'reason' => 'Tumpah saat kalibrasi grinder',
        ]);

        $res->assertRedirect(route('admin.opname'))->assertSessionHas('success');
        $this->assertEquals($initKopi - 50, $bijiKopi->fresh()->current_stock);

        $adj = StockAdjustment::latest('id')->firstOrFail();
        $this->assertEquals(-50.0, $adj->diff_qty);

        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $bijiKopi->id,
            'direction' => 'OUT',
            'source_type' => 'adjustment',
            'source_id' => $adj->id,
            'qty' => 50,
            'balance_after' => $initKopi - 50,
        ]);
    }

    public function test_admin_dapat_void_pesanan_diproses_dengan_opsi_kembali_stok_atau_waste_serta_refund(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $americano = Product::where('slug', 'americano-long-black')->firstOrFail();
        $stockService = app(StockService::class);

        $initKopi = $bijiKopi->current_stock;

        // Order 1: diproses, stok dipotong 18g, lalu Admin VOID dengan kembalikan stok + refund
        $orderVoid = Order::create([
            'order_no' => 'JP-ADM-V01',
            'customer_name' => 'Pelanggan A',
            'channel' => 'walk_in',
            'status' => 'diproses',
            'payment_method' => 'cash',
            'subtotal' => 18000,
            'total' => 18000,
        ]);
        OrderItem::create([
            'order_id' => $orderVoid->id,
            'product_id' => $americano->id,
            'product_name' => $americano->name,
            'variant' => 'hot',
            'qty' => 1,
            'unit_price' => 18000,
            'subtotal' => 18000,
        ]);
        $stockService->deductForOrder($orderVoid, $admin);
        $this->assertEquals($initKopi - 18, $bijiKopi->fresh()->current_stock);

        $this->actingAs($admin)->post(route('admin.orders.void', $orderVoid), [
            'cancel_reason' => 'Pelanggan buru-buru pulang',
            'stock_action' => 'void',
            'create_refund' => 1,
            'refund_amount' => 18000,
            'refund_method' => 'tunai',
        ])->assertRedirect(route('admin.orders'));

        $this->assertSame('dibatalkan', $orderVoid->fresh()->status);
        $this->assertEquals($initKopi, $bijiKopi->fresh()->current_stock);
        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $bijiKopi->id,
            'direction' => 'IN',
            'source_type' => 'void',
            'source_id' => $orderVoid->id,
        ]);
        $this->assertDatabaseHas('refunds', [
            'order_id' => $orderVoid->id,
            'amount' => 18000,
            'status' => 'selesai',
            'stok_action' => 'void',
        ]);

        // Order 2: diproses, stok dipotong 18g, lalu Admin VOID dengan Waste (stok tidak kembali)
        $orderWaste = Order::create([
            'order_no' => 'JP-ADM-V02',
            'customer_name' => 'Pelanggan B',
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 18000,
            'total' => 18000,
        ]);
        OrderItem::create([
            'order_id' => $orderWaste->id,
            'product_id' => $americano->id,
            'product_name' => $americano->name,
            'variant' => 'hot',
            'qty' => 1,
            'unit_price' => 18000,
            'subtotal' => 18000,
        ]);
        $stockService->deductForOrder($orderWaste, $admin);
        $this->assertEquals($initKopi - 18, $bijiKopi->fresh()->current_stock);

        $this->actingAs($admin)->post(route('admin.orders.void', $orderWaste), [
            'cancel_reason' => 'Minuman tumpah sebelum diserahkan',
            'stock_action' => 'waste',
        ])->assertRedirect(route('admin.orders'));

        $this->assertSame('dibatalkan', $orderWaste->fresh()->status);
        $this->assertEquals($initKopi - 18, $bijiKopi->fresh()->current_stock);
        $this->assertDatabaseMissing('stock_movements', [
            'source_type' => 'void',
            'source_id' => $orderWaste->id,
        ]);

        // Catat refund terpisah + validasi melebihi total ditolak
        $this->actingAs($admin)->post(route('admin.orders.refund', $orderWaste), [
            'amount' => 50000,
            'method' => 'transfer',
            'status' => 'selesai',
            'reason' => 'Terlalu besar',
        ])->assertSessionHasErrors('amount');

        $this->actingAs($admin)->post(route('admin.orders.refund', $orderWaste), [
            'amount' => 18000,
            'method' => 'transfer',
            'status' => 'selesai',
            'reason' => 'Transfer balik ShopeePay',
        ])->assertRedirect(route('admin.orders'));

        $this->assertSame('transfer', Refund::where('order_id', $orderWaste->id)->firstOrFail()->method);
        $this->assertGreaterThanOrEqual(2, ActivityLog::where('action', 'void_order')->count());
    }
}
