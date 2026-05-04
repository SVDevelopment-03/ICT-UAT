<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Benefit extends Model
{
    protected $table = 'benefits';

    protected $fillable = [
        'title',
        'description',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    public function careers(): BelongsToMany
    {
        return $this->belongsToMany(
            Career::class,
            'career_benefit'
        );
    }
}
