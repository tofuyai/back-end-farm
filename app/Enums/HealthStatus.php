<?php

namespace App\Enums;

enum HealthStatus: string
{
    case SEHAT = 'sehat';
    case SAKIT = 'sakit';
    case PERAWATAN = 'perawatan';
    case MATI = 'mati';
}
