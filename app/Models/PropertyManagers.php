<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyManagers extends Model
{
    protected $fillable = [
        'name_en',
        'name_ar',

    ];

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
