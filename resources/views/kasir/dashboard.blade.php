@extends('admin.layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')

@section('content')
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Total Penjualan Hari Ini</div>
        <div class="stat-value">{{ $totalVouchersToday }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">Voucher Terjual</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value">Rp {{ number_format($totalRevenueToday, 0, ',', '.') }}</div>
        <div style="font-size: 0.75rem; color: #64748b;">Total Pemasukan</div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <h3 style="font-size: 1.1rem; font-weight: 700;">
        <i class="fas fa-list" style="color: var(--primary); margin-right: 0.5rem;"></i>
        Transaksiku Hari Ini
    </h3>
    <a href="{{ route('kasir.pos.index') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Jual Voucher Baru
    </a>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Santri Pembeli</th>
                <th>Kode Voucher</th>
                <th>Durasi</th>
                <th>Harga</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($myTransactions as $trx)
                <td>{{ $trx->created_at->format('H:i') }}</td>
                <td>
                    <div style="font-weight: 600; color: var(--text-primary);">{{ $trx->santri->name }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $trx->santri->kelas }}</div>
                </td>
                <td><strong style="font-family: monospace; color: var(--secondary);">{{ $trx->voucher->code }}</strong></td>
                <td>{{ $trx->voucher->total_duration_minutes }} Menit</td>
                <td style="font-weight: 600; color: var(--success);">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                <td style="text-align: right;">
                    <button onclick="window.open('{{ route('kasir.print', $trx->id) }}', 'PRINT_RECEIPT', 'height=600,width=400')" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                    <i class="fas fa-receipt" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i><br>
                    Belum ada penjualan hari ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
