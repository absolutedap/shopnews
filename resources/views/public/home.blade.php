@extends('layouts.app')

@section('title', 'ShopNews — Berita E-Commerce Terkini Indonesia')

@section('content')

@php
    $featured  = $posts->first();
    $secondary = $posts->slice(1, 2);
    $rest      = $posts->slice(3);
    $sidebar   = \App\Models\Post::latest()->take(5)->get();
@endphp

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="section-label">Berita Utama</div>

    @if($featured)
    <div class="hero-grid">
        <!-- Main Feature -->
        <div class="hero-main">
            @if($featured->image)
                <img src="{{ asset('storage/'.$featured->image) }}" alt="{{ $featured->title }}">
            @else
                <div class="hero-main-placeholder">🛍️</div>
            @endif
            <div class="hero-main-body">
                <div class="hero-main-cat">{{ $featured->category }}</div>
                <h2 class="hero-main-title">
                    <a href="{{ route('post.show', $featured->slug) }}">{{ $featured->title }}</a>
                </h2>
                <p style="font-size:.85rem;color:#666;line-height:1.6;margin-bottom:14px;">
                    {{ Str::limit(strip_tags($featured->content), 140) }}
                </p>
                <div class="hero-main-meta">
                    <span><i class="fas fa-user"></i> {{ $featured->author }}</span>
                    <span><i class="fas fa-clock"></i> {{ $featured->created_at->diffForHumans() }}</span>
                    <span><i class="fas fa-calendar"></i> {{ $featured->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Secondary -->
        <div class="hero-sub">
            @foreach($secondary as $post)
            <div class="hero-sub-item">
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}">
                @else
                    <div class="hero-sub-placeholder">📰</div>
                @endif
                <div class="hero-sub-cat">{{ $post->category }}</div>
                <h3 class="hero-sub-title">
                    <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                </h3>
                <div class="hero-sub-meta">
                    <i class="fas fa-user"></i> {{ $post->author }} &nbsp;·&nbsp;
                    <i class="fas fa-clock"></i> {{ $post->created_at->diffForHumans() }}
                </div>
            </div>
            @endforeach
        </div>

        <!-- Sidebar: Most Recent -->
        <div class="hero-sidebar">
            <div class="sidebar-label">Terbaru</div>
            @foreach($sidebar as $i => $post)
            <div class="sidebar-item">
                <div class="sidebar-num">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</div>
                <div class="sidebar-text">
                    <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                    <div class="sidebar-meta">{{ $post->author }} · {{ $post->created_at->format('d M') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div style="text-align:center;padding:80px 20px;color:#999;border:2px dashed #ddd;border-radius:4px;">
        <div style="font-size:3rem;margin-bottom:16px;">📰</div>
        <h3 style="font-family:'Playfair Display',serif;color:#555;">Belum Ada Berita</h3>
        <p style="margin-top:8px;font-size:.85rem;">Silakan tambahkan berita pertama di halaman admin.</p>
        <a href="{{ route('login') }}" style="display:inline-block;margin-top:16px;background:#e8382e;color:white;padding:10px 24px;border-radius:2px;text-decoration:none;font-size:.8rem;font-weight:600;">Masuk Admin</a>
    </div>
    @endif
</section>

<!-- SEARCH RESULT INFO -->
@if($search)
<div style="padding:20px 40px 0;">
    <div style="background:#fff;border:1px solid #e0dbd1;padding:14px 20px;border-radius:2px;font-size:.85rem;color:#666;">
        <i class="fas fa-search" style="color:#e8382e;"></i>
        Menampilkan hasil untuk <strong>"{{ $search }}"</strong> — {{ $posts->total() }} artikel ditemukan
        <a href="{{ route('home') }}" style="margin-left:12px;color:#e8382e;font-size:.75rem;">Hapus filter ×</a>
    </div>
</div>
@endif

@if($kategori)
<div style="padding:20px 40px 0;">
    <div style="background:#fff;border:1px solid #e0dbd1;padding:14px 20px;border-radius:2px;font-size:.85rem;color:#666;">
        <i class="fas fa-tag" style="color:#e8382e;"></i>
        Kategori: <strong>{{ $kategori }}</strong> — {{ $posts->total() }} artikel
        <a href="{{ route('home') }}" style="margin-left:12px;color:#e8382e;font-size:.75rem;">Lihat semua ×</a>
    </div>
</div>
@endif

<!-- MORE NEWS GRID -->
@if($rest->count() || (!$search && !$featured))
<section class="content-section">
    <div class="section-label">Berita Lainnya</div>
    <div class="card-grid">
        @foreach( $search || $kategori ? $posts : $rest as $post )
        <article class="news-card" onclick="location.href='{{ route('post.show', $post->slug) }}'">
            @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}">
            @else
                <div class="news-card-placeholder">
                    @php
                        $icons = ['🛒','📦','💳','🚀','📱','💡','🏷️','🛍️'];
                        echo $icons[array_rand($icons)];
                    @endphp
                </div>
            @endif
            <div class="card-cat">{{ $post->category }}</div>
            <h3 class="card-title">
                <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
            </h3>
            <p class="card-excerpt">{{ Str::limit(strip_tags($post->content), 110) }}</p>
            <div class="card-meta">
                <span><i class="fas fa-user"></i> {{ $post->author }}</span>
                <span><i class="fas fa-clock"></i> {{ $post->created_at->format('d M Y') }}</span>
                <a href="{{ route('post.show', $post->slug) }}" class="card-read-btn">Baca →</a>
            </div>
        </article>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination-wrap">
        {{ $posts->links() }}
    </div>
</section>
@endif

@endsection
