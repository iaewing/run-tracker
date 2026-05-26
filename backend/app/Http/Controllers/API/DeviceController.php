<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Display a listing of devices.
     */
    public function index(Request $request)
    {
        $devices = $request->user()->devices()->latest()->paginate(15);

        return response()->json($devices);
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:watch,phone,tablet',
            'serial_number' => 'required|string|unique:devices,serial_number',
            'firmware_version' => 'nullable|string|max:50',
        ]);

        $device = $request->user()->devices()->create($validated);

        return response()->json($device, 201);
    }

    /**
     * Display the specified device.
     */
    public function show(Request $request, string $id)
    {
        $device = $request->user()->devices()->findOrFail($id);

        return response()->json($device);
    }

    /**
     * Update the specified device in storage.
     */
    public function update(Request $request, string $id)
    {
        $device = $request->user()->devices()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|in:watch,phone,tablet',
            'serial_number' => 'sometimes|string|unique:devices,serial_number,'.$id,
            'firmware_version' => 'sometimes|string|max:50',
            'last_synced_at' => 'sometimes|date',
        ]);

        $device->update($validated);

        return response()->json($device);
    }

    /**
     * Remove the specified device from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $device = $request->user()->devices()->findOrFail($id);
        $device->delete();

        return response()->json(['message' => 'Device deleted successfully']);
    }

    public function sync(Request $request, string $id)
    {
        $device = $request->user()->devices()->findOrFail($id);
        $device->forceFill(['last_synced_at' => now()])->save();

        return response()->json([
            'device' => $device->fresh(),
            'status' => 'synced',
        ]);
    }

    public function status(Request $request, string $id)
    {
        $device = $request->user()->devices()->findOrFail($id);

        return response()->json([
            'device_id' => $device->id,
            'last_synced_at' => $device->last_synced_at?->toISOString(),
            'registered' => true,
        ]);
    }
}
