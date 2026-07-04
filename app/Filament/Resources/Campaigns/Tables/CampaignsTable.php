<?php

namespace App\Filament\Resources\Campaigns\Tables;

use App\Filament\Exports\CampaignExporter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_campaign')
                    ->label('Nama Campaign')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),

                TextColumn::make('user.nama_lengkap')
                    ->label('PIC')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('periode_mulai')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable()
                    ->color('info'),

                TextColumn::make('periode_selesai')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable()
                    ->color('warning'),

                BadgeColumn::make('jenis_campaign')
                    ->label('Jenis')
                    ->colors([
                        'primary' => 'Online',
                        'success' => 'Offline',
                        'warning' => 'Hybrid',
                    ])
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'Aktif',
                        'danger' => 'Non-Aktif',
                    ])
                    ->sortable(),

                TextColumn::make('alokasi_anggaran_awal')
                    ->label('Anggaran')
                    ->money('IDR')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('target_kpi_awal')
                    ->label('Target KPI')
                    ->money('IDR')
                    ->sortable()
                    ->color('info'),

                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TrashedFilter::make()
                    ->modifyQueryUsing(fn (Builder $query) => $query->withTrashed()),
                SelectFilter::make('status')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Non-Aktif' => 'Non-Aktif',
                    ])
                    ->multiple(),
                SelectFilter::make('jenis_campaign')
                    ->options([
                        'Online' => 'Online',
                        'Offline' => 'Offline',
                        'Hybrid' => 'Hybrid',
                    ])
                    ->multiple(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->requiresConfirmation(),
                ExportAction::make()
                    ->exporter(CampaignExporter::class)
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
