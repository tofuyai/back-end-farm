<?php

namespace App\Models;

use App\Enums\CleanlinessStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'capacity',
        'current_count',
        'cleanliness_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'cleanliness_status' => CleanlinessStatus::class,
        ];
    }

    public function birds(): HasMany
    {
        return $this->hasMany(Bird::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function healthReports(): HasMany
    {
        return $this->hasMany(HealthReport::class);
    }

    public function vaccineRecords(): HasMany
    {
        return $this->hasMany(VaccineRecord::class);
    }

    public function productionRecords(): HasMany
    {
        return $this->hasMany(ProductionRecord::class);
    }
}
