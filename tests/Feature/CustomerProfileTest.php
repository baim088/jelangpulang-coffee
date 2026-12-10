<?php

namespace Tests\Feature;

use App\Mail\RegisterOtpMail;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_tamu_belum_login_diredirect_ke_login_saat_akses_profil(): void
    {
        $response = $this->get('/profil');
        $response->assertRedirect('/login');
    }

    public function test_pelanggan_dapat_melihat_beranda_akun_ringkas_tanpa_kartu_statistik(): void
    {
        $user = User::where('role', 'user')->first();

        // Buat pesanan dummy untuk user ini
        Order::create([
            'order_no' => 'JP-PROF-0001',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'channel' => 'self_order',
            'status' => 'selesai',
            'payment_method' => 'qris',
            'subtotal' => 25000,
            'total' => 25000,
        ]);

        $response = $this->actingAs($user)->get('/profil');
        $response->assertStatus(200)
            ->assertSee('Beranda Akun Saya')
            ->assertSee($user->name)
            ->assertSee('Pesan Menu Sekarang')
            ->assertSee('JP-PROF-0001')
            ->assertSee('25.000')
            ->assertDontSee('Total Belanja')
            ->assertDontSee('Aktif Terverifikasi')
            ->assertDontSee('Pelanggan JelangPulang')
            ->assertDontSee('Bergabung sejak')
            ->assertDontSee('Panel Admin (Segera Hadir)')
            ->assertDontSee('Tentang Kami')
            ->assertDontSee('Kontak')
            ->assertDontSee('@click="editProfileModal = true"', false)
            ->assertDontSee('@click="editPasswordModal = true"', false);
    }

    public function test_user_login_dan_akses_root_diarahkan_sesuai_alur_masing_masing(): void
    {
        $user = User::where('role', 'user')->first();

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('customer.profile'));

        auth()->logout();

        $loginRes = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $loginRes->assertRedirect(route('catalog.index'));

        auth()->logout();

        Mail::fake();

        $regRes = $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@jelangpulang.test',
            'phone' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $regRes->assertRedirect(route('register.verify'));

        $otpCode = null;
        Mail::assertSent(RegisterOtpMail::class, function (RegisterOtpMail $mail) use (&$otpCode) {
            $otpCode = $mail->otpCode;
            return $mail->hasTo('baru@jelangpulang.test');
        });

        $verifyRes = $this->post(route('register.verify.submit'), ['otp' => $otpCode]);
        $verifyRes->assertRedirect(route('catalog.index'));
    }

    public function test_guest_tetap_melihat_landing_page_dan_navigasi_publik(): void
    {
        $res = $this->get('/');
        $res->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Kontak')
            ->assertSee('images/hero-bg.webp')
            ->assertSee('opacity-100')
            ->assertDontSee('blur-[3px]')
            ->assertDontSee('border-coffee-950/15')
            ->assertSee('Satu gelas sebelum<br>arah pulang', false)
            ->assertDontSee('Kedai Sedang Buka')
            ->assertDontSee('Buka Hari Ini')
            ->assertSee('backdrop-blur-md')
            ->assertSee('featuredCarousel(')
            ->assertSee('Menu unggulan sebelumnya')
            ->assertSee('Menu unggulan berikutnya')
            ->assertSee('Bagaimana cara memesan mandiri dari meja tanpa antre?')
            ->assertSee('Kapan jam operasional kedai dan bisakah memesan untuk acara kantor?');

        $this->assertSame(6, substr_count($res->getContent(), '<details'));
        $this->assertSame(6, substr_count($res->getContent(), 'min-h-dvh'));
    }

    public function test_pelanggan_dapat_memperbarui_nama_dan_kontak(): void
    {
        $user = User::where('role', 'user')->first();

        $response = $this->actingAs($user)->put('/profil', [
            'name'  => 'Pelanggan Setia Baru',
            'email' => 'setia@jelangpulang.test',
            'phone' => '089988776655',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals('Pelanggan Setia Baru', $user->name);
        $this->assertEquals('setia@jelangpulang.test', $user->email);
        $this->assertEquals('089988776655', $user->phone);
    }

    public function test_pelanggan_gagal_ganti_password_jika_password_lama_salah(): void
    {
        $user = User::where('role', 'user')->first();

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password'      => 'passwordsalah',
            'password'              => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertSessionHasErrors(['current_password']);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_pelanggan_berhasil_ganti_password_baru(): void
    {
        $user = User::where('role', 'user')->first();

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password'      => 'password',
            'password'              => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_pantau_pesanan_belum_dibayar_mengarah_ke_pembayaran_dan_layout_payment_dua_kolom(): void
    {
        $user = User::where('role', 'user')->first();

        $unpaidOrder = Order::create([
            'order_no' => 'JP-UNPAID-01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'payment_proof' => null,
            'subtotal' => 18000,
            'total' => 18000,
        ]);

        $paidProofOrder = Order::create([
            'order_no' => 'JP-PAID-02',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'qris',
            'payment_proof' => 'proofs/dummy.jpg',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($user)
            ->get('/profil')
            ->assertOk()
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('href="' . route('order.payment', $unpaidOrder->order_no) . '"', false)
            ->assertSee('href="' . route('order.status', $paidProofOrder->order_no) . '"', false)
            ->assertDontSee('href="' . route('order.status', $unpaidOrder->order_no) . '"', false);

        $this->actingAs($user)
            ->get('/pesanan/riwayat')
            ->assertOk()
            ->assertSee('max-w-5xl', false)
            ->assertSee('grid grid-cols-1 md:grid-cols-2 gap-4', false)
            ->assertSee('href="' . route('order.payment', $unpaidOrder->order_no) . '"', false)
            ->assertSee('href="' . route('order.status', $paidProofOrder->order_no) . '"', false)
            ->assertDontSee('href="' . route('order.status', $unpaidOrder->order_no) . '"', false);

        $this->actingAs($user)
            ->get(route('order.payment', $unpaidOrder->order_no))
            ->assertOk()
            ->assertSee('max-w-5xl', false)
            ->assertSee('grid grid-cols-1 lg:grid-cols-12 gap-5 items-start', false)
            ->assertSee('QRIS JelangPulang')
            ->assertSee('18.000');

        $this->actingAs($user)
            ->get(route('order.status', $paidProofOrder->order_no))
            ->assertOk()
            ->assertSee('max-w-5xl', false)
            ->assertSee('grid grid-cols-1 lg:grid-cols-12 gap-6 items-start', false)
            ->assertSee('Progres Pesanan Anda')
            ->assertSee('Rincian Pesanan');
    }

    public function test_halaman_login_dan_register_memakai_layout_split_tanpa_navbar_atau_footer_publik(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('w-full max-w-5xl bg-surface rounded-modal', false)
            ->assertSee('images/auth-illustration.svg')
            ->assertSee('Selamat Datang Kembali')
            ->assertSee('Masuk untuk memesan menu favorit dan memantau pesananmu.')
            ->assertSee('font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight', false)
            ->assertDontSee('Akun Uji Coba (Seeder Lokal)')
            ->assertDontSee('Navigasi utama')
            ->assertDontSee('Kunjungi &amp; Hubungi', false)
            ->assertDontSee('Login with Google');

        $this->get('/register')
            ->assertOk()
            ->assertSee('w-full max-w-5xl bg-surface rounded-modal', false)
            ->assertSee('images/auth-illustration.svg')
            ->assertSee('Buat Akun JelangPulang')
            ->assertSee('Daftar agar riwayat pesanan dan profilmu tersimpan otomatis.')
            ->assertDontSee('Navigasi utama')
            ->assertDontSee('Kunjungi &amp; Hubungi', false);
    }

    public function test_riwayat_pesanan_memformat_bayar_di_kasir_dengan_benar(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        Order::create([
            'order_no' => 'JP-HIST-01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'table_no' => '05',
            'channel' => 'self_order',
            'status' => 'menunggu_verifikasi',
            'payment_method' => 'pay_at_counter',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($user)
            ->get(route('order.history'))
            ->assertOk()
            ->assertSee('Bayar di Kasir')
            ->assertDontSee('Pay_at_counter');
    }

    public function test_pelanggan_dapat_menghapus_akun_dan_riwayat_order_tetap_tersimpan(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        $completedOrder = Order::create([
            'order_no' => 'JP-DEL-DONE-01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'channel' => 'self_order',
            'status' => 'selesai',
            'payment_method' => 'cash',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($user)
            ->delete(route('customer.profile.destroy'), [
                'delete_password' => 'password',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseHas('orders', [
            'id' => $completedOrder->id,
            'order_no' => 'JP-DEL-DONE-01',
            'user_id' => null,
            'total' => 22000,
        ]);
    }

    public function test_hapus_akun_gagal_jika_password_salah_atau_ada_pesanan_aktif(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        $this->actingAs($user)
            ->delete(route('customer.profile.destroy'), [
                'delete_password' => 'salah-sandi',
            ])
            ->assertSessionHasErrors('delete_password');

        $this->assertDatabaseHas('users', ['id' => $user->id]);

        Order::create([
            'order_no' => 'JP-DEL-ACT-01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'cash',
            'subtotal' => 22000,
            'total' => 22000,
        ]);

        $this->actingAs($user)
            ->delete(route('customer.profile.destroy'), [
                'delete_password' => 'password',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_dan_kasir_tidak_bisa_hapus_akun_lewat_endpoint_pelanggan(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('customer.profile.destroy'), ['delete_password' => 'password'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($kasir)
            ->delete(route('customer.profile.destroy'), ['delete_password' => 'password'])
            ->assertRedirect(route('kasir.antrean'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $this->assertDatabaseHas('users', ['id' => $kasir->id]);
    }
}
