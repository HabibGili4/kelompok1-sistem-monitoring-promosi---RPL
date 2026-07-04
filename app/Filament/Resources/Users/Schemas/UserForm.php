<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('username')
                    ->label('Username')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->hiddenOn('edit')
                    ->maxLength(255),
                Select::make('role')
                    ->label('Hak Akses')
                    ->options([
                        'super_admin' => 'Tim LSI - Super Admin',
                        'admin_promosi' => 'Admin Promosi',
                        'direktur' => 'Direktur',
                        'wakil_direktur' => 'Wakil Direktur',
                        'divisi_keuangan' => 'Divisi Keuangan',
                    ])
                    ->required(),
                Select::make('status_akun')
                    ->label('Status Akun')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Non-Aktif' => 'Non-Aktif',
                    ])
                    ->default('Aktif')
                    ->required(),
            ]);
    }
}
