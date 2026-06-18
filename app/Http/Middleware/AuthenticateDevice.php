<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;

class AuthenticateDevice
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-Device-Token');

        if (!$token) {
            return response()->json(['error' => 'Device token required'], 401);
        }

        $device = Device::where('device_token', $token)->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid device token'], 401);
        }

        $request->merge(['device' => $device]);
        $request->attributes->set('device', $device);

        return $next($request);
    }
}
