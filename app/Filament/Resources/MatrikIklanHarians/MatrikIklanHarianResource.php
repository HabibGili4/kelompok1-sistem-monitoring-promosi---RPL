<?php

namespace App\Filament\Resources\MatrikIklanHarians;

use App\Filament\Resources\MatrikIklanHarians\Pages\CreateMatrikIklanHarian;
use App\Filament\Resources\MatrikIklanHarians\Pages\EditMatrikIklanHarian;
use App\Filament\Resources\MatrikIklanHarians\Pages\ListMatrikIklanHarians;
use App\Filament\Resources\MatrikIklanHarians\Schemas\MatrikIklanHarianForm;
use App\Filament\Resources\MatrikIklanHarians\Tables\MatrikIklanHariansTable;
use App\Models\MatrikIklanHarian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class MatrikIklanHarianResource extends Resource
{
    protected static ?string $model = MatrikIklanHarian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Data & Input';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin_promosi']);
    }

    public static function form(Schema $schema): Schema
    {
        return MatrikIklanHarianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MatrikIklanHariansTable::configure($table);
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
            'index' => ListMatrikIklanHarians::route('/'),
            'create' => CreateMatrikIklanHarian::route('/create'),
            'edit' => EditMatrikIklanHarian::route('/{record}/edit'),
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
