<?php

namespace App\Filament\Resources\PropertyManagers;

use App\Filament\Resources\PropertyManagers\Pages\CreatePropertyManagers;
use App\Filament\Resources\PropertyManagers\Pages\EditPropertyManagers;
use App\Filament\Resources\PropertyManagers\Pages\ListPropertyManagers;
use App\Filament\Resources\PropertyManagers\Schemas\PropertyManagersForm;
use App\Filament\Resources\PropertyManagers\Tables\PropertyManagersTable;
use App\Models\PropertyManagers;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PropertyManagersResource extends Resource
{
    protected static ?string $model = PropertyManagers::class;
    // protected static string | UnitEnum | null $navigationGroup = 'Properties';
    // protected static ?int $navigationSort = 5;

    protected static string | UnitEnum | null $navigationGroup = 'Content Management';
    protected static ?string $navigationParentItem = "Properties";
    protected static ?string $navigationLabel = 'Properties Managers';
    protected static ?int $navigationSort = 5;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocument;

    public static function form(Schema $schema): Schema
    {
        return PropertyManagersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertyManagersTable::configure($table);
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
            'index' => ListPropertyManagers::route('/'),
            'create' => CreatePropertyManagers::route('/create'),
            'edit' => EditPropertyManagers::route('/{record}/edit'),
        ];
    }
}
