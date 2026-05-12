@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-sub', 'Perbarui informasi produk: {{ $produk->nama }}')

@section('topbar-actions')
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div style="max-width:780px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Produk <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                            value="{{ old('nama', $produk->nama) }}">
                        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="sku">SKU <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="sku" name="sku" class="form-control {{ $errors->has('sku') ? 'is-invalid' : '' }}"
                            value="{{ old('sku', $produk->sku) }}">
                        @error('sku')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="kategori_id">Kategori <span style="color:var(--danger)">*</span></label>
                        <select id="kategori_id" name="kategori_id" class="form-control {{ $errors->has('kategori_id') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id', $produk->kategori_id) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="aktif" {{ old('status', $produk->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $produk->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label class="form-label" for="harga">Harga (Rp) <span style="color:var(--danger)">*</span></label>
                        <input type="number" id="harga" name="harga" class="form-control {{ $errors->has('harga') ? 'is-invalid' : '' }}"
                            value="{{ old('harga', $produk->harga) }}" min="0">
                        @error('harga')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stok">Stok <span style="color:var(--danger)">*</span></label>
                        <input type="number" id="stok" name="stok" class="form-control {{ $errors->has('stok') ? 'is-invalid' : '' }}"
                            value="{{ old('stok', $produk->stok) }}" min="0">
                        @error('stok')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stok_minimum">Stok Minimum</label>
                        <input type="number" id="stok_minimum" name="stok_minimum" class="form-control"
                            value="{{ old('stok_minimum', $produk->stok_minimum) }}" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="gambar">Foto Produk</label>
                    @if($produk->gambar)
                        <div style="margin-bottom:10px;">
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama }}"
                                style="width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid var(--border);" id="previewImg">
                            <p style="font-size:12px;color:var(--gray);margin-top:4px;">Foto saat ini. Upload baru untuk mengganti.</p>
                        </div>
                    @else
                        <div id="previewWrap" style="display:none;margin-bottom:10px;">
                            <img id="previewImg" src="" alt="Preview" style="width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                        </div>
                    @endif
                    <input type="file" id="gambar" name="gambar" class="form-control {{ $errors->has('gambar') ? 'is-invalid' : '' }}"
                        accept="image/*" onchange="previewGambar(this)">
                    @error('gambar')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewGambar(input) {
    const img = document.getElementById('previewImg');
    const wrap = document.getElementById('previewWrap');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            if (wrap) wrap.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
