@extends('layouts.app')

@section('title', $post->title . ' — ShopNews')

@section('content')

<div style="padding: 40px 40px 60px; display:grid; grid-template-columns: 1fr 320px; gap: 48px; max-width: 1240px; margin: 0 auto;">

    <!-- ── ARTICLE ───────────────────────────── -->
    <article>
        <!-- Breadcrumb -->
        <nav style="font-size:.75rem;color:#999;margin-bottom:24px;font-family:'Space Mono',monospace;">
            <a href="{{ route('home') }}" style="color:#999;text-decoration:none;">Beranda</a>
            <span style="margin:0 8px;color:#ccc;">›</span>
            <a href="{{ route('home', ['kategori' => $post->category]) }}" style="color:#e8382e;text-decoration:none;">{{ $post->category }}</a>
        </nav>

        <!-- Category tag -->
        <div style="font-family:'Space Mono',monospace;font-size:.62rem;letter-spacing:2px;text-transform:uppercase;color:#e8382e;margin-bottom:14px;">
            {{ $post->category }}
        </div>

        <!-- Title -->
        <h1 style="font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:900;line-height:1.2;margin-bottom:20px;color:#0d0d0d;">
            {{ $post->title }}
        </h1>

        <!-- Meta bar -->
        <div style="display:flex;align-items:center;gap:20px;padding:16px 0;border-top:2px solid #e8382e;border-bottom:1px solid #e0dbd1;margin-bottom:28px;font-size:.78rem;color:#888;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:36px;height:36px;background:#e8382e;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.85rem;">
                    {{ strtoupper(substr($post->author, 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight:600;color:#333;font-size:.82rem;">{{ $post->author }}</div>
                    <div style="font-size:.68rem;color:#aaa;">Penulis</div>
                </div>
            </div>
            <span style="color:#ddd;">|</span>
            <span><i class="fas fa-calendar" style="color:#e8382e;margin-right:6px;"></i>{{ $post->created_at->format('d F Y') }}</span>
            <span><i class="fas fa-clock" style="color:#e8382e;margin-right:6px;"></i>{{ $post->created_at->diffForHumans() }}</span>
            <span><i class="fas fa-book-open" style="color:#e8382e;margin-right:6px;"></i>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} menit baca</span>
        </div>

        <!-- Feature Image -->
        @if($post->image)
        <figure style="margin-bottom:32px;">
            <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}"
                 style="width:100%;max-height:460px;object-fit:cover;border-radius:2px;display:block;">
            <figcaption style="font-size:.72rem;color:#aaa;margin-top:10px;font-style:italic;text-align:center;">
                Foto: Ilustrasi artikel {{ $post->category }}
            </figcaption>
        </figure>
        @endif

        <!-- Article Body -->
        <div style="font-family:'Inter',sans-serif;font-size:1rem;line-height:1.85;color:#2a2a2a;">
            {!! nl2br(e($post->content)) !!}
        </div>

        <!-- Tags -->
        <div style="margin-top:36px;padding-top:24px;border-top:1px solid #e0dbd1;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <span style="font-family:'Space Mono',monospace;font-size:.6rem;letter-spacing:1.5px;text-transform:uppercase;color:#aaa;">Tags:</span>
            <a href="{{ route('home', ['kategori' => $post->category]) }}"
               style="background:#f7f5f0;border:1px solid #e0dbd1;color:#666;font-size:.72rem;padding:5px 12px;border-radius:2px;text-decoration:none;transition:all .2s;"
               onmouseover="this.style.background='#e8382e';this.style.color='white';this.style.borderColor='#e8382e';"
               onmouseout="this.style.background='#f7f5f0';this.style.color='#666';this.style.borderColor='#e0dbd1';">
                {{ $post->category }}
            </a>
            <a href="{{ route('home', ['search' => $post->author]) }}"
               style="background:#f7f5f0;border:1px solid #e0dbd1;color:#666;font-size:.72rem;padding:5px 12px;border-radius:2px;text-decoration:none;"
               onmouseover="this.style.background='#e8382e';this.style.color='white';this.style.borderColor='#e8382e';"
               onmouseout="this.style.background='#f7f5f0';this.style.color='#666';this.style.borderColor='#e0dbd1';">
                {{ $post->author }}
            </a>
        </div>

        <!-- Author box -->
        <div style="margin-top:36px;background:#f0ede8;border-left:3px solid #e8382e;padding:24px;border-radius:0 4px 4px 0;display:flex;gap:18px;align-items:flex-start;">
            <div style="width:52px;height:52px;background:#e8382e;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:900;font-size:1.3rem;flex-shrink:0;">
                {{ strtoupper(substr($post->author, 0, 1)) }}
            </div>
            <div>
                <div style="font-family:'Space Mono',monospace;font-size:.58rem;letter-spacing:2px;text-transform:uppercase;color:#aaa;margin-bottom:4px;">Ditulis oleh</div>
                <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:#0d0d0d;margin-bottom:6px;">{{ $post->author }}</div>
                <div style="font-size:.82rem;color:#666;line-height:1.6;">Jurnalis ShopNews yang berfokus pada liputan industri e-commerce, marketplace, dan ekosistem startup Indonesia.</div>
            </div>
        </div>

        <!-- Navigation -->
        <div style="margin-top:32px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <a href="{{ route('home') }}"
               style="background:#0d0d0d;color:white;padding:12px 24px;text-decoration:none;font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;display:inline-flex;align-items:center;gap:8px;border-radius:2px;">
                ← Kembali ke Beranda
            </a>
            <a href="{{ route('home', ['kategori' => $post->category]) }}"
               style="background:#e8382e;color:white;padding:12px 24px;text-decoration:none;font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;display:inline-flex;align-items:center;gap:8px;border-radius:2px;">
                Berita {{ $post->category }} Lainnya →
            </a>
        </div>
    </article>

    <!-- ── SIDEBAR ───────────────────────────── -->
    <aside>
        <!-- Related / Recent -->
        <div style="background:white;border:1px solid #e0dbd1;margin-bottom:24px;">
            <div style="padding:14px 20px;border-bottom:1px solid #e0dbd1;display:flex;align-items:center;gap:10px;">
                <div style="width:3px;height:16px;background:#e8382e;border-radius:1px;"></div>
                <span style="font-family:'Space Mono',monospace;font-size:.6rem;letter-spacing:2px;text-transform:uppercase;color:#333;">Berita Terbaru</span>
            </div>
            @foreach($recent as $r)
            <a href="{{ route('post.show', $r->slug) }}"
               style="display:flex;gap:12px;padding:14px 20px;border-bottom:1px solid #f0ede8;text-decoration:none;transition:background .2s;"
               onmouseover="this.style.background='#f7f5f0';"
               onmouseout="this.style.background='white';">
                @if($r->image)
                    <img src="{{ asset('storage/'.$r->image) }}" style="width:64px;height:48px;object-fit:cover;border-radius:2px;flex-shrink:0;">
                @else
                    <div style="width:64px;height:48px;background:#f0ede8;border-radius:2px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">📰</div>
                @endif
                <div>
                    <div style="font-size:.78rem;font-weight:600;color:#2a2a2a;line-height:1.35;margin-bottom:4px;">{{ Str::limit($r->title, 70) }}</div>
                    <div style="font-size:.67rem;color:#aaa;">{{ $r->created_at->format('d M Y') }}</div>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Categories -->
        <div style="background:white;border:1px solid #e0dbd1;margin-bottom:24px;">
            <div style="padding:14px 20px;border-bottom:1px solid #e0dbd1;display:flex;align-items:center;gap:10px;">
                <div style="width:3px;height:16px;background:#e8382e;border-radius:1px;"></div>
                <span style="font-family:'Space Mono',monospace;font-size:.6rem;letter-spacing:2px;text-transform:uppercase;color:#333;">Kategori</span>
            </div>
            @foreach(['E-commerce','Marketplace','Startup','Teknologi','Promo & Diskon'] as $cat)
            @php $catCount = \App\Models\Post::where('category', $cat)->count(); @endphp
            <a href="{{ route('home', ['kategori' => $cat]) }}"
               style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px;border-bottom:1px solid #f0ede8;text-decoration:none;color:#555;font-size:.82rem;transition:all .2s;"
               onmouseover="this.style.color='#e8382e';this.style.background='#f7f5f0';"
               onmouseout="this.style.color='#555';this.style.background='white';">
                <span>{{ $cat }}</span>
                <span style="background:#f0ede8;color:#999;font-size:.68rem;padding:2px 8px;border-radius:99px;">{{ $catCount }}</span>
            </a>
            @endforeach
        </div>

        <!-- Ad Banner Placeholder -->
        <div style="background:linear-gradient(135deg,#0d0d0d,#1a1a2e);border:1px solid #333;padding:32px 20px;text-align:center;color:white;">
            <div style="font-size:2rem;margin-bottom:12px;">🚀</div>
            <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;margin-bottom:8px;">Pasang Iklan</div>
            <div style="font-size:.75rem;color:#888;line-height:1.6;">Jangkau ribuan pembaca setia ShopNews setiap harinya.</div>
        </div>
    </aside>
</div>

@endsection
