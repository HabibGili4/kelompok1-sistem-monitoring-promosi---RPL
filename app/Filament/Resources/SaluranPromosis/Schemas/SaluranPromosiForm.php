<?php

namespace App\Filament\Resources\SaluranPromosis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SaluranPromosiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('nama_saluran')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Meta Ads'),
                Select::make('status')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Non-Aktif' => 'Non-Aktif',
                    ])
                    ->required()
                    ->default('Aktif'),
            ]);
    }
}
