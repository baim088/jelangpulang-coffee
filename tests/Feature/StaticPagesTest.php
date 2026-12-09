<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JelangPulangSeeder::class);
    }

    public function test_halaman_tentang_kami_dapat_diakses()
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('Ruang transisi dari hiruk-pikuk menuju rumah.');
        $response->assertSee('Perjalanan JelangPulang');
        $response->assertSee('Sangrai Bersahabat');
        $response->assertSee('Tim Barista JelangPulang');
    }

    public function test_halaman_kontak_dapat_diakses()
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Hubungi Kami');
        $response->assertSee('Susun Pesan untuk Kedai');
        $response->assertSee('halo@jelangpulang.id');
        $response->assertSee('Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160');
        $response->assertSee('https://maps.app.goo.gl/REFfc84S4qQgip799', false);
        $response->assertDontSee('mailto:');
        $response->assertDontSee('bbaim898@gmail.com');
        $response->assertDontSee('Titik Temu Kedai');
        $response->assertDontSee('Kenyamanan yang Tersedia');
        $response->assertDontSee('Rute &amp; Aksesibilitas', false);
        $response->assertDontSee('Kanal Percakapan Cepat');
        $response->assertDontSee('Waze');
    }

    public function test_kirim_pesan_kontak_terkirim_ke_mailtrap_via_mail_facade(): void
    {
        Mail::fake();

        $res = $this->post(route('contact.send'), [
            'name' => 'Rafi Pengunjung',
            'channel' => '081234567890',
            'subject' => 'Reservasi meja sore',
            'message' => 'Apakah ada meja untuk 5 orang jam 17:00 WIB?',
        ]);

        $res->assertRedirect(route('contact'));
        $res->assertSessionHas('success');

        $expectedRecipient = config('mail.from.address', 'halo@jelangpulang.id') ?: 'halo@jelangpulang.id';
        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) use ($expectedRecipient) {
            return $mail->hasTo($expectedRecipient)
                && $mail->payload['name'] === 'Rafi Pengunjung'
                && $mail->payload['subject'] === 'Reservasi meja sore';
        });
    }

    public function test_navigasi_desktop_dan_mobile_memuat_tautan_tentang_dan_kontak()
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('about'));
        $response->assertSee(route('contact'));
        $response->assertSee('Tentang Kami');
        $response->assertSee('Kontak');
        $response->assertSee('Ruang &amp; Fasilitas Kedai', false);
        $response->assertSee('Pertanyaan Umum');
        $response->assertSee('https://maps.app.goo.gl/REFfc84S4qQgip799', false);
        $response->assertSee('id="customer-mobile-drawer"', false);
        $response->assertDontSee('mailto:');
        $response->assertDontSee('waze.com');
    }

    public function test_halaman_auth_menyembunyikan_ilustrasi_di_mobile_dan_memusatkan_form()
    {
        foreach (['/login', '/register'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('hidden lg:flex', false)
                ->assertSee('w-full max-w-md mx-auto', false);
        }
    }
}
