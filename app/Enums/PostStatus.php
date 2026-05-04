<?php

namespace App\Enums;

enum PostStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending_approval';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}
