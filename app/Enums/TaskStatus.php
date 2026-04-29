<?php

namespace App\Enums;

enum TaskStatus: string
{
    case PENDING = 'pending';
    case SELESAI = 'selesai';
    case TERLAMBAT = 'terlambat';
}
