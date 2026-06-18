@extends('admin.layouts.app')

@section('page-title', 'Buat Voucher')

@section('content')
<div class="card" style="max-width: 600px;">
    <form action="{{ route('admin.vouchers.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Mode Pembuatan</label>
            <select name="mode" class="form-control" id="modeSelect">
                <option value="single">Satuan</option>
                <option value="batch">Batch (Banyak)</option>
            </select>
        </div>

        <div class="form-group" id="countGroup" style="display: none;">
            <label>Jumlah Voucher</label>
            <input type="number" name="count" class="form-control" value="10" min="1" max="100" placeholder="Jumlah voucher">
        </div>

        <div class="form-group">
            <label>Durasi (menit)</label>
            <select name="duration_minutes" class="form-control">
                <option value="5">5 menit</option>
                <option value="10">10 menit</option>
                <option value="15" selected>15 menit</option>
                <option value="30">30 menit</option>
                <option value="60">60 menit</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" class="form-control" value="5000" min="0" step="500">
        </div>

        @if($errors->any())
            <div class="alert alert-error mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Voucher
            </button>
            <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('modeSelect').addEventListener('change', function() {
        document.getElementById('countGroup').style.display = this.value === 'batch' ? 'block' : 'none';
    });
</script>
@endsection
