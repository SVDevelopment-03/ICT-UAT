<?php

namespace App\Filament\Resources\Properties\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Storage;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Facades\Auth;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Property Tabs')
                ->columnSpanFull()
                ->tabs([

                    /* ======================
                     * BASIC INFO
                     * ====================== */
                    Tab::make('Basic Info')
                        ->schema([
                            TextInput::make('name_en')
                                ->label('Property Name (EN)')
                                ->required()
                                ->live(onBlur: true) // Updates the state when you leave the field (or use ->live() for every keystroke)
                                ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                            TextInput::make('name_ar')
                                ->label('Property Name (AR)')
                                ->required(),

                            TextInput::make('slug')
                                ->dehydrated(false),
                        ]),

                    /* ======================
                     * CONTENT
                     * ====================== */
                    Tab::make('Content')
                        ->schema([
                            RichEditor::make('content_en')
                                ->label('Property Overview (English)')
                                ->columnSpanFull()
                                ->required()
                                ->extraAttributes(['style' => 'min-height:300px;']),

                            RichEditor::make('content_ar')
                                ->label('Property Overview (Arabic)')
                                ->columnSpanFull()
                                ->required()
                                ->extraAttributes(['style' => 'min-height:300px;']),


                        ]),

                    /* ======================
                     * CLASSIFICATION
                     * ====================== */
                    Tab::make('Classification')
                        ->schema([
                            Select::make('property_category_id')
                                ->label('Property Category')
                                ->relationship('category', 'name_en')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Select::make('property_type_id')
                                ->label('Property Type')
                                ->relationship('type', 'name_en')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Select::make('location_id')
                                ->label('Property Location')
                                ->relationship('location', 'name_en')
                                ->required()
                                ->searchable()
                                ->preload(),

                            Select::make('managed_by_id')
                                ->label('Property Managing By')
                                ->relationship('manager', 'name_en')
                                // ->required()
                                ->searchable()
                                ->preload(),

                            Select::make('developer_id')
                                ->label('Property Developer')
                                ->relationship('developer', 'name_en')
                                // ->required()
                                ->searchable()
                                ->preload(),
                            Select::make('amenities')
                                ->multiple()
                                ->label('Amenities')
                                ->relationship('amenities', 'name_en') // Uses the relation defined in Property model
                                ->placeholder('Select amenities')
                                ->preload(),
                        ]),

                    /* ======================
                     * MEDIA
                     * ====================== */
                    Tab::make('Media')
                        ->schema([
                            // FileUpload::make('featured_image')
                            //     ->disk('public')
                            //     ->preserveFilenames()
                            //     ->downloadable()
                            //     ->visibility('public')
                            //     ->image(),

                            // CuratorPicker::make('featured_image')
                            //     ->label('Featured Image')
                            //     ->disk('public')
                            //     // ->directory('properties/featured')
                            //     ->visibility('public')
                            //     ->validationMessages([
                            //         'max' => 'Image size should not exceed 2MB.',
                            //     ])
                            //     ->acceptedFileTypes(['image/jpeg', 'image/png'])
                            //     ->maxSize(2048)
                            //     ->imageCropAspectRatio(null)
                            //     ->preserveFilenames(),

                            // CuratorPicker::make('featured_image_id')
                            //     ->relationship('featured_image', 'id'),

                            CuratorPicker::make('featuredImage') // Matches the method name in your Model
                                ->label('Featured Image')
                                ->relationship('featuredImage', 'id')
                                ->required()
                                ->constrained(true)
                                ->listDisplay(false),

                            // FileUpload::make('interior_gallery')
                            //     ->label('Interior Gallery')
                            //     ->image()
                            //     ->multiple()
                            //     ->disk('public')
                            //     ->preserveFilenames()
                            //     ->downloadable()
                            //     ->visibility('public')
                            //     ->directory('properties/interior')
                            //     ->openable()
                            //     ->imageResizeTargetWidth(1200)
                            //     ->panelLayout('grid')
                            //     ->reorderable()
                            //     ->uploadingMessage('Uploading attachment...')

                            //     ->imageResizeTargetHeight(800)
                            //     ->saveUploadedFileUsing(function ($file) {

                            //         $manager = new ImageManager(new Driver());

                            //         $image = $manager
                            //             ->read($file->getRealPath())
                            //             ->scale(width: 1200)          // resize safely
                            //             ->toWebp(quality: 90);        // high quality WebP

                            //         $filename = Str::uuid() . '.webp';
                            //         $path = 'properties/interior/' . $filename;

                            //         Storage::disk('public')->put($path, (string) $image);

                            //         return $path; // stored in DB
                            //     })
                            //     ->columnSpanFull(),


                            // FileUpload::make('interior_gallery')
                            //     ->label('Interior Gallery')
                            //     ->multiple()
                            //     ->disk('public')
                            //     ->directory('properties/interior')
                            //     ->image()
                            //     ->openable()
                            //     ->downloadable()
                            //     ->reorderable()
                            //     ->panelLayout('grid')
                            //     ->imageResizeTargetWidth(1200)
                            //     ->imageResizeTargetHeight(800)

                            //     ->saveUploadedFileUsing(function ($file) {

                            //         if (! $file instanceof \Illuminate\Http\UploadedFile) {
                            //             return $file; // already stored path → skip
                            //         }

                            //         $manager = new ImageManager(new Driver());

                            //         $image = $manager
                            //             ->read($file->getRealPath())
                            //             ->scale(width: 1200)
                            //             ->toWebp(quality: 90);

                            //         $filename = Str::uuid() . '.webp';
                            //         $path = 'properties/interior/' . $filename;

                            //         Storage::disk('public')->put($path, (string) $image);

                            //         return $path;
                            //     })

                            //     ->dehydrateStateUsing(function ($state) {
                            //         return collect($state)
                            //             ->map(function ($file) {
                            //                 return $file instanceof \Illuminate\Http\UploadedFile
                            //                     ? $file
                            //                     : $file; // keep existing path
                            //             })
                            //             ->toArray();
                            //     })

                            //     ->columnSpanFull(),

                            CuratorPicker::make('interior_gallery_ids')
                                ->label('Interior Gallery')
                                ->multiple()
                                ->relationship('interiorGallery', 'id')
                                ->orderColumn('order')
                                ->listDisplay(true)
                                ->constrained(true)
                                ->columnSpanFull(),

                            // FileUpload::make('exterior_gallery')
                            //     ->label('Exterior Gallery')
                            //     ->image()
                            //     ->multiple()
                            //     ->disk('public')
                            //     ->preserveFilenames()->downloadable()
                            //     ->visibility('public')
                            //     ->directory('properties/exterior')
                            //     ->imageResizeTargetWidth(1200)
                            //     ->panelLayout('grid')
                            //     ->reorderable()
                            //     ->uploadingMessage('Uploading attachment...')
                            //     ->openable()
                            //     ->imageResizeTargetHeight(800)
                            //     ->columnSpanFull(),
                            CuratorPicker::make('exterior_gallery_ids')
                                ->label('Exterior Gallery')
                                ->multiple()
                                ->relationship('exteriorGallery', 'id')
                                ->orderColumn('order')
                                ->listDisplay(true)
                                ->columnSpanFull(),


                            TextInput::make('three_d_url')->label("3D Url"),

                            FileUpload::make('brochure')
                                ->label('Brochure (PDF)')
                                ->acceptedFileTypes(['application/pdf'])
                                ->preserveFilenames()
                                ->getUploadedFileNameForStorageUsing(
                                    fn($file) => Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                                        . '.' . $file->getClientOriginalExtension()
                                )
                                ->directory('properties/brochures')
                                ->downloadable()
                                ->openable()
                                ->disk('public')
                                ->columnSpanFull(),

                            TextInput::make('map_url'),
                        ]),

                    /* ======================
                     * SEO
                     * ====================== */
                    Tab::make('SEO')
                        ->schema([
                            TextInput::make('meta_title_en'),
                            TextInput::make('meta_title_ar'),

                            Textarea::make('meta_description_en')
                                ->columnSpanFull(),

                            Textarea::make('meta_description_ar')
                                ->columnSpanFull(),

                            TextInput::make('meta_keywords'),
                            Textarea::make('schema'),
                        ]),

                    /* ======================
                     * SPECIFICATIONS
                     * ====================== */
                    Tab::make('Specifications')
                        ->schema([
                            TextInput::make('total_units')->numeric(),
                            TextInput::make('towers')->numeric(),
                            TextInput::make('floors')->numeric(),
                            DatePicker::make('handover_date'),
                        ]),

                    /* ======================
                     * STATUS & PUBLISH
                     * ====================== */
                    //     Tab::make('Publish & Status')
                    //         ->schema([
                    //             Toggle::make('is_featured')->required(),
                    //             Toggle::make('is_trending')->required(),

                    //             // Select::make('status')
                    //             //     ->options([
                    //             //         'draft' => 'Draft',
                    //             //         'published' => 'Published',
                    //             //     ])
                    //             //     ->required(),

                    //             // TextInput::make('approval_status')
                    //             //     ->label('Approval Status')
                    //             //     ->default(
                    //             //         fn($record) =>
                    //             //         $record?->approval?->status
                    //             //             ? ucfirst($record->approval->status)
                    //             //             : 'Not Created'
                    //             //     )
                    //             //     ->disabled()
                    //             //     ->dehydrated(false),

                    //             TextInput::make('approval_status')
                    //                 ->label('Approval Status')
                    //                 ->formatStateUsing(
                    //                     fn($state, $record) =>
                    //                     $record && $record->relationLoaded('approval') && $record->approval
                    //                         ? ucfirst($record->approval->status)
                    //                         : 'Pending'
                    //                 )
                    //                 ->disabled()
                    //                 ->dehydrated(false),
                    //             DateTimePicker::make('published_at')
                    //                 ->label('Published At')
                    //                 ->disabled()
                    //                 ->dehydrated(false)
                    //                 ->visible(
                    //                     fn($record) =>
                    //                     $record?->approval?->status === 'approved'
                    //                 ),


                    //             Select::make('created_by')
                    //                 ->label('Created By')
                    //                 ->relationship('creator', 'name')
                    //                 ->default(fn() => Auth::id())
                    //                 ->disabled()
                    //                 ->dehydrated(),

                    //             TextInput::make('updated_by')
                    //                 ->numeric(),
                    //         ]),

                    Tab::make('Publish & Status')
                        ->schema([

                            Toggle::make('is_featured')->required(),
                            Toggle::make('is_trending')->required(),

                            // Approval Status
                            TextInput::make('approval_status')
                                ->label('Approval Status')
                                // ->formatStateUsing(
                                //     fn($state, $record) =>
                                //     $record?->approval
                                //         ? ucfirst($record->approval->status)
                                //         : 'Draft'
                                // )
                                ->formatStateUsing(function ($state, $record) {

                                    if (! $record) {
                                        return 'Draft';
                                    }


                                    $approval = $record->getRelation('approval');

                                    return $approval
                                        ? ucfirst($approval->status)
                                        : 'Draft';
                                })


                                ->disabled()
                                ->dehydrated(false),

                            // Published Date (auto set on approval)
                            DateTimePicker::make('published_at')
                                ->label('Published At')
                                ->disabled()
                                ->dehydrated(false),

                            // Approved By (NEW)
                            TextInput::make('approved_by_display')
                                ->label('Approved By')
                                // ->formatStateUsing(
                                //     fn($state, $record) =>
                                //     $record?->approval?->approver?->name ?? '—'
                                // )
                                ->formatStateUsing(function ($state, $record) {

                                    if (! $record) {
                                        return '—';
                                    }

                                    $approval = $record->getRelation('approval');

                                    return $approval?->approver?->name ?? '—';
                                })
                                ->disabled()
                                ->dehydrated(false),

                            // Created By
                            Select::make('created_by')
                                ->label('Created By')
                                ->relationship('creator', 'name')
                                ->default(fn() => Auth::id())
                                ->disabled()
                                ->dehydrated(),
                        ]),

                ]),
        ]);
    }
}
