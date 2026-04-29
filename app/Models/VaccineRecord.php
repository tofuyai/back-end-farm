<?php

namespace App\Models;

use App\Enums\VaccineType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaccineRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'bird_id',
        'cage_id',
        'recorded_by',
        'type',
        'vaccine_name',
        'given_date',
        'next_schedule',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => VaccineType::class,
            'given_date' => 'date',
            'next_schedule' => 'date',
        ];
    }

    public function bird(): BelongsTo
    {
        return $this->belongsTo(Bird::class);
    }

    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
