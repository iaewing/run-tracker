<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PhaseOneRouteContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_docs_expose_documented_mobile_endpoint_categories(): void
    {
        $this->getJson('/api/docs')
            ->assertOk()
            ->assertJsonPath('endpoints.Authentication', '/api/auth/*')
            ->assertJsonPath('endpoints.Athletes', '/api/athletes/*')
            ->assertJsonPath('endpoints.Workouts', '/api/workouts/*')
            ->assertJsonPath('endpoints.Files', '/api/files/*')
            ->assertJsonPath('endpoints.HealthKit', '/api/healthkit/*')
            ->assertJsonPath('endpoints.Coaching', '/api/coaching/*')
            ->assertJsonPath('endpoints.Devices', '/api/devices/*')
            ->assertJsonPath('endpoints.PowerSync', '/api/powersync/*');
    }

    public function test_phase_one_integration_endpoints_are_reachable_for_authenticated_users(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/healthkit/data')->assertOk();
        $this->getJson('/api/coaching/insights')->assertOk();
        $this->getJson('/api/powersync/token')->assertOk();
        $this->postJson('/api/healthkit/sync', ['samples' => [], 'workouts' => []])->assertAccepted();
        $this->postJson('/api/powersync/webhook')->assertAccepted();
    }
}
