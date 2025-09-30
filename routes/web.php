<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

// ========== front end ==========
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/blog/{post:slug}', [HomeController::class, 'detail'])->name('blog.detail');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
// Route::get('/author/{user:username}', [HomeController::class, 'author'])->name('blog.author');
// Route::get('/category/{category:slug}', [CategoryController::class, 'category'])->name(
//     'blog.category',
// );

// ========== dashboard ==========
Route::middleware(['auth', 'verified'])->group(function () {
    // ========= dashboard home ==========
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ========= dashboard posts ==========
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    // Edit & Update Post
    Route::get('/posts/{post:slug}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post:slug}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post:slug}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
});

Route::middleware(['auth'])->group(function () {
    // ========== profile ==========
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/upload', [ProfileController::class, 'upload'])->name('profile.upload');
});

require __DIR__ . '/auth.php';
