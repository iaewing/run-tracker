<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class HealthKitSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_healthkit_sync_persists_samples_workouts_and_sync_state(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'cursor' => 'hk-cursor-1',
            'samples' => [
                [
                    'external_id' => 'sample-heart-rate-1',
                    'type' => 'heart_rate',
                    'value' => 150,
                    'unit' => 'count/min',
                    'measured_at' => '2026-05-26T10:05:00Z',
                    'metadata' => ['device' => 'Apple Watch'],
                ],
                [
                    'external_id' => 'sample-steps-1',
                    'type' => 'steps',
                    'value' => 1200,
                    'unit' => 'count',
                    'measured_at' => '2026-05-26T10:30:00Z',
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
                    'avg_heart_rate' => 145,
                    'calories_burned' => 520,
                ],
            ],
        ];

        $this->postJson('/api/healthkit/sync', $payload)
            ->assertAccepted()
            ->assertJsonPath('status', 'synced')
            ->assertJsonPath('received.samples', 2)
            ->assertJsonPath('received.workouts', 1);

        $this->assertDatabaseHas('health_metrics', [
            'user_id' => $user->id,
            'source' => 'healthkit',
            'external_id' => 'sample-heart-rate-1',
            'type' => 'heart_rate',
        ]);
        $this->assertDatabaseHas('workouts', [
            'user_id' => $user->id,
            'source' => 'healthkit',
            'external_id' => 'healthkit-workout-1',
            'title' => 'HealthKit Morning Run',
        ]);
        $this->assertDatabaseHas('sync_states', [
            'user_id' => $user->id,
            'source' => 'healthkit',
            'cursor' => 'hk-cursor-1',
            'status' => 'synced',
        ]);
    }

    public function test_healthkit_sync_upserts_records_with_external_ids(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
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
                    'title' => 'Original Title',
                    'sport_type' => 'running',
                    'start_time' => '2026-05-26T10:00:00Z',
                    'end_time' => '2026-05-26T10:45:00Z',
                ],
            ],
        ];

        $this->postJson('/api/healthkit/sync', $payload)->assertAccepted();

        $payload['samples'][0]['value'] = 152;
        $payload['workouts'][0]['title'] = 'Updated Title';
        $this->postJson('/api/healthkit/sync', $payload)->assertAccepted();

        $this->assertDatabaseCount('health_metrics', 1);
        $this->assertDatabaseCount('workouts', 1);
        $this->assertDatabaseHas('health_metrics', [
            'external_id' => 'sample-heart-rate-1',
            'value' => 152,
        ]);
        $this->assertDatabaseHas('workouts', [
            'external_id' => 'healthkit-workout-1',
            'title' => 'Updated Title',
        ]);
    }

    public function test_healthkit_data_and_clear_are_scoped_to_authenticated_user(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/healthkit/sync', [
            'samples' => [
                [
                    'type' => 'active_energy',
                    'value' => 120,
                    'unit' => 'kcal',
                    'measured_at' => '2026-05-26T10:05:00Z',
                ],
            ],
        ])->assertAccepted();

        $this->getJson('/api/healthkit/data')
            ->assertOk()
            ->assertJsonCount(1, 'samples')
            ->assertJsonPath('sync_state.source', 'healthkit');

        $this->deleteJson('/api/healthkit/clear')
            ->assertOk()
            ->assertJsonPath('status', 'cleared');

        $this->assertDatabaseCount('health_metrics', 0);
        $this->assertDatabaseCount('sync_states', 0);
    }
}
