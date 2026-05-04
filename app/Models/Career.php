<?php

namespace App\Models;

use App\Traits\HasApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Traits\HasSeo;

class Career extends Model
{
    use HasApproval, SoftDeletes, LogsActivity, HasSeo;
    protected $table = 'careers';

    protected $fillable = [
        'title',
        'description',
        'slug',
        'experience',
        'responsibilities',
        'meta_title',
        'meta_description',
        'requirements',
        'status',
        'job_department_id',
        'job_location_id',
        'job_type_id',
        'approval_status',
        'created_by',
        'published_at',
        'meta_keywords',
        'schema',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'responsibilities' => 'array',
        'requirements' => 'array',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'published_at' => 'datetime',
    ];

    /* =======================
        RELATIONSHIPS
    ======================== */

    public function applications(): HasMany
    {
        return $this->hasMany(CareerApplication::class);
    }

    public function benefits(): BelongsToMany
    {
        return $this->belongsToMany(
            Benefit::class,
            'career_benefit'
        );
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(JobDepartment::class, 'job_department_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(JobLocation::class, 'job_location_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(JobType::class, 'job_type_id');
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

            if (! $model->approval_status) {
                $model->approval_status = 'draft';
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


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}
