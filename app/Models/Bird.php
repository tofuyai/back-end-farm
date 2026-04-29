<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\HealthStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bird extends Model
{
    use HasFactory;

    protected $fillable = [
        'cage_id',
        'bird_type_id',
        'code',
        'birth_date',
        'gender',
        'health_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gender' => Gender::class,
            'health_status' => HealthStatus::class,
        ];
    }

    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }

    public function birdType(): BelongsTo
    {
        return $this->belongsTo(BirdType::class);
    }

    public function healthReports(): HasMany
    {
        return $this->hasMany(HealthReport::class);
    }

    public function vaccineRecords(): HasMany
    {
        return $this->hasMany(VaccineRecord::class);
    }
}
