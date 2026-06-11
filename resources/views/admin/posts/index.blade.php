@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')

@section('content')

<!-- TOOLBAR -->
<div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;flex-wrap:wrap;">
    <form action="{{ route('posts.index') }}" method="GET" style="flex:1;min-width:240px;">
        <div class="search-box">
            <input type="text" name="search" placeholder="Cari judul, author, kategori..." value="{{ $search }}">
            <button type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <form action="{{ route('posts.index') }}" method="GET">
        <select name="kategori" onchange="this.form.submit()" class="form-control" style="width:auto;padding:9px 14px;">
            <option value="">Semua Kategori</option>
            @foreach(['E-commerce','Marketplace','Startup','Teknologi','Promo & Diskon'] as $cat)
                <option value="{{ $cat }}" {{ $kategori == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('posts.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Tambah Berita</a>
</div>

<!-- TABLE -->
<div class="card-panel">
    <div class="panel-header">
        <span class="panel-title">
            Semua Berita
            @if($search || $kategori)
                <span style="color:#555;font-size:.6rem;margin-left:8px;">— difilter</span>
            @endif
        </span>
        <span style="font-family:'Space Mono',monospace;font-size:.62rem;color:#555;">{{ $posts->total() }} artikel</span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:36px;">#</th>
                <th style="width:68px;">Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Author</th>
                <th>Terbit</th>
                <th style="width:140px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $i => $post)
            <tr>
                <td style="color:#444;font-family:'Space Mono',monospace;font-size:.7rem;">
                    {{ $posts->firstItem() + $i }}
                </td>
                <td>
                    @if($post->image)
                        <img src="{{ asset('storage/'.$post->image) }}" class="thumb-img">
                    @else
                        <div class="thumb-placeholder">📰</div>
                    @endif
                </td>
                <td style="max-width:260px;">
                    <div style="font-size:.83rem;font-weight:500;color:white;line-height:1.35;margin-bottom:4px;">{{ Str::limit($post->title, 65) }}</div>
                    <div style="font-size:.7rem;color:#444;font-family:'Space Mono',monospace;">{{ Str::limit($post->slug, 50) }}</div>
                </td>
                <td><span class="cat-badge">{{ $post->category }}</span></td>
                <td style="font-size:.8rem;">{{ $post->author }}</td>
                <td style="font-size:.75rem;white-space:nowrap;color:#666;">
                    {{ $post->created_at->format('d M Y') }}<br>
                    <span style="color:#444;font-size:.68rem;">{{ $post->created_at->diffForHumans() }}</span>
                </td>
                <td>
                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <a href="{{ route('post.show', $post->slug) }}" target="_blank" class="action-btn btn-view" title="Lihat"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('posts.edit', $post) }}" class="action-btn btn-edit" title="Edit"><i class="fas fa-pen"></i></a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="action-btn btn-del" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:60px;color:#333;">
                    <div style="font-size:2rem;margin-bottom:12px;">📂</div>
                    <div style="color:#555;font-size:.85rem;">
                        @if($search)
                            Tidak ada berita dengan kata kunci <strong style="color:#777;">"{{ $search }}"</strong>
                        @else
                            Belum ada berita. <a href="{{ route('posts.create') }}" style="color:#e8382e;">Tambah berita pertama →</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $posts->appends(['search' => $search, 'kategori' => $kategori])->links() }}</div>
</div>

@endsection
