<?php

namespace App\Filament\Resources\SaluranPromosis\Pages;

use App\Filament\Resources\SaluranPromosis\SaluranPromosiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSaluranPromosis extends ListRecords
{
    protected static string $resource = SaluranPromosiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
