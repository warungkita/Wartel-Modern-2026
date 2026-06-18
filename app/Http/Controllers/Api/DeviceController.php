<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Events\DeviceStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    /**
     * Register a new device or re-register existing
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $token = Str::random(64);

        $device = Device::create([
            'name' => $request->name,
            'device_token' => $token,
            'status' => 'online',
            'last_heartbeat' => now(),
        ]);

        return response()->json([
            'success' => true,
            'device' => [
                'id' => $device->id,
                'name' => $device->name,
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Device heartbeat to update online status
     */
    public function heartbeat(Request $request)
    {
        $device = $request->attributes->get('device');

        $previousStatus = $device->status;
        $device->update([
            'last_heartbeat' => now(),
            'status' => $device->status === 'in_use' ? 'in_use' : 'online',
        ]);

        if ($previousStatus !== $device->status) {
            broadcast(new DeviceStatusChanged($device))->toOthers();
        }

        return response()->json([
            'success' => true,
            'status' => $device->status,
        ]);
    }
}
