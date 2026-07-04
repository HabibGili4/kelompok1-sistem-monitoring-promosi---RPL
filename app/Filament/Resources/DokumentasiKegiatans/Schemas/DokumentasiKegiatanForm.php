<?php

namespace App\Filament\Resources\DokumentasiKegiatans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DokumentasiKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Informasi Kegiatan')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('campaign_id')
                            ->label('Campaign')
                            ->relationship('campaign', 'nama_campaign')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('nama_kegiatan')
                            ->required()
                            ->maxLength(255),
                        DatePicker::make('tanggal_kegiatan')
                            ->required()
                            ->displayFormat('d/m/Y'),
                    ]),
                Section::make('Detail')
                    ->schema([
                        TextInput::make('lokasi')
                            ->maxLength(255),
                        TextInput::make('pic_kegiatan')
                            ->maxLength(100),
                        TextInput::make('jumlah_peserta')
                            ->label('Jumlah Peserta')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('anggaran_kegiatan')
                            ->label('Anggaran Kegiatan')
                            ->numeric()
                            ->prefix('IDR'),
                    ]),
                Section::make('Deskripsi & File')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('deskripsi_hasil')
                            ->label('Deskripsi / Hasil Kegiatan')
                            ->rows(3),
                        FileUpload::make('path_file')
                            ->label('Upload Dokumentasi')
                            ->directory('dokumentasi')
                            ->maxSize(10240) // 10MB
                            ->acceptedFileTypes(['image/*', 'video/*', 'application/pdf']),
                        Select::make('format_file')
                            ->options([
                                'Foto' => 'Foto',
                                'Video' => 'Video',
                                'Dokumen' => 'Dokumen',
                                'Lainnya' => 'Lainnya',
                            ]),
                        TextInput::make('ukuran_file_mb')
                            ->label('Ukuran File (MB)')
                            ->numeric(),
                    ]),
                Section::make('PIC Input')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('user_id')
                            ->label('PIC Input')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),
            ]);
    }
}
