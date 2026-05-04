<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delegation extends Model
{
    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'module',
        'start_date',
        'reason',
        'end_date',
        'is_active',
    ];
    protected $casts = [
        'module' => 'array',
    ];
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function isValidFor(string $module): bool
    {
        return $this->is_active
            && now()->between($this->start_date, $this->end_date)
            && ($this->module === null || $this->module === $module);
    }
}
