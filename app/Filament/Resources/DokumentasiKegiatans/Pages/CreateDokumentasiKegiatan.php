<?php

namespace App\Filament\Resources\DokumentasiKegiatans\Pages;

use App\Filament\Resources\DokumentasiKegiatans\DokumentasiKegiatanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDokumentasiKegiatan extends CreateRecord
{
    protected static string $resource = DokumentasiKegiatanResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Dokumentasi Kegiatan berhasil dibuat';
    }
}
