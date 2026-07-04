<?php

namespace App\Filament\Widgets;

use App\Services\CampaignAnalyticsService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class CampaignAnalyticsTable extends TableWidget
{
    protected static ?string $heading = 'Detail Analitik Campaign';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn () => app(CampaignAnalyticsService::class)->analyzeAllActive()->toArray())
            ->columns([
                TextColumn::make('nama_campaign')
                    ->label('Campaign')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('jenis_campaign')
                    ->label('Jenis')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('periode_mulai')
                    ->label('Periode')
                    ->formatStateUsing(fn ($state, $record): string => $state.' — '.$record['periode_selesai']),
                TextColumn::make('avg_kpi_pct')
                    ->label('KPI')
                    ->formatStateUsing(fn ($state): string => number_format($state, 1).'%')
                    ->color(fn ($state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 50 => 'warning',
                        default => 'danger',
                    }),
                TextColumn::make('budget_utilization_pct')
                    ->label('Utilisasi')
                    ->formatStateUsing(fn ($state): string => number_format($state, 1).'%'),
                TextColumn::make('roas')
                    ->label('ROAS')
                    ->formatStateUsing(fn ($state): string => number_format($state, 2).'x'),
                TextColumn::make('overall_score')
                    ->label('Skor')
                    ->formatStateUsing(fn ($state): string => number_format($state, 0))
                    ->color(fn ($state): string => match (true) {
                        $state >= 75 => 'success',
                        $state >= 45 => 'warning',
                        default => 'danger',
                    })
                    ->weight('bold'),
                TextColumn::make('recommendation')
                    ->label('Rekomendasi')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'Layak Diperluas' => 'success',
                        'Perlu Evaluasi' => 'warning',
                        'Wajib Dihentikan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->poll('30s');
    }
}
