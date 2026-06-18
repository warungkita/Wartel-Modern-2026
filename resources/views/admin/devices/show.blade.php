@extends('admin.layouts.app')

@section('page-title', 'Detail: ' . $device->name)

@section('content')
<!-- Device Info Card -->
<div class="card mb-4">
    <div class="flex justify-between items-center" style="margin-bottom: 1rem;">
        <div>
            <h3 style="font-size: 1.1rem; font-weight: 700;">
                <i class="fas fa-tablet-alt" style="color: #6366f1; margin-right: 0.5rem;"></i>
                {{ $device->name }}
            </h3>
            <p style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;">Token: <code>{{ $device->device_token }}</code></p>
        </div>
        <span class="device-status status-{{ $device->status }}">
            <span class="pulse-dot {{ $device->status !== 'offline' ? 'active' : 'inactive' }}"></span>
            {{ $device->status === 'in_use' ? 'Digunakan' : ($device->status === 'online' ? 'Online' : 'Offline') }}
        </span>
    </div>
</div>

<!-- Sessions History -->
<h4 style="margin-bottom: 1rem; font-size: 1rem; font-weight: 600;">Riwayat Sesi</h4>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Voucher</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Durasi</th>
                <th>Alasan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
            <tr>
                <td>{{ $session->id }}</td>
                <td><strong style="font-family: monospace;">{{ $session->voucher->code }}</strong></td>
                <td>{{ $session->started_at->format('d/m/Y H:i:s') }}</td>
                <td>{{ $session->ended_at ? $session->ended_at->format('d/m/Y H:i:s') : '-' }}</td>
                <td>{{ gmdate('i:s', $session->duration_seconds) }}</td>
                <td>
                    @if($session->end_reason)
                        <span class="badge {{ $session->end_reason === 'time_up' ? 'badge-depleted' : ($session->end_reason === 'user_stop' ? 'badge-active' : 'badge-disabled') }}">
                            {{ $session->end_reason }}
                        </span>
                    @else
                        <span class="badge badge-active">active</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada riwayat sesi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $sessions->links('pagination::simple-default') }}
</div>

<div class="mt-4">
    <a href="{{ route('admin.devices.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@endsection
