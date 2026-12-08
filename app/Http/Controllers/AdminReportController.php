<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Exports\StockReportExport;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class AdminReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * FR-D14, FR-D15, FR-D16, FR-D20: Laporan Penjualan Harian/Mingguan/Bulanan/Kustom.
     */
    public function sales(Request $request)
    {
        $periodInfo = $this->reportService->resolvePeriod(
            $request->query('period', 'daily'),
            $request->query('date_from'),
            $request->query('date_to')
        );
        $method = (string) $request->query('method', 'all');
        $channel = (string) $request->query('channel', 'all');

        $data = $this->reportService->salesData($periodInfo['from'], $periodInfo['to'], $method, $channel);

        $orders = $data['detail_query']->paginate(10)->withQueryString();
        $summary = $data['summary'];
        $topProducts = $data['top_products'];
        $refunds = $data['refunds'];

        return view('admin.reports.sales', compact(
            'periodInfo',
            'method',
            'channel',
            'summary',
            'topProducts',
            'refunds',
            'orders'
        ));
    }

    /**
     * FR-D19: Ekspor Laporan Penjualan ke PDF (teks murni font Poppins/Inter) atau Excel (.xlsx).
     */
    public function exportSales(Request $request, string $format)
    {
        if (!in_array($format, ['pdf', 'excel'], true)) {
            abort(404);
        }

        $periodInfo = $this->reportService->resolvePeriod(
            $request->query('period', 'daily'),
            $request->query('date_from'),
            $request->query('date_to')
        );
        $method = (string) $request->query('method', 'all');
        $channel = (string) $request->query('channel', 'all');

        $data = $this->reportService->salesData($periodInfo['from'], $periodInfo['to'], $method, $channel);
        $orders = $data['detail_query']->get();
        $store = $this->reportService->storeProfile();

        if ($format === 'excel') {
            $filename = "laporan-penjualan-{$periodInfo['filename_suffix']}.xlsx";

            return $this->downloadExcel(
                new SalesReportExport(
                    $store,
                    $periodInfo,
                    $method,
                    $channel,
                    $data['summary'],
                    $data['top_products'],
                    $orders,
                    $data['refunds']
                ),
                $filename
            );
        }

        $pdf = Pdf::loadView('admin.exports.sales-report-pdf', [
            'store' => $store,
            'periodInfo' => $periodInfo,
            'method' => $method,
            'channel' => $channel,
            'summary' => $data['summary'],
            'topProducts' => $data['top_products'],
            'orders' => $orders,
            'refunds' => $data['refunds'],
            'printedBy' => auth()->user()?->name ?? 'Admin',
            'printedAt' => now()->format('d M Y, H:i') . ' WIB',
        ])->setPaper('a4', 'portrait');

        return $pdf->download("laporan-penjualan-{$periodInfo['filename_suffix']}.pdf");
    }

    /**
     * FR-D18: Rekap Periodik Stok Harian/Mingguan/Bulanan/Kustom.
     */
    public function stock(Request $request)
    {
        $periodInfo = $this->reportService->resolvePeriod(
            $request->query('period', 'monthly'),
            $request->query('date_from'),
            $request->query('date_to')
        );
        $type = (string) $request->query('type', 'all');

        $allRows = $this->reportService->stockPeriodicData($periodInfo['from'], $periodInfo['to'], $type);
        $rows = $this->reportService->paginateCollection($allRows, 10);

        $totals = [
            'item_count' => $allRows->count(),
            'total_in' => $allRows->sum('total_in'),
            'total_out' => $allRows->sum('total_out'),
        ];

        return view('admin.reports.stock', compact('periodInfo', 'type', 'rows', 'totals'));
    }

    /**
     * FR-D19: Ekspor Rekap Periodik Stok ke PDF atau Excel (.xlsx).
     */
    public function exportStock(Request $request, string $format)
    {
        if (!in_array($format, ['pdf', 'excel'], true)) {
            abort(404);
        }

        $periodInfo = $this->reportService->resolvePeriod(
            $request->query('period', 'monthly'),
            $request->query('date_from'),
            $request->query('date_to')
        );
        $type = (string) $request->query('type', 'all');

        $rows = $this->reportService->stockPeriodicData($periodInfo['from'], $periodInfo['to'], $type);
        $store = $this->reportService->storeProfile();

        if ($format === 'excel') {
            $filename = "laporan-stok-{$periodInfo['filename_suffix']}.xlsx";

            return $this->downloadExcel(
                new StockReportExport($store, $periodInfo, $type, $rows),
                $filename
            );
        }

        $pdf = Pdf::loadView('admin.exports.stock-report-pdf', [
            'store' => $store,
            'periodInfo' => $periodInfo,
            'type' => $type,
            'rows' => $rows,
            'printedBy' => auth()->user()?->name ?? 'Admin',
            'printedAt' => now()->format('d M Y, H:i') . ' WIB',
        ])->setPaper('a4', 'portrait');

        return $pdf->download("laporan-stok-{$periodInfo['filename_suffix']}.pdf");
    }

    /**
     * Unduh .xlsx lewat memory buffer (Excel::raw) agar tidak terblokir cek is_readable BinaryFileResponse di Windows.
     */
    protected function downloadExcel(Export $export, string $filename): Response
    {
        return response(Excel::raw($export, ExcelFormat::XLSX), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
