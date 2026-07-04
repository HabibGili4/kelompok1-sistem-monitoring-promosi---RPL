<?php

namespace App\Filament\Exports;

use App\Models\Campaign;
use Carbon\Carbon;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;

class ExecutiveSummaryExporter extends Exporter
{
    protected static ?string $model = Campaign::class;

    protected static ?string $label = 'Executive Summary';

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nama_campaign')
                ->label('Nama Campaign'),
            ExportColumn::make('jenis_campaign')
                ->label('Jenis'),
            ExportColumn::make('status')
                ->label('Status'),
            ExportColumn::make('periode_mulai')
                ->label('Periode Mulai')
                ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d M Y') : '-'),
            ExportColumn::make('periode_selesai')
                ->label('Periode Selesai')
                ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d M Y') : '-'),
            ExportColumn::make('alokasi_anggaran_awal')
                ->label('Alokasi Anggaran')
                ->formatStateUsing(fn ($state) => $state ? 'Rp '.number_format($state, 0, ',', '.') : '-'),
            ExportColumn::make('target_kpi_awal')
                ->label('Target KPI')
                ->formatStateUsing(fn ($state) => $state ? number_format($state, 2) : '-'),
            ExportColumn::make('user.nama_lengkap')
                ->label('PIC Lapangan'),
        ];
    }

    public static function modifyQuery(Builder $query): Builder
    {
        return $query
            ->where('status', 'Aktif')
            ->with(['user']);
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Ekspor Executive Summary telah selesai.';
        $body .= PHP_EOL.'Jumlah record: '.$export->successful_rows;
        $body .= PHP_EOL.'Silakan unduh file dari link yang tersedia.';

        return $body;
    }
}
