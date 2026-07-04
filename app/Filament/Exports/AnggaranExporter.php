<?php

namespace App\Filament\Exports;

use App\Models\Anggaran;
use Carbon\Carbon;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;

class AnggaranExporter extends Exporter
{
    protected static ?string $model = Anggaran::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('campaign.nama_campaign')
                ->label('Campaign'),
            ExportColumn::make('user.nama_lengkap')
                ->label('Pengaju'),
            ExportColumn::make('nominal_diajukan')
                ->label('Nominal Diajukan')
                ->formatStateUsing(fn ($state) => 'Rp '.number_format($state, 0, ',', '.')),
            ExportColumn::make('nominal_realisasi')
                ->label('Nominal Realisasi')
                ->formatStateUsing(fn ($state) => 'Rp '.number_format($state, 0, ',', '.')),
            ExportColumn::make('sisa_saldo')
                ->label('Sisa Saldo')
                ->formatStateUsing(fn ($state) => 'Rp '.number_format($state, 0, ',', '.')),
            ExportColumn::make('status_workflow')
                ->label('Status'),
            ExportColumn::make('tanggal_pengajuan')
                ->label('Tanggal Pengajuan')
                ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d M Y H:i') : '-'),
            ExportColumn::make('tanggal_approve')
                ->label('Tanggal Approve')
                ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d M Y H:i') : '-'),
            ExportColumn::make('alasan_penolakan')
                ->label('Alasan Penolakan'),
        ];
    }

    public static function modifyQuery(Builder $query): Builder
    {
        return $query->with(['campaign', 'user']);
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Ekspor data anggaran telah selesai.';
        $body .= PHP_EOL.'Jumlah record: '.$export->successful_rows;
        $body .= PHP_EOL.'Silakan unduh file dari link yang tersedia.';

        return $body;
    }
}
