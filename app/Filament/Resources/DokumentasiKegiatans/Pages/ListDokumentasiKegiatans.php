<?php

namespace App\Filament\Resources\DokumentasiKegiatans\Pages;

use App\Filament\Resources\DokumentasiKegiatans\DokumentasiKegiatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDokumentasiKegiatans extends ListRecords
{
    protected static string $resource = DokumentasiKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
