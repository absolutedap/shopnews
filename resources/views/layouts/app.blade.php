<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopNews — Portal Berita E-Commerce Indonesia')</title>
    <meta name="description" content="Berita terkini seputar e-commerce, marketplace, startup, dan teknologi belanja online Indonesia.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&family=Space+Mono&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --ink:       #0d0d0d;
            --ink-soft:  #2a2a2a;
            --paper:     #f7f5f0;
            --paper-dim: #ede9e1;
            --accent:    #e8382e;
            --accent-2:  #f5a623;
            --rule:      #d4cfc6;
            --muted:     #8a867e;
            --white:     #ffffff;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
        }

        /* ── MASTHEAD ────────────────────────────── */
        .masthead {
            background: var(--ink);
            border-bottom: 3px solid var(--accent);
        }
        .masthead-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 40px;
            gap: 20px;
        }
        .masthead-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--white);
            text-decoration: none;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .masthead-logo .dot { color: var(--accent); }
        .masthead-tagline {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: var(--muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            border-left: 2px solid var(--accent);
            padding-left: 12px;
        }
        .masthead-search {
            display: flex;
            align-items: center;
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 4px;
            overflow: hidden;
            transition: border-color .2s;
        }
        .masthead-search:focus-within { border-color: var(--accent); }
        .masthead-search input {
            background: none;
            border: none;
            outline: none;
            color: var(--white);
            font-size: 0.85rem;
            padding: 10px 16px;
            width: 240px;
        }
        .masthead-search input::placeholder { color: #555; }
        .masthead-search button {
            background: var(--accent);
            border: none;
            color: white;
            padding: 10px 16px;
            cursor: pointer;
            transition: background .2s;
        }
        .masthead-search button:hover { background: #c4302a; }

        /* ── NAV BAR ────────────────────────────── */
        .nav-bar {
            background: var(--ink-soft);
            border-bottom: 1px solid #333;
        }
        .nav-inner {
            display: flex;
            align-items: center;
            padding: 0 40px;
            gap: 4px;
            overflow-x: auto;
        }
        .nav-link {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #aaa;
            text-decoration: none;
            padding: 12px 14px;
            white-space: nowrap;
            border-bottom: 2px solid transparent;
            transition: all .2s;
        }
        .nav-link:hover, .nav-link.active { color: var(--white); border-bottom-color: var(--accent); }
        .nav-date {
            margin-left: auto;
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: #555;
            white-space: nowrap;
            padding: 12px 0;
        }

        /* ── HERO GRID ────────────────────────────── */
        .hero-section { padding: 48px 40px 0; }
        .section-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.62rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--rule);
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 320px;
            gap: 0;
            border: 1px solid var(--rule);
        }
        .hero-main {
            grid-column: 1 / 2;
            border-right: 1px solid var(--rule);
            position: relative;
        }
        .hero-main img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            display: block;
        }
        .hero-main-placeholder {
            width: 100%;
            height: 340px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }
        .hero-main-body { padding: 24px; }
        .hero-main-cat {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 10px;
        }
        .hero-main-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 12px;
        }
        .hero-main-title a { color: inherit; text-decoration: none; }
        .hero-main-title a:hover { color: var(--accent); }
        .hero-main-meta {
            font-size: 0.75rem;
            color: var(--muted);
            display: flex;
            gap: 14px;
            align-items: center;
        }
        .hero-main-meta i { color: var(--accent); }
        .hero-sub {
            grid-column: 2 / 3;
            border-right: 1px solid var(--rule);
            display: flex;
            flex-direction: column;
        }
        .hero-sub-item {
            padding: 20px 24px;
            border-bottom: 1px solid var(--rule);
            flex: 1;
        }
        .hero-sub-item:last-child { border-bottom: none; }
        .hero-sub-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 2px;
            margin-bottom: 12px;
        }
        .hero-sub-placeholder {
            width: 100%;
            height: 120px;
            background: linear-gradient(135deg, var(--paper-dim), var(--rule));
            border-radius: 2px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .hero-sub-cat {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 6px;
        }
        .hero-sub-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 8px;
        }
        .hero-sub-title a { color: inherit; text-decoration: none; }
        .hero-sub-title a:hover { color: var(--accent); }
        .hero-sub-meta { font-size: 0.7rem; color: var(--muted); }

        /* ── SIDEBAR ────────────────────────────── */
        .hero-sidebar {
            background: var(--ink);
            padding: 24px;
            color: var(--white);
        }
        .sidebar-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 20px;
            border-bottom: 1px solid #333;
            padding-bottom: 12px;
        }
        .sidebar-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #1e1e1e;
        }
        .sidebar-item:last-child { border-bottom: none; }
        .sidebar-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--accent);
            line-height: 1;
            flex-shrink: 0;
            opacity: 0.4;
        }
        .sidebar-text { font-size: 0.8rem; line-height: 1.4; color: #ccc; }
        .sidebar-text a { color: inherit; text-decoration: none; }
        .sidebar-text a:hover { color: var(--accent); }
        .sidebar-meta { font-size: 0.68rem; color: #555; margin-top: 4px; }

        /* ── TICKER ────────────────────────────── */
        .ticker {
            background: var(--accent);
            display: flex;
            align-items: center;
            overflow: hidden;
            margin: 0 40px;
            border-radius: 0 0 4px 4px;
        }
        .ticker-label {
            background: var(--ink);
            color: var(--white);
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 10px 16px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .ticker-track {
            overflow: hidden;
            flex: 1;
        }
        .ticker-inner {
            display: flex;
            gap: 48px;
            padding: 10px 24px;
            animation: tickerScroll 30s linear infinite;
            white-space: nowrap;
        }
        @keyframes tickerScroll {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .ticker-item {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--white);
            text-decoration: none;
        }
        .ticker-item::before { content: '◆ '; font-size: 0.5rem; vertical-align: middle; }

        /* ── CARD GRID ────────────────────────────── */
        .content-section { padding: 48px 40px; }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--rule);
            border: 1px solid var(--rule);
        }
        .news-card {
            background: var(--paper);
            padding: 24px;
            transition: background .2s;
            cursor: pointer;
        }
        .news-card:hover { background: var(--white); }
        .news-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            margin-bottom: 16px;
        }
        .news-card-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, var(--paper-dim), var(--rule));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 16px;
        }
        .card-cat {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 10px;
        }
        .card-title a { color: inherit; text-decoration: none; }
        .card-title a:hover { color: var(--accent); }
        .card-excerpt {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 14px;
        }
        .card-meta {
            font-size: 0.72rem;
            color: var(--muted);
            display: flex;
            gap: 12px;
            align-items: center;
            border-top: 1px solid var(--rule);
            padding-top: 12px;
        }
        .card-meta i { color: var(--accent); }
        .card-read-btn {
            margin-left: auto;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            text-decoration: none;
        }
        .card-read-btn:hover { text-decoration: underline; }

        /* ── PAGINATION ────────────────────────────── */
        .pagination-wrap { display: flex; justify-content: center; padding: 40px 0 0; gap: 6px; }
        .pagination-wrap .page-link {
            border: 1px solid var(--rule);
            color: var(--ink);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 2px;
        }
        .pagination-wrap .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }

        /* ── FOOTER ────────────────────────────── */
        footer {
            background: var(--ink);
            color: #777;
            margin-top: 48px;
        }
        .footer-inner {
            padding: 48px 40px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--white);
            margin-bottom: 10px;
        }
        .footer-logo .dot { color: var(--accent); }
        .footer-desc { font-size: 0.82rem; line-height: 1.7; }
        .footer-head {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 16px;
        }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 8px; }
        .footer-links a { color: #777; font-size: 0.82rem; text-decoration: none; transition: color .2s; }
        .footer-links a:hover { color: var(--white); }
        .footer-bottom {
            border-top: 1px solid #1a1a1a;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            font-size: 0.72rem;
            font-family: 'Space Mono', monospace;
            color: #444;
        }

        /* ── RESPONSIVE ────────────────────────────── */
        @media (max-width: 1024px) {
            .hero-grid { grid-template-columns: 1fr 1fr; }
            .hero-sidebar { display: none; }
            .card-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .masthead-top { padding: 16px 20px; flex-wrap: wrap; }
            .masthead-tagline { display: none; }
            .nav-inner { padding: 0 20px; }
            .hero-section, .content-section { padding: 32px 20px 0; }
            .hero-grid { grid-template-columns: 1fr; }
            .hero-sub { display: none; }
            .card-grid { grid-template-columns: 1fr; }
            .ticker { margin: 0 20px; }
            .footer-inner { grid-template-columns: 1fr; gap: 24px; padding: 32px 20px; }
            .footer-bottom { flex-direction: column; gap: 8px; padding: 16px 20px; }
        }
    </style>
</head>
<body>

<!-- MASTHEAD -->
<header class="masthead">
    <div class="masthead-top">
        <a href="{{ route('home') }}" class="masthead-logo">Shop<span class="dot">News</span></a>
        <div class="masthead-tagline">Portal Berita E-Commerce Indonesia</div>
        <form action="{{ route('home') }}" method="GET" class="masthead-search">
            <input type="search" name="search" placeholder="Cari berita, brand, topik..." value="{{ request('search') }}">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('home', ['kategori' => 'E-commerce']) }}" class="nav-link">E-Commerce</a>
            <a href="{{ route('home', ['kategori' => 'Marketplace']) }}" class="nav-link">Marketplace</a>
            <a href="{{ route('home', ['kategori' => 'Startup']) }}" class="nav-link">Startup</a>
            <a href="{{ route('home', ['kategori' => 'Teknologi']) }}" class="nav-link">Teknologi</a>
            <a href="{{ route('home', ['kategori' => 'Promo & Diskon']) }}" class="nav-link">Promo</a>
            <span class="nav-date">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    </nav>
