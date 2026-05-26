<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\HealthMetric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthKitController extends Controller
{
    public function sync(Request $request)
    {
        $validated = $request->validate([
            'samples' => 'sometimes|array',
            'samples.*.external_id' => 'sometimes|nullable|string|max:255',
            'samples.*.type' => 'required_with:samples|string|in:heart_rate,steps,active_energy,distance,vo2_max,resting_heart_rate',
            'samples.*.value' => 'required_with:samples|numeric',
            'samples.*.unit' => 'required_with:samples|string|max:32',
            'samples.*.measured_at' => 'required_with:samples|date',
            'samples.*.metadata' => 'sometimes|nullable|array',
            'workouts' => 'sometimes|array',
            'workouts.*.external_id' => 'sometimes|nullable|string|max:255',
            'workouts.*.title' => 'sometimes|nullable|string|max:255',
            'workouts.*.sport_type' => 'required_with:workouts|string|in:running,cycling,swimming,walking',
            'workouts.*.start_time' => 'required_with:workouts|date',
            'workouts.*.end_time' => 'required_with:workouts|date|after:workouts.*.start_time',
            'workouts.*.distance_meters' => 'sometimes|nullable|numeric|min:0',
            'workouts.*.duration_seconds' => 'sometimes|nullable|integer|min:0',
            'workouts.*.avg_heart_rate' => 'sometimes|nullable|integer|min:0|max:240',
            'workouts.*.max_heart_rate' => 'sometimes|nullable|integer|min:0|max:240',
            'workouts.*.calories_burned' => 'sometimes|nullable|integer|min:0',
            'workouts.*.metadata' => 'sometimes|nullable|array',
            'cursor' => 'sometimes|nullable|string',
        ]);

        $user = $request->user();
        $sampleCount = 0;
        $workoutCount = 0;

        DB::transaction(function () use ($user, $validated, &$sampleCount, &$workoutCount): void {
            foreach ($validated['samples'] ?? [] as $sample) {
                $attributes = [
                    'user_id' => $user->id,
                    'source' => 'healthkit',
                    'external_id' => $sample['external_id'] ?? null,
                ];

                $values = [
                    'type' => $sample['type'],
                    'value' => $sample['value'],
                    'unit' => $sample['unit'],
                    'measured_at' => $sample['measured_at'],
                    'metadata' => $sample['metadata'] ?? null,
                ];

                if (filled($attributes['external_id'])) {
                    HealthMetric::updateOrCreate($attributes, $values);
                } else {
                    $user->healthMetrics()->create($attributes + $values);
                }

                $sampleCount++;
            }

            foreach ($validated['workouts'] ?? [] as $workout) {
                $attributes = [
                    'user_id' => $user->id,
                    'source' => 'healthkit',
                    'external_id' => $workout['external_id'] ?? null,
                ];

                $values = [
                    'title' => $workout['title'] ?? 'HealthKit Workout',
                    'sport_type' => $workout['sport_type'],
                    'start_time' => $workout['start_time'],
                    'end_time' => $workout['end_time'],
                    'distance_meters' => $workout['distance_meters'] ?? null,
                    'duration_seconds' => $workout['duration_seconds'] ?? null,
                    'avg_heart_rate' => $workout['avg_heart_rate'] ?? null,
                    'max_heart_rate' => $workout['max_heart_rate'] ?? null,
                    'calories_burned' => $workout['calories_burned'] ?? null,
                    'metadata' => $workout['metadata'] ?? null,
                ];

                if (filled($attributes['external_id'])) {
                    $user->workouts()->updateOrCreate($attributes, $values);
                } else {
                    $user->workouts()->create($attributes + $values);
                }

                $workoutCount++;
            }

            $user->syncStates()->updateOrCreate(
                ['source' => 'healthkit'],
                [
                    'cursor' => $validated['cursor'] ?? null,
                    'last_synced_at' => now(),
                    'status' => 'synced',
                    'error_message' => null,
                    'metadata' => [
                        'samples_received' => $sampleCount,
                        'workouts_received' => $workoutCount,
                    ],
                ],
            );
        });

        return response()->json([
            'status' => 'synced',
            'received' => [
                'samples' => $sampleCount,
                'workouts' => $workoutCount,
            ],
        ], 202);
    }

    public function data(Request $request)
    {
        $sampleLimit = min((int) $request->query('sample_limit', 100), 500);
        $workoutLimit = min((int) $request->query('workout_limit', 50), 200);

        return response()->json([
            'samples' => $request->user()
                ->healthMetrics()
                ->where('source', 'healthkit')
                ->latest('measured_at')
                ->limit($sampleLimit)
                ->get(),
            'workouts' => $request->user()
                ->workouts()
                ->where('source', 'healthkit')
                ->latest('start_time')
                ->limit($workoutLimit)
                ->get(),
            'sync_state' => $request->user()->syncStates()->where('source', 'healthkit')->first(),
        ]);
    }

    public function webhook()
    {
        return response()->json(['status' => 'accepted'], 202);
    }

    public function clear(Request $request)
    {
        $request->user()->healthMetrics()->where('source', 'healthkit')->delete();
        $request->user()->workouts()->where('source', 'healthkit')->delete();
        $request->user()->syncStates()->where('source', 'healthkit')->delete();

        return response()->json(['status' => 'cleared']);
    }
}
