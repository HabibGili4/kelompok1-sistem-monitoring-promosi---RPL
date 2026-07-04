<?php

namespace App\Filament\Widgets;

use App\Services\DashboardService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopPerformerWidget extends TableWidget
{
    protected static ?string $heading = 'Top Performer';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn () => app(DashboardService::class)->getTopPerformer())
            ->columns([
                TextColumn::make('nama_campaign')
                    ->label('Campaign')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('jenis_campaign')
                    ->label('Jenis')
                    ->badge()
                    ->color('gray'),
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
