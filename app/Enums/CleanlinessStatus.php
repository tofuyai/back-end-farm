<?php

namespace App\Enums;

enum CleanlinessStatus: string
{
    case BERSIH = 'bersih';
    case PERLU_DIBERSIHKAN = 'perlu_dibersihkan';
}
