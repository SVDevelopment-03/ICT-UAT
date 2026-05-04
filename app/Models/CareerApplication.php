<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerApplication extends Model
{
    protected $table = 'career_applications';

    protected $fillable = [
        'career_id',
        'name',
        'email',
        'phone',
        'resume',
        'status',
        'applied_at',


        'current_location',
        'experience',
        'current_job_title',
        'current_company',
        'linkedin',
        'notice_period',
        'consent',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
