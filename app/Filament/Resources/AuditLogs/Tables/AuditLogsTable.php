<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TextInput;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                BadgeColumn::make('jenis_aktivitas')
                    ->label('Aktivitas')
                    ->colors([
                        'success' => 'Create',
                        'warning' => 'Edit',
                        'danger' => 'Delete',
                        'primary' => 'Approval',
                        'info' => 'Login',
                        'gray' => 'Reject',
                        'secondary' => 'Export',
                        'purple' => 'Feedback',
                        'slate' => 'System',
                    ])
                    ->sortable(),
                TextColumn::make('nama_modul')
                    ->label('Modul')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                TextColumn::make('user.nama_lengkap')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->color('secondary')
                    ->copyable(),
                TextColumn::make('timestamp')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i:s')
                    ->sortable()
                    ->color('info'),
            ])
            ->defaultSort('timestamp', 'desc')
            ->filters([
                TextInput::make('search')
                    ->placeholder('Cari user, modul, atau aktivitas...')
                    ->columns(3),
                SelectFilter::make('jenis_aktivitas')
                    ->label('Jenis Aktivitas')
                    ->options([
                        'Create' => 'Create',
                        'Edit' => 'Edit',
                        'Delete' => 'Delete',
                        'Approval' => 'Approval',
                        'Reject' => 'Reject',
                        'Export' => 'Export',
                        'Feedback' => 'Feedback',
                        'Login' => 'Login',
                        'System' => 'System',
                    ]),
                SelectFilter::make('nama_modul')
                    ->label('Modul')
                    ->options([
                        'Campaign' => 'Campaign',
                        'Anggaran' => 'Anggaran',
                        'Matrik' => 'Matrik Iklan',
                        'KPI' => 'KPI',
                        'Dokumentasi' => 'Dokumentasi',
                        'Feedback' => 'Feedback',
                        'Reporting' => 'Reporting',
                        'System' => 'System',
                    ]),
                Filter::make('timestamp')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari')
                            ->native(false)
                            ->displayFormat('d M Y'),
                        DatePicker::make('until')
                            ->label('Sampai')
                            ->native(false)
                            ->displayFormat('d M Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $from): Builder => $query->where('timestamp', '>=', $from),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $until): Builder => $query->where('timestamp', '<=', $until.' 23:59:59'),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = Indicator::make('Dari '.Carbon::parse($data['from'])->toFormattedDateString())
                                ->removeField('from');
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = Indicator::make('Sampai '.Carbon::parse($data['until'])->toFormattedDateString())
                                ->removeField('until');
                        }

                        return $indicators;
                    }),
            ])
            ->paginated([25, 50, 100])
            ->defaultPaginationPageOption(25);
    }
}
