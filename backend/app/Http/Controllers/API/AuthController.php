<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->athlete()->create([
            'display_name' => $user->name,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Login user and create token
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($validated)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Get the authenticated user
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Logout user (revoke token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'token' => $request->user()->createToken('auth_token')->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }

    public function powerSyncToken(Request $request)
    {
        $syncStates = $request->user()
            ->syncStates()
            ->get(['source', 'cursor', 'last_synced_at', 'status']);

        return response()->json([
            'user_id' => (string) $request->user()->id,
            'expires_at' => now()->addHour()->toISOString(),
            'configured' => filled(config('services.powersync.jwt_secret')),
            'sync_states' => $syncStates,
            'tables' => [
                'workouts',
                'health_metrics',
                'athletes',
                'devices',
            ],
        ]);
    }

    public function powerSyncWebhook(Request $request)
    {
        $validated = $request->validate([
            'source' => 'sometimes|string|max:64',
            'cursor' => 'sometimes|nullable|string',
            'status' => 'sometimes|string|in:idle,syncing,synced,failed',
            'error_message' => 'sometimes|nullable|string',
            'metadata' => 'sometimes|nullable|array',
        ]);

        $request->user()->syncStates()->updateOrCreate(
            ['source' => $validated['source'] ?? 'powersync'],
            [
                'cursor' => $validated['cursor'] ?? null,
                'last_synced_at' => now(),
                'status' => $validated['status'] ?? 'synced',
                'error_message' => $validated['error_message'] ?? null,
                'metadata' => $validated['metadata'] ?? null,
            ],
        );

        return response()->json([
            'status' => 'accepted',
        ], 202);
    }
}
