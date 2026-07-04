<?php

namespace App\Filament\Resources\KpiParameters\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KpiParameterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Konfigurasi KPI')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('campaign_id')
                            ->label('Campaign')
                            ->relationship('campaign', 'nama_campaign')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('user_id')
                            ->label('Penanggung Jawab')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('nama_indikator')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: CTR, ROI, CPL, CPA, Reach'),
                        Select::make('periode')
                            ->options([
                                'Harian' => 'Harian',
                                'Mingguan' => 'Mingguan',
                                'Bulanan' => 'Bulanan',
                                'Keseluruhan' => 'Keseluruhan',
                            ])
                            ->default('Bulanan'),
                    ]),
                Section::make('Target & Formula')
                    ->schema([
                        TextInput::make('target_kuantitatif')
                            ->label('Target Kuantitatif')
                            ->numeric()
                            ->prefix('IDR')
                            ->placeholder('1000'),
                        Textarea::make('rumus_formula')
                            ->label('Rumus / Formula')
                            ->rows(3)
                            ->placeholder('Contoh: (Total Click / Total Impression) x 100'),
                    ]),
            ]);
    }
}
