<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $transaksi->nomor_transaksi }} — Kasir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .struk { width: 380px; background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 30px; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .struk-header { text-align: center; padding-bottom: 20px; border-bottom: 2px dashed #e2e8f0; margin-bottom: 20px; }
        .struk-logo { font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 6px; }
        .struk-logo span { color: #0d9488; font-size: 24px; }
        .struk-meta { font-size: 12px; color: #64748b; line-height: 1.7; }
        .struk-items { margin-bottom: 16px; }
        .item-row { display: flex; justify-content: space-between; font-size: 13.5px; padding: 5px 0; }
        .item-name { color: #0f172a; font-weight: 500; }
        .item-qty { color: #64748b; }
        .item-price { font-weight: 600; }
        hr { border: none; border-top: 1px dashed #e2e8f0; margin: 12px 0; }
        .sum-row { display: flex; justify-content: space-between; font-size: 13.5px; padding: 3px 0; color: #64748b; }
        .sum-row strong { color: #0f172a; }
        .total-row { display: flex; justify-content: space-between; font-size: 17px; font-weight: 800; color: #0f172a; margin-top: 8px; }
        .status-badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #d1fae5; color: #065f46; margin-top: 8px; }
        .struk-footer { text-align: center; margin-top: 20px; padding-top: 16px; border-top: 2px dashed #e2e8f0; font-size: 12px; color: #94a3b8; line-height: 2; }
        .print-actions { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
        .btn { padding: 10px 22px; border-radius: 8px; font-size: 14px; font-weight: 600; border: none; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: #0d9488; color: #fff; }
        .btn-secondary { background: #fff; color: #0f172a; border: 1px solid #e2e8f0; }
        @media print {
            body { background: #fff; padding: 0; }
            .struk { box-shadow: none; border: none; }
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
<div>
    <div class="struk">
        <div class="struk-header">
            <div class="struk-logo">
                <span>&#9776;</span> HypeClothes
            </div>
            <div class="struk-meta">
                Flagship Store<br>
                Jl. Merdeka No. 1, Jakarta<br>
                {{ $transaksi->created_at->format('d M Y, H:i') }}<br>
                <strong>#{{ $transaksi->nomor_transaksi }}</strong>
            </div>
            <div><span class="status-badge">{{ $transaksi->status_label }}</span></div>
        </div>

        <div class="struk-items">
            <p style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">Item Pembelian</p>
            @foreach($transaksi->detail as $d)
            <div class="item-row">
                <div>
                    <span class="item-name">{{ $d->nama_produk }}</span><br>
                    <span class="item-qty" style="font-size:12px;">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }} × {{ $d->jumlah }}</span>
                </div>
                <span class="item-price">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <hr>

        <div class="sum-row">
            <span>Subtotal</span>
            <strong>Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</strong>
        </div>
        @if($transaksi->pajak > 0)
        <div class="sum-row">
            <span>Pajak</span>
            <strong>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</strong>
        </div>
        @endif
        @if($transaksi->diskon > 0)
        <div class="sum-row">
            <span>Diskon</span>
            <strong style="color:#10b981;">-Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</strong>
        </div>
        @endif

        <hr>

        <div class="total-row">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>

        <hr>

        <div class="sum-row">
            <span>Metode Bayar</span>
            <strong>{{ $transaksi->metode_label }}</strong>
        </div>
        <div class="sum-row">
            <span>Bayar</span>
            <strong>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</strong>
        </div>
        <div class="sum-row">
            <span>Kembalian</span>
            <strong style="color:#10b981;">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong>
        </div>

        @if($transaksi->nama_pelanggan)
        <hr>
        <div class="sum-row">
            <span>Pelanggan</span>
            <strong>{{ $transaksi->nama_pelanggan }}</strong>
        </div>
        @endif

        <div class="struk-footer">
            Dilayani oleh: <strong>{{ $transaksi->user->name ?? '—' }}</strong><br>
            Terima kasih telah berbelanja!<br>
            Barang yang sudah dibeli tidak dapat dikembalikan<br>
            tanpa struk pembelian.
        </div>
    </div>

    <div class="print-actions">
        <button onclick="window.print()" class="btn btn-primary">&#128438; Cetak Struk</button>
        <a href="{{ route('kasir.index') }}" class="btn btn-secondary">&#8592; Transaksi Baru</a>
    </div>
</div>
</body>
</html>
