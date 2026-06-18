@extends('admin.layouts.app')

@section('page-title', 'Riwayat Sesi Panggilan')

@section('content')
<!-- Filters -->
<div class="card mb-4">
    <form method="GET" action="{{ route('admin.sessions.index') }}" class="flex gap-2 items-center" style="flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;">
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" style="width: 160px;">
        </div>
        <span style="color: #64748b;">sampai</span>
        <div class="form-group" style="margin-bottom: 0;">
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" style="width: 160px;">
        </div>
        <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
        <a href="{{ route('admin.sessions.export', request()->query()) }}" class="btn btn-sm" style="background-color: #16a34a; color: #fff; border: none;"><i class="fas fa-file-excel"></i> Export Excel</a>
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Santri</th>
                <th>Tablet</th>
                <th>Voucher</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Durasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
            <tr>
                <td>{{ $session->id }}</td>
                <td>
                    @if($session->santri)
                        <strong>{{ $session->santri->name }}</strong>
                        <br><small style="color:#64748b;">{{ $session->santri->kelas }}</small>
                    @else
                        <span style="color:#64748b;">-</span>
                    @endif
                </td>
                <td>{{ $session->device->name }}</td>
                <td><strong style="font-family: monospace;">{{ $session->voucher->code }}</strong></td>
                <td>{{ $session->started_at->format('d/m/Y H:i:s') }}</td>
                <td>{{ $session->ended_at ? $session->ended_at->format('H:i:s') : '-' }}</td>
                <td>{{ gmdate('i:s', $session->duration_seconds) }}</td>
                <td>
                    @if($session->isActive())
                        <span class="badge badge-active">
                            <span class="pulse-dot active" style="width: 6px; height: 6px; margin-right: 4px;"></span>
                            Aktif
                        </span>
                    @elseif($session->end_reason === 'time_up')
                        <span class="badge badge-depleted">Waktu Habis</span>
                    @elseif($session->end_reason === 'user_stop')
                        <span class="badge badge-active">Selesai</span>
                    @elseif($session->end_reason === 'admin_stop')
                        <span class="badge badge-disabled">Admin Stop</span>
                    @else
                        <span class="badge badge-disabled">{{ $session->end_reason ?? '-' }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada riwayat sesi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $sessions->appends(request()->query())->links('pagination::simple-default') }}
</div>
@endsection
