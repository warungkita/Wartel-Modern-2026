@extends('admin.layouts.app')

@section('title', 'Riwayat Penjualan Kasir')
@section('page-title', 'Riwayat Penjualan')

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <form action="{{ route('kasir.transactions.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 1;">
            <label for="date_from">Dari Tanggal</label>
            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 1;">
            <label for="date_to">Sampai Tanggal</label>
            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 2;">
            <label for="search">Cari Nama / Voucher</label>
            <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Cari...">
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
            <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline"><i class="fas fa-undo"></i> Reset</a>
            <a href="{{ route('kasir.transactions.export', request()->query()) }}" class="btn" style="background-color: #16a34a; color: #fff; border: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
    </form>
</div>

<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card green">
        <div class="stat-label">Total Pemasukan</div>
        <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div style="font-size: 0.75rem; color: var(--text-muted);">Berdasarkan filter saat ini</div>
    </div>
</div>

<div class="card table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Tanggal & Waktu</th>
                <th>Santri Pembeli</th>
                <th>Voucher</th>
                <th>Durasi</th>
                <th>Total Bayar</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td>
                    <div style="font-weight: 600;">{{ $trx->created_at->timezone('Asia/Jakarta')->format('d M Y') }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $trx->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $trx->santri->name }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $trx->santri->kelas ?? '-' }}</div>
                </td>
                <td>
                    <span style="font-family: monospace; font-weight: 600; color: var(--secondary);">{{ $trx->voucher->code }}</span>
                </td>
                <td>{{ $trx->voucher->total_duration_minutes }} Menit</td>
                <td style="font-weight: 700; color: var(--success);">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                <td style="text-align: right;">
                    <button onclick="window.open('{{ route('kasir.print', $trx->id) }}', 'PRINT_RECEIPT', 'height=600,width=400')" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                    <i class="fas fa-receipt" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i><br>
                    Belum ada data transaksi yang ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="margin-top: 1rem;">
        {{ $transactions->withQueryString()->links() }}
    </div>
</div>

<style>
/* Add missing pagination styles here as fallback, mostly handled by app layout though */
nav[role="navigation"] {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.875rem;
}
.border-b { border-bottom-width: 1px; border-color: var(--border); }
.px-4 { padding-left: 1rem; padding-right: 1rem; }
.py-3 { padding-top: 0.75rem; padding-bottom: 0.75rem; }
.bg-white { background-color: var(--bg-card) !important; color: var(--text-primary) !important; }
.border-gray-300 { border-color: var(--border) !important; color: var(--text-primary) !important; }
.hover\:bg-gray-50:hover { background-color: var(--bg-card-hover) !important; }
.text-gray-500 { color: var(--text-muted) !important; }
.text-gray-700 { color: var(--text-primary) !important; }
.shadow-sm { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.ring-gray-300 { --tw-ring-color: var(--border); }
span[aria-current="page"] > span {
    background-color: var(--primary) !important;
    border-color: var(--primary) !important;
    color: white !important;
}
</style>
@endsection
