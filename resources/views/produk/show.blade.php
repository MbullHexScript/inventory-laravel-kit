@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')
@section('page-sub', 'Informasi lengkap produk '.$produk->nama)

@section('topbar-actions')
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    @if(Auth::user()->isAdmin())
        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-primary">
            <i class="fas fa-pen"></i> Edit
        </a>
    @endif
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;max-width:1100px;">

    {{-- Info --}}
    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header" style="padding:18px 20px;">
                <h2 class="card-title">Informasi Produk</h2>
                <span class="badge {{ $produk->badge_class }}">{{ $produk->status_stok }}</span>
            </div>
            <div class="card-body">
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama }}"
                            style="width:84px;height:84px;border-radius:12px;object-fit:cover;border:1px solid var(--border);">
                    @else
                        <div style="width:84px;height:84px;border-radius:12px;background:var(--bg);display:flex;align-items:center;justify-content:center;color:var(--gray-light);font-size:26px;border:1px solid var(--border);">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                    <div style="flex:1;">
                        <p style="font-weight:800;font-size:18px;line-height:1.2;">{{ $produk->nama }}</p>
                        <p style="margin-top:6px;color:var(--gray);font-size:13px;">
                            <span style="font-weight:700;">SKU:</span>
                            <span style="font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"Liberation Mono\", \"Courier New\", monospace;">{{ $produk->sku }}</span>
                        </p>
                        <p style="margin-top:4px;color:var(--gray);font-size:13px;">
                            <span style="font-weight:700;">Kategori:</span> {{ $produk->kategori->nama ?? '—' }}
                        </p>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:16px;">
                    <div style="padding:12px;border:1px solid var(--border);border-radius:12px;background:var(--bg);">
                        <p style="font-size:12px;color:var(--gray);font-weight:700;">Harga</p>
                        <p style="font-size:15px;font-weight:800;">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                    </div>
                    <div style="padding:12px;border:1px solid var(--border);border-radius:12px;background:var(--bg);">
                        <p style="font-size:12px;color:var(--gray);font-weight:700;">Stok</p>
                        <p style="font-size:15px;font-weight:800;">{{ number_format($produk->stok) }} Unit</p>
                    </div>
                    <div style="padding:12px;border:1px solid var(--border);border-radius:12px;background:var(--bg);">
                        <p style="font-size:12px;color:var(--gray);font-weight:700;">Stok Minimum</p>
                        <p style="font-size:15px;font-weight:800;">{{ number_format($produk->stok_minimum) }} Unit</p>
                    </div>
                </div>

                @if($produk->deskripsi)
                    <div style="margin-top:14px;">
                        <p style="font-size:12px;color:var(--gray);font-weight:700;margin-bottom:6px;">Deskripsi</p>
                        <p style="font-size:13.5px;line-height:1.6;color:var(--text);white-space:pre-line;">{{ $produk->deskripsi }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Riwayat Penjualan --}}
        <div class="card">
            <div class="card-header" style="padding:18px 20px;">
                <h2 class="card-title">Riwayat Penjualan</h2>
                <span style="font-size:12px;color:var(--gray);">{{ $produk->detailTransaksi->count() }} baris</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No. Transaksi</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produk->detailTransaksi->sortByDesc('id')->take(10) as $d)
                            <tr>
                                <td style="color:var(--gray);font-size:13px;">{{ optional($d->transaksi)->created_at?->format('d M Y') ?? '—' }}</td>
                                <td>
                                    @if($d->transaksi)
                                        <a href="{{ route('transaksi.show', $d->transaksi->id) }}" class="auth-link">
                                            #{{ $d->transaksi->nomor_transaksi }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>× {{ $d->jumlah }}</td>
                                <td><strong>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:28px;color:var(--gray);">
                                    <i class="fas fa-receipt" style="font-size:26px;display:block;margin-bottom:8px;color:var(--gray-light);"></i>
                                    Belum ada transaksi untuk produk ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header" style="padding:18px 20px;">
                <h2 class="card-title">Ringkasan</h2>
            </div>
            <div class="card-body">
                @php
                    $terjual = $produk->detailTransaksi->sum('jumlah');
                    $omzet = $produk->detailTransaksi->sum('subtotal');
                @endphp
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Total Terjual</span>
                        <strong>{{ number_format($terjual) }} Unit</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Omzet (kumulatif)</span>
                        <strong>Rp {{ number_format($omzet, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Status Produk</span>
                        <strong>{{ $produk->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

