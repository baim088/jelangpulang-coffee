<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\StockItem;
use App\Models\User;
use App\Services\ReportService;
use App\Services\StockService;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndLogicFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_idor_pesanan_dan_upload_bukti_terproteksi_ketat(): void
    {
        Storage::fake('public');

        $owner = User::where('role', 'user')->firstOrFail();
        $otherUser = User::create([
            'name' => 'Pelanggan Lain',
            'email' => 'other@jelangpulang.test',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $ownerOrder = Order::create([
            'order_no' => 'JP-IDOR-01',
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $guestOrder = Order::create([
            'order_no' => 'JP-IDOR-GUEST',
            'user_id' => null,
            'customer_name' => 'Tamu Asing',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        // Anonim maupun user lain tidak boleh intip atau upload ke order milik owner
        $this->get(route('order.payment', $ownerOrder->order_no))->assertForbidden();
        $this->get(route('order.status', $ownerOrder->order_no))->assertForbidden();
        $this->getJson(route('order.api_status', $ownerOrder->order_no))->assertForbidden();
        $this->actingAs($otherUser)->get(route('order.payment', $ownerOrder->order_no))->assertForbidden();
        $this->actingAs($otherUser)->post(route('order.upload_proof', $ownerOrder->order_no), [
            'payment_proof' => UploadedFile::fake()->image('fake.jpg'),
        ])->assertForbidden();

        // Tamu tanpa sesi checkout asli tidak boleh mengakses order tamu lain
        $this->get(route('order.status', $guestOrder->order_no))->assertForbidden();

        // Pemilik asli tetap bisa akses, namun tidak bisa downgrade order yang sudah diproses
        $processedOrder = Order::create([
            'order_no' => 'JP-IDOR-02',
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($owner)->post(route('order.upload_proof', $processedOrder->order_no), [
            'payment_proof' => UploadedFile::fake()->image('late.jpg'),
        ])->assertRedirect();

        $this->assertSame('diproses', $processedOrder->fresh()->status);
        $this->assertNull($processedOrder->fresh()->payment_proof);
    }

    public function test_produk_atau_kategori_nonaktif_dan_hapus_produk_aktif_terproteksi(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $cat = Category::where('slug', '!=', 'tambahan')->firstOrFail();
        $inactiveProduct = Product::create([
            'category_id' => $cat->id,
            'name' => 'Menu Draft Tanpa Resep',
            'slug' => 'menu-draft-tanpa-resep',
            'price' => 25000,
            'type' => 'racikan',
            'has_hot' => true,
            'has_ice' => true,
            'is_active' => false,
        ]);

        // Self-order cart & POS kasir wajib menolak produk nonaktif
        $this->post(route('cart.add'), [
            'product_id' => $inactiveProduct->id,
            'qty' => 1,
        ])->assertSessionHasErrors('product_id');

        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Test POS',
            'payment_method' => 'cash',
            'cash_received' => 50000,
            'items' => [
                ['product_id' => $inactiveProduct->id, 'qty' => 1],
            ],
        ])->assertSessionHasErrors('items.0.product_id');

        // Produk yang masih dipakai order aktif tidak boleh dihapus, dan StockService aman jika produk terhapus historis
        $activeProduct = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();
        $pendingOrder = Order::create([
            'order_no' => 'JP-DEL-01',
            'customer_name' => 'Antre',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'pay_at_counter',
            'subtotal' => $activeProduct->price,
            'total' => $activeProduct->price,
        ]);
        OrderItem::create([
            'order_id' => $pendingOrder->id,
            'product_id' => $activeProduct->id,
            'product_name' => $activeProduct->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => $activeProduct->price,
            'subtotal' => $activeProduct->price,
        ]);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $activeProduct))
            ->assertRedirect(route('admin.products'))
            ->assertSessionHas('error');
        $this->assertNull($activeProduct->fresh()->deleted_at);

        // Jika secara historis ada order dengan produk soft-deleted, StockService tidak crash null
        $pendingOrder->update(['status' => 'selesai']);
        $this->actingAs($admin)->delete(route('admin.products.destroy', $activeProduct));
        $this->assertNotNull($activeProduct->fresh()->deleted_at);

        $reqs = app(StockService::class)->calculateRequiredStock($pendingOrder);
        $this->assertNotEmpty($reqs);
    }

    public function test_checkout_pakai_harga_live_db_dan_antrean_filter_takeaway_akurat(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();
        $origPrice = $kopi->price;

        $this->post(route('cart.add'), [
            'product_id' => $kopi->id,
            'variant' => 'ice',
            'qty' => 1,
        ]);

        // Admin mengubah harga setelah item masuk keranjang -> checkout harus mengikuti harga DB terbaru
        $kopi->update(['price' => 31000]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Pembeli Takeaway',
            'order_type' => 'takeaway',
            'payment_method' => 'pay_at_counter',
        ])->assertRedirect();

        $order = Order::where('customer_name', 'Pembeli Takeaway')->firstOrFail();
        $this->assertNull($order->table_no);
        $this->assertSame(31000, $order->total);

        // Filter lokasi Takeaway wajib menampilkan order takeaway dan tidak masuk Dine-in
        $takeawayRes = $this->actingAs($kasir)->get(route('kasir.antrean', ['dining' => 'takeaway']))->assertOk();
        $this->assertTrue($takeawayRes->viewData('orders')->contains('order_no', $order->order_no));

        $dineInRes = $this->actingAs($kasir)->get(route('kasir.antrean', ['dining' => 'dine_in']))->assertOk();
        $this->assertFalse($dineInRes->viewData('orders')->contains('order_no', $order->order_no));

        // Kembalikan harga asli agar konsisten
        $kopi->update(['price' => $origPrice]);
    }

    public function test_kasir_double_verifikasi_tidak_memotong_stok_ganda_dan_laporan_tidak_potong_refund_void_ganda(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $americano = Product::where('slug', 'americano-long-black')->firstOrFail();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();

        $initStock = $bijiKopi->current_stock;

        $order = Order::create([
            'order_no' => 'JP-VER-01',
            'customer_name' => 'Uji Lock',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => $americano->price,
            'total' => $americano->price,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $americano->id,
            'product_name' => $americano->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => $americano->price,
            'subtotal' => $americano->price,
        ]);

        // Verifikasi 2x beruntun hanya boleh memotong stok 1x
        $this->actingAs($kasir)->post(route('kasir.antrean.verifikasi', $order->order_no))->assertSessionHas('success');
        $this->actingAs($kasir)->post(route('kasir.antrean.verifikasi', $order->order_no))->assertSessionHas('error');

        $afterVerify = $bijiKopi->fresh()->current_stock;
        $this->assertEquals($initStock - 18, $afterVerify);

        // Void order oleh Admin dengan buat refund penuh -> tidak boleh mengurangi net_revenue transaksi lain dua kali
        $otherValidOrder = Order::create([
            'order_no' => 'JP-VALID-99',
            'customer_name' => 'Valid',
            'channel' => 'walk_in',
            'status' => 'selesai',
            'payment_method' => 'cash',
            'subtotal' => 50000,
            'total' => 50000,
        ]);

        $this->actingAs($admin)->post(route('admin.orders.void', $order), [
            'cancel_reason' => 'Pelanggan batal sebelum diminum',
            'stock_action' => 'void',
            'create_refund' => 1,
            'refund_amount' => $order->total,
            'refund_method' => 'tunai',
        ])->assertRedirect();

        $sales = app(ReportService::class)->salesData(now()->startOfDay(), now()->endOfDay());
        $this->assertSame(50000, $sales['summary']['total_revenue']);
        $this->assertSame(50000, $sales['summary']['net_revenue']);

        // Pastikan refund pada order menunggu_verifikasi ditolak
        $pending = Order::create([
            'order_no' => 'JP-WAIT-01',
            'customer_name' => 'Belum Bayar',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($admin)->post(route('admin.orders.refund', $pending), [
            'amount' => 22000,
            'method' => 'tunai',
            'status' => 'selesai',
            'reason' => 'Test tidak valid',
        ])->assertSessionHas('error');
        $this->assertSame(0, Refund::where('order_id', $pending->id)->count());
    }
}
