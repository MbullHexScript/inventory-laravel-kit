@extends('layouts.app')

@section('title', 'Tambah Kasir')
@section('page-title', 'Tambah Akun Kasir')
@section('page-sub', 'Buat akun kasir baru untuk operasional toko.')

@section('topbar-actions')
    <a href="{{ route('akun-kasir.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div style="max-width:720px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('akun-kasir.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            value="{{ old('name') }}" placeholder="Nama kasir" autofocus>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email <span style="color:var(--danger)">*</span></label>
                        <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" placeholder="email@contoh.com">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            value="{{ old('password') }}" placeholder="Min. 6 karakter">
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="password_confirmation" name="password_confirmation" class="form-control"
                            value="{{ old('password_confirmation') }}" placeholder="Ulangi password">
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    <a href="{{ route('akun-kasir.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

