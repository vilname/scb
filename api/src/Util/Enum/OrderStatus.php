<?php

namespace App\Util\Enum;

enum OrderStatus: string
{
    case DRAFT     = 'draft';
    case PENDING   = 'pending';
    case CONFIRMED = 'confirmed';
    case SHIPPED   = 'shipped';
    case CANCELLED = 'cancelled';
}
