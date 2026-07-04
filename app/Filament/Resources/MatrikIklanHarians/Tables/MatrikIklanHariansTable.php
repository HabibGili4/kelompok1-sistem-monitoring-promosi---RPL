<?php

namespace App\Filament\Resources\MatrikIklanHarians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MatrikIklanHariansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('campaign.nama_campaign')
                    ->label('Campaign')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('saluranPromosi.nama_saluran')
                    ->label('Saluran')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_input')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->color('info'),
                TextColumn::make('reach')
                    ->label('Reach')
                    ->numeric()
                    ->sortable()
                    ->color('primary'),
                TextColumn::make('impression')
                    ->label('Impression')
                    ->numeric()
                    ->sortable()
                    ->color('warning'),
                TextColumn::make('click')
                    ->label('Click')
                    ->numeric()
                    ->sortable()
                    ->color('success'),
                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal_input', 'desc')
            ->filters([
                TrashedFilter::make()
                    ->modifyQueryUsing(fn (Builder $query) => $query->withTrashed()),
                SelectFilter::make('campaign_id')
                    ->relationship('campaign', 'nama_campaign')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('saluran_promosi_id')
                    ->relationship('saluranPromosi', 'nama_saluran')
                    ->searchable()
                    ->preload(),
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
