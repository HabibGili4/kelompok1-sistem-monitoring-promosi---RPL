<?php

namespace App\Filament\Resources\AuditLogs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuditLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('jenis_aktivitas')->disabled(),
                TextInput::make('nama_modul')->disabled(),
                Textarea::make('data_before')->disabled()->rows(3),
                Textarea::make('data_after')->disabled()->rows(3),
                TextInput::make('ip_address')->disabled(),
                TextInput::make('timestamp')->disabled(),
            ]);
    }
}