</header>

<!-- BREAKING TICKER -->
@php $tickerPosts = \App\Models\Post::latest()->take(6)->get(); @endphp
@if($tickerPosts->count())
<div class="ticker">
    <div class="ticker-label">🔴 Breaking</div>
    <div class="ticker-track">
        <div class="ticker-inner">
            @foreach($tickerPosts as $tp)
                <a href="{{ route('post.show', $tp->slug) }}" class="ticker-item">{{ $tp->title }}</a>
            @endforeach
            @foreach($tickerPosts as $tp)
                <a href="{{ route('post.show', $tp->slug) }}" class="ticker-item">{{ $tp->title }}</a>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- MAIN CONTENT -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div>
            <div class="footer-logo">Shop<span class="dot">News</span></div>
            <p class="footer-desc">Portal berita terpercaya seputar e-commerce, marketplace, startup, dan teknologi belanja online di Indonesia. Terbit setiap hari.</p>
        </div>
        <div>
            <div class="footer-head">Kategori</div>
            <ul class="footer-links">
                <li><a href="{{ route('home', ['kategori' => 'E-commerce']) }}">E-Commerce</a></li>
                <li><a href="{{ route('home', ['kategori' => 'Marketplace']) }}">Marketplace</a></li>
                <li><a href="{{ route('home', ['kategori' => 'Startup']) }}">Startup</a></li>
                <li><a href="{{ route('home', ['kategori' => 'Teknologi']) }}">Teknologi</a></li>
                <li><a href="{{ route('home', ['kategori' => 'Promo & Diskon']) }}">Promo & Diskon</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-head">Redaksi</div>
            <ul class="footer-links">
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
                <li><a href="#">Pedoman Media Siber</a></li>
                <li><a href="{{ route('login') }}">Login Admin</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© {{ date('Y') }} ShopNews. Hak cipta dilindungi undang-undang.</span>
        <span>Built with Laravel · Dibuat untuk UAS</span>
    </div>
</footer>

</body>
</html>
