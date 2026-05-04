<?php

namespace App\Filament\Pages;

use App\Settings\SiteSettings;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string | UnitEnum | null $navigationGroup = 'Administration';
    protected static ?string $navigationLabel = 'Site Settings';
    public static function canAccess(): bool
    {
        // Replace 'Super Admin' with the exact name of your role
        return auth()->user() && auth()->user()->hasRole('super_admin');
    }


    protected static string $settings = SiteSettings::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([

            // ✅ GENERAL
            ComponentsSection::make('General Settings')
                ->schema([

                    CuratorPicker::make('logo')
                        ->label('Site Logo')
                        ->buttonLabel('Select Logo')
                        ->constrained()
                        ->listDisplay(false),

                    CuratorPicker::make('favicon')
                        ->label('Site Favicon')
                        ->buttonLabel('Select Favicon')
                        ->constrained()
                        ->listDisplay(false),
                    TextInput::make('site_name_en')
                        ->label('Site Name (EN)')
                        ->required(),

                    TextInput::make('site_name_ar')
                        ->label('Site Name (AR)')
                        ->required(),

                ])
                ->columns(1),

            // ✅ FOOTER CONTENT
            ComponentsSection::make('Footer Content')
                ->schema([

                    Textarea::make('footer_about_en')
                        ->label('Footer About (EN)')
                        ->rows(3),

                    Textarea::make('footer_about_ar')
                        ->label('Footer About (AR)')
                        ->rows(3),

                    Textarea::make('copyright_en')
                        ->label('Copyright (EN)')
                        ->rows(2),

                    Textarea::make('copyright_ar')
                        ->label('Copyright (AR)')
                        ->rows(2),

                ])
                ->columns(1),

            // ✅ CONTACT
            ComponentsSection::make('Contact Information')
                ->schema([

                    Textarea::make('contact_address_en')
                        ->label('Company Address (EN)')
                        ->rows(2),

                    Textarea::make('contact_address_ar')
                        ->label('Company Address (AR)')
                        ->rows(2),

                    TextInput::make('phone')->tel()
                        ->label("Phone Number"),

                    TextInput::make('whatsapp')->tel()
                        ->label("Whatsapp Number"),

                    TextInput::make('email')->email()
                        ->label("Email Address"),

                ])
                ->columns(1),

            // ✅ SOCIAL LINKS
            ComponentsSection::make('Social Links')
                ->schema([

                    Repeater::make('social_links')
                        ->schema([
                            TextInput::make('name')->required(),
                            TextInput::make('url')->url()->required(),

                        ])
                        ->columns(2)
                        ->addActionLabel('Add Social Link')
                        ->collapsible(),

                ]),

            // ✅ EMAIL RECIPIENTS
            ComponentsSection::make('Email Recipients')
                ->schema([

                    TextInput::make('property_recipients')
                        ->label('Property Enquiry Recipients')
                        ->helperText('Comma separated emails'),

                    TextInput::make('event_recipients')
                        ->label('Event Recipients'),

                    TextInput::make('subscriber_recipients')
                        ->label('Subscriber Recipients'),

                    TextInput::make('career_recipients')
                        ->label('Career Recipients'),

                    TextInput::make('contact_form_recipients')
                        ->label('Contact Form Recipients'),

                    TextInput::make('whistle_blower_recipients')
                        ->label('Whistle Blower Recipients'),

                ])
                ->columns(1),

            // ✅ CUSTOM SCRIPTS
            ComponentsSection::make('Custom Scripts')
                ->schema([

                    CodeEditor::make('header_code')
                        ->helperText('Inside <head>'),

                    CodeEditor::make('body_code')

                        ->helperText('After <body>'),

                    CodeEditor::make('footer_code')

                        ->helperText('Before </body>'),

                ]),

            // ✅ EXTRA SETTINGS
            ComponentsSection::make('Additional Settings')
                ->schema([

                    Textarea::make('working_hours'),

                    Textarea::make('google_map_code')
                        ->label('Google Map Embed Code'),

                    TextInput::make('google_play_url')->url(),

                    TextInput::make('app_store_url')->url(),

                ])
                ->columns(1),

        ]);
    }
}
