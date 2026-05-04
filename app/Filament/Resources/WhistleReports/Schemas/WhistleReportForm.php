<?php

namespace App\Filament\Resources\WhistleReports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class WhistleReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('reference_no')
                    ->disabled(),

                Toggle::make('is_anonymous')
                    ->disabled(),

                TextInput::make('first_name')
                    ->disabled(),

                TextInput::make('last_name')
                    ->disabled(),

                TextInput::make('phone')
                    ->tel()
                    ->disabled(),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->disabled(),

                Textarea::make('violator_types')
                    ->formatStateUsing(
                        fn($state) =>
                        is_array($state) ? implode(', ', $state) : $state
                    )
                    ->columnSpanFull()
                    ->disabled(),

                TextInput::make('violator_names')
                    ->disabled(),

                Textarea::make('allegation_types')
                    ->formatStateUsing(
                        fn($state) =>
                        is_array($state) ? implode(', ', $state) : $state
                    )
                    ->columnSpanFull()
                    ->disabled(),

                DatePicker::make('incident_date')
                    ->disabled(),

                TextInput::make('how_found')
                    ->disabled(),

                Textarea::make('description')
                    ->columnSpanFull()
                    ->disabled(),

                FileUpload::make('attachment')
                    ->disk('public')
                    ->directory('whistleblower')
                    ->downloadable()
                    ->disabled(),

                // ✅ ONLY THIS IS EDITABLE
                Select::make('status')
                    ->options([
                        'submitted' => 'Submitted',
                        'under_review' => 'Under review',
                        'resolved' => 'Resolved',
                        'rejected' => 'Rejected',
                    ])
                    ->required(),
            ]);
    }
}
