<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallSession extends Model
{
    protected $fillable = [
        'voucher_id',
        'device_id',
        'santri_id',
        'room_code',
        'status_panggilan',
        'started_at',
        'ended_at',
        'duration_seconds',
        'end_reason',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Santri::class);
    }

    public function isActive(): bool
    {
        return is_null($this->ended_at);
    }

    /**
     * Get elapsed seconds since session started
     */
    public function getElapsedSecondsAttribute(): int
    {
        if ($this->status_panggilan === 'waiting') {
            return 0;
        }

        if ($this->ended_at) {
            return $this->duration_seconds;
        }

        return (int) abs(now()->diffInSeconds($this->started_at));
    }

    /**
     * Get remaining seconds for this session based on voucher
     */
    public function getRemainingSecondsAttribute(): int
    {
        $voucher = $this->voucher;
        $totalVoucherSeconds = $voucher->total_duration_minutes * 60;
        $previouslyUsed = $voucher->used_duration_seconds;
        $currentElapsed = $this->elapsed_seconds;

        $remaining = $totalVoucherSeconds - $previouslyUsed - $currentElapsed;
        return max(0, $remaining);
    }
}
