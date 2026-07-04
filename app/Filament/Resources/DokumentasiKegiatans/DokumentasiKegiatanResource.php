<?php

namespace App\Filament\Resources\DokumentasiKegiatans;

use App\Filament\Resources\DokumentasiKegiatans\Pages\CreateDokumentasiKegiatan;
use App\Filament\Resources\DokumentasiKegiatans\Pages\EditDokumentasiKegiatan;
use App\Filament\Resources\DokumentasiKegiatans\Pages\ListDokumentasiKegiatans;
use App\Filament\Resources\DokumentasiKegiatans\Schemas\DokumentasiKegiatanForm;
use App\Filament\Resources\DokumentasiKegiatans\Tables\DokumentasiKegiatansTable;
use App\Models\DokumentasiKegiatan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DokumentasiKegiatanResource extends Resource
{
    protected static ?string $model = DokumentasiKegiatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Campaign';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin_promosi']);
    }

    public static function form(Schema $schema): Schema
    {
        return DokumentasiKegiatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DokumentasiKegiatansTable::configure($table);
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
            'index' => ListDokumentasiKegiatans::route('/'),
            'create' => CreateDokumentasiKegiatan::route('/create'),
            'edit' => EditDokumentasiKegiatan::route('/{record}/edit'),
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
