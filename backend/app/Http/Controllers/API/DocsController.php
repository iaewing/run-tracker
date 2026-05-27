<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

class DocsController extends Controller
{
    public function __invoke()
    {
        return response()->json([
            'name' => config('app.name'),
            'version' => 'v1',
            'base_paths' => [
                'current' => '/api/v1',
                'legacy' => '/api',
            ],
            'authentication' => [
                'type' => 'Bearer token',
                'header' => 'Authorization: Bearer {token}',
                'token_type' => 'Laravel Sanctum personal access token',
            ],
            'rate_limit' => [
                'limit' => (int) config('api.rate_limit_per_minute'),
                'window_seconds' => 60,
            ],
            'endpoints' => [
                'Authentication' => '/api/v1/auth/*',
                'Athletes' => '/api/v1/athletes/*',
                'Workouts' => '/api/v1/workouts/*',
                'Files' => '/api/v1/files/*',
                'HealthKit' => '/api/v1/healthkit/*',
                'Coaching' => '/api/v1/coaching/*',
                'Devices' => '/api/v1/devices/*',
                'PowerSync' => '/api/v1/powersync/*',
            ],
            'resources' => [
                'healthkit_sample_types' => [
                    'heart_rate',
                    'steps',
                    'active_energy',
                    'distance',
                    'vo2_max',
                    'resting_heart_rate',
                ],
                'workout_sport_types' => [
                    'running',
                    'cycling',
                    'swimming',
                    'walking',
                ],
                'sync_tables' => [
                    'workouts',
                    'health_metrics',
                    'athletes',
                    'devices',
                ],
            ],
            'examples' => [
                'register' => [
                    'method' => 'POST',
                    'path' => '/api/v1/auth/register',
                    'body' => [
                        'name' => 'Test Runner',
                        'email' => 'runner@example.com',
                        'password' => 'password-secret',
                        'password_confirmation' => 'password-secret',
                    ],
                ],
                'healthkit_sync' => [
                    'method' => 'POST',
                    'path' => '/api/v1/healthkit/sync',
                    'body' => [
                        'cursor' => 'hk-cursor-1',
                        'samples' => [
                            [
                                'external_id' => 'sample-heart-rate-1',
                                'type' => 'heart_rate',
                                'value' => 150,
                                'unit' => 'count/min',
                                'measured_at' => '2026-05-26T10:05:00Z',
                            ],
                        ],
                        'workouts' => [
                            [
                                'external_id' => 'healthkit-workout-1',
                                'title' => 'HealthKit Morning Run',
                                'sport_type' => 'running',
                                'start_time' => '2026-05-26T10:00:00Z',
                                'end_time' => '2026-05-26T10:45:00Z',
                                'distance_meters' => 8000,
                                'duration_seconds' => 2700,
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
