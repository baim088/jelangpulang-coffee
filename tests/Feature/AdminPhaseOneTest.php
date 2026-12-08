<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\StoreSetting;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPhaseOneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_halaman_admin_hanya_dapat_diakses_role_admin(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($kasir)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($kasir)->get('/admin/pengaturan')->assertStatus(403);
        $this->actingAs($kasir)->get('/admin/pengguna')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertDontSee('Buka Antrean Kasir')
            ->assertDontSee('Operasional Kasir')
            ->assertDontSee(route('kasir.antrean'), false);
        $this->actingAs($admin)->get('/admin/pengaturan')->assertOk();
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk();

        // Admin tidak memiliki akses ke panel operasional kasir
        $this->actingAs($admin)->get(route('kasir.antrean'))->assertStatus(403);
        $this->actingAs($admin)->get(route('kasir.pos'))->assertStatus(403);
        $this->actingAs($admin)->get(route('kasir.rekap'))->assertStatus(403);
    }

    public function test_dashboard_admin_menampilkan_metrik_harian_dan_low_stock_alert(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();

        $cashOrder = Order::create([
            'order_no' => 'JP-ADM-01',
            'customer_name' => 'Walk-in A',
            'channel' => 'walk_in',
            'status' => 'selesai',
            'payment_method' => 'cash',
            'subtotal' => 44000,
            'total' => 44000,
        ]);

        OrderItem::create([
            'order_id' => $cashOrder->id,
            'product_id' => $kopi->id,
            'product_name' => $kopi->name,
            'variant' => 'ice',
            'qty' => 2,
            'unit_price' => 22000,
            'subtotal' => 44000,
        ]);

        Order::create([
            'order_no' => 'JP-ADM-02',
            'customer_name' => 'Self-Order B',
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 25000,
            'total' => 25000,
        ]);

        $lowItem = StockItem::firstOrFail();
        $lowItem->update(['current_stock' => 2, 'min_stock' => 100]);

        $res = $this->actingAs($admin)->get(route('admin.dashboard'));
        $res->assertOk()
            ->assertSee('69.000')
            ->assertSee('44.000')
            ->assertSee('25.000')
            ->assertSee('2 transaksi terbayar')
            ->assertSee('Grafik Omzet 7 Hari Terakhir')
            ->assertSee($kopi->name)
            ->assertSee($lowItem->name)
            ->assertSee('Menipis')
            ->assertSee('Navigasi halaman tabel');
    }

    public function test_admin_dapat_memperbarui_pengaturan_toko_dan_qris(): void
    {
        Storage::fake('public');
        $admin = User::where('role', 'admin')->firstOrFail();

        $res = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'store_name' => 'JelangPulang Senja',
            'store_tagline' => 'Hangat sebelum pulang',
            'store_description' => 'Kedai kopi sore terbaik.',
            'store_address' => 'Jl. Melawai No. 10',
            'store_phone' => '081299998888',
            'store_email' => 'senja@jelangpulang.test',
            'store_hours' => '14:00 - 23:00 WIB',
            'payment_timeout_minutes' => 45,
            'qris_image' => UploadedFile::fake()->image('qris_baru.png', 400, 400),
        ]);

        $res->assertRedirect(route('admin.settings'));
        $res->assertSessionHas('success');

        $this->assertSame('JelangPulang Senja', StoreSetting::get('store_name'));
        $this->assertSame('14:00 - 23:00 WIB', StoreSetting::get('store_hours'));
        $this->assertSame('45', StoreSetting::get('payment_timeout_minutes'));

        $qrisValue = StoreSetting::get('qris_image');
        $this->assertStringStartsWith('/storage/qris/', $qrisValue);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $qrisValue));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'update_store_settings',
        ]);
    }

    public function test_admin_dapat_mengelola_akun_dan_terlindungi_dari_self_lockout(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Tambah akun kasir baru
        $createRes = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@jelangpulang.test',
            'phone' => '081211112222',
            'role' => 'kasir',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);
        $createRes->assertRedirect(route('admin.users'));
        $created = User::where('email', 'kasir.baru@jelangpulang.test')->firstOrFail();
        $this->assertTrue((bool) $created->is_active);

        // 2. Edit role dan nama
        $this->actingAs($admin)->put(route('admin.users.update', $created), [
            'name' => 'Kasir Senior',
            'email' => 'kasir.baru@jelangpulang.test',
            'phone' => '081211112222',
            'role' => 'user',
        ])->assertRedirect(route('admin.users'));
        $this->assertSame('user', $created->fresh()->role);

        // 3. Nonaktifkan & aktifkan kembali
        $this->actingAs($admin)->patch(route('admin.users.toggle_status', $created))
            ->assertRedirect(route('admin.users'));
        $this->assertFalse((bool) $created->fresh()->is_active);

        // 4. Reset kata sandi
        $this->actingAs($admin)->patch(route('admin.users.reset_password', $created), [
            'password' => 'sandibaru99',
            'password_confirmation' => 'sandibaru99',
        ])->assertRedirect(route('admin.users'));
        $this->assertTrue(Hash::check('sandibaru99', $created->fresh()->password));

        // 5. Proteksi diri sendiri: Admin tidak bisa menonaktifkan atau menurunkan peran diri sendiri
        $this->actingAs($admin)->patch(route('admin.users.toggle_status', $admin))
            ->assertSessionHas('error');
        $this->assertTrue((bool) $admin->fresh()->is_active);

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'kasir',
        ])->assertSessionHas('error');
        $this->assertSame('admin', $admin->fresh()->role);

        $this->assertGreaterThanOrEqual(4, ActivityLog::where('user_id', $admin->id)->count());
    }

    public function test_halaman_pengguna_menempatkan_tambah_akun_di_header_tabel_dan_menu_dropdown_aksi(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $res = $this->actingAs($admin)->get(route('admin.users'));
        $res->assertOk();

        $res->assertSeeInOrder(['Cari nama, email, atau nomor HP', 'Daftar Akun', 'Tambah Akun', 'Nama', 'Email', 'WhatsApp', 'Peran', 'Status', 'Aksi']);
        $res->assertDontSee('Email / WhatsApp');
        $res->assertSee('Aksi untuk '.$admin->name);
        $res->assertSee('role="menu"', false);
        $res->assertSee('Edit Data');
        $res->assertSee('Reset Sandi');
        $res->assertSee('Navigasi halaman tabel');

        // Verifikasi pagination multipage di tabel pengguna
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'Pelanggan Uji '.$i,
                'email' => "uji{$i}@jelangpulang.test",
                'role' => 'user',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]);
        }

        $page2 = $this->actingAs($admin)->get(route('admin.users', ['page' => 2]));
        $page2->assertOk()
            ->assertSee('Sebelumnya')
            ->assertSee('Berikutnya')
            ->assertSee('page=1', false);
    }
}
