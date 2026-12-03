<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrainingReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    private int $rowNumber = 0;

    public function __construct(private $rows)
    {
    }

    public function title(): string
    {
        return 'Trainee Records';
    }

    public function collection()
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'No',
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
            'Balance Register',
            'Status',
            'Program Advisor',
            'Manager',
            'Notes',
            'Created Date',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        $totalReg = (float) ($row->jumlah_yuran_pendaftaran ?? 1900.00);
        $preReg = (float) ($row->jumlah_pra_pendaftaran ?? 0);
        $balance = max(0, $totalReg - $preReg);
        $status = $row->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');

        return [
            $this->rowNumber,
            $row->nama_pelatih,
            $row->no_telefon_pelatih,
            $row->no_telefon_bapa ?? '-',
            $row->no_telefon_ibu ?? '-',
            $row->nama_pusat_bertauliah,
            $row->program_pilihan,
            $row->tarikh_pendaftaran ? $row->tarikh_pendaftaran->format('d/m/Y') : '-',
            $row->alamat_surat_menyurat,
            $row->negeri ?? '-',
            round($totalReg, 2),
            round($preReg, 2),
            round($balance, 2),
            $status,
            $row->nama_pa,
            $row->nama_pengurus,
            $row->notes ?? '-',
            $row->created_at ? $row->created_at->format('d/m/Y h:i A') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
