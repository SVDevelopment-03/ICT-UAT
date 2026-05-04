<?php

namespace App\Filament\Resources\JobTypes;

use App\Filament\Resources\JobTypes\Pages\CreateJobType;
use App\Filament\Resources\JobTypes\Pages\EditJobType;
use App\Filament\Resources\JobTypes\Pages\ListJobTypes;
use App\Filament\Resources\JobTypes\Schemas\JobTypeForm;
use App\Filament\Resources\JobTypes\Tables\JobTypesTable;
use App\Models\JobType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JobTypeResource extends Resource
{
    protected static ?string $model = JobType::class;

    // protected static string | UnitEnum | null $navigationGroup = 'Careers / HR';
    // protected static ?int $navigationSort = 4;
    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Content Management';
    protected static ?string $navigationParentItem = "Careers";
    protected static ?string $navigationLabel = 'Job Type';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return JobTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobTypesTable::configure($table);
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
            'index' => ListJobTypes::route('/'),
            'create' => CreateJobType::route('/create'),
            'edit' => EditJobType::route('/{record}/edit'),
        ];
    }
}
