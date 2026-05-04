<?php

namespace App\Models;

use App\Traits\HasSeo;
use App\Traits\HasApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Awcodes\Curator\Models\Media;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\LaravelPackageTools\Concerns\Package\HasTranslations;

class Event extends Model
{
    use LogsActivity, HasTranslations, HasApproval, SoftDeletes, LogsActivity, HasSeo;
    protected $fillable = [
        'title',
        'slug',
        'featured_image',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'capacity',
        'map_url',
        'event_status',
        'is_active',
        "agenda",
        'event_type_id',
        'who_should_attend',
        "meta_title",
        "meta_description",
        "event_details",
        'meta_keywords',
        'schema',
        'status',
        'created_by',
        'published_at',
        'html_code',
    ];
    protected $casts = [
        'title' => 'array',
        'location' => 'array',
        'event_details' => 'array',
        'who_should_attend' => 'array',
        'agenda' => 'array',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'event_date' => 'date',
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function type()
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            if (! $model->created_by) {
                $model->created_by = auth()->id();
            }

            if (! $model->status) {
                $model->status = 'pending';
            }

            if (empty($model->slug) && ! empty($model->title['en'])) {
                $model->slug = Str::slug($model->title['en']);
            }
        });

        static::updating(function ($model) {

            if ($model->isDirty('title') && ! empty($model->title['en'])) {
                $model->slug = Str::slug($model->title['en']);
            }
        });
    }


    protected static function booted()
    {
        static::saving(function ($model) {

            if ($model->start_time) {
                $model->start_time = Carbon::parse($model->start_time)->format('H:i:s');
            }

            if ($model->end_time) {
                $model->end_time = Carbon::parse($model->end_time)->format('H:i:s');
            }
        });
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }

    public function getEventStateAttribute(): string
    {
        if (!$this->event_date) {
            return 'unknown';
        }

        $eventDate = $this->event_date;

        $start = $this->start_time
            ? $eventDate->copy()->setTimeFromTimeString($this->start_time)
            : $eventDate->copy()->startOfDay();

        $end = $this->end_time
            ? $eventDate->copy()->setTimeFromTimeString($this->end_time)
            : $eventDate->copy()->endOfDay();

        $now = now();

        if ($now->lt($start)) {
            return 'upcoming';
        }

        if ($now->between($start, $end)) {
            return 'ongoing';
        }

        if ($now->gt($end)) {
            return 'closed';
        }

        return 'unknown';
    }

    public function featuredImage(): BelongsTo
    {
        // 'featured_image' is your local DB column name
        return $this->belongsTo(Media::class, 'featured_image', 'id');
    }
}
