<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TraineeImportTemplateExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string
    {
        return 'Trainee Import Template';
    }

    public function headings(): array
    {
        return [
            'Trainee Name',
            'Trainee Phone',
            "Father's Phone",
            "Mother's Phone",
            'Institution Center',
            'Selected Program',
            'Reg. Date',
            'Mailing Address',
            'State',
            'Total Register',
            'Pre-Reg. Amount',
            'Status',
            'Program Advisor',
            'Manager',
            'Notes',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Ahmad Danial Bin Razak',
                '012-3456789',
                '013-9876543',
                '019-1122334',
                'Ambitious College',
                'Teknologi Automotif',
                now()->format('d/m/Y'),
                'No 12, Jalan Maju 3, Taman Seri, 43000 Kajang, Selangor',
                'Selangor',
                1900.00,
                500.00,
                'Pending',
                'Nurul Huda',
                'Encik Hafiz',
                'Imported sample record',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
