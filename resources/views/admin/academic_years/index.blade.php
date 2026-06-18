@extends('admin.layouts.app')

@section('page-title', 'Manajemen Tahun Ajaran')

@section('content')
<div class="flex justify-between items-center mb-4">
    <a href="{{ route('admin.academic-years.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Tahun Ajaran
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Tahun Ajaran</th>
                <th>Status</th>
                <th>Total Santri</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($years as $year)
            <tr>
                <td><strong>{{ $year->name }}</strong></td>
                <td>
                    <span class="badge {{ $year->is_active ? 'badge-active' : 'badge-disabled' }}">
                        {{ $year->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
                <td>{{ $year->santris()->count() }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.academic-years.edit', $year) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.academic-years.destroy', $year) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus tahun ajaran {{ $year->name }}? Data santri di tahun ajaran ini tidak akan dihapus (hanya dilepas).')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;color:#64748b;padding:2rem;">Belum ada data tahun ajaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $years->links('pagination::simple-default') }}
</div>
@endsection
