<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyEnquiry extends Model
{
    protected $fillable = [
        'property_id',
        'enquiry_type',
        'priority',
        'status',
        'assigned_to',
        'requester_name',
        'email',
        'phone',
        'source',
        'subject',
        'description',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function histories()
    {
        return $this->hasMany(EnquiryStatusHistory::class);
    }
}
