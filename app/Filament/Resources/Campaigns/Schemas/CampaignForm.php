<?php

namespace App\Filament\Resources\Campaigns\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Informasi Kampanye')
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('nama_campaign')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Kampanye Ramadan 2026'),

                        Textarea::make('deskripsi')
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Deskripsi singkat campaign...'),

                        Select::make('jenis_campaign')
                            ->options([
                                'Online' => 'Online',
                                'Offline' => 'Offline',
                                'Hybrid' => 'Hybrid',
                            ])
                            ->required()
                            ->default('Online'),

                        Select::make('status')
                            ->options([
                                'Aktif' => 'Aktif',
                                'Non-Aktif' => 'Non-Aktif',
                            ])
                            ->required()
                            ->default('Aktif'),
                    ]),

                Section::make('Periode & Target')
                    ->columnSpan(1)
                    ->schema([
                        DatePicker::make('periode_mulai')
                            ->required()
                            ->displayFormat('d/m/Y'),

                        DatePicker::make('periode_selesai')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->afterOrEqual('periode_mulai'),
                    ]),

                Section::make('Penanggung Jawab & Anggaran')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('user_id')
                            ->label('PIC Lapangan')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('target_kpi_awal')
                            ->label('Target KPI Awal')
                            ->numeric()
                            ->prefix('IDR')
                            ->placeholder('100000000'),

                        TextInput::make('alokasi_anggaran_awal')
                            ->label('Alokasi Anggaran Awal')
                            ->numeric()
                            ->prefix('IDR')
                            ->placeholder('50000000'),
                    ]),
            ]);
    }
}
