<?php

namespace App\Models;

use App\Traits\HasApproval;
use App\Traits\HasSeo;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Overtrue\LaravelVersionable\VersionStrategy;
use Overtrue\LaravelVersionable\Versionable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Property extends Model
{
    use HasTranslations,  HasApproval, SoftDeletes, LogsActivity, Versionable, HasSeo;
    protected $fillable = [
        // Titles & Content
        'name_en',
        'name_ar',
        'slug',
        'content_en',
        'content_ar',


        // Relations
        'property_category_id',
        'property_type_id',
        'location_id',
        'managed_by_id',
        'developer_id',

        // Media
        'featured_image',
        'interior_gallery',
        'exterior_gallery',
        'three_d_url',
        'brochure',

        // Map
        'map_url',

        // SEO
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'meta_keywords',
        'schema',

        // Values
        'total_units',
        'towers',
        'floors',
        'handover_date',

        // Flags
        'is_featured',
        'is_trending',

        // Status & lifecycle
        'status',
        'published_at',

        // Ownership
        'created_by',
        'updated_by',
    ];

    protected $versionable = [

        // Titles & Content (approval sensitive)
        'name_en',
        'name_ar',
        'content_en',
        'content_ar',

        // SEO (affects website)
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'meta_keywords',

        // Values
        'total_units',
        'towers',
        'floors',
        'handover_date',
    ];




    protected $casts = [
        'interior_gallery' => 'array',
        'exterior_gallery' => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'published_at' => 'datetime',
        'handover_date' => 'date',
    ];


    protected $versionStrategy = VersionStrategy::SNAPSHOT;

    /* =====================
| Relationships
|=====================*/

    // Property → Category
    public function category()
    {
        return $this->belongsTo(PropertyCategory::class, 'property_category_id');
    }

    // Property → Type
    public function type()
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }

    // Property → Location
    public function location()
    {
        return $this->belongsTo(Locations::class);
    }

    // Property → Manager
    public function manager()
    {
        return $this->belongsTo(PropertyManagers::class, 'managed_by_id');
    }

    // Property → Developer
    public function developer()
    {
        return $this->belongsTo(PropertyDevelopers::class);
    }

    // Property ↔ Amenities (Pivot)
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function getUrlAttribute()
    {
        if (app()->getLocale() === 'ar') {
            return route('ar.properties.show', $this->slug);
        }

        return route('properties.show', $this->slug);
    }

    // // Property → Nearby Hotspots
    // public function nearbyHotspots()
    // {
    //     return $this->hasMany(PropertyNearbyHotspot::class);
    // }

    // // Property → Revisions (optional, if you added revisions)
    // public function revisions()
    // {
    //     return $this->hasMany(PropertyRevision::class);
    // }

    // Property → Creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Property → Updater
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getNameAttribute(): ?string
    {
        return app()->getLocale() === 'ar'
            ? $this->name_ar
            : $this->name_en;
    }

    public function getContentAttribute(): ?string
    {
        return app()->getLocale() === 'ar'
            ? $this->content_ar
            : $this->content_en;
    }

    public function getLocationNameAttribute(): ?string
    {
        if (! $this->location) {
            return null;
        }

        return app()->getLocale() === 'ar'
            ? $this->location->name_ar
            : $this->location->name_en;
    }

    public function getDeveloperNameAttribute(): ?string
    {
        if (! $this->developer) {
            return null;
        }

        return app()->getLocale() === 'ar'
            ? $this->developer->name_ar
            : $this->developer->name_en;
    }

    public function getManagerNameAttribute(): ?string
    {
        if (! $this->manager) {
            return null;
        }

        return app()->getLocale() === 'ar'
            ? $this->manager->name_ar
            : $this->manager->name_en;
    }


    public function getPropertyTypeNameAttribute(): ?string
    {
        if (! $this->type) {
            return null;
        }

        return app()->getLocale() === 'ar'
            ? $this->type->name_ar
            : $this->type->name_en;
    }

    public static function approvedProjectsMenu()
    {
        return self::whereHas('approval', function ($q) {
            $q->where('status', 'approved');
        })
            ->orderBy('name_en')
            ->get();
    }

    public static function boot()
    {
        parent::boot();
        // static::creating(function ($model) {
        //     if (empty($model->slug)) {
        //         $model->slug = Str::slug($model->name_en);
        //     }
        // });

        static::creating(function ($model) {

            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name_en);
            }

            $model->status = 'draft';
        });

        static::updating(function ($model) {
            if ($model->isDirty("name_en")) {
                $model->slug = Str::slug($model->name_en);
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept([
                'interior_gallery',
                'exterior_gallery',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function featuredImage(): BelongsTo
    {
        // 'featured_image' is your local DB column name
        return $this->belongsTo(Media::class, 'featured_image', 'id');
    }


    public function interiorGallery(): BelongsToMany
    {
        return $this
            ->belongsToMany(Media::class, 'media_property', 'property_id', 'media_id')
            ->withPivot('order')
            ->orderBy('order');
    }

    public function exteriorGallery(): BelongsToMany
    {
        return $this
            ->belongsToMany(Media::class, 'media_property_exterior', 'property_id', 'media_id')
            ->withPivot('order')
            ->orderBy('order');
    }
}
