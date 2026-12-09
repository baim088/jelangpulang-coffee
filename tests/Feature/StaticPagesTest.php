<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $response->assertDontSee('Titik Temu Kedai');
        $response->assertDontSee('Kenyamanan yang Tersedia');
        $response->assertDontSee('Rute &amp; Aksesibilitas', false);
        $response->assertDontSee('Kanal Percakapan Cepat');
        $response->assertDontSee('Waze');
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
        $response->assertSee('maps.google.com');
        $response->assertDontSee('waze.com');
    }
}
