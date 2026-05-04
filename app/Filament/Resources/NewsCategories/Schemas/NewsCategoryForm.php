<?php

namespace App\Filament\Resources\NewsCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class NewsCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('name')->tabs([
                    Tab::make('EN')->schema([
                        TextInput::make('name.en')->label("EN"),
                    ]),
                    Tab::make('AR')->schema([
                        TextInput::make('name.ar')->extraAttributes(['dir' => 'rtl'])->label("AR"),
                    ]),
                ]),
            ]);
    }
}
