<?php

namespace App\Filament\Resources\PropertyDevelopers;

use App\Filament\Resources\PropertyDevelopers\Pages\CreatePropertyDevelopers;
use App\Filament\Resources\PropertyDevelopers\Pages\EditPropertyDevelopers;
use App\Filament\Resources\PropertyDevelopers\Pages\ListPropertyDevelopers;
use App\Filament\Resources\PropertyDevelopers\Schemas\PropertyDevelopersForm;
use App\Filament\Resources\PropertyDevelopers\Tables\PropertyDevelopersTable;
use App\Models\PropertyDevelopers;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PropertyDevelopersResource extends Resource
{
    protected static ?string $model = PropertyDevelopers::class;
    // protected static string | UnitEnum | null $navigationGroup = 'Properties';
    // protected static ?int $navigationSort = 4;


    protected static string | UnitEnum | null $navigationGroup = 'Content Management';
    protected static ?string $navigationParentItem = "Properties";
    protected static ?string $navigationLabel = 'Properties Developers';
    protected static ?int $navigationSort = 4;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowDownOnSquare;

    public static function form(Schema $schema): Schema
    {
        return PropertyDevelopersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertyDevelopersTable::configure($table);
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
            'index' => ListPropertyDevelopers::route('/'),
            'create' => CreatePropertyDevelopers::route('/create'),
            'edit' => EditPropertyDevelopers::route('/{record}/edit'),
        ];
    }
}
