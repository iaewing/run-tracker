<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Carbon\Carbon;

class Workout extends Model
{
    use HasFactory;

    protected $fillable = [
        'athlete_id',
        'device_id',
        'title',
        'description',
        'sport_type',
        'start_time',
        'end_time',
        'duration_seconds',
        'distance_meters',
        'avg_speed_mps',
        'max_speed_mps',
        'avg_heart_rate',
        'max_heart_rate',
        'calories_burned',
        'elevation_gain_meters',
        'elevation_loss_meters',
        'avg_cadence',
        'max_cadence',
        'avg_power',
        'max_power',
        'fit_file_path',
        'status',
        'weather_condition',
        'temperature_celsius',
        'humidity_percent',
        'notes',
        'is_public',
        'strava_id',
        'garmin_connect_id',
        'processed_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'processed_at' => 'datetime',
        'is_public' => 'boolean',
    ];

    protected $appends = [
        'duration_formatted',
        'distance_formatted',
        'pace_formatted',
        'avg_speed_formatted',
    ];

    // Relationships
    public function athlete(): BelongsTo
    {
        return $this->belongsTo(Athlete::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function laps(): HasMany
    {
        return $this->hasMany(Lap::class)->orderBy('lap_number');
    }

    public function records(): HasMany
    {
        return $this->hasMany(WorkoutRecord::class)->orderBy('timestamp');
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(WorkoutAnalysis::class);
    }

    public function aiInsights(): HasMany
    {
        return $this->hasMany(AIInsight::class);
    }

    // Scopes
    public function scopeForAthlete($query, $athleteId)
    {
        return $query->where('athlete_id', $athleteId);
    }

    public function scopeBySport($query, $sportType)
    {
        return $query->where('sport_type', $sportType);
    }

    public function scopeInPeriod($query, Carbon $startDate, Carbon $endDate)
    {
        return $query->whereBetween('start_time', [$startDate, $endDate]);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('start_time', '>=', now()->subDays($days));
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Accessors
    public function getDurationFormattedAttribute(): string
    {
        $seconds = $this->duration_seconds;
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        }

        return sprintf('%02d:%02d', $minutes, $secs);
    }

    public function getDistanceFormattedAttribute(): string
    {
        $miles = $this->distance_meters / 1609.34;
        return number_format($miles, 2) . ' mi';
    }

    public function getPaceFormattedAttribute(): string
    {
        if ($this->duration_seconds === 0 || $this->distance_meters === 0) {
            return '--:--';
        }

        $minutesPerMile = ($this->duration_seconds / 60) / ($this->distance_meters / 1609.34);
        $minutes = floor($minutesPerMile);
        $seconds = round(($minutesPerMile - $minutes) * 60);

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    public function getAvgSpeedFormattedAttribute(): string
    {
        $mph = $this->avg_speed_mps * 2.237; // m/s to mph
        return number_format($mph, 1) . ' mph';
    }

    // Methods
    public function calculateTrainingLoad(): float
    {
        // Training load based on duration and heart rate zones
        $durationHours = $this->duration_seconds / 3600;
        $hrFactor = $this->avg_heart_rate / 170; // Normalized to 170 bpm
        
        return $durationHours * $hrFactor * 100;
    }

    public function getHeartRateZones(): array
    {
        $maxHR = $this->athlete->max_heart_rate ?? 220;
        $zones = [
            'zone1' => ['min' => 0.5, 'max' => 0.6, 'time' => 0],
            'zone2' => ['min' => 0.6, 'max' => 0.7, 'time' => 0],
            'zone3' => ['min' => 0.7, 'max' => 0.8, 'time' => 0],
            'zone4' => ['min' => 0.8, 'max' => 0.9, 'time' => 0],
            'zone5' => ['min' => 0.9, 'max' => 1.0, 'time' => 0],
        ];

        // Calculate time spent in each zone from records
        foreach ($this->records as $record) {
            if ($record->heart_rate) {
                $hrPercentage = $record->heart_rate / $maxHR;
                
                foreach ($zones as $zone => &$data) {
                    if ($hrPercentage >= $data['min'] && $hrPercentage < $data['max']) {
                        $data['time'] += 1; // Assuming 1-second intervals
                        break;
                    }
                }
            }
        }

        return $zones;
    }

    public function getPerformanceMetrics(): array
    {
        return [
            'vo2_max_estimate' => $this->estimateVO2Max(),
            'training_stress_score' => $this->calculateTrainingStressScore(),
            'recovery_time_hours' => $this->estimateRecoveryTime(),
            'fitness_trend' => $this->getFitnessTrend(),
        ];
    }

    private function estimateVO2Max(): float
    {
        // Simplified VO2 max estimation based on running performance
        if ($this->sport_type !== 'running' || $this->distance_meters === 0) {
            return 0;
        }

        $speedMps = $this->distance_meters / $this->duration_seconds;
        $vo2Max = ($speedMps * 0.2) + ($speedMps * $this->avg_heart_rate / 1000) + 3.5;
        
        return max(0, $vo2Max);
    }

    private function calculateTrainingStressScore(): float
    {
        if ($this->duration_seconds === 0) {
            return 0;
        }

        $normalizedPower = $this->avg_heart_rate / 170; // Normalized HR
        $intensityFactor = min($normalizedPower, 1.0);
        
        return ($this->duration_seconds / 3600) * pow($intensityFactor, 2) * 100;
    }

    private function estimateRecoveryTime(): int
    {
        $tss = $this->calculateTrainingStressScore();
        
        // Recovery time estimation based on Training Stress Score
        if ($tss < 25) return 12;  // 12 hours
        if ($tss < 50) return 24;  // 24 hours
        if ($tss < 75) return 48;  // 48 hours
        if ($tss < 100) return 72; // 72 hours
        
        return 96; // 96+ hours
    }

    private function getFitnessTrend(): string
    {
        // Compare with recent workouts
        $recentWorkouts = Workout::where('athlete_id', $this->athlete_id)
            ->where('sport_type', $this->sport_type)
            ->where('start_time', '<', $this->start_time)
            ->orderBy('start_time', 'desc')
            ->take(5)
            ->get();

        if ($recentWorkouts->isEmpty()) {
            return 'insufficient_data';
        }

        $avgPace = $recentWorkouts->avg(function ($workout) {
            return $workout->duration_seconds / ($workout->distance_meters / 1609.34);
        });

        $currentPace = $this->duration_seconds / ($this->distance_meters / 1609.34);

        if ($currentPace < $avgPace * 0.95) return 'improving';
        if ($currentPace > $avgPace * 1.05) return 'declining';
        
        return 'stable';
    }
}
