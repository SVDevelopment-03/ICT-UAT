<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Amenity extends Model
{
    use LogsActivity;
    protected $fillable = [
        'name_en',
        'name_ar',
        'icon',
    ];
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function getNameAttribute(): ?string
    {
        return app()->getLocale() === 'ar'
            ? $this->name_ar
            : $this->name_en;
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}
