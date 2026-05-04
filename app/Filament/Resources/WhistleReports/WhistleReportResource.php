<?php

namespace App\Filament\Resources\WhistleReports;

use App\Filament\Resources\WhistleReports\Pages\CreateWhistleReport;
use App\Filament\Resources\WhistleReports\Pages\EditWhistleReport;
use App\Filament\Resources\WhistleReports\Pages\ListWhistleReports;
use App\Filament\Resources\WhistleReports\Pages\ViewWhistleReport;
use App\Filament\Resources\WhistleReports\Schemas\WhistleReportForm;
use App\Filament\Resources\WhistleReports\Schemas\WhistleReportInfolist;
use App\Filament\Resources\WhistleReports\Tables\WhistleReportsTable;
use App\Models\WhistleReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WhistleReportResource extends Resource
{
    protected static ?string $model = WhistleReport::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Administration';
    protected static ?string $navigationLabel = 'Whistle Reports';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return WhistleReportForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WhistleReportInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WhistleReportsTable::configure($table);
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
            'index' => ListWhistleReports::route('/'),
            'create' => CreateWhistleReport::route('/create'),
            'view' => ViewWhistleReport::route('/{record}'),
            'edit' => EditWhistleReport::route('/{record}/edit'),
        ];
    }
}
