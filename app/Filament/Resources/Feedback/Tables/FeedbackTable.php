<?php

namespace App\Filament\Resources\Feedback\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FeedbackTable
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
                    ->label('Penulis')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('isi_feedback')
                    ->label('Feedback')
                    ->wrap()
                    ->words(30),
                TextColumn::make('tanggal_feedback')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('is_locked')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'danger' => true,
                        'success' => false,
                    ])
                    ->formatStateUsing(fn ($state) => $state ? 'Terkunci' : 'Aktif'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('campaign_id')
                    ->relationship('campaign', 'nama_campaign')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('is_locked')
                    ->options([
                        '1' => 'Terkunci',
                        '0' => 'Aktif',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->hidden(fn ($record) => $record->is_locked),
                Action::make('lock')
                    ->label('Kunci')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Kunci Feedback')
                    ->modalDescription('Feedback yang dikunci tidak dapat diubah atau dihapus secara permanen.')
                    ->modalSubmitActionLabel('Ya, Kunci')
                    ->hidden(fn ($record) => $record->is_locked)
                    ->action(fn ($record) => $record->update(['is_locked' => true, 'tanggal_feedback' => now()])),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->hidden(fn ($record) => $record->is_locked),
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
