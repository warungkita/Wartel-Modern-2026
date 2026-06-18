@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card purple">
        <div class="stat-label">Total Voucher</div>
        <div class="stat-value">{{ $stats['total_vouchers'] }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">{{ $stats['active_vouchers'] }} aktif</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Sesi Hari Ini</div>
        <div class="stat-value">{{ $stats['total_sessions_today'] }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">{{ $stats['active_sessions'] }} sedang aktif</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value">{{ number_format($stats['revenue_today']) }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">Rupiah</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">Sesi Aktif</div>
        <div class="stat-value">{{ $stats['active_sessions'] }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">dari {{ $devices->count() }} tablet</div>
    </div>
</div>

<!-- Device Monitor -->
<h3 style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 700;">
    <i class="fas fa-tablet-alt" style="color: #6366f1; margin-right: 0.5rem;"></i>
    Monitor Tablet Real-time
</h3>

<div class="device-grid" id="device-grid">
    @foreach($devices as $device)
    <div class="device-card" id="device-{{ $device->id }}">
        <div class="device-header">
            <div class="device-name">
                <i class="fas fa-tablet-alt" style="color: #6366f1; margin-right: 0.35rem;"></i>
                {{ $device->name }}
            </div>
            <span class="device-status status-{{ $device->status }}">
                <span class="pulse-dot {{ $device->status !== 'offline' ? 'active' : 'inactive' }}"></span>
                {{ $device->status === 'in_use' ? 'Digunakan' : ($device->status === 'online' ? 'Online' : 'Offline') }}
            </span>
        </div>

        @php
            $activeSession = $device->sessions->first();
        @endphp

        @if($activeSession)
            <div class="device-timer" id="timer-{{ $device->id }}" data-remaining="{{ $activeSession->remaining_seconds }}">
                {{ gmdate('i:s', $activeSession->remaining_seconds) }}
            </div>
            <div class="device-meta" style="align-items: flex-end;">
                <div>
                    @if($activeSession->santri)
                        <div style="color:var(--text-primary); font-weight:600; margin-bottom:4px;">
                            <i class="fas fa-user-graduate" style="color:var(--text-muted); font-size:0.8rem;"></i> {{ $activeSession->santri->name }}
                        </div>
                    @endif
                    <div style="font-family:monospace; color:var(--text-secondary);"><i class="fas fa-ticket-alt"></i> {{ $activeSession->voucher->code }}</div>
                </div>
                <form action="{{ route('admin.devices.forceStop', $device) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Hentikan sesi di {{ $device->name }}?')">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-stop"></i> Stop
                    </button>
                </form>
            </div>
        @else
            <div class="device-timer" style="color: #334155;">
                --:--
            </div>
            <div class="device-meta">
                <span>Tidak ada sesi aktif</span>
                <span>{{ $device->last_heartbeat ? $device->last_heartbeat->diffForHumans() : 'Belum terhubung' }}</span>
            </div>
        @endif
    </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
    // Client-side timer countdown
    document.querySelectorAll('[id^="timer-"]').forEach(el => {
        let remaining = parseInt(el.dataset.remaining || 0);
        if (remaining <= 0) return;

        const interval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);
                el.textContent = '00:00';
                el.style.color = '#ef4444';
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            el.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

            // Warn when < 60 seconds
            if (remaining < 60) {
                el.style.color = '#ef4444';
            } else if (remaining < 180) {
                el.style.color = '#f59e0b';
            }
        }, 1000);
    });

    // Auto-refresh dashboard every 30 seconds
    setTimeout(() => location.reload(), 30000);
</script>
@endsection
