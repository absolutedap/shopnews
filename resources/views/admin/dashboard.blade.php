@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@php
    $total      = \App\Models\Post::count();
    $thisMonth  = \App\Models\Post::whereMonth('created_at', now()->month)->count();
    $categories = \App\Models\Post::distinct('category')->count('category');
    $latest     = \App\Models\Post::latest()->take(5)->get();
    $catData    = \App\Models\Post::selectRaw('category, count(*) as total')->groupBy('category')->get();
@endphp

<!-- STAT CARDS -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-newspaper"></i></div>
        <div>
            <div class="stat-num">{{ $total }}</div>
            <div class="stat-label">Total Berita</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-calendar-plus"></i></div>
        <div>
            <div class="stat-num">{{ $thisMonth }}</div>
            <div class="stat-label">Bulan Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-tags"></i></div>
        <div>
            <div class="stat-num">{{ $categories }}</div>
            <div class="stat-label">Kategori Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-user-shield"></i></div>
        <div>
            <div class="stat-num">1</div>
            <div class="stat-label">Admin Aktif</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;">

    <!-- LATEST POSTS TABLE -->
    <div class="card-panel">
        <div class="panel-header">
            <span class="panel-title">Berita Terbaru</span>
            <a href="{{ route('posts.index') }}" class="btn-ghost" style="font-size:.72rem;padding:7px 14px;">Lihat Semua →</a>
            <a href="{{ route('posts.create') }}" class="btn-primary" style="font-size:.72rem;padding:7px 14px;"><i class="fas fa-plus"></i> Tambah</a>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Author</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latest as $post)
                    <tr>
                        <td>
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}" class="thumb-img">
                            @else
                                <div class="thumb-placeholder">📰</div>
                            @endif
                        </td>
                        <td style="max-width:220px;">
                            <div style="font-weight:500;color:white;font-size:.82rem;line-height:1.35;">{{ Str::limit($post->title, 55) }}</div>
                        </td>
                        <td><span class="cat-badge">{{ $post->category }}</span></td>
                        <td style="font-size:.78rem;">{{ $post->author }}</td>
                        <td style="font-size:.75rem;white-space:nowrap;">{{ $post->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('post.show', $post->slug) }}" target="_blank" class="action-btn btn-view"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('posts.edit', $post) }}" class="action-btn btn-edit"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="action-btn btn-del"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:40px;color:#444;">
                        Belum ada berita. <a href="{{ route('posts.create') }}" style="color:#e8382e;">Tambah sekarang →</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CATEGORY BREAKDOWN -->
    <div>
        <div class="card-panel">
            <div class="panel-header">
                <span class="panel-title">Distribusi Kategori</span>
            </div>
            <div class="panel-body" style="padding:16px;">
                @foreach($catData as $cat)
                @php $pct = $total > 0 ? round(($cat->total / $total) * 100) : 0; @endphp
                <div style="margin-bottom:16px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:.78rem;color:#ccc;">{{ $cat->category }}</span>
                        <span style="font-family:'Space Mono',monospace;font-size:.68rem;color:#555;">{{ $cat->total }} / {{ $pct }}%</span>
                    </div>
                    <div style="background:#1a1a1a;border-radius:2px;height:4px;overflow:hidden;">
                        <div style="height:100%;width:{{ $pct }}%;background:#e8382e;border-radius:2px;transition:width .8s;"></div>
                    </div>
                </div>
                @endforeach
                @if($catData->isEmpty())
                <p style="font-size:.78rem;color:#444;text-align:center;padding:20px 0;">Belum ada data.</p>
                @endif
            </div>
        </div>

        <!-- Quick actions -->
        <div class="card-panel" style="margin-top:20px;">
            <div class="panel-header"><span class="panel-title">Aksi Cepat</span></div>
            <div style="padding:16px;display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('posts.create') }}" class="btn-primary" style="justify-content:center;"><i class="fas fa-plus-circle"></i> Tambah Berita Baru</a>
                <a href="{{ route('posts.index') }}" class="btn-ghost" style="justify-content:center;"><i class="fas fa-list"></i> Lihat Semua Berita</a>
                <a href="{{ route('home') }}" target="_blank" class="btn-ghost" style="justify-content:center;"><i class="fas fa-external-link-alt"></i> Buka Website</a>
            </div>
        </div>
    </div>
</div>

@endsection
