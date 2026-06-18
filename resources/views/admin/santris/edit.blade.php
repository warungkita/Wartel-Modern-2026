@extends('admin.layouts.app')

@section('page-title', 'Edit Santri: ' . $santri->name)

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.santris.update', $santri) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $santri->name) }}" required>
        </div>

        <div class="form-group">
            <label>Nomor WA Orang Tua (Opsional)</label>
            <input type="text" name="no_wa_ortu" class="form-control" value="{{ old('no_wa_ortu', $santri->no_wa_ortu) }}" placeholder="Contoh: 628123456789">
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('username', $santri->username) }}" required>
        </div>

        <div class="form-group">
            <label>Password <small style="color:#64748b;">(Kosongkan jika tidak ingin mengubah)</small></label>
            <input type="password" name="password" class="form-control" placeholder="Password baru">
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <select name="school_class_id" class="form-control">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('school_class_id', $santri->school_class_id) == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tahun Ajaran</label>
            <select name="academic_year_id" class="form-control">
                <option value="">-- Pilih Tahun Ajaran --</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ old('academic_year_id', $santri->academic_year_id) == $year->id ? 'selected' : '' }}>
                        {{ $year->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $santri->status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $santri->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('admin.santris.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
