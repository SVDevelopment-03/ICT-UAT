<?php

namespace App\Filament\Resources\Delegations;

use App\Filament\Resources\Delegations\Pages\CreateDelegation;
use App\Filament\Resources\Delegations\Pages\EditDelegation;
use App\Filament\Resources\Delegations\Pages\ListDelegations;
use App\Filament\Resources\Delegations\Schemas\DelegationForm;
use App\Filament\Resources\Delegations\Tables\DelegationsTable;
use App\Models\Delegation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DelegationResource extends Resource
{


    protected static string | UnitEnum | null $navigationGroup = 'Governance';
    protected static ?string $navigationLabel = 'Delegations';
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DelegationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DelegationsTable::configure($table);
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
            'index' => ListDelegations::route('/'),
            'create' => CreateDelegation::route('/create'),
            'edit' => EditDelegation::route('/{record}/edit'),
        ];
    }

    // 🔒 Role-based filtering
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = Auth::user();

        if (! $user) {
            return $query;
        }

        // Super Admin sees all
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        $role = $user->roles()->first();

        if (! $role) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('fromUser.roles', function ($q) use ($role) {
            $q->where('name', $role->name);
        });
    }
}
