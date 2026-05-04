<?php

namespace App\Models;

use App\Traits\HasApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSeo;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasApproval, SoftDeletes, LogsActivity, HasSeo;

    protected $fillable = [
        'news_category_id',
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'featured_image',
        'pdf_attachments',
        'status',
        'key_highlights',
        'published_at',
        'created_by',

    ];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
        'meta_title' => 'array',
        'key_highlights' => 'array',
        'meta_description' => 'array',
        'pdf_attachments' => 'array',
        'published_at' => 'datetime',
    ];

    /* ===============================
     | Relationships
     |===============================*/

    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /* ===============================
     | Model Boot Logic
     |===============================*/

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            // Auto assign creator
            if (! $model->created_by) {
                $model->created_by = auth()->id();
            }

            // 🔥 Default Status = Published
            if (! $model->status) {
                $model->status = 'published';
            }

            // Auto generate slug
            if (empty($model->slug) && ! empty($model->title['en'])) {
                $model->slug = Str::slug($model->title['en']);
            }
        });

        static::updating(function ($model) {

            // Regenerate slug if title changed
            if ($model->isDirty('title') && ! empty($model->title['en'])) {
                $model->slug = Str::slug($model->title['en']);
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }

    public function featuredImage(): BelongsTo
    {
        // 'featured_image' is your local DB column name
        return $this->belongsTo(Media::class, 'featured_image', 'id');
    }
}
