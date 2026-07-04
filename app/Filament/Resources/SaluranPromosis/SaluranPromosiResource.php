<?php

namespace App\Filament\Resources\SaluranPromosis;

use App\Filament\Resources\SaluranPromosis\Pages\CreateSaluranPromosi;
use App\Filament\Resources\SaluranPromosis\Pages\EditSaluranPromosi;
use App\Filament\Resources\SaluranPromosis\Pages\ListSaluranPromosis;
use App\Filament\Resources\SaluranPromosis\Schemas\SaluranPromosiForm;
use App\Filament\Resources\SaluranPromosis\Tables\SaluranPromosisTable;
use App\Models\SaluranPromosi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class SaluranPromosiResource extends Resource
{
    protected static ?string $model = SaluranPromosi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Campaign';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin_promosi']);
    }

    public static function form(Schema $schema): Schema
    {
        return SaluranPromosiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaluranPromosisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSaluranPromosis::route('/'),
            'create' => CreateSaluranPromosi::route('/create'),
            'edit' => EditSaluranPromosi::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
