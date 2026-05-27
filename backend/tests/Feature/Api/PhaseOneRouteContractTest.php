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
        $this->getJson('/api/v1/docs')
            ->assertOk()
            ->assertJsonPath('version', 'v1')
            ->assertJsonPath('base_paths.current', '/api/v1')
            ->assertJsonPath('endpoints.Authentication', '/api/v1/auth/*')
            ->assertJsonPath('endpoints.Athletes', '/api/v1/athletes/*')
            ->assertJsonPath('endpoints.Workouts', '/api/v1/workouts/*')
            ->assertJsonPath('endpoints.Files', '/api/v1/files/*')
            ->assertJsonPath('endpoints.HealthKit', '/api/v1/healthkit/*')
            ->assertJsonPath('endpoints.Coaching', '/api/v1/coaching/*')
            ->assertJsonPath('endpoints.Devices', '/api/v1/devices/*')
            ->assertJsonPath('endpoints.PowerSync', '/api/v1/powersync/*')
            ->assertJsonPath('resources.healthkit_sample_types.0', 'heart_rate')
            ->assertJsonPath('examples.healthkit_sync.method', 'POST');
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

    public function test_legacy_and_versioned_routes_are_both_available(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/health')->assertOk();
        $this->getJson('/api/v1/health')->assertOk();
        $this->getJson('/api/auth/user')->assertOk();
        $this->getJson('/api/v1/auth/user')->assertOk();
    }

    public function test_api_routes_are_rate_limited(): void
    {
        config(['api.rate_limit_per_minute' => 1]);

        $this->getJson('/api/v1/health')->assertOk();
        $this->getJson('/api/v1/health')->assertTooManyRequests();
    }
}
