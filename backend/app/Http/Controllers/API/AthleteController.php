<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AthleteController extends Controller
{
    public function index(Request $request)
    {
        return response()->json($request->user()->athlete()->get());
    }

    public function show(Request $request, string $id)
    {
        $athlete = $request->user()->athlete()->whereKey($id)->firstOrFail();

        return response()->json($athlete);
    }

    public function update(Request $request, string $id)
    {
        $athlete = $request->user()->athlete()->whereKey($id)->firstOrFail();

        $validated = $request->validate([
            'display_name' => 'sometimes|nullable|string|max:255',
            'birthdate' => 'sometimes|nullable|date',
            'sex' => 'sometimes|nullable|string|max:32',
            'height_cm' => 'sometimes|nullable|numeric|min:0|max:300',
            'weight_kg' => 'sometimes|nullable|numeric|min:0|max:500',
            'max_heart_rate' => 'sometimes|nullable|integer|min:40|max:240',
            'resting_heart_rate' => 'sometimes|nullable|integer|min:20|max:140',
            'goals' => 'sometimes|nullable|array',
        ]);

        $athlete->update($validated);

        return response()->json($athlete);
    }

    public function stats(Request $request, string $id)
    {
        $athlete = $request->user()->athlete()->whereKey($id)->firstOrFail();
        $workouts = $request->user()->workouts();

        return response()->json([
            'athlete_id' => $athlete->id,
            'workout_count' => (clone $workouts)->count(),
            'total_distance_meters' => (float) (clone $workouts)->sum('distance_meters'),
            'total_duration_seconds' => (int) (clone $workouts)->sum('duration_seconds'),
        ]);
    }

    public function trends(Request $request, string $id)
    {
        $athlete = $request->user()->athlete()->whereKey($id)->firstOrFail();

        return response()->json([
            'athlete_id' => $athlete->id,
            'status' => 'insufficient_data',
            'window_days' => 30,
        ]);
    }

    public function setGoals(Request $request, string $id)
    {
        $athlete = $request->user()->athlete()->whereKey($id)->firstOrFail();

        $validated = $request->validate([
            'goals' => 'required|array',
        ]);

        $athlete->update($validated);

        return response()->json($athlete);
    }
}
