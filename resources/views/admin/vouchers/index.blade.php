@extends('admin.layouts.app')

@section('page-title', 'Manajemen Voucher')

@section('content')
<div class="flex justify-between items-center mb-4">
    <form method="GET" action="{{ route('admin.vouchers.index') }}" class="flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Cari kode..." value="{{ request('search') }}" style="width: 200px;">
        <select name="status" class="form-control" style="width: 150px;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="depleted" {{ request('status') === 'depleted' ? 'selected' : '' }}>Habis</option>
            <option value="disabled" {{ request('status') === 'disabled' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Buat Voucher
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Durasi</th>
                <th>Terpakai</th>
                <th>Sisa</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vouchers as $voucher)
            <tr>
                <td><strong style="font-family: monospace; font-size: 0.95rem; letter-spacing: 0.1em;">{{ $voucher->code }}</strong></td>
                <td>{{ $voucher->total_duration_minutes }} menit</td>
                <td>{{ gmdate('i:s', $voucher->used_duration_seconds) }}</td>
                <td>
                    <strong style="color: {{ $voucher->remaining_seconds > 0 ? '#10b981' : '#ef4444' }};">
                        {{ gmdate('i:s', $voucher->remaining_seconds) }}
                    </strong>
                </td>
                <td>Rp {{ number_format($voucher->price) }}</td>
                <td>
                    <span class="badge badge-{{ $voucher->status }}">{{ ucfirst($voucher->status) }}</span>
                </td>
                <td>{{ $voucher->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="flex gap-2">
                        @if($voucher->status !== 'depleted')
                        <form action="{{ route('admin.vouchers.toggle', $voucher) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline btn-sm" title="{{ $voucher->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                <i class="fas {{ $voucher->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada voucher</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $vouchers->appends(request()->query())->links('pagination::simple-default') }}
</div>
@endsection
