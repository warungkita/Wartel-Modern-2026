@extends('admin.layouts.app')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Total Transaksi</div>
        <div class="stat-value">{{ number_format($totalTransactions) }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">Pada Filter Tanggal Ini</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">Pada Filter Tanggal Ini</div>
    </div>
</div>

<div class="card mb-4">
    <form action="{{ route('admin.transactions.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0; min-width: 200px; flex: 1;">
            <label for="search">Cari Santri / Kasir / Voucher</label>
            <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Ketik kata kunci...">
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 150px;">
            <label for="date_from">Dari Tanggal</label>
            <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0; min-width: 150px;">
            <label for="date_to">Sampai Tanggal</label>
            <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="height: 42px;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline" style="height: 42px;">
                Reset
            </a>
            <a href="{{ route('admin.transactions.export', request()->query()) }}" class="btn" style="height: 42px; background-color: #16a34a; color: #fff; border: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Voucher</th>
                <th>Pembeli (Santri)</th>
                <th>Kasir</th>
                <th>Harga</th>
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
                    <div style="font-family: monospace; font-weight: bold; color: var(--primary-light);">{{ $trx->voucher->code ?? 'N/A' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $trx->voucher->total_duration_minutes ?? '0' }} Menit</div>
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $trx->santri->name ?? 'Terhapus' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">Kelas {{ $trx->santri->kelas ?? '-' }}</div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-headset" style="color: var(--text-muted);"></i>
                        <span>{{ $trx->user->name ?? 'Terhapus' }}</span>
                    </div>
                </td>
                <td style="font-weight: 600; color: var(--success);">
                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                    <i class="fas fa-receipt" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p>Tidak ada data transaksi ditemukan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $transactions->appends(request()->query())->links('pagination::simple-default') }}
</div>
@endsection
