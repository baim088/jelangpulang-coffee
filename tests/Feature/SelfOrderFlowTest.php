<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockItem;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SelfOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_self_order_qris_flow(): void
    {
        // 1. Seed database
        $this->seed(JelangPulangSeeder::class);
        Storage::fake('public');

        // 2. Akses Landing Page
        $resHome = $this->get('/');
        $resHome->assertStatus(200);
        $resHome->assertSee('JelangPulang');
        $resHome->assertSee('Satu gelas sebelum<br>arah pulang', false);

        // 3. Akses Katalog
        $resCatalog = $this->get('/katalog');
        $resCatalog->assertStatus(200);
        $resCatalog->assertSee('Kopi Jelang Pulang');

        // 4. Tambah Item ke Keranjang: Kopi Jelang Pulang (Ice + Oatmilk)
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->first();
        $oatmilk = Product::where('slug', 'oatmilk')->first();

        $resAddToCart = $this->from('/katalog')->post('/keranjang/tambah', [
            'product_id' => $kopi->id,
            'variant' => 'ice',
            'sweetness' => 'normal',
            'ice_level' => 'normal_ice',
            'add_ons' => [$oatmilk->id],
            'qty' => 1,
            'note' => 'Kurang manis dikit',
        ]);
        $resAddToCart->assertRedirect('/katalog');
        $resAddToCart->assertSessionHas('success');

        // 5. Cek Isi Keranjang
        // Harga: Rp 22.000 (dasar, Ice & Hot sama) + Rp 7.000 (oatmilk) = Rp 29.000
        $resCart = $this->get('/keranjang');
        $resCart->assertStatus(200);
        $resCart->assertSee('Kopi Jelang Pulang');
        $resCart->assertSee('Oatmilk');
        $resCart->assertSee('29.000');

        // 6. Akses Halaman Checkout
        $resCheckout = $this->get('/checkout');
        $resCheckout->assertStatus(200);
        $resCheckout->assertSee('Konfirmasi');

        // 7. Submit Checkout
        $this->post('/checkout', [
            'customer_name' => 'Dimas Pengunjung',
            'order_type' => 'dinein',
            'table_no' => '',
            'payment_method' => 'qris',
        ])->assertSessionHasErrors('table_no');

        $this->post('/checkout', [
            'customer_name' => 'Dimas Pengunjung',
            'order_type' => 'dinein',
            'table_no' => 'Meja 07',
            'payment_method' => 'qris',
        ])->assertSessionHasErrors('table_no');

        $resStoreOrder = $this->post('/checkout', [
            'customer_name' => 'Dimas Pengunjung',
            'order_type' => 'dinein',
            'table_no' => '7',
            'payment_method' => 'qris',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('Dimas Pengunjung', $order->customer_name);
        $this->assertEquals('07', $order->table_no);
        $this->assertEquals('Meja 07', $order->tableLabel());
        $this->assertEquals('menunggu_verifikasi', $order->status);
        $this->assertEquals(29000, $order->total);
        $resStoreOrder->assertRedirect(route('order.payment', $order->order_no));

        // 8. Akses Halaman Pembayaran QRIS
        $resPayment = $this->get(route('order.payment', $order->order_no));
        $resPayment->assertStatus(200);
        $resPayment->assertSee($order->order_no);
        $resPayment->assertSee('29.000');

        // 9. Upload Bukti Transfer QRIS (Maks 2 MB)
        $fakeImage = UploadedFile::fake()->image('bukti_shopeepay.jpg', 600, 800);
        $resUpload = $this->post(route('order.upload_proof', $order->order_no), [
            'payment_proof' => $fakeImage,
        ]);
        $resUpload->assertRedirect(route('order.status', $order->order_no));

        $order->refresh();
        $this->assertNotNull($order->payment_proof);
        Storage::disk('public')->assertExists($order->payment_proof);

        // 10. Cek Halaman Status & Endpoint Polling API (FR-B08)
        $resStatus = $this->get(route('order.status', $order->order_no));
        $resStatus->assertStatus(200);
        $resStatus->assertSee($order->order_no);

        $resApi = $this->get(route('order.api_status', $order->order_no));
        $resApi->assertStatus(200);
        $resApi->assertJson([
            'order_no' => $order->order_no,
            'status' => 'menunggu_verifikasi',
            'status_label' => 'Menunggu Verifikasi',
            'has_proof' => true,
        ]);
    }

    public function test_ajax_add_to_cart_returns_json_summary_without_redirect(): void
    {
        $this->seed(JelangPulangSeeder::class);

        $kopi = Product::where('slug', 'kopi-jelang-pulang')->first();
        $oatmilk = Product::where('slug', 'oatmilk')->first();

        $res = $this->postJson(route('cart.add'), [
            'product_id' => $kopi->id,
            'variant' => 'ice',
            'sweetness' => 'no_sugar',
            'ice_level' => 'less_ice',
            'add_ons' => [$oatmilk->id],
            'qty' => 2,
            'note' => 'Sedikit es',
        ]);

        $res->assertOk()
            ->assertJson([
                'message' => "2x {$kopi->name} ditambahkan ke pesanan",
                'cart_count' => 2,
                'cart_total' => 58000,
            ]);

        $resCatalog = $this->get(route('catalog.index'));
        $resCatalog->assertOk()
            ->assertSee('Lihat Keranjang')
            ->assertSee('2 item dalam pesanan')
            ->assertSee('58.000');

        $resCart = $this->get(route('cart.index'));
        $resCart->assertOk()
            ->assertSee('No Sugar')
            ->assertSee('Less Ice');
    }

    public function test_non_ajax_add_to_cart_redirects_back_preserving_catalog_filter(): void
    {
        $this->seed(JelangPulangSeeder::class);

        $kopi = Product::where('slug', 'kopi-jelang-pulang')->first();

        $res = $this->from('/katalog?kategori=signature')->post(route('cart.add'), [
            'product_id' => $kopi->id,
            'variant' => 'hot',
            'sweetness' => 'less_sugar',
            'qty' => 1,
        ]);

        $res->assertRedirect('/katalog?kategori=signature')
            ->assertSessionHas('success', "1x {$kopi->name} ditambahkan ke pesanan");

        $this->assertEquals(22000, app(\App\Services\CartService::class)->total());
    }

    public function test_camilan_skips_drink_customization_in_cart_catalog_and_pos(): void
    {
        $this->seed(JelangPulangSeeder::class);

        $pisang = Product::where('slug', 'pisang-goreng-gula-aren-keju')->firstOrFail();

        $res = $this->postJson(route('cart.add'), [
            'product_id' => $pisang->id,
            'variant' => 'hot',
            'sweetness' => 'normal',
            'qty' => 1,
        ]);

        $res->assertOk()
            ->assertJson([
                'message' => "1x {$pisang->name} ditambahkan ke pesanan",
                'cart_count' => 1,
            ]);

        $cartItems = app(\App\Services\CartService::class)->all();
        $this->assertCount(1, $cartItems);
        $firstItem = array_values($cartItems)[0];
        $this->assertSame('all', $firstItem['variant']);
        $this->assertSame([], $firstItem['options']);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($pisang->name)
            ->assertDontSee('Manis:')
            ->assertDontSee('(Hot)');

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee("quickAdd({$pisang->id})")
            ->assertDontSee("openModal({$pisang->id}");

        $kasir = \App\Models\User::factory()->create(['role' => 'kasir']);
        $this->actingAs($kasir)
            ->get(route('kasir.pos'))
            ->assertOk()
            ->assertSee("addSimpleItem({$pisang->id},", false)
            ->assertDontSee("openCustomizeModal({$pisang->id}");
    }

    public function test_toast_auto_hide_timers_and_checkout_business_errors_render_inline(): void
    {
        $this->seed(\Database\Seeders\JelangPulangSeeder::class);

        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();

        $this->post(route('cart.add'), [
            'product_id' => $kopi->id,
            'variant' => 'ice',
            'qty' => 1,
        ])->assertRedirect();

        // Flash sukses di customer-layout memakai timer auto-hide 4000 ms
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('4000', false)
            ->assertSee("this.type === 'error' ? 5000 : 4000", false);

        // Simulasikan produk nonaktif saat submit checkout -> masuk kotak error statis ($errors) bukan toast sesaat
        $kopi->update(['is_active' => false]);

        $response = $this->from(route('checkout.index'))->post(route('checkout.store'), [
            'customer_name' => 'Budi Uji',
            'order_type' => 'dinein',
            'table_no' => '04',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect(route('checkout.index'))
            ->assertSessionHasErrors('order')
            ->assertSessionMissing('error');

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Pesanan belum dapat diproses')
            ->assertSee('sudah tidak tersedia atau dinonaktifkan');
    }
}
