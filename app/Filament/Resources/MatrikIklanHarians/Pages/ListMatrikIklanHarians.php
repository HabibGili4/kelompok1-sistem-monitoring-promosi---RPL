<?php

namespace App\Filament\Resources\MatrikIklanHarians\Pages;

use App\Filament\Resources\MatrikIklanHarians\MatrikIklanHarianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMatrikIklanHarians extends ListRecords
{
    protected static string $resource = MatrikIklanHarianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
