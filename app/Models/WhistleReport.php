<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhistleReport extends Model
{
    protected $fillable = [
        'reference_no',
        'is_anonymous',
        'first_name',
        'last_name',
        'phone',
        'email',
        'violator_types',
        'violator_names',
        'allegation_types',
        'incident_date',
        'how_found',
        'description',
        'attachment',
        'status',
    ];

    protected $casts = [
        'violator_types' => 'array',
        'allegation_types' => 'array',
        'incident_date' => 'date',
        'is_anonymous' => 'boolean',
    ];
}
