<?php

namespace App\Models;

use App\Enums\RepeatType;
use App\Enums\TaskType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'cage_id',
        'created_by',
        'type',
        'title',
        'scheduled_time',
        'repeat_type',
        'scheduled_date',
        'day_of_week',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => TaskType::class,
            'repeat_type' => RepeatType::class,
            'scheduled_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function cage(): BelongsTo
    {
        return $this->belongsTo(Cage::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
