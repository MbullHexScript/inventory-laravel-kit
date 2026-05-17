@extends('layouts.app')

@section('title', 'Edit Kasir')
@section('page-title', 'Edit Akun Kasir')
@section('page-sub', 'Perbarui informasi akun kasir.')

@section('topbar-actions')
    <a href="{{ route('akun-kasir.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div style="max-width:720px;">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('akun-kasir.update', $user->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            value="{{ old('name', $user->name) }}" placeholder="Nama kasir" autofocus>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email <span style="color:var(--danger)">*</span></label>
                        <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email', $user->email) }}" placeholder="email@contoh.com">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="card" style="margin:14px 0 0;background:var(--bg);border-style:dashed;">
                    <div class="card-body" style="padding:14px;">
                        <p style="font-size:13px;font-weight:700;margin-bottom:6px;">Password saat ini</p>
                        <p style="font-size:12.5px;color:var(--gray);margin-bottom:10px;font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"Liberation Mono\", \"Courier New\", monospace;">
                            {{ $user->password }}
                        </p>
                        <p style="font-size:12.5px;color:var(--gray);margin:0;">
                            Isi password baru (opsional) jika ingin mengganti.
                        </p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password Baru</label>
                        <input type="text" id="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            value="{{ old('password') }}" placeholder="Kosongkan jika tidak diubah">
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="text" id="password_confirmation" name="password_confirmation" class="form-control"
                            value="{{ old('password_confirmation') }}" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="{{ route('akun-kasir.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

