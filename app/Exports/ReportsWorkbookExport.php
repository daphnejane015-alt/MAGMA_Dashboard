<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportsWorkbookExport implements WithMultipleSheets
{
    public function __construct(private array $analyticsData)
    {
    }

    public function sheets(): array
    {
        return [
            new ReportsChartsSheet($this->analyticsData),
            new ReportsTrendSheet($this->analyticsData['barChart'] ?? []),
            new ReportsPendingSheet(
                $this->analyticsData['unpaidTrainees'] ?? [],
                $this->analyticsData['unpaidGrandTotal'] ?? 0.0
            ),
            new TrainingReportExport($this->analyticsData['records'] ?? collect()),
        ];
    }
}
