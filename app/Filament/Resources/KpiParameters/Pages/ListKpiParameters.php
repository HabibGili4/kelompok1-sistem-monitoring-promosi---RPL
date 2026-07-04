<?php

namespace App\Filament\Resources\KpiParameters\Pages;

use App\Filament\Resources\KpiParameters\KpiParameterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKpiParameters extends ListRecords
{
    protected static string $resource = KpiParameterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
