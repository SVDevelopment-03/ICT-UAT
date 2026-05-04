<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasSeo;

class Page extends Model
{
    use HasSeo;

    protected $fillable = [
        'name',
        'slug',
        'template',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'content',
        'locale',
    ];
    protected $casts = [
        'meta_title' => 'array',
        'meta_description' => 'array',
        'content' => 'array',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}
