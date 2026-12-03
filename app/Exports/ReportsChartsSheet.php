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
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsChartsSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithCharts
{
    private int $centerStartRow = 1;
    private int $centerEndRow = 1;

    public function __construct(private array $data)
    {
    }

    public function title(): string
    {
        return 'Charts & Summary';
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['Status Summary'];
        $rows[] = ['Status', 'Trainees', 'Share (%)', 'Total Fee (RM)', 'Pre-Reg Paid (RM)', 'Balance Due (RM)'];

        foreach ($this->data['statusRows'] ?? [] as $s) {
            $rows[] = [
                $s['status'],
                (int) $s['count'],
                round((float) $s['percent'], 1),
                round((float) $s['total_fee'], 2),
                round((float) $s['pre_reg'], 2),
                round((float) $s['balance'], 2),
            ];
        }

        $totals = $this->data['statusTotals'] ?? ['count' => 0, 'total_fee' => 0, 'pre_reg' => 0, 'balance' => 0];
        $rows[] = [
            'Grand Total',
            (int) $totals['count'],
            100.0,
            round((float) $totals['total_fee'], 2),
            round((float) $totals['pre_reg'], 2),
            round((float) $totals['balance'], 2),
        ];

        $rows[] = [];
        $rows[] = ['Outstanding Balance by Institution (Top 5)'];
        $rows[] = ['Institution Center', 'Balance Due (RM)'];

        $centers = $this->data['topCentersChart'] ?? [];
        $this->centerStartRow = count($rows) + 1;
        foreach ($centers as $c) {
            $rows[] = [$c['label'], round((float) $c['amount'], 2)];
        }
        $this->centerEndRow = count($rows);

        return $rows;
    }

    public function charts(): array
    {
        $centers = $this->data['topCentersChart'] ?? [];
        if (count($centers) === 0 || $this->centerEndRow < $this->centerStartRow) {
            return [];
        }

        $sheetTitle = "'Charts & Summary'";
        $start = $this->centerStartRow;
        $end = $this->centerEndRow;
        $headerRow = $start - 1;

        // 1. Horizontal Bar Chart (Outstanding Balance by Institution)
        $barLabel = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$sheetTitle}!\$B\${$headerRow}", null, 1)];
        $barCategories = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$sheetTitle}!\$A\${$start}:\$A\${$end}", null, count($centers))];
        $barValues = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "{$sheetTitle}!\$B\${$start}:\$B\${$end}", null, count($centers))];

        $barSeries = new DataSeries(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            range(0, count($barValues) - 1),
            $barLabel,
            $barCategories,
            $barValues
        );
        $barSeries->setPlotDirection(DataSeries::DIRECTION_BAR);

        $barChart = new Chart(
            'institution_balance_bar',
            new Title('Outstanding Balance by Institution (RM)'),
            new Legend(Legend::POSITION_RIGHT, null, false),
            new PlotArea(null, [$barSeries]),
            true,
            DataSeries::EMPTY_AS_GAP
        );
        $barChart->setTopLeftPosition('H2');
        $barChart->setBottomRightPosition('O16');

        // 2. Doughnut Chart (Balance Share by Institution)
        $donutLayout = new Layout();
        $donutLayout->setShowPercent(true);
        $donutSeries = new DataSeries(
            DataSeries::TYPE_DONUTCHART,
            null,
            range(0, count($barValues) - 1),
            $barLabel,
            $barCategories,
            $barValues
        );
        $donutChart = new Chart(
            'institution_balance_donut',
            new Title('Balance Share by Institution'),
            new Legend(Legend::POSITION_RIGHT, null, false),
            new PlotArea($donutLayout, [$donutSeries]),
            true,
            DataSeries::EMPTY_AS_GAP
        );
        $donutChart->setTopLeftPosition('H18');
        $donutChart->setBottomRightPosition('O33');

        return [$barChart, $donutChart];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            2 => ['font' => ['bold' => true]],
            ($this->centerStartRow - 2) => ['font' => ['bold' => true, 'size' => 12]],
            ($this->centerStartRow - 1) => ['font' => ['bold' => true]],
        ];
    }
}
