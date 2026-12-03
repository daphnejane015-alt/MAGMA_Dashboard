<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCharts;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsTrendSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithCharts
{
    public function __construct(private array $barChart)
    {
    }

    public function title(): string
    {
        return 'Registration Trend';
    }

    public function array(): array
    {
        $rows = [
            ['Registration Overview - ' . ($this->barChart['subtitle'] ?? 'Trend')],
            ['Period', 'Registrations'],
        ];

        $labels = $this->barChart['labels'] ?? [];
        $counts = $this->barChart['counts'] ?? [];

        foreach ($labels as $idx => $label) {
            $rows[] = [$label, (int) ($counts[$idx] ?? 0)];
        }

        return $rows;
    }

    public function charts(): array
    {
        $labels = $this->barChart['labels'] ?? [];
        if (count($labels) === 0) {
            return [];
        }

        $start = 3;
        $end = $start + count($labels) - 1;
        $sheetTitle = "'Registration Trend'";

        $dataLabel = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$sheetTitle}!\$B\$2", null, 1)];
        $categories = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$sheetTitle}!\$A\${$start}:\$A\${$end}", null, count($labels))];
        $values = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "{$sheetTitle}!\$B\${$start}:\$B\${$end}", null, count($labels))];

        $series = new DataSeries(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            range(0, count($values) - 1),
            $dataLabel,
            $categories,
            $values
        );
        $series->setPlotDirection(DataSeries::DIRECTION_COL);

        $chart = new Chart(
            'registration_overview_bar',
            new Title('Registration Overview'),
            new Legend(Legend::POSITION_RIGHT, null, false),
            new PlotArea(null, [$series]),
            true,
            DataSeries::EMPTY_AS_GAP
        );
        $chart->setTopLeftPosition('D2');
        $chart->setBottomRightPosition('L18');

        return [$chart];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            2 => ['font' => ['bold' => true]],
        ];
    }
}
