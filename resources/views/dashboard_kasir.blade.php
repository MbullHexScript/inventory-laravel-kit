@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')
@section('page-sub', 'Ringkasan aktivitas kasir Anda hari ini.')

@section('topbar-actions')
    <a href="{{ route('kasir.index') }}" class="btn btn-primary">
        <i class="fas fa-cash-register"></i> Buka Kasir
    </a>
@endsection

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid" style="grid-template-columns:repeat(2,1fr);margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
        <span class="stat-label">Transaksi Anda Hari Ini</span>
        <span class="stat-value">{{ number_format($transaksiHariIni) }}</span>
        <span class="stat-badge up"><i class="fas fa-check"></i> Aktif</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-wallet"></i></div>
        <span class="stat-label">Pendapatan Anda Hari Ini</span>
        <span class="stat-value" style="font-size:18px;">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</span>
        <a href="{{ route('transaksi.index') }}" class="stat-badge warn" style="text-decoration:none;">
            <i class="fas fa-eye"></i> Rekap Keuangan
        </a>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="card">
    <div class="card-header" style="padding:18px 20px;">
        <h2 class="card-title">Transaksi Terbaru (Anda)</h2>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr>
                    <td><strong>#{{ $t->nomor_transaksi }}</strong></td>
                    <td style="color:var(--gray);font-size:13px;">
                        {{ $t->created_at->format('d M Y') }}<br>
                        <span style="font-size:12px;">{{ $t->created_at->format('H:i') }}</span>
                    </td>
                    <td><span class="badge {{ $t->status_class }}">{{ $t->status_label }}</span></td>
                    <td>{{ $t->detail()->count() }} item</td>
                    <td><strong>Rp {{ number_format($t->total, 0, ',', '.') }}</strong></td>
                    <td>
                        <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Lihat detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:32px;color:var(--gray);">
                        <i class="fas fa-receipt" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                        Belum ada transaksi hari ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

