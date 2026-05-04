<?php

namespace App\Filament\Resources\News\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            /* ===============================
             | TRANSLATIONS
             |===============================*/
            Tabs::make('Translations')
                ->columnSpanFull()
                ->tabs([

                    Tab::make('English')
                        ->schema([
                            TextInput::make('title.en')
                                ->label('Title (EN)')
                                ->required()
                                ->live(onBlur: true) // Updates the state when you leave the field (or use ->live() for every keystroke)
                                ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                            RichEditor::make('content.en')
                                ->label('Content (EN)')
                                ->required(),

                            TextInput::make('meta_title.en')
                                ->label('Meta Title (EN)'),

                            Textarea::make('meta_description.en')
                                ->label('Meta Description (EN)')
                                ->rows(3),
                        ]),

                    Tab::make('Arabic')
                        ->schema([
                            TextInput::make('title.ar')
                                ->label('Title (AR)')
                                ->required()
                                ->extraAttributes(['dir' => 'rtl']),

                            RichEditor::make('content.ar')
                                ->label('Content (AR)')
                                ->required()
                                ->extraAttributes(['dir' => 'rtl']),

                            TextInput::make('meta_title.ar')
                                ->label('Meta Title (AR)')
                                ->extraAttributes(['dir' => 'rtl']),

                            Textarea::make('meta_description.ar')
                                ->label('Meta Description (AR)')
                                ->rows(3)
                                ->extraAttributes(['dir' => 'rtl']),

                            TextInput::make('meta_keywords'),
                            Textarea::make('schema'),
                        ]),
                ]),

            /* ===============================
             | BASIC INFO
             |===============================*/
            TextInput::make('slug')
                ->label('Slug'),

            Select::make('news_category_id')
                ->label('Category')
                ->relationship('category', 'name->en')
                ->searchable()
                ->preload()
                ->required(),

            /* ===============================
             | MEDIA
             |===============================*/
            // FileUpload::make('featured_image')
            //     ->label('Featured Image')
            //     ->image()
            //     ->disk('public')
            //     ->visibility('public')
            //     ->directory('news')
            //     ->openable()
            //     ->downloadable()
            //     ->imageResizeTargetWidth(1200)
            //     ->imageResizeTargetHeight(800)
            //     ->saveUploadedFileUsing(function ($file) {

            //         $manager = new ImageManager(new Driver());

            //         $image = $manager
            //             ->read($file->getRealPath())
            //             ->scale(width: 1200)
            //             ->toWebp(quality: 90);

            //         $filename = Str::uuid() . '.webp';
            //         $path = 'news/' . $filename; // FIXED PATH

            //         Storage::disk('public')->put($path, (string) $image);

            //         return $path;
            //     })
            //     ->columnSpanFull(),

            CuratorPicker::make('featuredImage') // Matches the method name in your Model
                ->label('Featured Image')
                ->relationship('featuredImage', 'id')
                ->required()
                ->constrained(true)
                ->listDisplay(false),

            FileUpload::make('pdf_attachments')
                ->label('Brochure (PDF)')
                ->acceptedFileTypes(['application/pdf'])
                ->directory('news/brochures')
                ->disk('public')
                ->downloadable()
                ->openable()
                ->columnSpanFull(),

            /* ===============================
             | STATUS (Approval Safe)
             |===============================*/
            Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'pending' => 'Pending Approval',
                    'published' => 'Published',
                ])
                ->disabled(
                    fn($record) =>
                    $record?->approval?->status === 'pending'
                        || $record?->approval?->status === 'approved'
                )
                ->required(),

            DateTimePicker::make('published_at')
                ->label('Published At')
                ->disabled()
                ->visible(
                    fn($record) =>
                    $record?->status === 'published'
                )
                ->dehydrated(),

            /* ===============================
             | APPROVAL STATUS DISPLAY
             |===============================*/
            TextInput::make('approval_status')
                ->label('Approval Status')
                ->formatStateUsing(
                    fn($state, $record) =>
                    $record?->approval
                        ? ucfirst($record->approval->status)
                        : 'Draft'
                )
                ->disabled()
                ->dehydrated(false),

            /* ===============================
             | KEY HIGHLIGHTS
             |===============================*/
            Repeater::make('key_highlights')
                ->label('Key Highlights')
                ->schema([
                    Tabs::make('Languages')
                        ->tabs([
                            Tab::make('English')
                                ->schema([
                                    Textarea::make('en')
                                        ->label('Highlight (EN)')
                                        ->rows(2),
                                ]),
                            Tab::make('Arabic')
                                ->schema([
                                    Textarea::make('ar')
                                        ->label('Highlight (AR)')
                                        ->rows(2),
                                ]),
                        ]),
                ])
                ->addActionLabel('Add Highlight')
                ->reorderable()
                ->collapsible()
                ->columnSpanFull(),
        ]);
    }
}
