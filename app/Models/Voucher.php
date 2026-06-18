<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'total_duration_minutes',
        'used_duration_seconds',
        'status',
        'price',
        'santri_id',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(CallSession::class);
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    /**
     * Get remaining duration in seconds
     */
    public function getRemainingSecondsAttribute(): int
    {
        $total = $this->total_duration_minutes * 60;
        $remaining = $total - $this->used_duration_seconds;
        return max(0, $remaining);
    }

    /**
     * Check if voucher has remaining time
     */
    public function hasRemainingTime(): bool
    {
        return $this->remaining_seconds > 0 && $this->status === 'active';
    }

    /**
     * Check if voucher is usable (active and has time)
     */
    public function isUsable(): bool
    {
        return $this->status === 'active' && $this->hasRemainingTime();
    }

    /**
     * Add used duration and check if depleted
     */
    public function addUsedDuration(int $seconds): void
    {
        $this->used_duration_seconds += $seconds;

        $total = $this->total_duration_minutes * 60;
        if ($this->used_duration_seconds >= $total) {
            $this->used_duration_seconds = $total;
            $this->status = 'depleted';
        }

        $this->save();
    }
}
