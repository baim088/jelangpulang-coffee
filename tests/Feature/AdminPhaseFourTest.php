<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\JelangPulangSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class AdminPhaseFourTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JelangPulangSeeder::class);
    }

    public function test_halaman_dan_ekspor_laporan_hanya_untuk_admin(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $this->actingAs($kasir)->get(route('admin.reports.sales'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.reports.sales.export', ['format' => 'pdf']))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.reports.stock'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.reports.stock.export', ['format' => 'excel']))->assertStatus(403);
    }

    public function test_laporan_penjualan_filter_harian_mingguan_bulanan_sesuai_br14_dan_ekspor_pdf_excel(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kopi = Product::where('slug', 'kopi-jelang-pulang')->firstOrFail();

        // Order hari ini (selesai, cash, walk_in) = Rp 44.000
        $todayOrder = Order::create([
            'order_no' => 'JP-REP-01',
            'customer_name' => 'Pelanggan Hari Ini',
            'channel' => 'walk_in',
            'status' => 'selesai',
            'payment_method' => 'cash',
            'subtotal' => 44000,
            'total' => 44000,
        ]);
        OrderItem::create([
            'order_id' => $todayOrder->id,
            'product_id' => $kopi->id,
            'product_name' => $kopi->name,
            'variant' => 'ice',
            'qty' => 2,
            'unit_price' => 22000,
            'subtotal' => 44000,
        ]);

        // Order 4 hari lalu (diproses, qris, self_order) = Rp 22.000
        $weekTime = now()->subDays(4);
        $weekOrder = Order::create([
            'order_no' => 'JP-REP-02',
            'customer_name' => 'Pelanggan Mingguan',
            'channel' => 'self_order',
            'status' => 'diproses',
            'payment_method' => 'qris',
            'subtotal' => 22000,
            'total' => 22000,
        ]);
        Order::where('id', $weekOrder->id)->update([
            'created_at' => $weekTime,
            'updated_at' => $weekTime,
        ]);
        OrderItem::create([
            'order_id' => $weekOrder->id,
            'product_id' => $kopi->id,
            'product_name' => $kopi->name,
            'variant' => 'hot',
            'qty' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
        ]);

        // Order dibatalkan & menunggu_verifikasi TIDAK boleh masuk omzet (BR-14)
        Order::create([
            'order_no' => 'JP-REP-SKIP',
            'customer_name' => 'Batal',
            'channel' => 'self_order',
            'status' => 'dibatalkan',
            'payment_method' => 'qris',
            'subtotal' => 99000,
            'total' => 99000,
        ]);

        // Refund selesai hari ini Rp 10.000
        Refund::create([
            'order_id' => $todayOrder->id,
            'amount' => 10000,
            'reason' => 'Diskon kompensasi keterlambatan',
            'method' => 'tunai',
            'status' => 'selesai',
            'stok_action' => 'none',
            'requested_by' => $admin->id,
            'processed_by' => $admin->id,
        ]);

        // 1. Filter Harian -> hanya Rp 44.000 (JP-REP-01), net Rp 34.000
        $this->actingAs($admin)->get(route('admin.reports.sales', ['period' => 'daily']))
            ->assertOk()
            ->assertSee('JP-REP-01')
            ->assertDontSee('JP-REP-02')
            ->assertDontSee('JP-REP-SKIP')
            ->assertSee('44.000')
            ->assertSee('34.000')
            ->assertSee('Navigasi halaman tabel');

        // 2. Filter Mingguan -> gabungan Rp 44.000 + Rp 22.000 = Rp 66.000
        $this->actingAs($admin)->get(route('admin.reports.sales', ['period' => 'weekly']))
            ->assertOk()
            ->assertSee('JP-REP-01')
            ->assertSee('JP-REP-02')
            ->assertSee('66.000');

        // 3. Filter Bulanan
        $this->actingAs($admin)->get(route('admin.reports.sales', ['period' => 'monthly']))
            ->assertOk()
            ->assertSee('JP-REP-01');

        // 4. Ekspor PDF berbasis teks dengan font Poppins & Inter
        $pdfRes = $this->actingAs($admin)->get(route('admin.reports.sales.export', ['format' => 'pdf', 'period' => 'weekly']));
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
        $pdfBinary = $pdfRes->getContent();
        $this->assertStringStartsWith('%PDF-', $pdfBinary);
        $this->assertStringContainsString('Poppins', $pdfBinary);
        $this->assertStringContainsString('Inter', $pdfBinary);

        // 5. Ekspor Excel (.xlsx) dengan font Inter/Poppins & multi-sheet data
        $xlsxRes = $this->actingAs($admin)->get(route('admin.reports.sales.export', ['format' => 'excel', 'period' => 'weekly']));
        $xlsxRes->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxRes->headers->get('content-type'));
        $xlsxEntries = $this->readXlsxZipEntries($xlsxRes->getContent());
        $this->assertStringContainsString('name="Ringkasan Penjualan"', $xlsxEntries['xl/workbook.xml'] ?? '');
        $this->assertStringContainsString('name="Detail Transaksi"', $xlsxEntries['xl/workbook.xml'] ?? '');
        $this->assertStringContainsString('val="Inter"', $xlsxEntries['xl/styles.xml'] ?? '');
        $this->assertStringContainsString('val="Poppins"', $xlsxEntries['xl/styles.xml'] ?? '');
        $this->assertStringContainsString('<v>66000</v>', $xlsxEntries['xl/worksheets/sheet1.xml'] ?? '');
        $this->assertStringContainsString('<v>44000</v>', $xlsxEntries['xl/worksheets/sheet1.xml'] ?? '');
        $this->assertStringContainsString('<v>22000</v>', $xlsxEntries['xl/worksheets/sheet1.xml'] ?? '');
        $this->assertStringContainsString('JP-REP-01', ($xlsxEntries['xl/sharedStrings.xml'] ?? '') . ($xlsxEntries['xl/worksheets/sheet2.xml'] ?? ''));
    }

    public function test_laporan_stok_periodik_sesuai_rumus_dan_ekspor_pdf_excel(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kopi = StockItem::where('name', 'Biji Kopi House Blend')->firstOrFail();

        // Bersihkan mutasi seeder untuk item ini agar skenario rumus eksplisit terukur tepat
        StockMovement::where('stock_item_id', $kopi->id)->delete();

        // Mutasi sebelum periode (10 hari lalu -> saldo awal = 1000)
        StockMovement::create([
            'stock_item_id' => $kopi->id,
            'direction' => 'IN',
            'source_type' => 'restock',
            'qty' => 1000,
            'balance_after' => 1000,
            'occurred_at' => now()->subDays(10),
            'created_by' => $admin->id,
        ]);

        // Mutasi dalam periode mingguan: +500 IN, -200 OUT -> stok akhir harus 1300
        StockMovement::create([
            'stock_item_id' => $kopi->id,
            'direction' => 'IN',
            'source_type' => 'restock',
            'qty' => 500,
            'balance_after' => 1500,
            'occurred_at' => now()->subDays(2),
            'created_by' => $admin->id,
        ]);
        StockMovement::create([
            'stock_item_id' => $kopi->id,
            'direction' => 'OUT',
            'source_type' => 'order',
            'qty' => 200,
            'balance_after' => 1300,
            'occurred_at' => now()->subDay(),
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->get(route('admin.reports.stock', ['period' => 'weekly', 'type' => 'bahan']))
            ->assertOk()
            ->assertSee($kopi->name)
            ->assertSee('1.000,0')
            ->assertSee('+500,0')
            ->assertSee('-200,0')
            ->assertSee('1.300,0')
            ->assertSee('Navigasi halaman tabel');

        $pdfRes = $this->actingAs($admin)->get(route('admin.reports.stock.export', ['format' => 'pdf', 'period' => 'weekly', 'type' => 'bahan']));
        $pdfRes->assertOk();
        $pdfBinary = $pdfRes->getContent();
        $this->assertStringStartsWith('%PDF-', $pdfBinary);
        $this->assertStringContainsString('Poppins', $pdfBinary);
        $this->assertStringContainsString('Inter', $pdfBinary);

        $xlsxRes = $this->actingAs($admin)->get(route('admin.reports.stock.export', ['format' => 'excel', 'period' => 'weekly', 'type' => 'bahan']));
        $xlsxRes->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxRes->headers->get('content-type'));
        $xlsxEntries = $this->readXlsxZipEntries($xlsxRes->getContent());
        $this->assertStringContainsString('name="Rekap Stok Periodik"', $xlsxEntries['xl/workbook.xml'] ?? '');
        $this->assertStringContainsString('val="Inter"', $xlsxEntries['xl/styles.xml'] ?? '');
        $this->assertStringContainsString('val="Poppins"', $xlsxEntries['xl/styles.xml'] ?? '');
        $sheet1Xml = $xlsxEntries['xl/worksheets/sheet1.xml'] ?? '';
        $this->assertMatchesRegularExpression('/<v>1000(\.0+)?<\/v>/', $sheet1Xml);
        $this->assertMatchesRegularExpression('/<v>500(\.0+)?<\/v>/', $sheet1Xml);
        $this->assertMatchesRegularExpression('/<v>200(\.0+)?<\/v>/', $sheet1Xml);
        $this->assertMatchesRegularExpression('/<v>1300(\.0+)?<\/v>/', $sheet1Xml);
    }

    /**
     * Ekstrak entry XML dari arsip .xlsx memakai ZipArchive karena is_readable() PhpSpreadsheet false di Windows sandbox.
     *
     * @return array<string, string>
     */
    protected function readXlsxZipEntries(string $binary): array
    {
        $this->assertStringStartsWith('PK', $binary);
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'jp_xlsx_' . uniqid('', true) . '.xlsx';
        file_put_contents($tmpPath, $binary);

        $entries = [];
        $zip = new ZipArchive();
        try {
            $opened = $zip->open($tmpPath);
            $this->assertTrue($opened === true, 'Arsip .xlsx harus valid ZIP');
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                $entries[$name] = (string) $zip->getFromIndex($i);
            }
            $zip->close();
        } finally {
            @unlink($tmpPath);
        }

        return $entries;
    }
}
