@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')
@section('page-sub', 'Isi informasi produk di bawah ini.')

@section('topbar-actions')
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div style="max-width:780px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Produk <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                            value="{{ old('nama') }}" placeholder="Nama produk">
                        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="sku">SKU <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="sku" name="sku" class="form-control {{ $errors->has('sku') ? 'is-invalid' : '' }}"
                            value="{{ old('sku') }}" placeholder="Contoh: MW-OC-NVY-042">
                        @error('sku')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="kategori_id">Kategori <span style="color:var(--danger)">*</span></label>
                        <select id="kategori_id" name="kategori_id" class="form-control {{ $errors->has('kategori_id') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="aktif" {{ old('status','aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label class="form-label" for="harga">Harga (Rp) <span style="color:var(--danger)">*</span></label>
                        <input type="number" id="harga" name="harga" class="form-control {{ $errors->has('harga') ? 'is-invalid' : '' }}"
                            value="{{ old('harga') }}" placeholder="0" min="0">
                        @error('harga')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stok">Stok Awal <span style="color:var(--danger)">*</span></label>
                        <input type="number" id="stok" name="stok" class="form-control {{ $errors->has('stok') ? 'is-invalid' : '' }}"
                            value="{{ old('stok', 0) }}" min="0">
                        @error('stok')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stok_minimum">Stok Minimum</label>
                        <input type="number" id="stok_minimum" name="stok_minimum" class="form-control"
                            value="{{ old('stok_minimum', 5) }}" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                        placeholder="Deskripsi produk (opsional)">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="gambar">Foto Produk</label>
                    <input type="file" id="gambar" name="gambar" class="form-control {{ $errors->has('gambar') ? 'is-invalid' : '' }}"
                        accept="image/*" onchange="previewGambar(this)">
                    @error('gambar')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    <div id="previewWrap" style="display:none;margin-top:10px;">
                        <img id="previewImg" src="" alt="Preview" style="width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Produk</button>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewGambar(input) {
    const wrap = document.getElementById('previewWrap');
    const img  = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
