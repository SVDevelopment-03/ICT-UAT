<?php

namespace App\Filament\Resources\Delegations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Schema;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DelegationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // FROM USER (Auto set to logged in user)
                Select::make('from_user_id')
                    ->label('From User')
                    ->default(fn() => Auth::id())
                    ->disabled()
                    ->dehydrated()
                    ->relationship('fromUser', 'name')
                    ->required(),

                // Select::make('to_user_id')
                //     ->label('Delegate To')
                //     ->options(function () {

                //         $currentUser = Auth::user();

                //         if (! $currentUser) {
                //             return [];
                //         }

                //         // Get logged in user's first role
                //         $role = $currentUser->roles()->first();

                //         if (! $role) {
                //             return [];
                //         }

                //         // Get other users with same role
                //         return User::role($role->name)
                //             ->where('id', '!=', $currentUser->id)
                //             ->pluck('name', 'id');
                //     })
                //     ->searchable()
                //     ->required(),

                Select::make('to_user_id')
                    ->label('Delegate To')

                    ->options(function () {

                        $currentUser = Auth::user();

                        if (! $currentUser) {
                            return [];
                        }

                        $role = $currentUser->roles()->first();

                        if (! $role) {
                            return [];
                        }

                        return User::role($role->name)
                            ->where('id', '!=', $currentUser->id)
                            ->pluck('name', 'id');
                    })

                    ->getOptionLabelUsing(function ($value) {
                        return User::find($value)?->name;
                    })

                    ->searchable()
                    ->required(),
                Select::make('module')
                    ->label('Module')
                    ->options(function () {

                        $user = Auth::user();
                        if (! $user) return [];

                        $allModules = [
                            'property' => 'Property',
                            'event'    => 'Event',
                            'news'     => 'News',
                            'career'   => 'Career',
                        ];

                        $allowed = [];

                        foreach ($allModules as $key => $label) {
                            if ($user->hasPermissionTo("Update:{$label}")) {
                                $allowed[$key] = $label;
                            }
                        }

                        return $allowed;
                    })

                    ->multiple()   // ❗ ALWAYS MULTIPLE

                    ->dehydrateStateUsing(function ($state) {

                        // convert single selection → array
                        if (is_string($state)) {
                            return [$state];
                        }

                        return $state ?? [];
                    })

                    ->afterStateHydrated(function ($component, $state) {

                        // when editing record
                        if (is_string($state)) {
                            $component->state([$state]);
                        }
                    })

                    ->required(),



                DatePicker::make('start_date')
                    ->required()
                    ->minDate(now()->startOfDay()),

                DatePicker::make('end_date')
                    ->required()
                    ->minDate(now()->startOfDay()),

                Textarea::make('reason')
                    ->label('Delegation Reason')
                    ->rows(3)
                    ->placeholder('Why are you delegating this module access?')
                    ->maxLength(500)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
