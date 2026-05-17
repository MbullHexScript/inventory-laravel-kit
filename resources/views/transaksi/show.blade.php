@extends('layouts.app')

@section('title', 'Detail Transaksi #'.$transaksi->nomor_transaksi)
@section('page-title', 'Detail Transaksi')
@section('page-sub', 'Informasi lengkap transaksi #'.$transaksi->nomor_transaksi)

@section('topbar-actions')
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    @if($transaksi->status === 'selesai' && Auth::user()->isAdmin())
    <form action="{{ route('transaksi.batalkan', $transaksi->id) }}" method="POST"
        onsubmit="return confirm('Batalkan transaksi ini dan kembalikan stok?')">
        @csrf @method('PATCH')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-rotate-left"></i> Kembalikan Transaksi
        </button>
    </form>
    @endif
    <a href="{{ route('kasir.struk', $transaksi->id) }}" class="btn btn-primary" target="_blank">
        <i class="fas fa-print"></i> Cetak Struk
    </a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;max-width:1000px;">

    {{-- Detail Items --}}
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header" style="padding:16px 20px;">
                <h2 class="card-title">Item Transaksi</h2>
                <span class="badge {{ $transaksi->status_class }}">{{ $transaksi->status_label }}</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detail as $i => $d)
                        <tr>
                            <td style="color:var(--gray);">{{ $i+1 }}</td>
                            <td><strong>{{ $d->nama_produk }}</strong></td>
                            <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td>× {{ $d->jumlah }}</td>
                            <td><strong>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Summary --}}
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header" style="padding:16px 20px;">
                <h2 class="card-title">Ringkasan</h2>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">No. Transaksi</span>
                        <strong>#{{ $transaksi->nomor_transaksi }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Tanggal</span>
                        <span>{{ $transaksi->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Kasir</span>
                        <span>{{ $transaksi->user->name ?? '—' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Pelanggan</span>
                        <span>{{ $transaksi->nama_pelanggan ?: 'Pelanggan Umum' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Metode Bayar</span>
                        <span>{{ $transaksi->metode_label }}</span>
                    </div>
                    <hr style="border:none;border-top:1px solid var(--border);margin:4px 0;">
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Subtotal</span>
                        <span>Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($transaksi->pajak > 0)
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Pajak</span>
                        <span>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    @if($transaksi->diskon > 0)
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Diskon</span>
                        <span style="color:var(--success);">-Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <hr style="border:none;border-top:2px solid var(--border);margin:4px 0;">
                    <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;">
                        <span>Total</span>
                        <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Bayar</span>
                        <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;">
                        <span style="color:var(--gray);">Kembalian</span>
                        <strong style="color:var(--success);">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
