<?php

namespace App\Filament\Resources\SaluranPromosis\Pages;

use App\Filament\Resources\SaluranPromosis\SaluranPromosiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSaluranPromosi extends EditRecord
{
    protected static string $resource = SaluranPromosiResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Saluran Promosi berhasil diperbarui';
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
