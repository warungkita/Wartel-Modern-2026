<?php

namespace App\Services;

use App\Models\CallSession;
use App\Models\Voucher;
use App\Models\Device;
use App\Events\SessionStarted;
use App\Events\SessionEnded;
use App\Events\SessionConnected;
use App\Events\TimerUpdate;
use App\Events\ForceStop;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TimerService
{
    /**
     * Start a new session for a voucher on a device
     */
    public function startSession(Voucher $voucher, Device $device, ?int $santriId = null): CallSession
    {
        return DB::transaction(function () use ($voucher, $device, $santriId) {
            // Ensure no active session on this device
            $activeSession = $device->activeSession();
            if ($activeSession) {
                $this->endSession($activeSession, 'error');
            }

            $roomCode = 'Wartel-' . strtoupper(Str::random(6));

            $session = CallSession::create([
                'voucher_id' => $voucher->id,
                'device_id' => $device->id,
                'santri_id' => $santriId,
                'room_code' => $roomCode,
                'status_panggilan' => 'connected',
                'started_at' => now(),
            ]);

            $device->update(['status' => 'in_use']);

            // Broadcast session started
            broadcast(new SessionStarted($session))->toOthers();

            return $session;
        });
    }

    /**
     * Receiver has joined the call, start the actual timer
     */
    public function receiverJoined(CallSession $session): CallSession
    {
        if ($session->status_panggilan === 'waiting' && !$session->ended_at) {
            $session->update([
                'status_panggilan' => 'connected',
                'started_at' => now(), // Reset started_at to now to begin countdown
            ]);

            // Broadcast session connected
            broadcast(new SessionConnected($session->fresh(['voucher', 'device'])))->toOthers();
        }

        return $session;
    }

    /**
     * End an active session
     */
    public function endSession(CallSession $session, string $reason = 'user_stop'): CallSession
    {
        return DB::transaction(function () use ($session, $reason) {
            if (!$session->isActive()) {
                return $session;
            }

            $elapsed = (int) abs(now()->diffInSeconds($session->started_at));

            $session->update([
                'ended_at' => now(),
                'duration_seconds' => $elapsed,
                'end_reason' => $reason,
            ]);

            // Update voucher used duration
            $session->voucher->addUsedDuration($elapsed);

            // Update device status based on offline context
            $isOffline = in_array($reason, ['device_offline', 'abandoned_before_connect']) || 
                        ($session->device->last_heartbeat && $session->device->last_heartbeat->diffInSeconds(now()) > 120);

            if ($isOffline) {
                $session->device->update(['status' => 'offline']);
            } else {
                $session->device->update(['status' => 'online']);
            }

            // Broadcast session ended
            broadcast(new SessionEnded($session->fresh(['voucher', 'device'])))->toOthers();

            return $session->fresh();
        });
    }

    /**
     * Get remaining seconds for an active session (authoritative)
     */
    public function getRemainingSeconds(CallSession $session): int
    {
        if (!$session->isActive()) {
            return 0;
        }

        return $session->remaining_seconds;
    }

    /**
     * Process heartbeat: check timer and broadcast update
     */
    public function processHeartbeat(CallSession $session): array
    {
        $remaining = $this->getRemainingSeconds($session);

        // Broadcast timer update to admin dashboard
        broadcast(new TimerUpdate($session, $remaining))->toOthers();

        // Check if time is up
        if ($remaining <= 0) {
            $this->endSession($session, 'time_up');

            // Send force stop command to device
            broadcast(new ForceStop($session->device))->toOthers();

            return [
                'remaining_seconds' => 0,
                'status' => 'time_up',
            ];
        }

        return [
            'remaining_seconds' => $remaining,
            'status' => 'active',
            'status_panggilan' => $session->status_panggilan,
        ];
    }

    /**
     * Force stop a session from admin
     */
    public function forceStopSession(CallSession $session): void
    {
        $this->endSession($session, 'admin_stop');
        broadcast(new ForceStop($session->device))->toOthers();
    }

    /**
     * Clean up orphaned sessions where the device went offline or time is up
     */
    public function cleanOrphanedSessions(): void
    {
        // Find devices that haven't sent a heartbeat for 2 minutes
        $cutoff = now()->subMinutes(2);
        
        $orphanedDevices = Device::where('last_heartbeat', '<', $cutoff)
            ->where('status', '!=', 'offline')
            ->get();
            
        foreach ($orphanedDevices as $device) {
            // Update device status first
            $device->update(['status' => 'offline']);
            
            // End any active sessions for this device
            $activeSession = $device->activeSession();
            if ($activeSession) {
                // Determine if it was waiting or connected
                $reason = 'device_offline';
                if ($activeSession->status_panggilan === 'waiting') {
                    $reason = 'abandoned_before_connect';
                }
                
                $this->endSession($activeSession, $reason);
            }
        }
        
        // Also check any active sessions that have run out of time
        // (in case heartbeat failed right at the end of the session)
        $activeSessions = CallSession::whereNull('ended_at')
            ->where('status_panggilan', 'connected')
            ->get();
            
        foreach ($activeSessions as $session) {
            if ($this->getRemainingSeconds($session) <= 0) {
                $this->endSession($session, 'time_up');
            }
        }
    }
}
