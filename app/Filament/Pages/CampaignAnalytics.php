<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CampaignAnalyticsTable;
use App\Services\CampaignAnalyticsService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget\Stat;
use UnitEnum;

class CampaignAnalytics extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static ?string $navigationLabel = 'Analitik Campaign';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public function getTitle(): string
    {
        return 'Analitik & Insight Campaign';
    }

    public function content(Schema $schema): Schema
    {
        $counts = app(CampaignAnalyticsService::class)->getRecommendationCounts();

        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make()
                        ->schema([
                            Stat::make('Layak Diperluas', $counts['layak'] ?? 0)
                                ->icon('heroicon-o-check-circle')
                                ->color('success'),
                        ])
                        ->compact(),

                    Section::make()
                        ->schema([
                            Stat::make('Perlu Evaluasi', $counts['evaluasi'] ?? 0)
                                ->icon('heroicon-o-exclamation-triangle')
                                ->color('warning'),
                        ])
                        ->compact(),

                    Section::make()
                        ->schema([
                            Stat::make('Wajib Dihentikan', $counts['dihentikan'] ?? 0)
                                ->icon('heroicon-o-x-circle')
                                ->color('danger'),
                        ])
                        ->compact(),
                ]),

                Livewire::make(CampaignAnalyticsTable::class),

                Html::make(
                    '<div class="mt-4 text-sm text-gray-500 dark:text-gray-400">'
                    .'<p>* ROAS menggunakan proxy pendapatan (click &times; 10.000).</p>'
                    .'<p>* Skor akhir = (KPI &times; 40%) + (Anggaran &times; 30%) + (ROAS &times; 30%).'
                    .'</div>'
                ),
            ]);
    }
}
