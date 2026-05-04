<?php

namespace App\Filament\Resources\PropertyEnquiries;

use App\Filament\Resources\PropertyEnquiries\Pages\CreatePropertyEnquiry;
use App\Filament\Resources\PropertyEnquiries\Pages\EditPropertyEnquiry;
use App\Filament\Resources\PropertyEnquiries\Pages\ListPropertyEnquiries;
use App\Filament\Resources\PropertyEnquiries\Pages\ViewPropertyEnquiry;
use App\Filament\Resources\PropertyEnquiries\Schemas\PropertyEnquiryForm;
use App\Filament\Resources\PropertyEnquiries\Schemas\PropertyEnquiryInfolist;
use App\Filament\Resources\PropertyEnquiries\Tables\PropertyEnquiriesTable;
use App\Models\PropertyEnquiry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PropertyEnquiryResource extends Resource
{
    protected static ?string $model = PropertyEnquiry::class;


    protected static string | UnitEnum | null $navigationGroup = 'Enquiry & CRM';
    protected static ?string $navigationLabel = 'Property Enquiry CRM';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PropertyEnquiryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PropertyEnquiryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertyEnquiriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        // Super admin → see all
        if ($user->hasRole('super_admin')) {
            return parent::getEloquentQuery();
        }

        // Manager → see all (IMPORTANT: adjust this if needed)
        if ($user->hasRole('Property Manager')) {
            return parent::getEloquentQuery();
        }

        // Everyone else → ONLY assigned leads
        return parent::getEloquentQuery()
            ->where('assigned_to', $user->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPropertyEnquiries::route('/'),
            'create' => CreatePropertyEnquiry::route('/create'),
            'view' => ViewPropertyEnquiry::route('/{record}'),
            'edit' => EditPropertyEnquiry::route('/{record}/edit'),
        ];
    }
}
