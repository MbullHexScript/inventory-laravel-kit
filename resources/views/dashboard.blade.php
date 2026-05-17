@extends('layouts.app')

@section('title', 'Dashboard - HypeClothes')
@section('page-title', 'Dashboard - HypeClothes')
@section('page-sub', 'Ringkasan performa toko hari ini.')

@section('topbar-actions')
    <a href="{{ route('kasir.index') }}" class="btn btn-primary">
        <i class="fas fa-cash-register"></i> Buka Kasir
    </a>
@endsection

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-boxes-stacked"></i></div>
        <span class="stat-label">Total Produk</span>
        <span class="stat-value">{{ number_format($totalProduk) }}</span>
        <span class="stat-badge up"><i class="fas fa-arrow-trend-up"></i> Aktif</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
        <span class="stat-label">Transaksi Hari Ini</span>
        <span class="stat-value">{{ number_format($transaksiHariIni) }}</span>
        <span class="stat-badge up"><i class="fas fa-arrow-trend-up"></i> +5.4%</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-wallet"></i></div>
        <span class="stat-label">Pendapatan Hari Ini</span>
        <span class="stat-value" style="font-size:18px;">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</span>
        <span class="stat-badge {{ $persentasePendapatan >= 0 ? 'up' : 'down' }}">
            <i class="fas fa-arrow-trend-{{ $persentasePendapatan >= 0 ? 'up' : 'down' }}"></i>
            {{ $persentasePendapatan >= 0 ? '+' : '' }}{{ $persentasePendapatan }}% vs kemarin
        </span>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-triangle-exclamation"></i></div>
        <span class="stat-label">Peringatan Stok</span>
        <span class="stat-value" style="color:var(--danger);">{{ $stokRendah + $stokHabis }}</span>
        <a href="{{ route('produk.index') }}?status=stok_rendah" class="stat-badge warn" style="text-decoration:none;">
            <i class="fas fa-eye"></i> Lihat Semua
        </a>
    </div>
</div>

{{-- Charts + Feed --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;margin-bottom:24px;">

    {{-- Weekly Performance --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Performa Mingguan</h2>
                <p style="font-size:12px;color:var(--gray);margin-top:2px;">Volume penjualan bersih 7 hari terakhir</p>
            </div>
        </div>
        <div class="card-body">
            @php
                $maxVal = collect($performaMingguan)->max('total') ?: 1;
            @endphp
            <div style="display:flex;align-items:flex-end;gap:12px;height:160px;padding-bottom:8px;">
                @foreach($performaMingguan as $i => $p)
                    @php
                        $pct   = $maxVal > 0 ? ($p['total'] / $maxVal) * 100 : 0;
                        $isToday = $i === 6;
                    @endphp
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%;justify-content:flex-end;">
                        <div style="font-size:10px;color:var(--gray);white-space:nowrap;">
                            @if($p['total'] > 0) Rp {{ number_format($p['total']/1000000,1) }}jt @endif
                        </div>
                        <div style="width:100%;border-radius:6px 6px 0 0;background:{{ $isToday ? 'var(--primary)' : '#1e293b' }};height:{{ max($pct,4) }}%;transition:height .4s;"></div>
                        <span style="font-size:11px;font-weight:600;color:{{ $isToday ? 'var(--primary)' : 'var(--gray)' }};">{{ $p['hari'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Store Live Feed --}}
    <div class="card" style="display:flex;flex-direction:column;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Info Toko</h2>
                <p style="font-size:12px;color:var(--gray);">Ringkasan status inventaris</p>
            </div>
        </div>
        <div class="card-body" style="flex:1;">
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--bg);border-radius:10px;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#dbeafe;display:flex;align-items:center;justify-content:center;color:#2563eb;font-size:16px;">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <p style="font-size:12px;font-weight:600;">Total Inventaris</p>
                        <p style="font-size:13px;color:var(--gray);">Rp {{ number_format($nilaiInventaris, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#fef3c7;border-radius:10px;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#fde68a;display:flex;align-items:center;justify-content:center;color:#d97706;font-size:16px;">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <p style="font-size:12px;font-weight:600;color:#92400e;">Stok Rendah</p>
                        <p style="font-size:13px;color:#b45309;">{{ $stokRendah }} produk perlu diisi ulang</p>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#fee2e2;border-radius:10px;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#fecaca;display:flex;align-items:center;justify-content:center;color:#dc2626;font-size:16px;">
                        <i class="fas fa-ban"></i>
                    </div>
                    <div>
                        <p style="font-size:12px;font-weight:600;color:#991b1b;">Stok Habis</p>
                        <p style="font-size:13px;color:#b91c1c;">{{ $stokHabis }} produk kosong</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="card">
    <div class="card-header" style="padding:18px 20px;">
        <h2 class="card-title">Transaksi Terbaru</h2>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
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
                    <td>{{ $t->nama_pelanggan ?: 'Pelanggan Umum' }}</td>
                    <td><span class="badge {{ $t->status_class }}">{{ $t->status_label }}</span></td>
                    <td>{{ $t->detail()->count() }} item</td>
                    <td><strong>Rp {{ number_format($t->total, 0, ',', '.') }}</strong></td>
                    <td>
                        <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-secondary btn-sm btn-icon">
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
