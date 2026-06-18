@extends('admin.layouts.app')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ auth()->user()->isAdmin() ? route('admin.password.update') : route('kasir.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Password Saat Ini</label>
            <input type="password" id="current_password" name="current_password" 
                   class="form-control @error('current_password') is-invalid @enderror" required>
            @error('current_password')
                <div style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" 
                   class="form-control @error('password') is-invalid @enderror" required minlength="4">
            @error('password')
                <div style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" 
                   class="form-control" required>
        </div>

        <div class="mt-4 text-right">
            <button type="submit" class="btn btn-primary">Simpan Password</button>
        </div>
    </form>
</div>
@endsection
