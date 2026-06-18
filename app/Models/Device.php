<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'name',
        'device_token',
        'status',
        'last_heartbeat',
    ];

    protected $casts = [
        'last_heartbeat' => 'datetime',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(CallSession::class);
    }

    public function activeSession()
    {
        return $this->sessions()->whereNull('ended_at')->latest('started_at')->first();
    }

    public function isInUse(): bool
    {
        return $this->status === 'in_use';
    }
}
