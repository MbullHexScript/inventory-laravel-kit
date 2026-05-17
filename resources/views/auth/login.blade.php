<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kasir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    {{-- Kiri: Form Login --}}
    <div class="auth-left">
        <div class="auth-brand">
            <i class="fas fa-cash-register auth-brand-icon"></i>
            <span class="auth-brand-name">Kasir - HypeClothes</span>
        </div>

        <h1 class="auth-title">Selamat Datang Kembali</h1>
        <p class="auth-subtitle">Silakan masuk ke akun Anda untuk mengelola terminal kasir Anda.</p>

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom:20px;">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" style="margin-bottom:20px;">
                <i class="fas fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div style="position:relative;">
                    <i class="fas fa-envelope" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                    <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan email Anda" value="{{ old('email') }}" style="padding-left:40px;" autofocus>
                </div>
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Kata Sandi</label>
                <div style="position:relative;">
                    <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                    <input type="password" id="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan kata sandi" style="padding-left:40px;padding-right:44px;">
                    <button type="button" onclick="togglePass()" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;" id="eyeBtn">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="remember" id="remember"> Ingat Saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;font-size:15px;">
                <i class="fas fa-right-to-bracket"></i> Masuk
            </button>
        </form>

        @if(\App\Models\User::query()->doesntExist())
            <p style="text-align:center;margin-top:24px;font-size:13.5px;color:#64748b;">
                Belum punya akun?
                <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
            </p>
        @endif
        <p style="text-align:center;margin-top:32px;font-size:12px;color:#94a3b8;">
            Butuh bantuan? Hubungi <strong>Administrator Sistem</strong>
        </p>
    </div>

    {{-- Kanan: Branding --}}
    <div class="auth-right">
        <div class="auth-right-overlay"></div>
        <div class="auth-right-content">
            <blockquote class="auth-quote">
                "Efisiensi adalah inti dari kemewahan retail modern."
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
<script>
function togglePass() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}
</script>
</body>
</html>
