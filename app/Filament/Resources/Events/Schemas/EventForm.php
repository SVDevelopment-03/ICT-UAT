<?php

namespace App\Filament\Resources\Events\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Filament\Forms\Components\CodeEditor;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Event Tabs')
                ->columnSpanFull()
                ->tabs([

                    /* =========================
                     | BASIC INFO
                     ========================= */
                    Tab::make('Basic Info')->schema([

                        Tabs::make('Title')->tabs([
                            Tab::make('Event Name (EN)')->schema([
                                TextInput::make('title.en')->required()->label("EN")
                                    ->live(onBlur: true) // Updates the state when you leave the field (or use ->live() for every keystroke)
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                            ]),
                            Tab::make('Event Name (AR)')->schema([
                                TextInput::make('title.ar')
                                    ->extraAttributes(['dir' => 'rtl'])->label("AR"),
                            ]),
                        ])->columnSpanFull(),

                        // FileUpload::make('featured_image')
                        //     ->image()
                        //     ->disk('public')
                        //     ->preserveFilenames()
                        //     ->downloadable()
                        //     ->visibility('public')
                        //     ->directory('events')
                        //     ->imageResizeTargetWidth(1200)
                        //     ->openable()
                        //     ->imageResizeTargetHeight(800)
                        //     ->saveUploadedFileUsing(function ($file) {

                        //         $manager = new ImageManager(new Driver());

                        //         $image = $manager
                        //             ->read($file->getRealPath())
                        //             ->scale(width: 1200)          // resize safely
                        //             ->toWebp(quality: 90);        // high quality WebP

                        //         $filename = Str::uuid() . '.webp';
                        //         $path = 'events' . $filename;

                        //         Storage::disk('public')->put($path, (string) $image);

                        //         return $path; // stored in DB
                        //     })
                        //     ->columnSpanFull(),

                        CuratorPicker::make('featuredImage') // Matches the method name in your Model
                            ->label('Featured Image')
                            ->relationship('featuredImage', 'id')
                            ->required()
                            ->constrained(true)
                            ->listDisplay(false),



                        CodeEditor::make('html_code')->label('Event HTML '),

                        TextInput::make('slug')->default(null),

                        Select::make('event_type_id')
                            ->label('Event Type')
                            ->relationship(
                                name: 'type',
                                titleAttribute: 'name->en'
                            )
                            ->required()
                            ->searchable()
                            ->preload(),


                        Tabs::make('Location')->tabs([
                            Tab::make('Location (EN)')->schema([
                                TextInput::make('location.en')->label("EN")->required(),
                            ]),
                            Tab::make('Location (AR)')->schema([
                                TextInput::make('location.ar')->label("AR")
                                    ->extraAttributes(['dir' => 'rtl'])
                                    ->required(),
                            ]),
                        ])->columnSpanFull(),

                        TextInput::make('map_url')
                            ->label('Google Map URL')
                            ->url()
                            ->placeholder('https://maps.google.com/...')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                    /* =========================
                     | CONTENT
                     ========================= */
                    Tab::make('Content')->schema([



                        Tabs::make('Event Overview Details')->tabs([
                            Tab::make('Event Details (EN)')->schema([
                                RichEditor::make('event_details.en')
                                    ->label("EN")
                                    ->required()
                                    ->extraAttributes(['style' => 'min-height:300px;']),

                            ]),
                            Tab::make('Event Details (AR)')->schema([
                                RichEditor::make('event_details.ar')
                                    ->label("AR")
                                    ->required()
                                    ->extraAttributes(['dir' => 'rtl', 'style' => 'min-height:300px;']),
                            ]),
                        ])->columnSpanFull(),






                        Tabs::make('Who Should Attend')->tabs([
                            Tab::make('EN')->schema([
                                Repeater::make('who_should_attend.en')
                                    ->label('Who Should Attend (EN)')
                                    ->schema([
                                        TextInput::make('value')
                                            ->placeholder('Enter attendee type')
                                            ->required(),
                                    ])
                                    ->minItems(0)
                                    ->addActionLabel('Add attendee')
                                    ->columnSpanFull(),
                            ]),

                            Tab::make('AR')->schema([
                                Repeater::make('who_should_attend.ar')
                                    ->label('Who Should Attend (AR)')
                                    ->schema([
                                        TextInput::make('value')
                                            ->placeholder('Enter attendee type')
                                            ->required()->extraAttributes(['dir' => 'rtl']),
                                    ])
                                    ->minItems(0)
                                    ->addActionLabel('Add attendee')
                                    ->columnSpanFull(),
                            ]),


                        ])->columnSpanFull(),


                        Repeater::make('agenda')
                            ->label('Agenda')
                            ->schema([

                                TimePicker::make('time')
                                    ->label('Time')
                                    ->required()
                                    ->seconds(false)
                                    ->format('h:i A'),

                                Tabs::make('Content')
                                    ->columnSpanFull()
                                    ->tabs([

                                        Tab::make('EN')
                                            ->schema([
                                                TextInput::make('en.title')
                                                    ->label('Title')
                                                    ->required(),

                                                Textarea::make('en.description')
                                                    ->label('Description')
                                                    ->rows(2),
                                            ])
                                            ->columns(1),

                                        Tab::make('AR')
                                            ->schema([
                                                TextInput::make('ar.title')
                                                    ->label('Title')
                                                    ->required()
                                                    ->extraAttributes(['dir' => 'rtl']),

                                                Textarea::make('ar.description')
                                                    ->label('Description')
                                                    ->rows(2)
                                                    ->extraAttributes(['dir' => 'rtl']),
                                            ])
                                            ->columns(1),
                                    ]),
                            ])
                            ->addActionLabel('Add Agenda Item')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn($state) => $state['en']['title'] ?? 'Agenda Item')
                            ->columnSpanFull(),

                    ]),


                    /* =========================
                     | SEO
                     ========================= */
                    Tab::make('SEO')->schema([

                        Tabs::make('Meta Title')->tabs([
                            Tab::make('Meta Title (EN)')->schema([
                                TextInput::make('meta_title.en'),
                            ]),
                            Tab::make('Meta Title (AR)')->schema([
                                TextInput::make('meta_title.ar')
                                    ->extraAttributes(['dir' => 'rtl']),
                            ]),
                        ])->columnSpanFull(),

                        Tabs::make('Meta Description')->tabs([
                            Tab::make('Meta Description (EN)')->schema([
                                Textarea::make('meta_description.en'),
                            ]),
                            Tab::make('Meta Description (AR)')->schema([
                                Textarea::make('meta_description.ar')
                                    ->extraAttributes(['dir' => 'rtl']),
                            ]),
                        ])->columnSpanFull(),

                        TextInput::make('meta_keywords'),
                        Textarea::make('schema'),
                    ]),

                    Tab::make('Schedule')->schema([

                        Grid::make(3)->schema([

                            DatePicker::make('event_date')
                                ->label('Event Date')
                                ->minDate(now())
                                ->required(),

                            TimePicker::make('start_time')
                                ->label('Start Time')
                                ->required()
                                ->seconds(false)
                                ->format('h:i A')
                                ->live(),

                            TimePicker::make('end_time')
                                ->label('End Time')
                                ->required()
                                ->seconds(false)
                                ->format('h:i A')
                                ->rule(function ($get) {

                                    $start = $get('start_time');
                                    $end   = $get('end_time');

                                    if (!$start || !$end) {
                                        return null;
                                    }

                                    return function ($attribute, $value, $fail) use ($start) {

                                        if (strtotime($value) <= strtotime($start)) {
                                            $fail('End time must be greater than Start time.');
                                        }
                                    };
                                }),
                        ]),

                    ]),


                    /* =========================
                     | SETTINGS
                     ========================= */
                    Tab::make('Settings')->schema([

                        TextInput::make('capacity')->numeric(),

                        // Select::make('event_status')
                        //     ->options([
                        //         'upcoming'  => 'Upcoming',
                        //         'ongoing'   => 'Ongoing',
                        //         'completed' => 'Completed',
                        //         'cancelled' => 'Cancelled',
                        //     ])
                        //     ->default('upcoming')
                        //     ->required(),

                        Toggle::make('is_active')
                            ->default(true)
                            ->required(),

                        /* =========================
                         | APPROVAL STATUS
                         ========================= */
                        // Select::make('status')
                        //     ->label('Publish Status')
                        //     ->options([
                        //         'draft' => 'Draft',
                        //         'pending' => 'Pending Approval',
                        //         'published' => 'Published',
                        //     ])
                        //     ->default('pending') // 🔥 IMPORTANT
                        //     ->disabled()         // 🔥 user cannot manually change
                        //     ->dehydrated()       // save value
                        //     ->required(),

                        // DateTimePicker::make('published_at')
                        //     ->label('Published At')
                        //     ->disabled()
                        //     ->visible(
                        //         fn($record) =>
                        //         $record?->status === 'published'
                        //     ),





                        // TextInput::make('approval_status')
                        //     ->label('Approval Status')
                        //     ->formatStateUsing(
                        //         fn($state, $record) =>
                        //         $record?->approval
                        //             ? ucfirst($record->approval->status)
                        //             : 'Draft'
                        //     )
                        //     ->disabled()
                        //     ->dehydrated(false),


                        Select::make('status')
                            ->label('Publish Status')
                            ->options([
                                'draft'     => 'Draft',
                                'pending'   => 'Pending Approval',
                                'published' => 'Published',
                            ])
                            ->default('pending')
                            ->disabled()
                            ->dehydrated()
                            ->required(),

                        Select::make('approval_status')
                            ->label('Approval Status')
                            ->options([
                                'draft'    => 'Draft',
                                'pending'  => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->disabled()
                            ->dehydrated()
                            ->afterStateHydrated(function ($component, $state, $record) {

                                if ($record?->approval) {
                                    $component->state($record->approval->status);
                                }
                            }),

                        DateTimePicker::make('published_at')
                            ->label('Published At')
                            ->disabled()
                            ->visible(
                                fn($record) =>
                                $record?->approval_status === 'approved'
                            )
                            ->dehydrated(),


                    ]),
                ]),
        ]);
    }
}
