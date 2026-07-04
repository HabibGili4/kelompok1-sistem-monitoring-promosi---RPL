<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class HighestBurnRateWidget extends TableWidget
{
    protected static ?string $heading = 'Highest Burn Rate';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn () => app(DashboardService::class)->getHighestBurnRate())
            ->columns([
                TextColumn::make('nama_campaign')
                    ->label('Campaign')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('jenis_campaign')
                    ->label('Jenis')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('budget_utilization_pct')
                    ->label('Utilisasi Budget')
                    ->formatStateUsing(fn ($state): string => number_format($state, 1).'%')
                    ->color(fn ($state): string => match (true) {
                        $state > 90 => 'danger',
                        $state > 70 => 'warning',
                        default => 'success',
                    })
                    ->weight('bold'),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->poll('30s');
    }
}
