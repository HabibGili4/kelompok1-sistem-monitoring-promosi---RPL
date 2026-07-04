<?php

namespace App\Filament\Resources\MatrikIklanHarians\Pages;

use App\Filament\Resources\MatrikIklanHarians\MatrikIklanHarianResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMatrikIklanHarian extends CreateRecord
{
    protected static string $resource = MatrikIklanHarianResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Matrik Iklan Harian berhasil dibuat';
    }
}
