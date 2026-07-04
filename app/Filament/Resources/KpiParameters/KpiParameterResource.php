<?php

namespace App\Filament\Resources\KpiParameters;

use App\Filament\Resources\KpiParameters\Pages\CreateKpiParameter;
use App\Filament\Resources\KpiParameters\Pages\EditKpiParameter;
use App\Filament\Resources\KpiParameters\Pages\ListKpiParameters;
use App\Filament\Resources\KpiParameters\Schemas\KpiParameterForm;
use App\Filament\Resources\KpiParameters\Tables\KpiParametersTable;
use App\Models\KpiParameter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class KpiParameterResource extends Resource
{
    protected static ?string $model = KpiParameter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Data & Input';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['wakil_direktur', 'super_admin']);
    }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['wakil_direktur', 'super_admin']);
    }

    public static function form(Schema $schema): Schema
    {
        return KpiParameterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KpiParametersTable::configure($table);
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
            'index' => ListKpiParameters::route('/'),
            'create' => CreateKpiParameter::route('/create'),
            'edit' => EditKpiParameter::route('/{record}/edit'),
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
