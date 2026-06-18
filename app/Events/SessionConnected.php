<?php

namespace App\Events;

use App\Models\CallSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SessionConnected implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public CallSession $session)
    {
        $this->session->load(['voucher', 'device']);
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('admin-dashboard'),
            new Channel('device.' . $this->session->device_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'session_id' => $this->session->id,
            'device_id' => $this->session->device_id,
            'device_name' => $this->session->device->name,
            'voucher_code' => $this->session->voucher->code,
            'room_code' => $this->session->room_code,
            'status' => $this->session->status_panggilan,
            'remaining_seconds' => $this->session->remaining_seconds,
            'started_at' => $this->session->started_at->toISOString(),
        ];
    }
}
