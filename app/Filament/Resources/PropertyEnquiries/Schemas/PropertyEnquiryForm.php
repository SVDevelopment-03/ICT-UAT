<?php

namespace App\Filament\Resources\PropertyEnquiries\Schemas;

use App\Models\User;
use App\Models\Property;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PropertyEnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // better layout
            ->components([

                Section::make('CRM Actions')
                    ->columns(2)
                    ->schema([



                        Select::make('status')
                            ->options([
                                'New' => 'New',
                                'In Progress' => 'In Progress',
                                'Closed' => 'Closed',
                            ])
                            ->required()
                            ->disabled(function ($record) {
                                $user = auth()->user();

                                // Super admin can always edit
                                if ($user->hasRole('super_admin')) {
                                    return false;
                                }

                                // Only assigned user can edit
                                return $record && $record->assigned_to !== $user->id;
                            }),

                        // 🔹 Assign To (Filtered by Permission)
                        Select::make('assigned_to')
                            ->label('Assign To')
                            ->relationship(
                                name: 'assignee',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query) {
                                    $query->whereHas('roles.permissions', function ($q) {
                                        $q->whereIn('name', [
                                            'ViewAny:PropertyEnquiry',
                                            'View:PropertyEnquiry',
                                            'Update:PropertyEnquiry',
                                        ]);
                                    });
                                }
                            )
                            ->disabled(function ($record) {
                                return $record && $record->assigned_to === auth()->id();
                            })
                            ->searchable()
                            ->preload(),
                    ])
                    ->columnSpanFull(),
                // 🔹 Property (Show Name instead of ID)
                Select::make('property_id')
                    ->label('Property')
                    ->relationship('property', 'name_en')
                    ->disabled() // not editable
                    ->dehydrated(false), // prevent saving

                // 🔹 Enquiry Details (READ ONLY)
                TextInput::make('enquiry_type')
                    ->disabled(),

                TextInput::make('requester_name')
                    ->disabled(),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->disabled(),

                TextInput::make('phone')
                    ->tel()
                    ->disabled(),

                TextInput::make('source')
                    ->default('Website')
                    ->disabled(),

                TextInput::make('subject')
                    ->disabled()
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->disabled()
                    ->columnSpanFull(),


            ]);
    }
}
