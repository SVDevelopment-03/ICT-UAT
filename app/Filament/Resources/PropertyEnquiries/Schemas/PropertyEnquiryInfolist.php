<?php

namespace App\Filament\Resources\PropertyEnquiries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;

class PropertyEnquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                // 🔹 Property Info
                ComponentsSection::make('Property Details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('property.name_en')
                            ->label('Property'),

                        TextEntry::make('enquiry_type')
                            ->label('Enquiry Type'),

                        // TextEntry::make('priority')
                        //     ->badge(),

                        TextEntry::make('status')
                            ->badge()
                            ->colors([
                                'primary' => 'New',
                                'warning' => 'In Progress',
                                'success' => 'Closed',
                            ]),
                    ]),

                // 🔹 Customer Info
                ComponentsSection::make('Customer Details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('requester_name')
                            ->label('Name'),

                        TextEntry::make('email')
                            ->label('Email'),

                        TextEntry::make('phone')
                            ->label('Phone'),

                        TextEntry::make('source')
                            ->label('Source'),

                        TextEntry::make('created_at')
                            ->dateTime()
                            ->label('Created At'),

                    ]),



                // 🔹 Message
                ComponentsSection::make('Message')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('subject')
                            ->label('Subject'),

                        TextEntry::make('description'),
                    ]),
            ]);
    }
}
