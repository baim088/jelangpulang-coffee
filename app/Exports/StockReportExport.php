<?php

declare(strict_types=1);

namespace App\Exports;

use Illuminate\Support\Collection;

class StockReportExport extends BaseReportSheet
{
    protected int $tableEndRow = 5;

    public function __construct(
        protected array $store,
        protected array $periodInfo,
        protected string $type,
        protected Collection $rows
    ) {}

    public function title(): string
    {
        return 'Rekap Stok Periodik';
    }

    public function array(): array
    {
        $table = [
            [$this->store['name'] . ' — Rekap Periodik Stok Bahan & Kemasan'],
            ['Periode: ' . $this->periodInfo['label']],
            ['Filter Tipe: ' . strtoupper($this->type) . ' | Rumus: Stok Akhir = Stok Awal + Masuk - Keluar | Dicetak: ' . now()->format('d/m/Y H:i') . ' WIB'],
            [''],
            ['Nama Item Stok', 'Tipe', 'Satuan', 'Stok Awal', 'Masuk (IN)', 'Keluar (OUT)', 'Stok Akhir', 'Stok Minimum'],
        ];

        foreach ($this->rows as $row) {
            $typeLabel = match ($row->type) {
                'bahan' => 'Bahan Baku',
                'kemasan' => 'Kemasan',
                'jadi' => 'Produk Jadi',
                default => ucfirst($row->type),
            };

            $table[] = [
                $row->name,
                $typeLabel,
                $row->unit,
                $row->opening_stock,
                $row->total_in,
                $row->total_out,
                $row->closing_stock,
                $row->min_stock,
            ];
        }

        $this->tableEndRow = max(5, count($table));

        return $table;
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
            'D' => '#,##0.##',
            'E' => '#,##0.##',
            'F' => '#,##0.##',
            'G' => '#,##0.##',
            'H' => '#,##0.##',
        ];
    }
}
