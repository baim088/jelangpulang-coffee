<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPhaseTwoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_halaman_master_tahap_2_terbatas_untuk_admin_dan_pakai_pagination(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($kasir)->get(route('admin.categories'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.stock_items'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.products'))->assertStatus(403);

        $this->actingAs($admin)->get(route('admin.categories'))
            ->assertOk()
            ->assertSeeInOrder(['Utama', 'Dashboard', 'Katalog &amp; Inventaris', 'Kategori Menu', 'Produk &amp; Resep', 'Stok Bahan &amp; Cup', 'Sistem &amp; Akses', 'Akun Pengguna', 'Pengaturan Toko'], false)
            ->assertSee('Navigasi halaman tabel');
        $this->actingAs($admin)->get(route('admin.stock_items'))
            ->assertOk()
            ->assertSee('Navigasi halaman tabel');
        $this->actingAs($admin)->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Navigasi halaman tabel');
    }

    public function test_admin_dapat_kelola_kategori_dan_soft_delete_terlindungi(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Tambah kategori baru
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Musiman Senja',
            'sort_order' => 9,
            'is_active' => 1,
        ])->assertRedirect(route('admin.categories'));

        $cat = Category::where('name', 'Musiman Senja')->firstOrFail();
        $this->assertSame('musiman-senja', $cat->slug);

        // 2. Edit & toggle status
        $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Edisi Terbatas',
            'sort_order' => 10,
        ])->assertRedirect(route('admin.categories'));
        $this->assertSame('edisi-terbatas', $cat->fresh()->slug);

        $this->actingAs($admin)->patch(route('admin.categories.toggle_status', $cat))
            ->assertRedirect(route('admin.categories'));
        $this->assertFalse((bool) $cat->fresh()->is_active);

        // 3. Kategori yang punya produk tidak boleh dihapus
        $signature = Category::where('slug', 'signature')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $signature))
            ->assertSessionHas('error');
        $this->assertNull($signature->fresh()->deleted_at);

        // 4. Kategori kosong bisa soft delete
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat))
            ->assertRedirect(route('admin.categories'))
            ->assertSessionHas('success');
        $this->assertSoftDeleted('categories', ['id' => $cat->id]);
    }

    public function test_admin_kelola_stok_item_catat_stok_awal_dan_cegah_edit_langsung_current_stock(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Tambah bahan baru dengan stok awal 250 gram
        $this->actingAs($admin)->post(route('admin.stock_items.store'), [
            'name' => 'Biji Robusta Flores',
            'type' => 'bahan',
            'unit' => 'gram',
            'initial_stock' => 250,
            'min_stock' => 50,
            'last_purchase_cost' => 150,
        ])->assertRedirect(route('admin.stock_items'));

        $item = StockItem::where('name', 'Biji Robusta Flores')->firstOrFail();
        $this->assertEquals(250.0, $item->current_stock);
        $this->assertDatabaseHas('stock_movements', [
            'stock_item_id' => $item->id,
            'direction' => 'IN',
            'source_type' => 'restock',
            'qty' => 250,
        ]);

        // 2. Update master item tidak boleh mengubah current_stock secara langsung (BR-09)
        $this->actingAs($admin)->put(route('admin.stock_items.update', $item), [
            'name' => 'Biji Robusta Flores Honey',
            'type' => 'bahan',
            'unit' => 'gram',
            'min_stock' => 75,
            'last_purchase_cost' => 165,
            'current_stock' => 99999,
        ])->assertRedirect(route('admin.stock_items'));

        $item->refresh();
        $this->assertSame('Biji Robusta Flores Honey', $item->name);
        $this->assertEquals(250.0, $item->current_stock);

        // 3. Item yang dipakai di resep tidak boleh dihapus
        $usedItem = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.stock_items.destroy', $usedItem))
            ->assertSessionHas('error');
        $this->assertNull($usedItem->fresh()->deleted_at);

        // 4. Item bebas dapat di-soft delete
        $this->actingAs($admin)->delete(route('admin.stock_items.destroy', $item))
            ->assertSessionHas('success');
        $this->assertSoftDeleted('stock_items', ['id' => $item->id]);
    }

    public function test_produk_racikan_wajib_resep_sebelum_aktif_dan_hitung_margin_bom(): void
    {
        Storage::fake('public');
        $admin = User::where('role', 'admin')->firstOrFail();
        $cat = Category::where('slug', 'signature')->firstOrFail();
        $kopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();
        $susu = StockItem::where('name', 'Susu UHT Full Cream')->firstOrFail();

        // 1. Produk racikan baru tidak boleh langsung aktif saat dibuat tanpa resep
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Kopi Sore Spesial',
            'category_id' => $cat->id,
            'type' => 'racikan',
            'price' => 25000,
            'has_hot' => 1,
            'has_ice' => 1,
            'ice_price_delta' => 2000,
            'is_active' => 1,
        ])->assertSessionHasErrors('is_active');

        // 2. Simpan racikan sebagai nonaktif dengan foto -> redirect ke halaman resep (BoM)
        $resCreate = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Kopi Sore Spesial',
            'category_id' => $cat->id,
            'type' => 'racikan',
            'price' => 25000,
            'has_hot' => 1,
            'has_ice' => 1,
            'ice_price_delta' => 2000,
            'photo' => UploadedFile::fake()->image('kopi-sore.png', 300, 300),
        ]);

        $product = Product::where('slug', 'kopi-sore-spesial')->firstOrFail();
        $resCreate->assertRedirect(route('admin.products.recipes', $product));
        $this->assertFalse((bool) $product->is_active);
        $this->assertStringStartsWith('storage/products/', $product->photo);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $product->photo));

        // 3. Toggle aktif tetap ditolak selagi resep masih 0
        $this->actingAs($admin)->patch(route('admin.products.toggle_status', $product))
            ->assertSessionHas('error');
        $this->assertFalse((bool) $product->fresh()->is_active);

        // 4. Tambah resep BoM (18g kopi + 140ml susu ice / 160ml susu hot)
        $this->actingAs($admin)->post(route('admin.products.recipes.store', $product), [
            'stock_item_id' => $kopi->id,
            'variant' => 'all',
            'qty_per_portion' => 18,
        ])->assertRedirect(route('admin.products.recipes', $product));

        $this->actingAs($admin)->post(route('admin.products.recipes.store', $product), [
            'stock_item_id' => $susu->id,
            'variant' => 'ice',
            'qty_per_portion' => 140,
        ])->assertRedirect(route('admin.products.recipes', $product));

        // HPP varian Ice = 18*180 + 140*20 = 3240 + 2800 = 6040 -> tampil di halaman resep
        $this->actingAs($admin)->get(route('admin.products.recipes', $product))
            ->assertOk()
            ->assertSee('6.040')
            ->assertSee('Varian Ice');

        // 5. Setelah resep ada, produk dapat diaktifkan
        $this->actingAs($admin)->patch(route('admin.products.toggle_status', $product))
            ->assertSessionHas('success');
        $this->assertTrue((bool) $product->fresh()->is_active);

        // 6. Hapus seluruh resep -> produk otomatis dinonaktifkan agar tidak lolos tanpa potongan stok
        foreach ($product->recipes()->get() as $recipe) {
            $this->actingAs($admin)->delete(route('admin.products.recipes.destroy', [$product, $recipe]))
                ->assertRedirect(route('admin.products.recipes', $product));
        }
        $this->assertFalse((bool) $product->fresh()->is_active);

        // 7. Soft delete produk (FR-D08) & log aktivitas tercatat
        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertGreaterThan(0, ActivityLog::where('user_id', $admin->id)->count());
    }

    public function test_seeder_sesuai_dokumen_bom_jelang_pulang(): void
    {
        $lampuKuning = Product::where('slug', 'lampu-kuning')->firstOrFail();
        $recipeStockNames = $lampuKuning->recipes()->with('stockItem')->get()->pluck('stockItem.name')->all();

        $this->assertContains('Cold Brew Concentrate', $recipeStockNames);
        $this->assertContains('Perasan Jeruk Sunkist', $recipeStockNames);
        $this->assertContains('Air Soda', $recipeStockNames);
        $this->assertContains('Cup Dingin 12oz (Ice)', $recipeStockNames);

        $v60 = Product::where('slug', 'v60-japanese-iced-coffee')->firstOrFail();
        $v60Names = $v60->recipes()->with('stockItem')->get()->pluck('stockItem.name')->all();
        $this->assertContains('Biji Kopi Single Origin', $v60Names);
        $this->assertContains('Kertas Filter V60', $v60Names);

        $this->assertNotNull(StockItem::where('name', 'Susu UHT Full Cream')->first());
        $this->assertNotNull(StockItem::where('name', 'Butter Croissant')->where('type', 'jadi')->first());
    }
}
