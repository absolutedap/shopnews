<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | ShopNews</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0d0d0d;
            color: #ccc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .wrap { max-width: 480px; padding: 40px 24px; }
        .err-num {
            font-family: 'Playfair Display', serif;
            font-size: 8rem;
            font-weight: 900;
            color: #1a1a1a;
            line-height: 1;
            margin-bottom: -16px;
            position: relative;
            z-index: 0;
        }
        .err-icon {
            font-size: 3rem;
            position: relative;
            z-index: 1;
            margin-bottom: 20px;
        }
        .err-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
        }
        .err-desc {
            font-size: .85rem;
            color: #555;
            line-height: 1.7;
            margin-bottom: 32px;
        }
        .btn-home {
            display: inline-block;
            background: #e8382e;
            color: white;
            text-decoration: none;
            padding: 12px 28px;
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 2px;
        }
        .btn-home:hover { background: #c4302a; }
        .brand {
            margin-top: 48px;
            font-family: 'Space Mono', monospace;
            font-size: .6rem;
            letter-spacing: 2px;
            color: #333;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="err-num">404</div>
        <div class="err-icon">📰</div>
        <h1 class="err-title">Berita Tidak Ditemukan</h1>
        <p class="err-desc">
            Halaman yang kamu cari sudah dihapus, dipindahkan,<br>atau memang tidak pernah ada.
        </p>
        <a href="/" class="btn-home">← Kembali ke Beranda</a>
        <div class="brand">ShopNews · Portal Berita E-Commerce</div>
    </div>
</body>
</html>
