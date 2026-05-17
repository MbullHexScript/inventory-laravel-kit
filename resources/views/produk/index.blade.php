@extends('layouts.app')

@section('title', 'Inventaris Produk')
@section('page-title', 'Inventaris Produk')
@section('page-sub', 'Kelola semua produk dan stok toko Anda.')

@section('topbar-actions')
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Produk Baru
    </a>
@endsection

@section('content')

{{-- Stat Cards --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-wallet"></i></div>
        <span class="stat-label">Total Nilai Inventaris</span>
        <span class="stat-value" style="font-size:18px;">Rp {{ number_format($totalNilai, 0, ',', '.') }}</span>
        <span class="stat-badge up"><i class="fas fa-arrow-trend-up"></i> +12% vs bulan lalu</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-triangle-exclamation"></i></div>
        <span class="stat-label">Peringatan Stok Rendah</span>
        <span class="stat-value" style="color:var(--danger);">{{ $totalStokRendah }} Item</span>
        <span class="stat-badge warn"><i class="fas fa-rotate"></i> Perlu diisi ulang</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-layer-group"></i></div>
        <span class="stat-label">Kategori Aktif</span>
        <span class="stat-value">{{ $totalKategori }}</span>
        <span class="stat-badge up"><i class="fas fa-check"></i> Terkelola</span>
    </div>
</div>

{{-- Filter --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px;">
        <form method="GET" action="{{ route('produk.index') }}">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                <div class="search-bar" style="flex:1;min-width:200px;">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk atau SKU...">
                </div>
                <select name="kategori_id" class="form-control" style="width:auto;padding:10px 36px 10px 12px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="form-control" style="width:auto;padding:10px 36px 10px 12px;">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="stok_rendah" {{ request('status') === 'stok_rendah' ? 'selected' : '' }}>Stok Rendah</option>
                    <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['cari','kategori_id','status']))
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                        <i class="fas fa-xmark"></i> Hapus Filter
                    </a>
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
                    <th>Detail Produk</th>
                    <th>SKU</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            @if($p->gambar)
                                <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->nama }}"
                                    style="width:44px;height:44px;border-radius:8px;object-fit:cover;">
                            @else
                                <div style="width:44px;height:44px;border-radius:8px;background:var(--bg);display:flex;align-items:center;justify-content:center;color:var(--gray-light);font-size:18px;">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div>
                                <p style="font-weight:600;font-size:14px;">{{ $p->nama }}</p>
                                <p style="font-size:12px;color:var(--gray);">{{ $p->kategori->nama ?? '—' }}</p>
                            </div>
                        </div>
                    </td>
                    <td><code style="font-size:12px;background:var(--bg);padding:3px 8px;border-radius:4px;">{{ $p->sku }}</code></td>
                    <td><span class="badge {{ $p->badge_class }}">{{ $p->status_stok }}</span></td>
                    <td>
                        <span style="font-weight:600;">{{ number_format($p->stok) }} Unit</span>
                        @php
                            $pct = $p->stok_minimum > 0 ? min(($p->stok / ($p->stok_minimum * 2)) * 100, 100) : 100;
                            $barClass = $p->stok <= 0 ? 'empty' : ($p->stok <= $p->stok_minimum ? 'low' : 'ok');
                        @endphp
                        <div class="stock-bar">
                            <div class="stock-bar-fill {{ $barClass }}" style="width:{{ $pct }}%;"></div>
                        </div>
                    </td>
                    <td><strong>Rp {{ number_format($p->harga, 0, ',', '.') }}</strong></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk {{ addslashes($p->nama) }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-boxes-stacked" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
                        Tidak ada produk yang ditemukan.
                        <br><a href="{{ route('produk.create') }}" class="auth-link" style="margin-top:8px;display:inline-block;">Tambah produk pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($produk->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <p style="font-size:13px;color:var(--gray);">
                Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }} dari {{ $produk->total() }} produk
            </p>
            <div style="display:flex;gap:4px;">
                @if($produk->onFirstPage())
                    <span class="page-link" style="opacity:.4;cursor:default;"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $produk->previousPageUrl() }}" class="page-link"><i class="fas fa-chevron-left"></i></a>
                @endif
                @foreach($produk->getUrlRange(1, $produk->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-link {{ $page == $produk->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
                @if($produk->hasMorePages())
                    <a href="{{ $produk->nextPageUrl() }}" class="page-link"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="page-link" style="opacity:.4;cursor:default;"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
