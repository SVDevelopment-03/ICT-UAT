<?php

namespace App\Filament\Resources\JobLocations;

use App\Filament\Resources\JobLocations\Pages\CreateJobLocation;
use App\Filament\Resources\JobLocations\Pages\EditJobLocation;
use App\Filament\Resources\JobLocations\Pages\ListJobLocations;
use App\Filament\Resources\JobLocations\Schemas\JobLocationForm;
use App\Filament\Resources\JobLocations\Tables\JobLocationsTable;
use App\Models\JobLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JobLocationResource extends Resource
{
    protected static ?string $model = JobLocation::class;
    // protected static string | UnitEnum | null $navigationGroup = 'Careers / HR';
    // protected static ?int $navigationSort = 3;

    protected static string | UnitEnum | null $navigationGroup = 'Content Management';
    protected static ?string $navigationParentItem = "Careers";
    protected static ?string $navigationLabel = 'Job Location';
    protected static ?int $navigationSort = 2;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JobLocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobLocationsTable::configure($table);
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
            'index' => ListJobLocations::route('/'),
            'create' => CreateJobLocation::route('/create'),
            'edit' => EditJobLocation::route('/{record}/edit'),
        ];
    }
}
