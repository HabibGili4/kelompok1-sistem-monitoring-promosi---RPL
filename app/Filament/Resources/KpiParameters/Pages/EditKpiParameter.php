<?php

namespace App\Filament\Resources\KpiParameters\Pages;

use App\Filament\Resources\KpiParameters\KpiParameterResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditKpiParameter extends EditRecord
{
    protected static string $resource = KpiParameterResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Parameter KPI berhasil diperbarui';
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
