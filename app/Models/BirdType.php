<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BirdType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function birds(): HasMany
    {
        return $this->hasMany(Bird::class);
    }
}
