<?php

namespace App\Filament\Resources\MatrikIklanHarians\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MatrikIklanHarianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Relasi Kampanye')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('campaign_id')
                            ->label('Campaign')
                            ->relationship('campaign', 'nama_campaign')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('saluran_promosi_id')
                            ->label('Saluran Promosi')
                            ->relationship('saluranPromosi', 'nama_saluran')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('user_id')
                            ->label('PIC Input')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),
                Section::make('Data Metrik')
                    ->schema([
                        DatePicker::make('tanggal_input')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->default(now()),
                        TextInput::make('reach')
                            ->label('Reach')
                            ->numeric()
                            ->prefix('#')
                            ->placeholder('0'),
                        TextInput::make('impression')
                            ->label('Impression')
                            ->numeric()
                            ->prefix('#')
                            ->placeholder('0'),
                        TextInput::make('click')
                            ->label('Click')
                            ->numeric()
                            ->prefix('#')
                            ->placeholder('0'),
                    ]),
            ]);
    }
}
