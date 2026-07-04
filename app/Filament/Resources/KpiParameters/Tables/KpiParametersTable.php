<?php

namespace App\Filament\Resources\KpiParameters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KpiParametersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_indikator')
                    ->label('Indikator')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('rumus_formula')
                    ->label('Rumus')
                    ->wrap()
                    ->copyable()
                    ->fontFamily(FontFamily::Mono)
                    ->color('info'),
                TextColumn::make('target_kuantitatif')
                    ->label('Target')
                    ->numeric()
                    ->sortable()
                    ->color('success'),
                TextColumn::make('periode')
                    ->label('Periode')
                    ->badge()
                    ->colors([
                        'primary' => 'Harian',
                        'warning' => 'Mingguan',
                        'info' => 'Bulanan',
                        'success' => 'Keseluruhan',
                    ])
                    ->sortable(),
                TextColumn::make('campaign.nama_campaign')
                    ->label('Campaign')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('user.nama_lengkap')
                    ->label('Dibuat Oleh')
                    ->sortable(),
                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TrashedFilter::make()
                    ->modifyQueryUsing(fn (Builder $query) => $query->withTrashed()),
                SelectFilter::make('campaign_id')
                    ->relationship('campaign', 'nama_campaign')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('periode')
                    ->options([
                        'Harian' => 'Harian',
                        'Mingguan' => 'Mingguan',
                        'Bulanan' => 'Bulanan',
                        'Keseluruhan' => 'Keseluruhan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
