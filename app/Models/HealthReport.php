<?php

namespace App\Models;

use App\Enums\HealthCondition;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'bird_id',
        'cage_id',
        'reported_by',
        'condition',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'condition' => HealthCondition::class,
            'status' => ReportStatus::class,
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

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
