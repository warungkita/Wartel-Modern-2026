@extends('admin.layouts.app')

@section('page-title', 'Edit Tahun Ajaran: ' . $academicYear->name)

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.academic-years.update', $academicYear) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Tahun Ajaran</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $academicYear->name) }}" required>
        </div>

        <div class="form-group flex items-center gap-2">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $academicYear->is_active) ? 'checked' : '' }}>
            <label for="is_active" style="margin-bottom:0; cursor:pointer;">Jadikan sebagai Tahun Ajaran Aktif (Default)</label>
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('admin.academic-years.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
