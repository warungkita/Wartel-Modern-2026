@extends('admin.layouts.app')

@section('page-title', 'Tambah Kelas')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.school-classes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: 7A, 8B, dst">
        </div>

        <div class="form-group">
            <label>Tahun Ajaran</label>
            <select name="academic_year_id" class="form-control" required>
                <option value="">-- Pilih Tahun Ajaran --</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                        {{ $year->name }} {{ $year->is_active ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kelas</button>
            <a href="{{ route('admin.school-classes.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
