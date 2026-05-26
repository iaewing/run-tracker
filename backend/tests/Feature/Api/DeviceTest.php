<?php

namespace Tests\Feature\Api;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DeviceTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_devices(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $deviceId = $this->postJson('/api/devices', [
            'name' => 'UnaWatch Dev Kit',
            'type' => 'watch',
            'serial_number' => 'UW-001',
            'firmware_version' => '0.1.0',
        ])
            ->assertCreated()
            ->assertJsonPath('name', 'UnaWatch Dev Kit')
            ->json('id');

        $this->postJson("/api/devices/{$deviceId}/sync")
            ->assertOk()
            ->assertJsonPath('status', 'synced')
            ->assertJsonPath('device.id', $deviceId);

        $this->getJson("/api/devices/{$deviceId}/status")
            ->assertOk()
            ->assertJsonPath('registered', true);
    }

    public function test_user_cannot_read_another_users_device(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $device = Device::create([
            'user_id' => $owner->id,
            'name' => 'Private Watch',
            'type' => 'watch',
            'serial_number' => 'UW-PRIVATE',
        ]);

        Sanctum::actingAs($other);

        $this->getJson("/api/devices/{$device->id}")
            ->assertNotFound();
    }
}
