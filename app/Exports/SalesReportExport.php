<?php

declare(strict_types=1);

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SalesReportExport implements Export, WithMultipleSheets
{
    public function __construct(
        protected array $store,
        protected array $periodInfo,
        protected string $method,
        protected string $channel,
        protected array $summary,
        protected Collection $topProducts,
        protected Collection $orders,
        protected Collection $refunds
    ) {}

    public function sheets(): array
    {
        return [
            new class($this->store, $this->periodInfo, $this->method, $this->channel, $this->summary, $this->topProducts, $this->refunds) extends BaseReportSheet {
                /** @var array<int, string> */
                protected array $headers = [];

                /** @var array<int, string> */
                protected array $borders = [];

                public function __construct(
                    protected array $store,
                    protected array $periodInfo,
                    protected string $method,
                    protected string $channel,
                    protected array $summary,
                    protected Collection $topProducts,
                    protected Collection $refunds
                ) {}

                public function title(): string
                {
                    return 'Ringkasan Penjualan';
                }

                public function array(): array
                {
                    $rows = [
                        [$this->store['name'] . ' — Laporan Penjualan'],
                        ['Periode: ' . $this->periodInfo['label']],
                        ['Filter Metode: ' . strtoupper($this->method) . ' | Kanal: ' . strtoupper($this->channel) . ' | Dicetak: ' . now()->format('d/m/Y H:i') . ' WIB'],
                        [''],
                        ['Metrik Ringkasan', 'Jumlah / Keterangan', 'Nominal (Rp)'],
                    ];
                    $this->headers[] = 'A5:C5';

                    $summaryRows = [
                        ['Total Omzet Penjualan Kotor (Diproses & Selesai)', $this->summary['total_orders'] . ' transaksi', $this->summary['total_revenue']],
                        ['Rata-Rata Nilai Transaksi', '-', $this->summary['avg_order']],
                        ['Pemasukan Tunai (POS & Bayar di Kasir)', '-', $this->summary['cash_total']],
                        ['Pemasukan QRIS', '-', $this->summary['qris_total']],
                        ['Kanal Self-Order Pelanggan', $this->summary['self_order_count'] . ' transaksi', $this->summary['self_order_revenue']],
                        ['Kanal POS Walk-in Kasir', $this->summary['walk_in_count'] . ' transaksi', $this->summary['walk_in_revenue']],
                        ['Total Refund Disetujui / Selesai', $this->summary['refund_count'] . ' refund', $this->summary['refund_total']],
                        ['Estimasi Omzet Bersih Setelah Refund', '-', $this->summary['net_revenue']],
                    ];
                    foreach ($summaryRows as $sr) {
                        $rows[] = $sr;
                    }
                    $summaryEnd = 5 + count($summaryRows);
                    $this->borders[] = "A5:C{$summaryEnd}";

                    $rows[] = [''];
                    $topHeaderRow = count($rows) + 1;
                    $rows[] = ['Produk Terlaris', 'Qty Terjual', 'Omzet Produk (Rp)'];
                    $this->headers[] = "A{$topHeaderRow}:C{$topHeaderRow}";

                    if ($this->topProducts->isEmpty()) {
                        $rows[] = ['Belum ada produk terjual pada periode ini', 0, 0];
                    } else {
                        foreach ($this->topProducts as $item) {
                            $rows[] = [$item->product_name, (int) $item->total_qty, (int) $item->total_revenue];
                        }
                    }
                    $topEnd = count($rows);
                    $this->borders[] = "A{$topHeaderRow}:C{$topEnd}";

                    if ($this->refunds->isNotEmpty()) {
                        $rows[] = [''];
                        $refHeaderRow = count($rows) + 1;
                        $rows[] = ['No. Pesanan (Refund)', 'Metode & Status', 'Nominal Refund (Rp)'];
                        $this->headers[] = "A{$refHeaderRow}:C{$refHeaderRow}";

                        foreach ($this->refunds as $ref) {
                            $rows[] = [
                                $ref->order?->order_no ?? ('#' . $ref->order_id),
                                strtoupper($ref->method) . ' · ' . ucfirst($ref->status) . ' — ' . $ref->reason,
                                (int) $ref->amount,
                            ];
                        }
                        $refEnd = count($rows);
                        $this->borders[] = "A{$refHeaderRow}:C{$refEnd}";
                    }

                    return $rows;
                }

                protected function headerRanges(): array
                {
                    return $this->headers;
                }

                protected function tableBorderRanges(): array
                {
                    return $this->borders;
                }

                public function columnFormats(): array
                {
                    return [
                        'C' => '#,##0',
                    ];
                }
            },

            new class($this->store, $this->periodInfo, $this->orders) extends BaseReportSheet {
                protected int $tableEndRow = 5;

                public function __construct(
                    protected array $store,
                    protected array $periodInfo,
                    protected Collection $orders
                ) {}

                public function title(): string
                {
                    return 'Detail Transaksi';
                }

                public function array(): array
                {
                    $rows = [
                        [$this->store['name'] . ' — Detail Transaksi Penjualan'],
                        ['Periode: ' . $this->periodInfo['label']],
                        ['Hanya transaksi berstatus Diproses dan Selesai'],
                        [''],
                        ['No. Pesanan', 'Waktu Transaksi', 'Pelanggan', 'Kanal', 'Metode Bayar', 'Status', 'Daftar Item', 'Total (Rp)'],
                    ];

                    foreach ($this->orders as $order) {
                        $itemText = $order->items->map(function ($it) {
                            $addons = $it->addOns->pluck('product_name')->implode(', ');
                            $var = $it->variant && $it->variant !== 'all' ? " ({$it->variant})" : '';

                            return "{$it->qty}x {$it->product_name}{$var}" . ($addons !== '' ? " [+ {$addons}]" : '');
                        })->implode('; ');

                        $rows[] = [
                            $order->order_no,
                            $order->created_at?->format('d/m/Y H:i') ?? '-',
                            $order->customer_name,
                            $order->channel === 'walk_in' ? 'POS Walk-in' : 'Self-Order',
                            match ($order->payment_method) {
                                'qris' => 'QRIS',
                                'cash' => 'Tunai POS',
                                'pay_at_counter' => 'Bayar di Kasir',
                                default => $order->payment_method,
                            },
                            ucfirst($order->status),
                            $itemText ?: '-',
                            (int) $order->total,
                        ];
                    }

                    $this->tableEndRow = max(5, count($rows));

                    return $rows;
                }

                protected function headerRanges(): array
                {
                    return ['A5:H5'];
                }

                protected function tableBorderRanges(): array
                {
                    return ["A5:H{$this->tableEndRow}"];
                }

                public function columnFormats(): array
                {
                    return [
                        'H' => '#,##0',
                    ];
                }
            },
        ];
    }
}
