<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC ──────────────────────────────────────────────────────────────────
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('post.show');

// ─── AUTH ─────────────────────────────────────────────────────────────────────
Route::get('/login',  [AdminController::class, 'loginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// ─── ADMIN (protected) ───────────────────────────────────────────────────────
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // CRUD berita
    Route::get('/posts',             [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create',      [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts',            [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}',      [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}',   [PostController::class, 'destroy'])->name('posts.destroy');
});
