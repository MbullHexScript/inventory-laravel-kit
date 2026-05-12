<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — LuxePOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-left" style="max-width:520px;">
        <div class="auth-brand">
            <i class="fas fa-cash-register auth-brand-icon"></i>
            <span class="auth-brand-name">LuxePOS</span>
        </div>
        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Isi data di bawah untuk membuat akun pengguna baru.</p>

        <form action="{{ route('register.post') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Nama lengkap Anda" value="{{ old('name') }}" autofocus>
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="email@contoh.com" value="{{ old('email') }}">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Peran Pengguna</label>
                <select id="role" name="role" class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}">
                    <option value="">-- Pilih Peran --</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Min. 6 karakter">
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                        placeholder="Ulangi kata sandi">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;font-size:15px;">
                <i class="fas fa-user-plus"></i> Buat Akun
            </button>
        </form>

        <p style="text-align:center;margin-top:24px;font-size:13.5px;color:#64748b;">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="auth-link">Masuk sekarang</a>
        </p>
    </div>

    <div class="auth-right">
        <div class="auth-right-overlay"></div>
        <div class="auth-right-content">
            <blockquote class="auth-quote">
                "Sistem yang hebat dimulai dari tim yang terkelola dengan baik."
            </blockquote>
            <div class="auth-author">
                <div style="width:42px;height:42px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;font-size:14px;">AV</div>
                <div>
                    <p class="auth-author-name">Alexander Vance</p>
                    <p class="auth-author-role">General Manager, Flagship Store</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
