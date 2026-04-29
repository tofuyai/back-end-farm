<?php

namespace App\Enums;

enum TaskType: string
{
    case PAKAN = 'pakan';
    case KEBERSIHAN = 'kebersihan';
    case VAKSIN = 'vaksin';
    case VITAMIN = 'vitamin';
}
