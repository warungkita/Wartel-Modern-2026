<?php

namespace App\Events;

use App\Models\Device;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ForceStop implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Device $device) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('device.' . $this->device->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'command' => 'force_stop',
            'device_id' => $this->device->id,
        ];
    }
}
