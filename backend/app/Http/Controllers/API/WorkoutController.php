<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    /**
     * Display a listing of workouts.
     */
    public function index(Request $request)
    {
        $workouts = $request->user()->workouts()->latest()->paginate(15);

        return response()->json($workouts);
    }

    /**
     * Store a newly created workout in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sport_type' => 'required|string|in:running,cycling,swimming,walking',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'distance_meters' => 'nullable|numeric|min:0',
            'duration_seconds' => 'nullable|integer|min:0',
            'avg_heart_rate' => 'nullable|integer|min:0|max:220',
            'max_heart_rate' => 'nullable|integer|min:0|max:220',
            'calories_burned' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $workout = $request->user()->workouts()->create($validated);

        return response()->json($workout, 201);
    }

    /**
     * Display the specified workout.
     */
    public function show(Request $request, string $id)
    {
        $workout = $request->user()->workouts()->findOrFail($id);

        return response()->json($workout);
    }

    /**
     * Update the specified workout in storage.
     */
    public function update(Request $request, string $id)
    {
        $workout = $request->user()->workouts()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'sport_type' => 'sometimes|string|in:running,cycling,swimming,walking',
            'start_time' => 'sometimes|date',
            'end_time' => 'sometimes|date|after:start_time',
            'distance_meters' => 'sometimes|numeric|min:0',
            'duration_seconds' => 'sometimes|integer|min:0',
            'avg_heart_rate' => 'sometimes|integer|min:0|max:220',
            'max_heart_rate' => 'sometimes|integer|min:0|max:220',
            'calories_burned' => 'sometimes|integer|min:0',
            'notes' => 'sometimes|string',
        ]);

        $workout->update($validated);

        return response()->json($workout);
    }

    /**
     * Remove the specified workout from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $workout = $request->user()->workouts()->findOrFail($id);
        $workout->delete();

        return response()->json(['message' => 'Workout deleted successfully']);
    }
}
