<?php

namespace App\Filament\Resources\IpAddresses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class IpAddressForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ip_address')
                    ->required(),
                Select::make('type')
                    ->options(['blacklist' => 'Blacklist', 'whitelist' => 'Whitelist'])
                    ->default('blacklist')
                    ->required(),
                Select::make('target')
                    ->options(['admin' => 'Admin', 'website' => 'Website', 'all' => 'All'])
                    ->default('all')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
                Textarea::make('label')
                    ->columnSpanFull(),
            ]);
    }
}
