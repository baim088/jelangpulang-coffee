<?php

declare(strict_types=1);

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithDefaultStyles;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

abstract class BaseReportSheet implements Export, FromArray, ShouldAutoSize, WithColumnFormatting, WithDefaultStyles, WithStyles, WithTitle
{
    public function defaultStyles(Style $defaultStyle): ?array
    {
        return [
            'font' => [
                'name' => 'Inter',
                'size' => 10,
                'color' => ['rgb' => '29231F'],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
    }

    /**
     * Daftar baris header tabel yang perlu diberi styling tebal & warna header.
     *
     * @return array<int, string> range baris (mis. 'A6:D6')
     */
    abstract protected function headerRanges(): array;

    /**
     * Range seluruh sel tabel data agar diberi border tipis rapi.
     *
     * @return array<int, string>
     */
    abstract protected function tableBorderRanges(): array;

    public function styles(Worksheet $sheet): ?array
    {
        $styles = [
            1 => [
                'font' => ['name' => 'Poppins', 'size' => 14, 'bold' => true, 'color' => ['rgb' => '30231D']],
            ],
            2 => [
                'font' => ['name' => 'Poppins', 'size' => 11, 'bold' => true, 'color' => ['rgb' => '4A382D']],
            ],
            3 => [
                'font' => ['name' => 'Inter', 'size' => 9, 'color' => ['rgb' => '6B6055']],
            ],
        ];

        foreach ($this->headerRanges() as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['name' => 'Poppins', 'size' => 10, 'bold' => true, 'color' => ['rgb' => 'FFFDF9']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4A382D']],
            ]);
        }

        foreach ($this->tableBorderRanges() as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'D9C6AD'],
                    ],
                ],
            ]);
        }

        return $styles;
    }

    public function columnFormats(): array
    {
        return [];
    }
}
