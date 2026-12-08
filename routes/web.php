<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Guest\ArticleController;
use App\Http\Controllers\Guest\ContactController;
use App\Http\Controllers\Guest\DestinationController;
use App\Http\Controllers\Guest\GalleryController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\User\ArticleController as UserArticleController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\GalleryController as UserGalleryController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use Illuminate\Support\Facades\Route;

// ---------- Segmen 1: Tamu ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::view('/tentang', 'guest.about')->name('about');
Route::get('/kontak', [ContactController::class, 'create'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// ---------- Autentikasi ----------
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->name('login.store')->middleware('guest');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// ---------- Segmen 2: User Login ----------
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::resource('galeri', UserGalleryController::class)->parameters(['galeri' => 'gallery'])->names('galleries')->except(['show']);
    Route::resource('artikel', UserArticleController::class)->parameters(['artikel' => 'article'])->names('articles')->except(['show']);
});

// ---------- Segmen 3: Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/pengguna/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::resource('pengguna', AdminUserController::class)->parameters(['pengguna' => 'user'])->names('users')->except(['show']);
    Route::resource('kategori', AdminCategoryController::class)->parameters(['kategori' => 'category'])->names('categories')->except(['show', 'create']);
    Route::resource('destinasi', AdminDestinationController::class)->parameters(['destinasi' => 'destination'])->names('destinations')->except(['show']);
    Route::resource('artikel', AdminArticleController::class)->parameters(['artikel' => 'article'])->names('articles')->except(['show']);
    Route::resource('galeri', AdminGalleryController::class)->parameters(['galeri' => 'gallery'])->names('galleries')->except(['show']);
    Route::patch('/pesan/{message}/toggle', [AdminMessageController::class, 'toggle'])->name('messages.toggle');
    Route::resource('pesan', AdminMessageController::class)->parameters(['pesan' => 'message'])->names('messages')->only(['index', 'show', 'destroy']);
});