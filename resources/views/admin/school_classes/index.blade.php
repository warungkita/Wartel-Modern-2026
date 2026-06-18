@extends('admin.layouts.app')

@section('page-title', 'Manajemen Kelas')

@section('content')
<div class="flex justify-between items-center mb-4">
    <a href="{{ route('admin.school-classes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kelas
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Kelas</th>
                <th>Tahun Ajaran</th>
                <th>Total Santri</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
            <tr>
                <td><strong>{{ $class->name }}</strong></td>
                <td>{{ optional($class->academicYear)->name ?? '-' }}</td>
                <td>{{ $class->santris()->count() }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.school-classes.edit', $class) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.school-classes.destroy', $class) }}" method="POST" style="display:inline;"
                              onsubmit="return confirm('Hapus kelas {{ $class->name }}? Data santri di kelas ini tidak akan dihapus (hanya dilepas).')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;color:#64748b;padding:2rem;">Belum ada data kelas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $classes->links('pagination::simple-default') }}
</div>
@endsection
