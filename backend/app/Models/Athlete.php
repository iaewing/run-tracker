<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Athlete extends Model
{
    protected $fillable = [
        'user_id',
        'display_name',
        'birthdate',
        'sex',
        'height_cm',
        'weight_kg',
        'max_heart_rate',
        'resting_heart_rate',
        'goals',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'height_cm' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'max_heart_rate' => 'integer',
        'resting_heart_rate' => 'integer',
        'goals' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
