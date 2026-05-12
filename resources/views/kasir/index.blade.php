@extends('layouts.app')

@section('title', 'Halaman Kasir')
@section('page-title', 'Kasir')
@section('page-sub', 'Station 01 — ' . Auth::user()->name)

@section('content')
<div class="pos-layout">

    {{-- Kiri: Produk --}}
    <div class="pos-left">
        {{-- Search + Kategori --}}
        <div class="card" style="margin-bottom:14px;">
            <div style="padding:12px 16px;">
                <div class="search-bar">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" id="searchInput" placeholder="Cari atau scan produk..." oninput="filterProduk()">
                </div>
            </div>
            <div class="cat-tabs" id="catTabs">
                <button class="cat-tab active" onclick="filterKategori('semua', this)">Semua Item</button>
                @foreach($kategori as $kat)
                    <button class="cat-tab" onclick="filterKategori('{{ $kat->id }}', this)">{{ $kat->nama }}</button>
                @endforeach
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="product-grid" id="productGrid">
            @forelse($produk as $p)
            <div class="product-card"
                data-id="{{ $p->id }}"
                data-nama="{{ $p->nama }}"
                data-harga="{{ $p->harga }}"
                data-stok="{{ $p->stok }}"
                data-kat="{{ $p->kategori_id }}"
                data-namakat="{{ $p->kategori->nama ?? '' }}"
                onclick="tambahItem(this)">

                @php
                    $badgeClass = $p->stok <= $p->stok_minimum ? 'badge-low' : 'badge-in';
                    $badgeLabel = $p->stok . ' Stok';
                @endphp
                <span class="product-stock-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>

                @if($p->gambar)
                    <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->nama }}" class="product-card-img">
                @else
                    <div class="product-card-img"><i class="fas fa-shirt"></i></div>
                @endif

                <p class="product-card-cat">{{ $p->kategori->nama ?? '' }}</p>
                <p class="product-card-name">{{ $p->nama }}</p>
                <p class="product-card-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--gray);">
                <i class="fas fa-box-open" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
                Tidak ada produk tersedia.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Kanan: Keranjang --}}
    <div class="pos-right">
        <div class="pos-right-header">
            <div style="display:flex;justify-content:space-between;align-items:start;">
                <div>
                    <p class="pos-right-title">Pesanan Saat Ini</p>
                    <p class="pos-right-sub" id="nomorTrx">Transaksi Baru</p>
                </div>
                <button onclick="clearCart()" style="background:none;border:none;color:var(--gray);cursor:pointer;font-size:16px;" title="Kosongkan keranjang">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>

        {{-- Nama Pelanggan --}}
        <div style="padding:10px 14px;border-bottom:1px solid var(--border);">
            <input type="text" id="namaPelanggan" class="form-control" style="font-size:13px;padding:8px 12px;" placeholder="Nama pelanggan (opsional)">
        </div>

        {{-- Items --}}
        <div class="pos-items" id="cartItems">
            <div class="pos-empty" id="emptyCart">
                <i class="fas fa-shopping-cart"></i>
                <p>Keranjang kosong.<br>Klik produk untuk menambahkan.</p>
            </div>
        </div>

        {{-- Summary --}}
        <div class="pos-summary">
            <div class="pos-row">
                <span style="color:var(--gray);">Subtotal</span>
                <span id="subtotalVal">Rp 0</span>
            </div>
            <div class="pos-row">
                <span style="color:var(--gray);">Pajak (0%)</span>
                <span id="pajakVal">Rp 0</span>
            </div>
            <div class="pos-row" style="margin-top:8px;">
                <span class="pos-total">Total</span>
                <span class="pos-total" id="totalVal">Rp 0</span>
            </div>
        </div>

        {{-- Metode Bayar --}}
        <div style="padding:0 16px 10px;">
            <label style="font-size:12px;font-weight:600;color:var(--gray);display:block;margin-bottom:6px;">METODE PEMBAYARAN</label>
            <select id="metodePembayaran" class="form-control" style="font-size:13px;padding:8px 36px 8px 12px;">
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
                <option value="kartu_debit">Kartu Debit</option>
                <option value="kartu_kredit">Kartu Kredit</option>
            </select>
        </div>

        {{-- Bayar --}}
        <div style="padding:0 16px 10px;" id="bayarWrap">
            <label style="font-size:12px;font-weight:600;color:var(--gray);display:block;margin-bottom:6px;">JUMLAH BAYAR</label>
            <input type="number" id="jumlahBayar" class="form-control" style="font-size:14px;padding:8px 12px;" placeholder="0" min="0" oninput="hitungKembalian()">
            <p style="font-size:12px;margin-top:4px;color:var(--success);font-weight:600;" id="kembalianInfo"></p>
        </div>

        {{-- Checkout Button --}}
        <div class="pos-actions">
            <button class="btn-pay" id="bayarBtn" onclick="prosesTransaksi()" disabled>
                <i class="fas fa-money-bill-wave"></i> Bayar Sekarang
            </button>
        </div>

        {{-- Hidden Form --}}
        <form id="checkoutForm" action="{{ route('kasir.proses') }}" method="POST" style="display:none;">
            @csrf
            <input type="hidden" name="metode_pembayaran" id="formMetode">
            <input type="hidden" name="bayar" id="formBayar">
            <input type="hidden" name="nama_pelanggan" id="formPelanggan">
            <div id="formItems"></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let cart = {};
let stokMap = {};

// Inisialisasi stok map
document.querySelectorAll('.product-card').forEach(c => {
    stokMap[c.dataset.id] = parseInt(c.dataset.stok);
});

