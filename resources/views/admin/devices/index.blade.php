@extends('admin.layouts.app')

@section('page-title', 'Manajemen Tablet')

@section('content')
<!-- Add Device Form -->
<div class="card mb-4" style="max-width: 500px;">
    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">
        <i class="fas fa-plus" style="color: #6366f1;"></i> Tambah Tablet
    </h4>
    <form action="{{ route('admin.devices.store') }}" method="POST" class="flex gap-2">
        @csrf
        <input type="text" name="name" class="form-control" placeholder="Nama tablet, misal: Tablet 1" required style="flex: 1;">
        <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
    </form>
</div>

<!-- Device List -->
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Token</th>
                <th>Status</th>
                <th>Terakhir Online</th>
                <th>Total Sesi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devices as $device)
            <tr>
                <td>{{ $device->id }}</td>
                <td>
                    <strong>{{ $device->name }}</strong>
                </td>
                <td>
                    <code style="background: #0f172a; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem; color: #94a3b8; cursor: pointer;"
                          onclick="navigator.clipboard.writeText('{{ $device->device_token }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='{{ substr($device->device_token, 0, 16) }}...', 1500)"
                          title="Click to copy">
                        {{ substr($device->device_token, 0, 16) }}...
                    </code>
                </td>
                <td>
                    <span class="device-status status-{{ $device->status }}">
                        <span class="pulse-dot {{ $device->status !== 'offline' ? 'active' : 'inactive' }}"></span>
                        {{ $device->status === 'in_use' ? 'Digunakan' : ($device->status === 'online' ? 'Online' : 'Offline') }}
                    </span>
                </td>
                <td>{{ $device->last_heartbeat ? $device->last_heartbeat->diffForHumans() : '-' }}</td>
                <td>{{ $device->sessions_count }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.devices.show', $device) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($device->status === 'in_use')
                        <form action="{{ route('admin.devices.forceStop', $device) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hentikan sesi aktif di {{ $device->name }}?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-stop"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('admin.devices.destroy', $device) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus {{ $device->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada tablet terdaftar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
