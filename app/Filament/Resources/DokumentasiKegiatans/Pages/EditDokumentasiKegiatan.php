<?php

namespace App\Filament\Resources\DokumentasiKegiatans\Pages;

use App\Filament\Resources\DokumentasiKegiatans\DokumentasiKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDokumentasiKegiatan extends EditRecord
{
    protected static string $resource = DokumentasiKegiatanResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Dokumentasi Kegiatan berhasil diperbarui';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
