<?php

namespace App\Filament\Resources\MatrikIklanHarians\Pages;

use App\Filament\Resources\MatrikIklanHarians\MatrikIklanHarianResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditMatrikIklanHarian extends EditRecord
{
    protected static string $resource = MatrikIklanHarianResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Matrik Iklan Harian berhasil diperbarui';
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
