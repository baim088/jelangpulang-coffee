<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveSearchAndFilterButtonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_semua_halaman_filter_dan_pencarian_menggunakan_tombol_terapkan_serta_atribut_live_search(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $adminSearchRoutes = [
            route('admin.categories'),
            route('admin.stock_items'),
            route('admin.products'),
            route('admin.users'),
            route('admin.orders'),
            route('admin.restocks'),
            route('admin.opname'),
        ];

        foreach ($adminSearchRoutes as $url) {
            $res = $this->actingAs($admin)->get($url);
            $res->assertOk();
            $html = $res->getContent();
            $this->assertStringContainsString('data-live-search', $html, "Missing data-live-search at {$url}");
            $this->assertStringContainsString('data-live-results="results"', $html, "Missing data-live-results=\"results\" at {$url}");
            $this->assertMatchesRegularExpression('/>(\s*)Terapkan(\s*)<\/button>/', $html, "Button must be Terapkan at {$url}");
            $this->assertDoesNotMatchRegularExpression('/>(\s*)(Cari|Filter)(\s*)<\/button>/', $html, "Legacy button Cari/Filter found at {$url}");
        }

        foreach ([route('admin.stock_movements'), route('admin.reports.sales'), route('admin.reports.stock')] as $url) {
            $res = $this->actingAs($admin)->get($url);
            $res->assertOk();
            $html = $res->getContent();
            $this->assertMatchesRegularExpression('/>(\s*)Terapkan(\s*)<\/button>/', $html, "Button must be Terapkan at {$url}");
            $this->assertDoesNotMatchRegularExpression('/>(\s*)(Cari|Filter)(\s*)<\/button>/', $html, "Legacy button Cari/Filter found at {$url}");
        }

        $antreanRes = $this->actingAs($kasir)->get(route('kasir.antrean'));
        $antreanRes->assertOk();
        $antreanHtml = $antreanRes->getContent();
        $this->assertStringContainsString('data-live-search', $antreanHtml);
        $this->assertStringContainsString('data-live-results="results"', $antreanHtml);
        $this->assertMatchesRegularExpression('/>(\s*)Terapkan(\s*)<\/button>/', $antreanHtml);
        $this->assertDoesNotMatchRegularExpression('/>(\s*)(Cari|Filter)(\s*)<\/button>/', $antreanHtml);

        $catalogRes = $this->get(route('catalog.index', ['q' => 'Kopi']));
        $catalogRes->assertOk();
        $catalogHtml = $catalogRes->getContent();
        $this->assertStringContainsString('data-live-search', $catalogHtml);
        $this->assertStringContainsString('data-live-results="catalog-grid"', $catalogHtml);
    }
}
