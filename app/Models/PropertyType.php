<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PropertyType extends Model
{
    protected $fillable = [
        'name_en',
        'name_ar',
        'slug',
        'meta_en',
        'meta_ar',
        'meta_desc_en',
        'meta_desc_ar',
        'meta_keywords',
    ];

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name_en);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty("name_en")) {
                $model->slug = Str::slug($model->name_en);
            }
        });
    }
}
