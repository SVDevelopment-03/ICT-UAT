<?php

namespace App\Filament\Resources\Careers\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CareerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Tabs::make('Career Tabs')
                    ->columnSpanFull()
                    ->tabs([

                        Tab::make('Basic Info')
                            ->schema([
                                Section::make()
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('title.en')
                                            ->label('Job Title (EN)')
                                            ->required()
                                            ->live(onBlur: true) // Updates the state when you leave the field (or use ->live() for every keystroke)
                                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                        TextInput::make('title.ar')
                                            ->label('Job Title (AR)')
                                            ->required(),

                                        TextInput::make('slug')->default(null),

                                        TextInput::make('experience')
                                            ->label('Experience')
                                            ->columnSpanFull(),
                                    ]),
                            ]),


                        Tab::make('Description')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        RichEditor::make('description.en')
                                            ->label('Description (EN)')

                                            ->extraAttributes(['style' => 'min-height:300px;'])
                                            ->required(),

                                        RichEditor::make('description.ar')
                                            ->label('Description (AR)')
                                            ->extraAttributes(['style' => 'min-height:300px;'])
                                            ->required(),
                                    ]),
                            ]),
                        Tab::make('Responsibilities')
                            ->schema([
                                RichEditor::make('responsibilities.en')
                                    ->label('Key Responsibilities (English)')
                                    ->required()
                                    ->extraAttributes([
                                        'style' => 'min-height:400px;',
                                    ])
                                    ->columnSpanFull(),

                                RichEditor::make('responsibilities.ar')
                                    ->label('Key Responsibilities (Arabic)')
                                    ->required()
                                    ->extraAttributes([
                                        'style' => 'text-align:right; min-height:400px;',
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Requirements')
                            ->schema([
                                RichEditor::make('requirements.en')
                                    ->label('Requirements (English)')
                                    ->required()
                                    ->extraAttributes([
                                        'style' => 'min-height:400px;',
                                    ])
                                    ->columnSpanFull(),

                                RichEditor::make('requirements.ar')
                                    ->label('Requirements (Arabic)')
                                    ->required()
                                    ->extraAttributes([

                                        'style' => 'text-align:right; min-height:400px;',
                                    ])
                                    ->columnSpanFull(),
                            ]),


                        Tab::make('Organization')
                            ->schema([
                                Section::make()
                                    ->columns(3)
                                    ->schema([


                                        Select::make('job_department_id')
                                            ->label('Department')
                                            ->relationship(
                                                name: 'department',
                                                titleAttribute: 'name->en'
                                            )
                                            ->required()
                                            ->searchable()
                                            ->preload(),
                                        Select::make('job_location_id')
                                            ->label('Location')
                                            ->relationship(
                                                name: 'location',
                                                titleAttribute: 'name->en'
                                            )
                                            ->required()
                                            ->searchable()
                                            ->preload(),
                                        Select::make('job_type_id')
                                            ->label('Employment Type')
                                            ->relationship(
                                                name: 'type',
                                                titleAttribute: 'name->en'
                                            )
                                            ->required()
                                            ->searchable()
                                            ->preload(),


                                    ]),
                            ]),

                        Tab::make('Benefits')
                            ->schema([


                                Select::make('benefits')
                                    ->multiple()
                                    ->label('Benefits')
                                    ->relationship('benefits', 'id')
                                    ->preload()
                                    ->searchable()
                                    ->getOptionLabelFromRecordUsing(
                                        fn($record) => $record->title['en'] ?? ''
                                    ),

                            ]),





                        // Tab::make('Status')
                        //     ->schema([
                        //         Select::make('status')
                        //             ->options([
                        //                 'active' => 'Active',
                        //                 'closed' => 'Closed',
                        //                 'draft' => 'Draft',
                        //             ])
                        //             ->required(),
                        //     ]),

                        Tab::make('Status')
                            ->schema([

                                Select::make('status')
                                    ->label('Job Status')
                                    ->options([
                                        'active' => 'Active',
                                        'closed' => 'Closed',
                                        'draft'  => 'Draft',
                                    ])
                                    ->required(),

                                Select::make('approval_status')
                                    ->label('Approval Status')
                                    ->options([
                                        'draft'    => 'Pending',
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

                        Tab::make('SEO')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextInput::make('meta_title.en')
                                            ->label('Meta Title (EN)')
                                            ->maxLength(60),

                                        TextInput::make('meta_title.ar')
                                            ->label('Meta Title (AR)')
                                            ->maxLength(60),

                                        Textarea::make('meta_description.en')
                                            ->label('Meta Description (EN)')
                                            ->rows(3)
                                            ->maxLength(160),

                                        Textarea::make('meta_description.ar')
                                            ->label('Meta Description (AR)')
                                            ->rows(3)
                                            ->maxLength(160),

                                        TextInput::make('meta_keywords'),
                                        Textarea::make('schema'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
