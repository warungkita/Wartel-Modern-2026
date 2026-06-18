@extends('admin.layouts.app')

@section('page-title', 'Pengaturan Global')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Biaya layanan (Kasir POS)</label>
            <div class="flex items-center" style="position: relative;">
                <span style="position: absolute; left: 16px; color: #94a3b8;">Rp</span>
                <input type="number" name="session_fee" class="form-control" style="padding-left: 45px;" 
                       value="{{ $settings['session_fee'] ?? 500 }}" required min="0">
            </div>
            <small style="color: #64748b; margin-top: 5px; display: block;">Biaya pelayanan/admin tambahan saat melakukan checkout voucher.</small>
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
