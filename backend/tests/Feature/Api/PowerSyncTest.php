<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PowerSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_powersync_webhook_records_sync_state_and_token_reports_it(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/powersync/webhook', [
            'source' => 'powersync',
            'cursor' => 'ps-cursor-1',
            'status' => 'synced',
            'metadata' => ['bucket' => 'user-data'],
        ])->assertAccepted();

        $this->assertDatabaseHas('sync_states', [
            'user_id' => $user->id,
            'source' => 'powersync',
            'cursor' => 'ps-cursor-1',
            'status' => 'synced',
        ]);

        $this->getJson('/api/powersync/token')
            ->assertOk()
            ->assertJsonPath('user_id', (string) $user->id)
            ->assertJsonPath('sync_states.0.source', 'powersync')
            ->assertJsonPath('sync_states.0.cursor', 'ps-cursor-1')
            ->assertJsonPath('tables.0', 'workouts');
    }
}
