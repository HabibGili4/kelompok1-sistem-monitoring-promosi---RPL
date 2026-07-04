<?php

namespace App\Filament\Resources\KpiParameters\Pages;

use App\Filament\Resources\KpiParameters\KpiParameterResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKpiParameter extends CreateRecord
{
    protected static string $resource = KpiParameterResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Parameter KPI berhasil dibuat';
    }
}
