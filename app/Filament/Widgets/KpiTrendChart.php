<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\ChartWidget;

class KpiTrendChart extends ChartWidget
{
    protected ?string $heading = 'Tren KPI per Bulan';

    protected ?string $description = 'Perbandingan Target vs Achievement Rata-rata';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $data = app(DashboardService::class)->getMonthlyTrendData();

        return [
            'datasets' => [
                [
                    'label' => 'Target (100%)',
                    'data' => $data['targets'],
                    'backgroundColor' => '#3b82f680',
                    'borderColor' => '#3b82f6',
                    'borderWidth' => 2,
                ],
                [
                    'label' => 'Achievement Rata-rata',
                    'data' => $data['actuals'],
                    'backgroundColor' => '#22c55e80',
                    'borderColor' => '#22c55e',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $data['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'tooltip' => [
                    'callbacks' => [
                        'label' => function ($context) {
                            return $context->dataset->label.': '.number_format((float) $context->raw, 2).'%';
                        },
                    ],
                ],
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'max' => 120,
                    'ticks' => [
                        'callback' => 'function(value) { return value + "%"; }',
                    ],
                ],
            ],
        ];
    }
}
