<?php

namespace App\Filament\Imports;

use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyType;
use App\Models\Locations;
use App\Models\PropertyDevelopers;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Awcodes\Curator\Models\Media;

class PropertyImporter extends Importer
{
    protected static ?string $model = Property::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name_en')->requiredMapping()->rules(['required', 'max:255']),
            ImportColumn::make('name_ar')->requiredMapping()->rules(['required', 'max:255']),
            ImportColumn::make('handover_date'),
            ImportColumn::make('category')
                ->relationship(resolveUsing: function (string $state) {
                    return PropertyCategory::firstOrCreate(
                        ['name_en' => $state],
                        ['name_ar' => $state, 'slug' => Str::slug($state)]
                    );
                }),

            ImportColumn::make('type')
                ->relationship(resolveUsing: function (string $state) {
                    return PropertyType::firstOrCreate(
                        ['name_en' => $state],
                        ['name_ar' => $state, 'slug' => Str::slug($state)]
                    );
                }),

            ImportColumn::make('location')
                ->relationship(resolveUsing: function (string $state) {
                    return Locations::firstOrCreate(
                        ['name_en' => $state],
                        ['name_ar' => $state, 'slug' => Str::slug($state)]
                    );
                }),

            ImportColumn::make('total_units')->numeric(),
            ImportColumn::make('towers')->numeric(),
            ImportColumn::make('floors')->numeric(),


            ImportColumn::make('status'), // Added this so it exists in $this->data
        ];
    }

    public function resolveRecord(): ?Property
    {
        $record = new Property();

        $record->content_en = $this->data['content_en'] ?? null;
        $record->content_ar = $this->data['content_ar'] ?? null;
        $record->handover_date = $this->data['handover_date'] ?? null;
        $record->total_units = $this->data['total_units'] ?? null;
        $record->towers = $this->data['towers'] ?? null;
        $record->floors = $this->data['floors'] ?? null;
        $record->status = $this->data['status'] ?? 'draft';

        // Handle Image URL manually
        // Even though it's not in getColumns, we can still read it from the CSV data
        if (!empty($this->data['featured_image'])) {
            $imageUrl = $this->data['featured_image'];

            if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                try {
                    $response = \Illuminate\Support\Facades\Http::get($imageUrl);

                    if ($response->successful()) {
                        $imageContent = $response->body();
                        $filename = \Illuminate\Support\Str::random(10) . '.jpg';
                        $path = 'curator/' . $filename;

                        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $imageContent);

                        $media = \Awcodes\Curator\Models\Media::create([
                            'disk' => 'public',
                            'directory' => 'curator',
                            'name' => pathinfo($filename, PATHINFO_FILENAME),
                            'path' => $path,
                            'width' => 0,
                            'height' => 0,
                            'size' => strlen($imageContent),
                            'type' => 'image/jpeg',
                            'ext' => 'jpg',
                        ]);

                        // This sets the ID correctly
                        $record->featured_image = $media->id;
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Image Download Failed: " . $e->getMessage());
                }
            }
        }

        $record->created_by = auth()->id();
        $record->updated_by = auth()->id();

        return $record;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your property import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
