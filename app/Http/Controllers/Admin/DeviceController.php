<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\CallSession;
use App\Services\TimerService;
use App\Events\ForceStop;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function __construct(
        private TimerService $timerService
    ) {}

    public function index()
    {
        app(\App\Services\TimerService::class)->cleanOrphanedSessions();
        $devices = Device::withCount('sessions')->get();
        return view('admin.devices.index', compact('devices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $device = Device::create([
            'name' => $request->name,
            'device_token' => Str::random(64),
            'status' => 'offline',
        ]);

        return redirect()->route('admin.devices.index')
            ->with('success', "Device '{$device->name}' berhasil ditambahkan. Token: {$device->device_token}");
    }

    public function show(Device $device)
    {
        $sessions = $device->sessions()
            ->with('voucher')
            ->latest('started_at')
            ->paginate(15);

        return view('admin.devices.show', compact('device', 'sessions'));
    }

    public function forceStop(Device $device)
    {
        $activeSession = $device->activeSession();

        if ($activeSession) {
            $this->timerService->forceStopSession($activeSession);
            return back()->with('success', "Session di {$device->name} berhasil dihentikan.");
        }

        return back()->with('error', 'Tidak ada session aktif di device ini.');
    }

    public function destroy(Device $device)
    {
        if ($device->activeSession()) {
            return back()->with('error', 'Tidak bisa menghapus device yang sedang digunakan.');
        }

        $device->delete();
        return back()->with('success', "Device '{$device->name}' berhasil dihapus.");
    }
}
