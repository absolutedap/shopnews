<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — ShopNews</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&family=Space+Mono&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --ink:      #0d0d0d;
            --surface:  #111111;
            --panel:    #161616;
            --border:   #222222;
            --muted:    #555;
            --text:     #ccc;
            --accent:   #e8382e;
            --accent-h: #c4302a;
            --gold:     #f5a623;
            --green:    #2ecc71;
            --white:    #ffffff;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--ink); color: var(--text); display: flex; min-height: 100vh; }

        /* ── SIDEBAR ────────────────────────────── */
        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-brand {
            padding: 28px 24px 24px;
            border-bottom: 1px solid var(--border);
        }
        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--white);
            text-decoration: none;
        }
        .brand-logo span { color: var(--accent); }
        .brand-badge {
            display: inline-block;
            margin-top: 6px;
            font-family: 'Space Mono', monospace;
            font-size: 0.55rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            background: var(--panel);
            padding: 3px 8px;
            border-radius: 2px;
        }
        .sidebar-nav { padding: 16px 0; flex: 1; }
        .nav-section-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.55rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 12px 24px 6px;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 24px;
            color: #666;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            transition: all .2s;
            border-left: 2px solid transparent;
        }
        .sidebar-nav a:hover { color: var(--white); background: var(--panel); }
        .sidebar-nav a.active { color: var(--white); border-left-color: var(--accent); background: var(--panel); }
        .sidebar-nav a i { width: 16px; text-align: center; font-size: 0.8rem; }
        .sidebar-nav a .badge-count {
            margin-left: auto;
            background: var(--accent);
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 99px;
        }
        .sidebar-user {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: white;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: 0.8rem; font-weight: 600; color: var(--white); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 0.65rem; color: var(--muted); }
        .logout-btn {
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 0.8rem;
            padding: 4px;
            transition: color .2s;
        }
        .logout-btn:hover { color: var(--accent); }

        /* ── MAIN ────────────────────────────── */
        .main-wrap { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--white);
        }
        .topbar-date {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            color: var(--muted);
        }
        .page-content { padding: 32px; flex: 1; }

        /* ── STATS CARDS ────────────────────────────── */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }
        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .stat-icon.red { background: rgba(232,56,46,.15); color: var(--accent); }
        .stat-icon.gold { background: rgba(245,166,35,.15); color: var(--gold); }
        .stat-icon.green { background: rgba(46,204,113,.15); color: var(--green); }
        .stat-icon.blue { background: rgba(52,152,219,.15); color: #3498db; }
        .stat-num { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 900; color: var(--white); line-height: 1; }
        .stat-label { font-size: 0.72rem; color: var(--muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; }

        /* ── TABLE ────────────────────────────── */
        .card-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
        }
        .panel-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .panel-title {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--white);
            flex: 1;
        }
        .panel-body { padding: 0; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
        .data-table th {
            font-family: 'Space Mono', monospace;
            font-size: 0.58rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 12px 24px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-weight: 400;
        }
        .data-table td {
            padding: 14px 24px;
            border-bottom: 1px solid #1a1a1a;
            color: var(--text);
            vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: var(--panel); }
        .thumb-img { width: 52px; height: 36px; object-fit: cover; border-radius: 2px; }
        .thumb-placeholder {
            width: 52px; height: 36px;
            background: var(--panel);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; color: var(--muted);
        }
        .cat-badge {
            font-family: 'Space Mono', monospace;
            font-size: 0.58rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 2px;
            background: rgba(232,56,46,.15);
            color: var(--accent);
            border: 1px solid rgba(232,56,46,.2);
        }
        .action-btn {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 2px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-view  { background: rgba(52,152,219,.15); color: #3498db; }
        .btn-edit  { background: rgba(245,166,35,.15);  color: var(--gold); }
        .btn-del   { background: rgba(232,56,46,.15);   color: var(--accent); }
        .btn-view:hover { background: rgba(52,152,219,.3); }
        .btn-edit:hover { background: rgba(245,166,35,.3); }
        .btn-del:hover  { background: rgba(232,56,46,.3); }

        /* ── BUTTONS ────────────────────────────── */
        .btn-primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 2px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .2s;
        }
        .btn-primary:hover { background: var(--accent-h); color: white; }
        .btn-ghost {
            background: none;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: 9px 18px;
            font-size: 0.8rem;
            font-weight: 500;
            border-radius: 2px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all .2s;
        }
        .btn-ghost:hover { border-color: #444; color: var(--white); }

        /* ── FORM STYLES ────────────────────────────── */
        .form-group { margin-bottom: 22px; }
        .form-label {
            display: block;
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            background: var(--panel);
            border: 1px solid var(--border);
            color: var(--white);
            border-radius: 2px;
            padding: 11px 14px;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--accent); }
        .form-control::placeholder { color: var(--muted); }
        textarea.form-control { resize: vertical; min-height: 200px; }
        select.form-control { cursor: pointer; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-hint { font-size: 0.72rem; color: var(--muted); margin-top: 6px; }
        .current-img { margin-top: 10px; border-radius: 4px; max-height: 120px; border: 1px solid var(--border); }

        /* ── ALERT ────────────────────────────── */
        .alert {
            border-radius: 2px;
            padding: 12px 18px;
            font-size: 0.82rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: rgba(46,204,113,.1); border: 1px solid rgba(46,204,113,.2); color: var(--green); }
        .alert-danger  { background: rgba(232,56,46,.1);  border: 1px solid rgba(232,56,46,.2);  color: var(--accent); }

        /* ── SEARCH BAR ────────────────────────────── */
        .search-box {
            display: flex;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 2px;
            overflow: hidden;
            transition: border-color .2s;
        }
        .search-box:focus-within { border-color: var(--accent); }
        .search-box input {
            flex: 1;
            background: none;
            border: none;
            color: var(--white);
            padding: 9px 14px;
            font-size: 0.82rem;
            outline: none;
        }
        .search-box input::placeholder { color: var(--muted); }
        .search-box button {
            background: none;
            border: none;
            color: var(--muted);
            padding: 9px 14px;
            cursor: pointer;
            transition: color .2s;
        }
        .search-box button:hover { color: var(--white); }

        /* ── PAGINATION ────────────────────────────── */
        .pagination { display: flex; gap: 4px; justify-content: flex-end; padding: 16px 24px; }
        .pagination .page-link {
            background: var(--panel);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.75rem;
            padding: 7px 12px;
            border-radius: 2px;
            text-decoration: none;
            transition: all .2s;
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }
        .pagination .page-link:hover { border-color: #444; color: var(--white); }

        @media (max-width: 1024px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .page-content { padding: 20px; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="brand-logo">Shop<span>News</span></a>
        <div><span class="brand-badge">Admin Panel</span></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Dashboard
        </a>
        <a href="{{ route('posts.index') }}" class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i> Kelola Berita
            <span class="badge-count">{{ \App\Models\Post::count() }}</span>
        </a>
        <a href="{{ route('posts.create') }}">
            <i class="fas fa-plus-circle"></i> Tambah Berita
        </a>
        <div class="nav-section-label" style="margin-top:8px;">Aksi Cepat</div>
        <a href="{{ route('home') }}" target="_blank">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
    </nav>
    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <div class="user-role">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-date">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
    </div>
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif
        @yield('content')
    </div>
</div>

</body>
</html>