function tambahItem(card) {
    const id    = card.dataset.id;
    const nama  = card.dataset.nama;
    const harga = parseFloat(card.dataset.harga);
    const stok  = stokMap[id];

    if (stok <= 0) { alert('Stok produk ini sudah habis!'); return; }
    if (cart[id] && cart[id].qty >= stok) {
        alert('Jumlah melebihi stok tersedia (' + stok + ')!'); return;
    }

    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = { nama, harga, qty: 1 };
    }
    renderCart();
    card.classList.add('selected');
}

function ubahQty(id, delta) {
    if (!cart[id]) return;
    const stok = stokMap[id];
    cart[id].qty += delta;
    if (cart[id].qty <= 0) {
        delete cart[id];
        document.querySelector(`.product-card[data-id="${id}"]`)?.classList.remove('selected');
    } else if (cart[id].qty > stok) {
        cart[id].qty = stok;
    }
    renderCart();
}

function renderCart() {
    const wrap    = document.getElementById('cartItems');
    const empty   = document.getElementById('emptyCart');
    const bayarBtn = document.getElementById('bayarBtn');
    const ids = Object.keys(cart);

    if (ids.length === 0) {
        wrap.innerHTML = '';
        wrap.appendChild(empty);
        empty.style.display = 'flex';
        bayarBtn.disabled = true;
        updateTotals();
        return;
    }

    empty.style.display = 'none';
    let html = '';
    ids.forEach(id => {
        const item = cart[id];
        html += `
        <div class="pos-item">
            <div class="pos-item-thumb"><i class="fas fa-shirt"></i></div>
            <div class="pos-item-detail">
                <p class="pos-item-name">${item.nama}</p>
                <p class="pos-item-price">Rp ${formatRp(item.harga * item.qty)}</p>
            </div>
            <div class="pos-qty">
                <button class="qty-btn" onclick="ubahQty('${id}', -1)">−</button>
                <span class="qty-val">${item.qty}</span>
                <button class="qty-btn" onclick="ubahQty('${id}', 1)">+</button>
            </div>
        </div>`;
    });

    wrap.innerHTML = html;
    bayarBtn.disabled = false;
    updateTotals();
}

function updateTotals() {
    let subtotal = 0;
    Object.values(cart).forEach(i => subtotal += i.harga * i.qty);
    const pajak  = 0;
    const total  = subtotal + pajak;

    document.getElementById('subtotalVal').textContent = 'Rp ' + formatRp(subtotal);
    document.getElementById('pajakVal').textContent    = 'Rp ' + formatRp(pajak);
    document.getElementById('totalVal').textContent    = 'Rp ' + formatRp(total);
    hitungKembalian();
}

function hitungKembalian() {
    const bayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
    const totalText = document.getElementById('totalVal').textContent;
    const total = parseFloat(totalText.replace(/[^0-9]/g,''));
    const info  = document.getElementById('kembalianInfo');
    if (bayar >= total && total > 0) {
        info.textContent = 'Kembalian: Rp ' + formatRp(bayar - total);
        info.style.color = 'var(--success)';
    } else if (bayar > 0 && bayar < total) {
        info.textContent = 'Kurang: Rp ' + formatRp(total - bayar);
        info.style.color = 'var(--danger)';
    } else {
        info.textContent = '';
    }
}

function clearCart() {
    if (Object.keys(cart).length === 0) return;
    if (!confirm('Kosongkan keranjang?')) return;
    cart = {};
    document.querySelectorAll('.product-card.selected').forEach(c => c.classList.remove('selected'));
    renderCart();
}

function prosesTransaksi() {
    if (Object.keys(cart).length === 0) { alert('Keranjang kosong!'); return; }
    const metode = document.getElementById('metodePembayaran').value;
    const bayar  = parseFloat(document.getElementById('jumlahBayar').value) || 0;

    if (metode === 'tunai' && bayar <= 0) {
        alert('Masukkan jumlah uang yang diterima!'); return;
    }

    const total = parseFloat(document.getElementById('totalVal').textContent.replace(/[^0-9]/g,''));
    if (metode === 'tunai' && bayar < total) {
        alert('Jumlah bayar kurang dari total!'); return;
    }

    document.getElementById('formMetode').value    = metode;
    document.getElementById('formBayar').value     = bayar || total;
    document.getElementById('formPelanggan').value = document.getElementById('namaPelanggan').value;

    let itemsHtml = '';
    let i = 0;
    Object.entries(cart).forEach(([id, item]) => {
        itemsHtml += `<input type="hidden" name="items[${i}][produk_id]" value="${id}">`;
        itemsHtml += `<input type="hidden" name="items[${i}][jumlah]" value="${item.qty}">`;
        i++;
    });
    document.getElementById('formItems').innerHTML = itemsHtml;
    document.getElementById('checkoutForm').submit();
}

function filterKategori(katId, btn) {
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.product-card').forEach(c => {
        c.style.display = (katId === 'semua' || c.dataset.kat == katId) ? '' : 'none';
    });
}

function filterProduk() {
    const cari = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(c => {
        const match = c.dataset.nama.toLowerCase().includes(cari);
        c.style.display = match ? '' : 'none';
    });
}

function formatRp(num) {
    return Math.round(num).toLocaleString('id-ID');
}

// Tampilkan/sembunyikan input bayar berdasarkan metode
document.getElementById('metodePembayaran').addEventListener('change', function() {
    const wrap = document.getElementById('bayarWrap');
    wrap.style.display = this.value === 'tunai' ? '' : 'none';
});
</script>
@endpush
@endsection
