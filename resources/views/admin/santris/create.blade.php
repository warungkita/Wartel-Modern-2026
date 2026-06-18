@extends('admin.layouts.app')

@section('page-title', 'Tambah Santri')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.santris.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Nama santri">
        </div>

        <div class="form-group">
            <label>Nomor WA Orang Tua (Opsional)</label>
            <input type="text" name="no_wa_ortu" class="form-control" value="{{ old('no_wa_ortu') }}" placeholder="Contoh: 628123456789">
        </div>

        <div class="form-group">
            <label>Username (untuk login di tablet)</label>
            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required placeholder="Username unik">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Minimal 4 karakter">
        </div>

        <div class="form-group">
            <label>Kelas</label>
            <select name="school_class_id" class="form-control">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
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
                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                        {{ $year->name }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Santri</button>
            <a href="{{ route('admin.santris.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
