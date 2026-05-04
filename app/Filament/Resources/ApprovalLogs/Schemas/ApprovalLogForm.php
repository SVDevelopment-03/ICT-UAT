<?php

namespace App\Filament\Resources\ApprovalLogs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ApprovalLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('approval_id')
                    ->relationship('approval', 'id')
                    ->required(),
                TextInput::make('action')
                    ->required(),
                TextInput::make('performed_by')
                    ->required()
                    ->numeric(),
                Textarea::make('remarks')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
