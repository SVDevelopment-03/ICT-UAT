<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class EventRegistration extends Model
{
    use LogsActivity;
    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'status',
        'meta',
        'city',
        'message',
        'attendees_count',
        'company',
        'consent',

    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            $event = \App\Models\Event::find($model->event_id);

            $prefix = strtoupper(substr($event->slug ?? 'EVT', 0, 4));

            $model->registration_code = $prefix . '-' . strtoupper(Str::random(6));
        });
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll();
    }
}
