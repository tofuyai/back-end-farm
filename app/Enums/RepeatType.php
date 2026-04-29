<?php

namespace App\Enums;

enum RepeatType: string
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case ONCE = 'once';
}
