@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('page-title', 'Tambah Berita Baru')

@section('content')

<div style="max-width:800px;">
    <div class="card-panel">
        <div class="panel-header">
            <span class="panel-title">Form Berita Baru</span>
            <a href="{{ route('posts.index') }}" class="btn-ghost"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
        <div style="padding:28px;">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Judul Berita *</label>
                    <input type="text" name="title" class="form-control" placeholder="Tulis judul berita yang menarik..." required value="{{ old('title') }}">
                    <div class="form-hint">Judul yang baik: deskriptif, mengandung kata kunci, max 100 karakter.</div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Author / Penulis *</label>
                        <input type="text" name="author" class="form-control" placeholder="Nama penulis..." required value="{{ old('author') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori *</label>
                        <select name="category" class="form-control" required>
                            <option value="" disabled selected>— Pilih Kategori —</option>
                            @foreach(['E-commerce','Marketplace','Startup','Teknologi','Promo & Diskon'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Isi / Konten Berita *</label>
                    <textarea name="content" class="form-control" rows="12" placeholder="Tulis isi artikel di sini..." required>{{ old('content') }}</textarea>
                    <div class="form-hint">Tulis artikel lengkap. Gunakan paragraf terpisah untuk keterbacaan yang baik.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Utama</label>
                    <div style="border:2px dashed #222;border-radius:2px;padding:32px;text-align:center;position:relative;cursor:pointer;transition:border-color .2s;"
                         id="dropzone"
                         ondragover="event.preventDefault();this.style.borderColor='#e8382e';"
                         ondragleave="this.style.borderColor='#222';">
                        <input type="file" name="image" accept="image/*" id="imageInput"
                               style="position:absolute;inset:0;opacity:0;cursor:pointer;"
                               onchange="previewImage(this);">
                        <div id="preview-placeholder">
                            <div style="font-size:2rem;margin-bottom:8px;color:#333;">📷</div>
                            <div style="font-size:.82rem;color:#555;">Drag & drop gambar atau <span style="color:#e8382e;font-weight:600;">klik untuk pilih</span></div>
                            <div style="font-size:.7rem;color:#444;margin-top:6px;">JPG, PNG, GIF • Maks. 2MB</div>
                        </div>
                        <img id="image-preview" src="" alt="" style="max-height:200px;max-width:100%;display:none;border-radius:2px;">
                    </div>
                </div>

                <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid #1a1a1a;">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Berita</button>
                    <a href="{{ route('posts.index') }}" class="btn-ghost">Batal</a>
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
