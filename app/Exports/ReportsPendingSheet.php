<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsPendingSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(
        private array $unpaidTrainees,
        private float $grandTotal
    ) {
    }

    public function title(): string
    {
        return 'Pending Balance Trainees';
    }

    public function array(): array
    {
        $rows = [
            ['Trainee Name', 'Institution Center', 'Registration Date', 'Pre-Reg Paid (RM)', 'Balance Due (RM)'],
        ];

        foreach ($this->unpaidTrainees as $item) {
            $rows[] = [
                $item['name'],
                $item['center'],
                $item['reg_date'],
                round((float) $item['pre_reg'], 2),
                round((float) $item['balance'], 2),
            ];
        }

        if (count($this->unpaidTrainees) > 0) {
            $rows[] = ['', '', '', 'Grand Total (RM)', round($this->grandTotal, 2)];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
