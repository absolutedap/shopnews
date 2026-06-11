<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Halaman publik (home) DAN admin index – dibedakan via route
     */
    public function index(Request $request)
    {
        $search   = $request->get('search');
        $kategori = $request->get('kategori');

        $posts = Post::when($search, function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                          ->orWhere('content', 'like', "%{$search}%")
                          ->orWhere('author', 'like', "%{$search}%");
                    })
                    ->when($kategori, fn($q) => $q->where('category', $kategori))
                    ->latest()
                    ->paginate(9);

        // Admin route  → admin view; publik route → public view
        if (request()->is('admin/*')) {
            return view('admin.posts.index', compact('posts', 'search', 'kategori'));
        }

        return view('public.home', compact('posts', 'search', 'kategori'));
    }

    /**
     * Detail berita (publik)
     */
    public function show($slug)
    {
        $post   = Post::where('slug', $slug)->firstOrFail();
        $recent = Post::latest()
                      ->where('id', '!=', $post->id)
                      ->take(6)
                      ->get();

        return view('public.show', compact('post', 'recent'));
    }

    /**
     * Form tambah berita (admin)
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Simpan berita baru (admin)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'author'   => 'required|max:100',
            'category' => 'required',
            'image'    => 'nullable|image|max:2048',
        ]);

        // Buat slug unik
        $baseSlug    = Str::slug($data['title']);
        $data['slug'] = $baseSlug . '-' . time();

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('posts.index')
                         ->with('success', 'Berita "' . Str::limit($data['title'], 50) . '" berhasil ditambahkan!');
    }

    /**
     * Form edit berita (admin)
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update berita (admin)
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'author'   => 'required|max:100',
            'category' => 'required',
            'image'    => 'nullable|image|max:2048',
        ]);

        // Update slug
        $data['slug'] = Str::slug($data['title']) . '-' . $post->id;

        // Ganti gambar jika ada file baru
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('posts.index')
                         ->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Hapus berita (admin)
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $title = $post->title;
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Berita "' . Str::limit($title, 50) . '" berhasil dihapus.');
    }
}
