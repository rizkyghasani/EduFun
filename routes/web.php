<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// 1. HOME PAGE (Dynamic - Menampilkan artikel terbaru)
Route::get('/', [PostController::class, 'index'])->name('home'); 

// 2. ABOUT US (Static Page)
Route::get('/about', function () {
    return view('about', [
        'title' => 'About Us'
    ]);
})->name('about');

Route::get('/writers', function () {
    // Data dummy penulis yang sama seperti di view, kini dikirim ke view
    $writers = [
        ['name' => 'Budi Santoso', 'slug' => 'budi-santoso', 'role' => 'Data Science Lead'], 
        ['name' => 'Rini Amelia', 'slug' => 'rini-amelia', 'role' => 'Network Security Expert'], 
        ['name' => 'Dewi Lestari', 'slug' => 'dewi-lestari', 'role' => 'General Contributor']
    ];
    
    return view('writers', [
        'title' => 'Our Writers',
        'writers' => $writers // Kirim data penulis
    ]);
})->name('writers');

Route::get('/writers/{writer_name}', [PostController::class, 'writerPosts'])->name('writer.posts');

// 4. CATEGORY PAGE (Dynamic - Menampilkan artikel berdasarkan kategori menggunakan wildcard {slug})
// Contoh URL: /category/data-science atau /category/network-security
Route::get('/category/{slug}', [PostController::class, 'category'])->name('category');

// 5. DETAIL PAGE (Dynamic - Menampilkan materi lengkap artikel menggunakan wildcard {slug})
// Contoh URL: /post/machine-learning-konsep
Route::get('/post/{slug}', [PostController::class, 'show'])->name('post.detail');

// 6. POPULAR (Opsional - Static Page)
Route::get('/popular', [PostController::class, 'popular'])->name('popular');