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
                    <div class="product-card" data-id="{{ $p->id }}" data-nama="{{ $p->nama }}" data-harga="{{ $p->harga }}"
                        data-stok="{{ $p->stok }}" data-kat="{{ $p->kategori_id }}"
                        data-namakat="{{ $p->kategori->nama ?? '' }}"
                        data-gambar="{{ $p->gambar ? asset('storage/' . $p->gambar) : '' }}" onclick="tambahItem(this)">

                        @php
                            $badgeClass = $p->stok <= $p->stok_minimum ? 'badge-low' : 'badge-in';
                            $badgeLabel = $p->stok . ' Stok';
                        @endphp
                        <span class="product-stock-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>

                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" class="product-card-img"
                                style="object-fit:cover;">
                        @else
                            <div class="product-card-img"><i class="fas fa-shirt"></i></div>
                        @endif

                        <p class="product-card-cat">{{ $p->kategori->nama ?? '' }}</p>
                        <p class="product-card-name">{{ $p->nama }}</p>
                        <p class="product-card-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-box-open"
                            style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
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
                    <button onclick="clearCart()"
                        style="background:none;border:none;color:var(--gray);cursor:pointer;font-size:16px;"
                        title="Kosongkan keranjang">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>

            {{-- Nama Pelanggan --}}
            <div style="padding:10px 14px;border-bottom:1px solid var(--border);">
                <input type="text" id="namaPelanggan" class="form-control" style="font-size:13px;padding:8px 12px;"
                    placeholder="Nama pelanggan (opsional)">
            </div>

            {{-- Items --}}
            <div class="pos-items" id="cartItems">
                {{-- Diisi oleh JS --}}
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
                <label style="font-size:12px;font-weight:600;color:var(--gray);display:block;margin-bottom:6px;">METODE
                    PEMBAYARAN</label>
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
                <label style="font-size:12px;font-weight:600;color:var(--gray);display:block;margin-bottom:6px;">JUMLAH
                    BAYAR</label>
                <input type="number" id="jumlahBayar" class="form-control" style="font-size:14px;padding:8px 12px;"
                    placeholder="0" min="0" oninput="hitungKembalian()">
                <p style="font-size:12px;margin-top:4px;font-weight:600;" id="kembalianInfo"></p>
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
            // =============================================
            // STATE: Keranjang belanja & stok map
            // =============================================
            let cart = {};       // { produk_id: { nama, harga, qty, gambar } }
            let stokMap = {};    // { produk_id: stok_tersedia }

            // Inisialisasi stok map dari data produk
            document.querySelectorAll('.product-card').forEach(card => {
                stokMap[card.dataset.id] = parseInt(card.dataset.stok);
            });

            // =============================================
            // FUNGSI: Tambah item ke keranjang
            // =============================================
            function tambahItem(card) {
                const id = card.dataset.id;
                const nama = card.dataset.nama;
                const harga = parseFloat(card.dataset.harga);
                const stok = stokMap[id];
                const gambar = card.dataset.gambar || '';

                if (stok <= 0) {
                    alert('Stok produk "' + nama + '" sudah habis!');
                    return;
                }

                if (cart[id]) {
                    // Produk sudah ada di keranjang — tambah qty
                    if (cart[id].qty >= stok) {
                        alert('Jumlah melebihi stok tersedia (' + stok + ' unit)!');
                        return;
                    }
                    cart[id].qty++;
                } else {
                    // Produk baru — tambahkan ke keranjang
                    cart[id] = { nama: nama, harga: harga, qty: 1, gambar: gambar };
                }

                renderCart();
            }

            // =============================================
            // FUNGSI: Ubah qty di keranjang (+/-)
            // =============================================
            function ubahQty(id, delta) {
                if (!cart[id]) return;

                const stok = stokMap[id];
                const newQty = cart[id].qty + delta;

                if (newQty <= 0) {
                    // Hapus dari keranjang
                    delete cart[id];
                    // Lepas highlight produk card
                    const card = document.querySelector('.product-card[data-id="' + id + '"]');
                    if (card) card.classList.remove('selected');
                } else if (newQty > stok) {
                    alert('Stok tersedia hanya ' + stok + ' unit!');
                    return;
                } else {
                    cart[id].qty = newQty;
                }

                renderCart();
            }

            // =============================================
            // FUNGSI: Render ulang tampilan keranjang
            // =============================================
            function renderCart() {
                const wrap = document.getElementById('cartItems');
                const bayarBtn = document.getElementById('bayarBtn');
                const ids = Object.keys(cart);

                if (ids.length === 0) {
                    // Keranjang kosong
                    wrap.innerHTML = `
                                    <div class="pos-empty">
                                        <i class="fas fa-shopping-cart"></i>
                                        <p>Keranjang kosong.<br>Klik produk untuk menambahkan.</p>
                                    </div>`;
                    bayarBtn.disabled = true;
                    // Lepas semua highlight
                    document.querySelectorAll('.product-card.selected').forEach(c => c.classList.remove('selected'));
                } else {
                    // Render item-item di keranjang
                    let html = '';
                    ids.forEach(function (id) {
                        const item = cart[id];
                        const imgHtml = item.gambar
                            ? '<img src="' + item.gambar + '" alt="' + item.nama + '" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">'
                            : '<div class="pos-item-thumb"><i class="fas fa-shirt"></i></div>';

                        html += '<div class="pos-item">';
                        html += '  <div style="width:48px;height:48px;flex-shrink:0;">' + imgHtml + '</div>';
                        html += '  <div class="pos-item-detail">';
                        html += '    <p class="pos-item-name">' + item.nama + '</p>';
                        html += '    <p class="pos-item-price">Rp ' + formatRp(item.harga * item.qty) + '</p>';
                        html += '    <p style="font-size:11px;color:var(--gray);">@ Rp ' + formatRp(item.harga) + '</p>';
                        html += '  </div>';
                        html += '  <div class="pos-qty">';
                        html += '    <button class="qty-btn" onclick="ubahQty(\'' + id + '\', -1)">−</button>';
                        html += '    <span class="qty-val">' + item.qty + '</span>';
                        html += '    <button class="qty-btn" onclick="ubahQty(\'' + id + '\', 1)">+</button>';
                        html += '  </div>';
                        html += '</div>';
                    });
                    wrap.innerHTML = html;
                    bayarBtn.disabled = false;

                    // Update highlight product cards
                    document.querySelectorAll('.product-card').forEach(function (card) {
                        if (cart[card.dataset.id]) {
                            card.classList.add('selected');
                        } else {
                            card.classList.remove('selected');
                        }
                    });
                }

                updateTotals();
            }

            // =============================================
            // FUNGSI: Hitung & tampilkan total
            // =============================================
            function updateTotals() {
                let subtotal = 0;
                Object.values(cart).forEach(function (item) {
                    subtotal += item.harga * item.qty;
                });

                const pajak = 0; // Bisa diubah sesuai kebutuhan
                const total = subtotal + pajak;

                document.getElementById('subtotalVal').textContent = 'Rp ' + formatRp(subtotal);
                document.getElementById('pajakVal').textContent = 'Rp ' + formatRp(pajak);
                document.getElementById('totalVal').textContent = 'Rp ' + formatRp(total);

                hitungKembalian();
            }

            // =============================================
            // FUNGSI: Hitung kembalian
            // =============================================
            function hitungKembalian() {
                const bayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
                const totalText = document.getElementById('totalVal').textContent;
                const total = parseFloat(totalText.replace(/[^0-9]/g, ''));
                const info = document.getElementById('kembalianInfo');

                if (total === 0) {
                    info.textContent = '';
                    return;
                }

                if (bayar >= total) {
                    info.textContent = 'Kembalian: Rp ' + formatRp(bayar - total);
                    info.style.color = 'var(--success)';
                } else if (bayar > 0) {
                    info.textContent = 'Kurang: Rp ' + formatRp(total - bayar);
                    info.style.color = 'var(--danger)';
                } else {
                    info.textContent = '';
                }
            }

            // =============================================
            // FUNGSI: Kosongkan keranjang
            // =============================================
            function clearCart() {
                if (Object.keys(cart).length === 0) return;
                if (!confirm('Kosongkan seluruh keranjang?')) return;
                cart = {};
                renderCart();
            }

            // =============================================
            // FUNGSI: Proses transaksi → submit form
            // =============================================
            function prosesTransaksi() {
                if (Object.keys(cart).length === 0) {
                    alert('Keranjang masih kosong!');
                    return;
                }

                const metode = document.getElementById('metodePembayaran').value;
                const bayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
                const total = parseFloat(document.getElementById('totalVal').textContent.replace(/[^0-9]/g, ''));

                if (metode === 'tunai') {
                    if (bayar <= 0) {
                        alert('Masukkan jumlah uang yang diterima dari pelanggan!');
                        return;
                    }
                    if (bayar < total) {
                        alert('Jumlah bayar (Rp ' + formatRp(bayar) + ') kurang dari total (Rp ' + formatRp(total) + ')!');
                        return;
                    }
                }

                // Isi form tersembunyi
                document.getElementById('formMetode').value = metode;
                document.getElementById('formBayar').value = (metode === 'tunai') ? bayar : total;
                document.getElementById('formPelanggan').value = document.getElementById('namaPelanggan').value;

                let itemsHtml = '';
                let i = 0;
                Object.entries(cart).forEach(function ([id, item]) {
                    itemsHtml += '<input type="hidden" name="items[' + i + '][produk_id]" value="' + id + '">';
                    itemsHtml += '<input type="hidden" name="items[' + i + '][jumlah]" value="' + item.qty + '">';
                    i++;
                });
                document.getElementById('formItems').innerHTML = itemsHtml;
                document.getElementById('checkoutForm').submit();
            }

            // =============================================
            // FUNGSI: Filter kategori
            // =============================================
            function filterKategori(katId, btn) {
                document.querySelectorAll('.cat-tab').forEach(function (b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');

                document.querySelectorAll('.product-card').forEach(function (card) {
                    const match = (katId === 'semua') || (card.dataset.kat === katId);
                    card.style.display = match ? '' : 'none';
                });
            }

            // =============================================
            // FUNGSI: Filter pencarian
            // =============================================
            function filterProduk() {
                const cari = document.getElementById('searchInput').value.toLowerCase();
                document.querySelectorAll('.product-card').forEach(function (card) {
                    const namaProduk = card.dataset.nama.toLowerCase();
                    card.style.display = namaProduk.includes(cari) ? '' : 'none';
                });
            }

            // =============================================
            // FUNGSI: Format angka ke Rupiah
            // =============================================
            function formatRp(num) {
                return Math.round(num).toLocaleString('id-ID');
            }

            // =============================================
            // EVENT: Sembunyikan/tampilkan input bayar
            // =============================================
            document.getElementById('metodePembayaran').addEventListener('change', function () {
                const wrap = document.getElementById('bayarWrap');
                if (this.value === 'tunai') {
                    wrap.style.display = '';
                } else {
                    wrap.style.display = 'none';
                    document.getElementById('jumlahBayar').value = '';
                    document.getElementById('kembalianInfo').textContent = '';
                }
            });

            // Inisialisasi tampilan keranjang kosong saat halaman load
            renderCart();
        </script>
    @endpush
@endsection
