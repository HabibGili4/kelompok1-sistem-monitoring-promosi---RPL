<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecommendationWidget extends TableWidget
{
    protected static ?string $heading = 'Rekomendasi Otomatis';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn () => app(DashboardService::class)->getRecommendationLabels())
            ->columns([
                TextColumn::make('nama_campaign')
                    ->label('Campaign')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('avg_kpi_pct')
                    ->label('KPI')
                    ->formatStateUsing(fn ($state): string => number_format($state, 1).'%')
                    ->color(fn ($state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 50 => 'warning',
                        default => 'danger',
                    })
                    ->weight('bold'),
                TextColumn::make('budget_utilization_pct')
                    ->label('Utilisasi Budget')
                    ->formatStateUsing(fn ($state): string => number_format($state, 1).'%')
                    ->color(fn ($state): string => match (true) {
                        $state > 90 => 'danger',
                        $state > 70 => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('auto_label')
                    ->label('Label')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Layak Diperluas' => 'success',
                        'Perlu Evaluasi' => 'warning',
                        'Wajib Dihentikan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->poll('30s');
    }
}
