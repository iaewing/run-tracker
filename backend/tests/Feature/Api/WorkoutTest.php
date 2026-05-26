<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Workout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WorkoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_and_delete_workout(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $workoutId = $this->postJson('/api/workouts', [
            'title' => 'Morning Run',
            'sport_type' => 'running',
            'start_time' => '2026-05-26T10:00:00Z',
            'end_time' => '2026-05-26T10:45:00Z',
            'distance_meters' => 8000,
            'duration_seconds' => 2700,
            'avg_heart_rate' => 145,
        ])
            ->assertCreated()
            ->assertJsonPath('title', 'Morning Run')
            ->json('id');

        $this->patchJson("/api/workouts/{$workoutId}", [
            'title' => 'Morning Progression Run',
        ])
            ->assertOk()
            ->assertJsonPath('title', 'Morning Progression Run');

        $this->deleteJson("/api/workouts/{$workoutId}")
            ->assertOk();

        $this->assertDatabaseMissing('workouts', ['id' => $workoutId]);
    }

    public function test_user_cannot_read_another_users_workout(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $workout = Workout::create([
            'user_id' => $owner->id,
            'title' => 'Private Run',
            'sport_type' => 'running',
            'start_time' => '2026-05-26T10:00:00Z',
            'end_time' => '2026-05-26T10:45:00Z',
        ]);

        Sanctum::actingAs($other);

        $this->getJson("/api/workouts/{$workout->id}")
            ->assertNotFound();
    }
}
