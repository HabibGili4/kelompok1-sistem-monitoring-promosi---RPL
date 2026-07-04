<?php

namespace App\Filament\Resources\Anggarans\Tables;

use App\Filament\Exports\AnggaranExporter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnggaransTable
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
                TextColumn::make('user.nama_lengkap')
                    ->label('Pengaju')
                    ->sortable(),
                TextColumn::make('nominal_diajukan')
                    ->label('Diajukan')
                    ->money('IDR')
                    ->sortable()
                    ->color('warning'),
                TextColumn::make('nominal_realisasi')
                    ->label('Realisasi')
                    ->money('IDR')
                    ->sortable()
                    ->color('info'),
                TextColumn::make('sisa_saldo')
                    ->label('Sisa')
                    ->money('IDR')
                    ->sortable()
                    ->color('success'),
                TextColumn::make('realise_pct')
                    ->label('Realise %')
                    ->getStateUsing(fn ($record) => $record->nominal_diajukan > 0
                        ? round(($record->nominal_realisasi / $record->nominal_diajukan) * 100, 1)
                        : 0)
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('status_workflow')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'gray' => 'Draft',
                        'info' => 'Submit',
                        'warning' => 'Review',
                        'success' => 'Approve',
                        'primary' => 'Realisasi',
                        'danger' => 'Tolak',
                    ])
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
                SelectFilter::make('status_workflow')
                    ->options([
                        'Draft' => 'Draft',
                        'Submit' => 'Submit',
                        'Review' => 'Review',
                        'Approve' => 'Approve',
                        'Realisasi' => 'Realisasi',
                        'Closed' => 'Closed',
                        'Tolak' => 'Tolak',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->requiresConfirmation(),
                ExportAction::make()
                    ->exporter(AnggaranExporter::class)
                    ->label('Unduh'),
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
