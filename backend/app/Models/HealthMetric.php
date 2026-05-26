<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthMetric extends Model
{
    protected $fillable = [
        'user_id',
        'source',
        'external_id',
        'type',
        'value',
        'unit',
        'measured_at',
        'metadata',
    ];

    protected $casts = [
        'value' => 'decimal:4',
        'measured_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
