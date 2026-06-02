<?php

namespace App\Enums;

use App\Traits\EnumToArray;
enum BookingStatusEnum: string
{
    use EnumToArray;
    
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
}