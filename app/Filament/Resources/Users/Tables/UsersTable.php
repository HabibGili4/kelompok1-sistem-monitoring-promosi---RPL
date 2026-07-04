<?php

namespace App\Filament\Resources\Users\Tables;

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

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),
                TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Hak Akses')
                    ->badge()
                    ->colors([
                        'danger' => 'super_admin',
                        'primary' => 'admin_promosi',
                        'info' => 'direktur',
                        'warning' => 'wakil_direktur',
                        'success' => 'divisi_keuangan',
                    ])
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'super_admin' => 'Super Admin',
                        'admin_promosi' => 'Admin Promosi',
                        'direktur' => 'Direktur',
                        'wakil_direktur' => 'Wakil Direktur',
                        'divisi_keuangan' => 'Divisi Keuangan',
                        default => $state,
                    }),
                TextColumn::make('status_akun')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'Aktif',
                        'danger' => 'Non-Aktif',
                    ]),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TrashedFilter::make()
                    ->modifyQueryUsing(fn (Builder $query) => $query->withTrashed()),
                SelectFilter::make('status_akun')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Non-Aktif' => 'Non-Aktif',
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
