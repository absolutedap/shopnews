<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — ShopNews</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500;600&family=Space+Mono&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0d0d0d;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }
        .login-left {
            flex: 1;
            background: linear-gradient(160deg, #0d0d0d 0%, #1a0a0a 50%, #0d0d0d 100%);
            border-right: 1px solid #1a1a1a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: 'ShopNews';
            position: absolute;
            font-family: 'Playfair Display', serif;
            font-size: 14rem;
            font-weight: 900;
            color: rgba(232,56,46,.03);
            right: -40px;
            top: 50%;
            transform: translateY(-50%) rotate(-12deg);
            white-space: nowrap;
            pointer-events: none;
        }
        .login-logo {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 900;
            color: white;
            margin-bottom: 8px;
        }
        .login-logo span { color: #e8382e; }
        .login-tagline {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #444;
            margin-bottom: 60px;
        }
        .login-feature {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 28px;
        }
        .login-feature-icon {
            width: 40px; height: 40px;
            background: rgba(232,56,46,.12);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #e8382e;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .login-feature-title { font-size: .88rem; font-weight: 600; color: white; margin-bottom: 4px; }
        .login-feature-desc { font-size: .77rem; color: #555; line-height: 1.5; }

        .login-right {
            width: 440px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 50px;
            background: #111;
        }
        .login-form-title {
            font-family: 'Space Mono', monospace;
            font-size: .6rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #e8382e;
            margin-bottom: 12px;
        }
        .login-form-heading {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: white;
            margin-bottom: 40px;
        }
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-family: 'Space Mono', monospace;
            font-size: .58rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 8px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #444;
            font-size: .82rem;
        }
        .input-wrap input {
            width: 100%;
            background: #161616;
            border: 1px solid #222;
            color: white;
            border-radius: 2px;
            padding: 13px 14px 13px 40px;
            font-size: .85rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s;
        }
        .input-wrap input:focus { border-color: #e8382e; }
        .input-wrap input::placeholder { color: #444; }
        .alert-error {
            background: rgba(232,56,46,.1);
            border: 1px solid rgba(232,56,46,.2);
            color: #e8382e;
            padding: 12px 16px;
            font-size: .8rem;
            border-radius: 2px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-login {
            width: 100%;
            background: #e8382e;
            color: white;
            border: none;
            padding: 14px;
            font-size: .88rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 2px;
            cursor: pointer;
            transition: background .2s;
            margin-top: 8px;
        }
        .btn-login:hover { background: #c4302a; }
        .login-hint {
            margin-top: 24px;
            padding: 16px;
            background: #0d0d0d;
            border: 1px solid #1a1a1a;
            border-radius: 2px;
        }
        .login-hint-label {
            font-family: 'Space Mono', monospace;
            font-size: .55rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #444;
            margin-bottom: 10px;
        }
        .cred-row { display: flex; justify-content: space-between; font-size: .78rem; margin-bottom: 6px; }
        .cred-key { color: #555; }
        .cred-val { color: #777; font-family: 'Space Mono', monospace; font-size: .72rem; }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #444;
            font-size: .75rem;
            text-decoration: none;
            margin-top: 28px;
            transition: color .2s;
        }
        .back-link:hover { color: white; }
        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 32px; }
        }
    </style>
</head>
<body>
    <div class="login-left">
        <div class="login-logo">Shop<span>News</span></div>
        <div class="login-tagline">Sistem Manajemen Konten</div>
        <div class="login-feature">
            <div class="login-feature-icon"><i class="fas fa-newspaper"></i></div>
            <div>
                <div class="login-feature-title">Kelola Berita</div>
                <div class="login-feature-desc">Tambah, edit, dan hapus artikel berita e-commerce dengan mudah dan cepat.</div>
            </div>
        </div>
        <div class="login-feature">
            <div class="login-feature-icon"><i class="fas fa-chart-bar"></i></div>
            <div>
                <div class="login-feature-title">Dashboard Statistik</div>
                <div class="login-feature-desc">Pantau performa konten dan distribusi kategori berita secara real-time.</div>
            </div>
        </div>
        <div class="login-feature">
            <div class="login-feature-icon"><i class="fas fa-search"></i></div>
            <div>
                <div class="login-feature-title">Pencarian Cepat</div>
                <div class="login-feature-desc">Temukan dan kelola artikel tertentu dengan fitur pencarian yang responsif.</div>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-form-title">Panel Redaksi</div>
        <h1 class="login-form-heading">Masuk ke Admin</h1>

        @if($errors->any())
            <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="form-group">
                <label class="form-label">Alamat Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Masukkan Email Anda" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Kata Sandi</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukkan Kata Sandi Anda" required>
                </div>
            </div>
            <button type="submit" class="btn-login">Masuk ke Panel Admin</button>
        </form>

        <a href="{{ route('home') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Website</a>
    </div>
</body>
</html>
