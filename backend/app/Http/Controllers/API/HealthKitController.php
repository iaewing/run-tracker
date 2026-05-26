<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HealthKitController extends Controller
{
    public function sync(Request $request)
    {
        $validated = $request->validate([
            'samples' => 'sometimes|array',
            'workouts' => 'sometimes|array',
        ]);

        return response()->json([
            'status' => 'accepted',
            'received' => [
                'samples' => count($validated['samples'] ?? []),
                'workouts' => count($validated['workouts'] ?? []),
            ],
        ], 202);
    }

    public function data()
    {
        return response()->json([
            'samples' => [],
            'workouts' => [],
        ]);
    }

    public function webhook()
    {
        return response()->json(['status' => 'accepted'], 202);
    }

    public function clear()
    {
        return response()->json(['status' => 'accepted'], 202);
    }
}
