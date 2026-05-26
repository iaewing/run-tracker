<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workout extends Model
{
    protected $fillable = [
        'user_id',
        'source',
        'external_id',
        'title',
        'sport_type',
        'start_time',
        'end_time',
        'distance_meters',
        'duration_seconds',
        'avg_heart_rate',
        'max_heart_rate',
        'calories_burned',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'distance_meters' => 'decimal:2',
        'duration_seconds' => 'integer',
        'avg_heart_rate' => 'integer',
        'max_heart_rate' => 'integer',
        'calories_burned' => 'integer',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
