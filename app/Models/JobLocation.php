<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobLocation extends Model
{
    protected $table = 'job_locations';

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    public function careers(): HasMany
    {
        return $this->hasMany(Career::class);
    }
}
