<?php

namespace App\Filament\Resources\Pages\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Forms\Components\RichEditor;


class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Page')
                ->tabs([

                    /* =====================
* 🔹 BASIC
* ===================== */
                    Tab::make('Basic')
                        ->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('slug')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),

                            Select::make('template')
                                ->options([
                                    'home'       => 'Home Page',
                                    'about'      => 'About Page',
                                    'contact'    => 'Contact Page',
                                    'careers'    => 'Careers Page',
                                    'news'       => 'News Page',
                                    'properties' => 'Properties Page',
                                    'events' => 'Events Page',
                                    'whistle' => 'Whistleblowing',
                                    'disclaimer' => 'Disclaimer',
                                    'privacy' => 'Privacy Policy',
                                    'terms' => 'Terms and Condition',
                                    'default'    => 'Default Page',
                                ])
                                ->default('default')
                                ->required(),

                            Select::make('status')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Published',
                                ])
                                ->default('draft')
                                ->required(),
                        ]),

                    /* =====================
* 🔹 SEO
* ===================== */
                    Tab::make('SEO')
                        ->schema([
                            Tabs::make('SEO Languages')
                                ->tabs([

                                    Tab::make('English')
                                        ->schema([
                                            TextInput::make('meta_title.en')
                                                ->label('Meta Title (EN)')
                                                ->maxLength(255),

                                            Textarea::make('meta_description.en')
                                                ->label('Meta Description (EN)')
                                                ->rows(3),
                                        ]),

                                    Tab::make('Arabic')
                                        ->schema([
                                            TextInput::make('meta_title.ar')
                                                ->label('Meta Title (AR)')
                                                ->maxLength(255),

                                            Textarea::make('meta_description.ar')
                                                ->label('Meta Description (AR)')
                                                ->rows(3),
                                        ]),
                                ]),

                            TextInput::make('meta_keywords')
                                ->label('Meta Keywords'),
                        ]),

                    /* =====================
* 🔹 CONTENT
* ===================== */
                    Tab::make('Content')
                        ->schema([
                            Builder::make('content')
                                ->default([])
                                ->blocks([

                                    Block::make('brochures')
                                        ->label('Brochure Block')
                                        ->icon('heroicon-o-document-text')
                                        ->schema([

                                            Tabs::make('Content')
                                                ->tabs([

                                                    Tab::make('English')
                                                        ->schema([




                                                            FileUpload::make('company_profile_file')
                                                                ->label('Company Profile PDF')
                                                                ->acceptedFileTypes(['application/pdf'])
                                                                ->directory('brochures')
                                                                ->disk('public')
                                                                ->openable()
                                                                ->previewable(),


                                                            FileUpload::make('sustainability_file')
                                                                ->label('Sustainability Report PDF')
                                                                ->acceptedFileTypes(['application/pdf'])
                                                                ->directory('brochures')
                                                                ->disk('public')
                                                                ->openable()
                                                                ->previewable(),



                                                            FileUpload::make('corporate_file')
                                                                ->label('Corporate Brochure PDF')
                                                                ->acceptedFileTypes(['application/pdf'])
                                                                ->directory('brochures')
                                                                ->disk('public')
                                                                ->openable()
                                                                ->previewable(),
                                                        ]),


                                                ]),
                                        ]),


                                    // ✅ WHO WE ARE
                                    Block::make('who_we_are')
                                        ->label('Who We Are Block')
                                        ->icon('heroicon-o-user-group')
                                        ->schema([

                                            CuratorPicker::make('icon')
                                                ->label('Icon Image')
                                                ->required(),

                                            Tabs::make('Content')
                                                ->tabs([

                                                    Tab::make('English')
                                                        ->schema([
                                                            TextInput::make('label.en')->label("Sub Heading")->required(),
                                                            TextInput::make('title.en')->label("Heading")->required(),
                                                            Textarea::make('description.en')->label("Descriptions")->required(),
                                                        ]),

                                                    Tab::make('Arabic')
                                                        ->schema([
                                                            TextInput::make('label.ar')->label("Sub Heading")->required(),
                                                            TextInput::make('title.ar')->label("Heading")->required(),
                                                            Textarea::make('description.ar')->label("Descriptions")->required(),
                                                        ]),
                                                ]),
                                        ]),

                                    Block::make('mission_vision')
                                        ->label('Mission & Vision Block')
                                        ->icon('heroicon-o-light-bulb')
                                        ->schema([

                                            CuratorPicker::make('image')
                                                ->label('Section Image')
                                                ->required(),

                                            Tabs::make('Content')
                                                ->tabs([

                                                    // ================= MISSION =================
                                                    Tab::make('Mission')
                                                        ->schema([

                                                            Tabs::make('Mission Languages')
                                                                ->tabs([

                                                                    Tab::make('English')
                                                                        ->schema([
                                                                            TextInput::make('mission.label.en')->label('Sub Heading')->required(),
                                                                            TextInput::make('mission.title.en')->label('Heading')->required(),
                                                                            Textarea::make('mission.description.en')->label('Description')->required(),
                                                                        ]),

                                                                    Tab::make('Arabic')
                                                                        ->schema([
                                                                            TextInput::make('mission.label.ar')->label('Sub Heading')->required(),
                                                                            TextInput::make('mission.title.ar')->label('Heading')->required(),
                                                                            Textarea::make('mission.description.ar')->label('Description')->required(),
                                                                        ]),
                                                                ]),
                                                        ]),

                                                    // ================= VISION =================
                                                    Tab::make('Vision')
                                                        ->schema([

                                                            Tabs::make('Vision Languages')
                                                                ->tabs([

                                                                    Tab::make('English')
                                                                        ->schema([
                                                                            TextInput::make('vision.label.en')->label('Sub Heading')->required(),
                                                                            TextInput::make('vision.title.en')->label('Heading')->required(),
                                                                            Textarea::make('vision.description.en')->label('Description')->required(),
                                                                        ]),

                                                                    Tab::make('Arabic')
                                                                        ->schema([
                                                                            TextInput::make('vision.label.ar')->label('Sub Heading')->required(),
                                                                            TextInput::make('vision.title.ar')->label('Heading')->required(),
                                                                            Textarea::make('vision.description.ar')->label('Description')->required(),
                                                                        ]),
                                                                ]),
                                                        ]),
                                                ]),
                                        ]),

                                    Block::make('features_grid')
                                        ->label('About Us Features Grid + Image')
                                        ->icon('heroicon-o-squares-2x2')
                                        ->schema([

                                            CuratorPicker::make('image')
                                                ->label('Right Image')
                                                ->required(),


                                            Repeater::make('cards')
                                                ->label('Cards')
                                                ->minItems(1)
                                                ->maxItems(4)
                                                ->schema([

                                                    Tabs::make('Card Content')
                                                        ->tabs([

                                                            Tab::make('English')
                                                                ->schema([
                                                                    TextInput::make('text.en')
                                                                        ->label('Text (EN)')
                                                                        ->required(),
                                                                ]),

                                                            Tab::make('Arabic')
                                                                ->schema([
                                                                    TextInput::make('text.ar')
                                                                        ->label('Text (AR)')
                                                                        ->required(),
                                                                ]),
                                                        ]),


                                                ])
                                                ->columns(1)
                                                ->required(),

                                        ]),


                                    Block::make('hero')
                                        ->label('Hero Section')
                                        ->icon('heroicon-o-play-circle')
                                        ->schema([

                                            Tabs::make('Hero Content')
                                                ->tabs([

                                                    /* =====================
* 🔹 TEXT (EN / AR)
* ===================== */
                                                    Tab::make('Text')
                                                        ->schema([
                                                            Tabs::make('Languages')
                                                                ->tabs([

                                                                    Tab::make('English')
                                                                        ->schema([
                                                                            TextInput::make('hero_title.en')
                                                                                ->label('Hero Title (EN)')
                                                                                ->required(),

                                                                            Textarea::make('hero_small_text.en')
                                                                                ->label('Small Video Text (EN)')
                                                                                ->rows(3),
                                                                        ]),

                                                                    Tab::make('Arabic')
                                                                        ->schema([
                                                                            TextInput::make('hero_title.ar')
                                                                                ->label('Hero Title (AR)')
                                                                                ->required(),

                                                                            Textarea::make('hero_small_text.ar')
                                                                                ->label('Small Video Text (AR)')
                                                                                ->rows(3),
                                                                        ]),
                                                                ]),
                                                        ]),

                                                    /* =====================
* 🔹 MEDIA
* ===================== */
                                                    Tab::make('Media')
                                                        ->schema([
                                                            FileUpload::make('hero_background_video')
                                                                ->label('Hero Background Video')
                                                                ->directory('pages/hero/videos')
                                                                ->disk('public')
                                                                ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                                                ->maxSize(102400) // 100MB
                                                                ->preserveFilenames(),


                                                            FileUpload::make('hero_small_video')
                                                                ->label('Hero Small Video')
                                                                ->directory('pages/videos')
                                                                ->disk('public')
                                                                ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                                                ->maxSize(51200) // 50MB
                                                                ->preserveFilenames(),

                                                            FileUpload::make('hero_small_video_cover')
                                                                ->label('Small Video Cover Image')
                                                                ->image()
                                                                ->maxSize(5120)
                                                                ->disk('public')
                                                                ->preserveFilenames()
                                                                ->downloadable()
                                                                ->visibility('public')
                                                                ->directory('pages/images')
                                                                ->openable(),
                                                        ]),

                                                    /* =====================
* 🔹 CTA
* ===================== */
                                                    Tab::make('CTA')

                                                        ->schema([
                                                            Tabs::make('CTA Languages')
                                                                ->tabs([

                                                                    Tab::make('English')
                                                                        ->schema([
                                                                            TextInput::make('cta_text.en')
                                                                                ->label('CTA Text (EN)')
                                                                                ->required(),

                                                                            TextInput::make('cta_link.en')
                                                                                ->label('CTA Link (EN)')
                                                                                ->url()
                                                                                ->required(),
                                                                        ]),

                                                                    Tab::make('Arabic')
                                                                        ->schema([
                                                                            TextInput::make('cta_text.ar')
                                                                                ->label('CTA Text (AR)'),

                                                                            TextInput::make('cta_link.ar')
                                                                                ->label('CTA Link (AR)')
                                                                                ->url(),
                                                                        ]),
                                                                ]),
                                                        ]),


                                                ]),
                                        ]),
                                    /* =====================
* 🔹 CONTENT BLOCK
* ===================== */
                                    Block::make('content_block')
                                        ->label('Content Block')
                                        ->icon('heroicon-o-document-text')
                                        ->schema([
                                            Tabs::make('Content Block')
                                                ->tabs([
                                                    Tab::make('English')
                                                        ->schema([
                                                            RichEditor::make('content_block_text.en')
                                                                ->label('Content (EN)')
                                                                ->required(),
                                                        ]),
                                                    Tab::make('Arabic')
                                                        ->schema([
                                                            RichEditor::make('content_block_text.ar')
                                                                ->label('Content (AR)')
                                                                ->required(),
                                                        ]),
                                                ]),

                                        ]),


                                ])















                                ->columnSpanFull(),











                        ]),

                ])
                ->columnSpanFull(),
        ]);
    }
}
