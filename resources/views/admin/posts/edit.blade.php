@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')

@section('content')

<div style="max-width:800px;">
    <div class="card-panel">
        <div class="panel-header">
            <span class="panel-title">Edit: {{ Str::limit($post->title, 50) }}</span>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('post.show', $post->slug) }}" target="_blank" class="btn-ghost"><i class="fas fa-eye"></i> Preview</a>
                <a href="{{ route('posts.index') }}" class="btn-ghost"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
        <div style="padding:28px;">
            <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="form-group">
                    <label class="form-label">Judul Berita *</label>
                    <input type="text" name="title" class="form-control" required value="{{ old('title', $post->title) }}">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Author / Penulis *</label>
                        <input type="text" name="author" class="form-control" required value="{{ old('author', $post->author) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori *</label>
                        <select name="category" class="form-control" required>
                            @foreach(['E-commerce','Marketplace','Startup','Teknologi','Promo & Diskon'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $post->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Isi / Konten Berita *</label>
                    <textarea name="content" class="form-control" rows="12" required>{{ old('content', $post->content) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti Gambar Utama</label>
                    @if($post->image)
                    <div style="margin-bottom:12px;display:flex;align-items:flex-start;gap:12px;">
                        <img src="{{ asset('storage/'.$post->image) }}" alt="Current" class="current-img">
                        <div>
                            <div style="font-size:.75rem;color:#555;margin-bottom:4px;">Gambar saat ini</div>
                            <div style="font-size:.68rem;color:#444;font-family:'Space Mono',monospace;">{{ $post->image }}</div>
                        </div>
                    </div>
                    @endif
                    <div style="border:2px dashed #222;border-radius:2px;padding:24px;text-align:center;position:relative;cursor:pointer;">
                        <input type="file" name="image" accept="image/*" id="imageInput"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer;"
                               onchange="previewImage(this);">
                        <div id="preview-placeholder">
                            <div style="font-size:1.5rem;color:#333;">📷</div>
                            <div style="font-size:.78rem;color:#555;margin-top:6px;">Klik untuk ganti gambar (biarkan kosong jika tidak ingin mengubah)</div>
                        </div>
                        <img id="image-preview" src="" alt="" style="max-height:160px;display:none;border-radius:2px;">
                    </div>
                </div>

                <!-- Metadata info -->
                <div style="background:#0d0d0d;border:1px solid #1a1a1a;border-radius:2px;padding:14px 18px;margin-bottom:20px;font-size:.75rem;color:#444;display:flex;gap:24px;flex-wrap:wrap;">
                    <span><i class="fas fa-calendar" style="color:#333;margin-right:6px;"></i>Dibuat: {{ $post->created_at->format('d M Y, H:i') }}</span>
                    <span><i class="fas fa-edit" style="color:#333;margin-right:6px;"></i>Diupdate: {{ $post->updated_at->format('d M Y, H:i') }}</span>
                    <span><i class="fas fa-link" style="color:#333;margin-right:6px;"></i>Slug: {{ $post->slug }}</span>
                </div>

                <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid #1a1a1a;">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    <a href="{{ route('posts.index') }}" class="btn-ghost">Batal</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin hapus berita ini?')" style="margin-left:auto;">
                        @csrf @method('DELETE')
                        <button class="btn-ghost" style="color:#e8382e;border-color:#2a1212;"><i class="fas fa-trash"></i> Hapus</button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview').style.display = 'block';
            document.getElementById('preview-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection
