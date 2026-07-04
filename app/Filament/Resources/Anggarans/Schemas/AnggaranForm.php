<?php

namespace App\Filament\Resources\Anggarans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Informasi Anggaran')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('campaign_id')
                            ->label('Campaign')
                            ->relationship('campaign', 'nama_campaign')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('user_id')
                            ->label('Pengaju')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),
                Section::make('Nominal')
                    ->schema([
                        TextInput::make('nominal_diajukan')
                            ->label('Nominal Diajukan')
                            ->numeric()
                            ->prefix('IDR')
                            ->required(),
                        TextInput::make('nominal_realisasi')
                            ->label('Nominal Realisasi')
                            ->numeric()
                            ->prefix('IDR')
                            ->default(0),
                        TextInput::make('sisa_saldo')
                            ->label('Sisa Saldo')
                            ->numeric()
                            ->prefix('IDR')
                            ->default(0)
                            ->disabled(),
                    ]),
                Section::make('Workflow')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status_workflow')
                            ->options([
                                'Draft' => 'Draft',
                                'Submit' => 'Submit',
                                'Review' => 'Review',
                                'Approve' => 'Approve',
                                'Realisasi' => 'Realisasi',
                                'Closed' => 'Closed',
                                'Tolak' => 'Tolak',
                            ])
                            ->default('Draft'),
                        Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->rows(2)
                            ->placeholder('Wajib diisi jika status = Tolak'),
                    ]),
            ]);
    }
}
