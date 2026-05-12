@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-sub', 'Lihat dan kelola semua log penjualan.')

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-wallet"></i></div>
        <span class="stat-label">Penjualan Hari Ini</span>
        <span class="stat-value" style="font-size:18px;">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
        <span class="stat-label">Total Struk Hari Ini</span>
        <span class="stat-value">{{ $totalStrukhariIni }}</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-rotate-left"></i></div>
        <span class="stat-label">Dikembalikan</span>
        <span class="stat-value">{{ $totalDikembalikan }}</span>
    </div>
</div>

{{-- Filter --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px;">
        <form method="GET" action="{{ route('transaksi.index') }}">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                <div class="search-bar" style="flex:1;min-width:180px;">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari no. transaksi atau pelanggan...">
                </div>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" style="width:auto;" title="Dari tanggal">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" style="width:auto;" title="Sampai tanggal">
                <select name="status" class="form-control" style="width:auto;padding:10px 36px 10px 12px;">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ request('status')==='selesai'?'selected':'' }}>Selesai</option>
                    <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
                    <option value="dikembalikan" {{ request('status')==='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                    <option value="dibatalkan" {{ request('status')==='dibatalkan'?'selected':'' }}>Dibatalkan</option>
                </select>
                <select name="metode" class="form-control" style="width:auto;padding:10px 36px 10px 12px;">
                    <option value="">Semua Metode</option>
                    <option value="tunai" {{ request('metode')==='tunai'?'selected':'' }}>Tunai</option>
                    <option value="transfer" {{ request('metode')==='transfer'?'selected':'' }}>Transfer</option>
                    <option value="qris" {{ request('metode')==='qris'?'selected':'' }}>QRIS</option>
                    <option value="kartu_debit" {{ request('metode')==='kartu_debit'?'selected':'' }}>Kartu Debit</option>
                    <option value="kartu_kredit" {{ request('metode')==='kartu_kredit'?'selected':'' }}>Kartu Kredit</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['cari','dari','sampai','status','metode']))
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal & Waktu</th>
                    <th>Item</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td><strong>#{{ $t->nomor_transaksi }}</strong></td>
                    <td style="color:var(--gray);font-size:13px;">
                        {{ $t->created_at->format('d M Y') }}<br>
                        <span style="font-size:12px;">{{ $t->created_at->format('H:i') }}</span>
                    </td>
                    <td>{{ $t->detail()->count() }} item</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:28px;height:28px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;">
                                {{ strtoupper(substr($t->user->name ?? 'U', 0, 2)) }}
                            </div>
                            <span style="font-size:13px;">{{ $t->user->name ?? '—' }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $t->metode_label }}</td>
                    <td>
                        <strong @if($t->status === 'dikembalikan') style="color:var(--danger);" @endif>
                            @if($t->status === 'dikembalikan') -@endif
                            Rp {{ number_format($t->total, 0, ',', '.') }}
                        </strong>
                    </td>
                    <td><span class="badge {{ $t->status_class }}">{{ $t->status_label }}</span></td>
                    <td>
                        <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Lihat detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-receipt" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
                        Tidak ada transaksi ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksi->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <p style="font-size:13px;color:var(--gray);">
                Menampilkan {{ $transaksi->firstItem() }}–{{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} transaksi
            </p>
            <div style="display:flex;gap:4px;">
                @if($transaksi->onFirstPage())
                    <span class="page-link" style="opacity:.4;cursor:default;"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $transaksi->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
                @endif
                @foreach($transaksi->getUrlRange(1, $transaksi->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-link {{ $page == $transaksi->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
                @if($transaksi->hasMorePages())
                    <a href="{{ $transaksi->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="page-link" style="opacity:.4;cursor:default;"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
