<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryStatusHistory extends Model
{
    protected $fillable = [
        'property_enquiry_id',
        'action',
        'old_value',
        'new_value',
        'performed_by',
    ];

    public function enquiry()
    {
        return $this->belongsTo(PropertyEnquiry::class);
    }
}
