<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BudgetStatusChart;
use App\Filament\Widgets\HighestBurnRateWidget;
use App\Filament\Widgets\KpiTrendChart;
use App\Filament\Widgets\RecommendationWidget;
use App\Filament\Widgets\TopPerformerWidget;
use App\Services\DashboardService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ExecutiveDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartBar;

    protected static ?string $navigationLabel = 'Executive Dashboard';

    protected static ?string $slug = 'dashboard';

    protected static ?int $navigationSort = -1;

    public function getTitle(): string
    {
        return 'Executive Dashboard';
    }

    public function content(Schema $schema): Schema
    {
        $service = app(DashboardService::class);
        $summary = $service->getSummaryMetrics();

        return $schema
            ->components([
                Grid::make(2)->schema([
                    Section::make()
                        ->schema([
                            Stat::make('Kampanye Aktif', $summary['total_campaign_aktif'])
                                ->icon('heroicon-o-megaphone')
                                ->color('primary'),
                        ])
                        ->compact(),

                    Section::make()
                        ->schema([
                            Stat::make('Alokasi Anggaran', $service->formatRupiah($summary['total_alokasi_anggaran']))
                                ->icon('heroicon-o-currency-dollar')
                                ->color('success'),
                        ])
                        ->compact(),
                ]),

                Grid::make(2)->schema([
                    Section::make()
                        ->schema([
                            Stat::make('Global KPI', number_format($summary['global_kpi_achievement'], 1).'%')
                                ->icon('heroicon-o-chart-bar-square')
                                ->color('warning'),
                        ])
                        ->compact(),

                    Section::make()
                        ->schema([
                            Stat::make('Sisa Saldo', $service->formatRupiah($summary['sisa_saldo_divisi']))
                                ->icon('heroicon-o-banknotes')
                                ->color('info'),
                        ])
                        ->compact(),
                ]),

                Grid::make(2)->schema([
                    Livewire::make(KpiTrendChart::class),
                    Livewire::make(BudgetStatusChart::class),
                ]),

                Grid::make(2)->schema([
                    Livewire::make(TopPerformerWidget::class),
                    Livewire::make(HighestBurnRateWidget::class),
                ]),

                Livewire::make(RecommendationWidget::class),

                Section::make('Alert Sistem')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->iconColor('warning')
                    ->schema([
                        Html::make(view('filament.dashboard.alert-list', [
                            'alerts' => $service->getSystemAlerts(),
                        ])->render()),
                    ]),

                Section::make('Aktivitas Terkini')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        Html::make(view('filament.dashboard.activity-list', [
                            'activities' => $service->getRecentActivities(),
                        ])->render()),
                    ]),
            ]);
    }
}
