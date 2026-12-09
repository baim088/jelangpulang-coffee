<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_user_biasa_dilarang_mengakses_halaman_kasir()
    {
        $user = User::where('role', 'user')->first();

        $response = $this->actingAs($user)->get(route('kasir.antrean'));
        $response->assertStatus(403);
    }

    public function test_kasir_dapat_mengakses_semua_menu_kasir()
    {
        $kasir = User::where('role', 'kasir')->first();

        $this->actingAs($kasir)->get(route('kasir.antrean'))->assertOk();
        $this->actingAs($kasir)->get(route('kasir.pos'))->assertOk();
        $this->actingAs($kasir)->get(route('kasir.rekap'))->assertOk();
    }

    public function test_kasir_dapat_memverifikasi_pesanan_dan_stok_terpotong()
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::where('slug', 'kopi-jelang-pulang')->first();

        // Cari stok bahan baku kopi susu senja (Biji Kopi House Blend)
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->first();
        $initialStock = $bijiKopi->current_stock;

        // Buat order menunggu verifikasi
        $order = Order::create([
            'order_no' => 'JP-TEST-0001',
            'customer_name' => 'Budi Santoso',
            'table_no' => '05',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 24000,
            'total' => 24000,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => 24000,
            'subtotal' => 24000,
        ]);

        // Kasir verifikasi pesanan
        $response = $this->actingAs($kasir)->post(route('kasir.antrean.verifikasi', $order->order_no));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Pastikan status order berubah ke diproses
        $order->refresh();
        $this->assertEquals('diproses', $order->status);
        $this->assertEquals($kasir->id, $order->processed_by);
        $this->assertNotNull($order->paid_at);

        // Pastikan stok terpotong (18g biji kopi per porsi)
        $bijiKopi->refresh();
        $this->assertEquals($initialStock - 18, $bijiKopi->current_stock);

        // Pastikan jurnal mutasi OUT tercatat
        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $bijiKopi->id,
            'direction' => 'OUT',
            'source_type' => 'order',
            'source_id' => $order->id,
            'qty' => 18,
        ]);
    }

    public function test_kasir_dapat_membatalkan_pesanan_dan_stok_dikembalikan_jika_sudah_diproses()
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::where('slug', 'kopi-jelang-pulang')->first();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->first();
        $initialStock = $bijiKopi->current_stock;

        $order = Order::create([
            'order_no' => 'JP-TEST-0002',
            'customer_name' => 'Ani Lestari',
            'table_no' => '03',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 24000,
            'total' => 24000,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'variant' => 'ice',
            'qty' => 1,
            'unit_price' => 24000,
            'subtotal' => 24000,
        ]);

        // Verifikasi dulu agar stok terpotong
        $this->actingAs($kasir)->post(route('kasir.antrean.verifikasi', $order->order_no));
        $bijiKopi->refresh();
        $this->assertEquals($initialStock - 18, $bijiKopi->current_stock);

        // Kemudian batalkan pesanan
        $response = $this->actingAs($kasir)->post(route('kasir.antrean.batalkan', $order->order_no), [
            'cancel_reason' => 'Pelanggan salah transfer bank',
        ]);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('dibatalkan', $order->status);
        $this->assertEquals('Pelanggan salah transfer bank', $order->cancel_reason);

        // Stok harus kembali ke semula (void restoration)
        $bijiKopi->refresh();
        $this->assertEquals($initialStock, $bijiKopi->current_stock);

        // Pastikan tercatat mutasi IN tipe void
        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $bijiKopi->id,
            'direction' => 'IN',
            'source_type' => 'void',
            'source_id' => $order->id,
            'qty' => 18,
        ]);
    }

    public function test_kasir_dapat_menyelesaikan_pesanan()
    {
        $kasir = User::where('role', 'kasir')->first();

        $order = Order::create([
            'order_no' => 'JP-TEST-0003',
            'customer_name' => 'Rina',
            'table_no' => '01',
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 24000,
            'total' => 24000,
        ]);

        $response = $this->actingAs($kasir)->post(route('kasir.antrean.selesai', $order->order_no));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('selesai', $order->status);
    }

    public function test_transaksi_pos_walk_in_kasir_dengan_bayar_tunai()
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::where('slug', 'kopi-jelang-pulang')->first();
        $bijiKopi = StockItem::where('name', 'Biji Kopi House Blend')->first();
        $initialStock = $bijiKopi->current_stock;

        $response = $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Dimas',
            'table_no' => '07',
            'payment_method' => 'cash',
            'cash_received' => 50000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'qty' => 2,
                    'variant' => 'ice',
                    'note' => 'Gula sedikit',
                ]
            ]
        ]);

        $response->assertRedirect(route('kasir.pos'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('success_order');

        $this->actingAs($kasir)
            ->get(route('kasir.pos'))
            ->assertOk()
            ->assertSee('Cetak Struk Thermal');

        // Pastikan order tersimpan di DB
        $order = Order::where('customer_name', 'Dimas')->first();
        $this->assertNotNull($order);
        $this->assertMatchesRegularExpression('/^JP-\d{6}-\d{2,}$/', $order->order_no);
        $this->assertEquals('walk_in', $order->channel);
        $this->assertEquals('cash', $order->payment_method);
        $this->assertEquals(44000, $order->total); // 22000 x 2
        $this->assertEquals(50000, $order->cash_received);
        $this->assertEquals(6000, $order->change_amount); // 50000 - 44000
        $this->assertEquals('diproses', $order->status);

        // Pastikan stok terpotong (2 x 18g = 36g)
        $bijiKopi->refresh();
        $this->assertEquals($initialStock - 36, $bijiKopi->current_stock);
    }

    public function test_struk_thermal_dapat_dibuka()
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::first();

        $order = Order::create([
            'order_no' => 'JP-TEST-0004',
            'customer_name' => 'Citra',
            'table_no' => '02',
            'channel' => 'walk_in',
            'status' => 'diproses',
            'payment_method' => 'cash',
            'subtotal' => 24000,
            'total' => 24000,
            'cash_received' => 50000,
            'change_amount' => 26000,
            'processed_by' => $kasir->id,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'qty' => 1,
            'unit_price' => 24000,
            'subtotal' => 24000,
        ]);

        $response = $this->actingAs($kasir)->get(route('kasir.struk', $order->order_no));
        $response->assertOk();
        $response->assertSee('JELANGPULANG');
        $response->assertSee('JP-TEST-0004');
        $response->assertSee('Kembalian:');
    }

    public function test_generate_order_number_uses_short_sequential_format()
    {
        $service = app(\App\Services\OrderService::class);
        $todayShort = now()->format('ymd');

        $first = $service->generateOrderNumber();
        $this->assertEquals("JP-{$todayShort}-01", $first);

        Order::create([
            'order_no' => $first,
            'customer_name' => 'Pelanggan Uji',
            'channel' => 'walk_in',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'cash',
            'subtotal' => 20000,
            'total' => 20000,
        ]);

        $second = $service->generateOrderNumber();
        $this->assertEquals("JP-{$todayShort}-02", $second);
    }

    public function test_api_notifications_kasir_returns_changes_only_when_updated()
    {
        $user = User::where('role', 'user')->first();
        $kasir = User::where('role', 'kasir')->first();

        $this->actingAs($user)->getJson(route('kasir.api_notifications'))->assertStatus(403);

        $firstRes = $this->actingAs($kasir)->getJson(route('kasir.api_notifications'));
        $firstRes->assertOk()->assertJson([
            'changed' => true,
            'waiting_count' => 0,
            'latest_order_id' => 0,
        ]);

        $v = $firstRes->json('v');

        $this->actingAs($kasir)
            ->getJson(route('kasir.api_notifications', ['v' => $v]))
            ->assertOk()
            ->assertExactJson([
                'changed' => false,
                'v' => $v,
            ]);

        $order = Order::create([
            'order_no' => 'JP-261208-01',
            'customer_name' => 'Rani',
            'table_no' => '03',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $updatedRes = $this->actingAs($kasir)->getJson(route('kasir.api_notifications', ['v' => $v]));
        $updatedRes->assertOk()
            ->assertJson([
                'changed' => true,
                'waiting_count' => 1,
                'latest_order_id' => $order->id,
            ])
            ->assertJsonPath('orders.0.order_no', 'JP-261208-01');
    }

    public function test_pos_checkout_requires_customer_name_and_includes_addon_prices()
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::where('slug', 'kopi-jelang-pulang')->first();
        $oatmilk = Product::where('slug', 'oatmilk')->first();

        // Nama pemesan wajib diisi
        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => '',
            'payment_method' => 'qris',
            'items' => [
                ['product_id' => $product->id, 'qty' => 1, 'variant' => 'ice'],
            ],
        ])->assertSessionHasErrors('customer_name');

        // Transaksi dengan kustomisasi manis/es + add-on Oatmilk (22.000 + 7.000 = 29.000)
        $res = $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Tania',
            'table_no' => '04',
            'payment_method' => 'cash',
            'cash_received' => 50000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'qty' => 1,
                    'variant' => 'ice',
                    'options' => [
                        'sweetness' => 'no_sugar',
                        'ice_level' => 'less_ice',
                    ],
                    'add_ons' => [$oatmilk->id],
                    'note' => 'Pisah sedotan',
                ],
            ],
        ]);

        $res->assertRedirect(route('kasir.pos'));
        $res->assertSessionHas('success');

        $order = Order::where('customer_name', 'Tania')->with('items.addOns')->first();
        $this->assertNotNull($order);
        $this->assertEquals(29000, $order->total);
        $this->assertEquals(21000, $order->change_amount);

        $parent = $order->items()->whereNull('parent_id')->first();
        $this->assertEquals(['sweetness' => 'no_sugar', 'ice_level' => 'less_ice'], $parent->options);
        $this->assertCount(1, $parent->addOns);
        $this->assertEquals('Oatmilk', $parent->addOns->first()->product_name);
    }

    public function test_antrean_collapses_long_item_lists_and_renders_inline_options(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();
        $pisang = Product::where('slug', 'pisang-goreng-gula-aren-keju')->firstOrFail();
        $oatmilk = Product::where('slug', 'oatmilk')->firstOrFail();

        // Order pendek (1 item): tidak menampilkan tombol expand
        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Budi',
            'payment_method' => 'cash',
            'cash_received' => 50000,
            'items' => [
                [
                    'product_id' => $kopi->id,
                    'qty' => 1,
                    'variant' => 'ice',
                    'options' => ['sweetness' => 'no_sugar', 'ice_level' => 'less_ice'],
                    'add_ons' => [$oatmilk->id],
                ],
            ],
        ])->assertRedirect(route('kasir.pos'));

        // Order panjang (5 item): item ke-5 disembunyikan di balik toggle
        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Rani',
            'payment_method' => 'cash',
            'cash_received' => 200000,
            'items' => [
                ['product_id' => $kopi->id, 'qty' => 1, 'variant' => 'ice', 'note' => 'Item 1'],
                ['product_id' => $kopi->id, 'qty' => 1, 'variant' => 'hot', 'note' => 'Item 2'],
                ['product_id' => $kopi->id, 'qty' => 1, 'variant' => 'ice', 'note' => 'Item 3'],
                ['product_id' => $pisang->id, 'qty' => 1, 'note' => 'Item 4'],
                ['product_id' => $pisang->id, 'qty' => 1, 'note' => 'Item 5'],
            ],
        ])->assertRedirect(route('kasir.pos'));

        $res = $this->actingAs($kasir)->get(route('kasir.antrean'));

        $res->assertOk()
            ->assertSee('grid-cols-1 lg:grid-cols-2 gap-4 items-start', false)
            ->assertSee('<span>Gula: No Sugar</span>', false)
            ->assertSee('<span>Es: Less Ice</span>', false)
            ->assertSee('+ Oatmilk')
            ->assertSee('+1 menu lainnya · Lihat semua')
            ->assertSee('Ringkas daftar menu');

        $html = $res->getContent();
        $this->assertSame(1, substr_count($html, 'x-show="expanded"'));
        $this->assertSame(1, substr_count($html, 'Ringkas daftar menu'));
    }

    public function test_rekap_shift_places_print_button_near_table_and_renders_search_and_method_filter(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();

        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Bima',
            'payment_method' => 'cash',
            'cash_received' => 50000,
            'items' => [
                ['product_id' => $kopi->id, 'qty' => 1, 'variant' => 'ice'],
            ],
        ])->assertRedirect(route('kasir.pos'));

        $this->actingAs($kasir)->post(route('kasir.pos.checkout'), [
            'customer_name' => 'Citra',
            'payment_method' => 'qris',
            'items' => [
                ['product_id' => $kopi->id, 'qty' => 1, 'variant' => 'hot'],
            ],
        ])->assertRedirect(route('kasir.pos'));

        $res = $this->actingAs($kasir)->get(route('kasir.rekap'));
        $res->assertOk()
            ->assertSee('text-xl xl:text-2xl font-bold text-coffee-950 block whitespace-nowrap tabular-nums', false)
            ->assertSee('id="rekap-search"', false)
            ->assertSee('id="rekap-method"', false)
            ->assertSee('Semua Metode')
            ->assertSee('Cetak Laporan Rekap')
            ->assertSee('Bima')
            ->assertSee('Citra');

        $html = $res->getContent();
        $headingPos = strpos($html, 'Daftar Transaksi Lunas Shift Ini');
        $printPos = strpos($html, 'Cetak Laporan Rekap');
        $tablePos = strpos($html, '<table');
        $this->assertNotFalse($headingPos);
        $this->assertNotFalse($printPos);
        $this->assertNotFalse($tablePos);
        $this->assertGreaterThan($headingPos, $printPos);
        $this->assertLessThan($tablePos, $printPos);
    }
}
