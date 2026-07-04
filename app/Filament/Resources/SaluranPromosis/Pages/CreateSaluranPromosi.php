<?php

namespace App\Filament\Resources\SaluranPromosis\Pages;

use App\Filament\Resources\SaluranPromosis\SaluranPromosiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSaluranPromosi extends CreateRecord
{
    protected static string $resource = SaluranPromosiResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Saluran Promosi berhasil dibuat';
    }
}
