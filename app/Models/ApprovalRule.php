<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRule extends Model
{
    protected $fillable = [
        'module',
        'creator_role',
        'approver_role',
        'notify_admin',
        'notify_approver',
    ];
}
