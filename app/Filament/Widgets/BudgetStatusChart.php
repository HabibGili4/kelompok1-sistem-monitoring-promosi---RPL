<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Widgets\ChartWidget;

class BudgetStatusChart extends ChartWidget
{
    protected ?string $heading = 'Status Anggaran';

    protected ?string $description = 'Proporsi Realisasi vs Sisa Dana';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $data = app(DashboardService::class)->getBudgetStatusData();

        return [
            'datasets' => [
                [
                    'label' => 'Anggaran',
                    'data' => $data['data'],
                    'backgroundColor' => $data['colors'],
                    'borderColor' => $data['colors'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $data['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'tooltip' => [
                    'callbacks' => [
                        'label' => function ($context) {
                            $value = (float) $context->raw;
                            $formatted = 'Rp '.number_format($value, 0, ',', '.');

                            return $context->label.': '.$formatted;
                        },
                    ],
                ],
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
