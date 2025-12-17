<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ======================
// ADMIN CONTROLLERS
// ======================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\ProyekController as AdminProyekController;
use App\Http\Controllers\Admin\ProyekPengaturanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KelasController;

// ======================
// PUBLIC CONTROLLERS
// ======================
use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\ProfileController as PublicProfileController;
use App\Http\Controllers\Public\GalleryController as PublicGalleryController;
use App\Http\Controllers\Public\BeritaController as PublicBeritaController;
use App\Http\Controllers\Public\ProyekController as PublicProyekController;

// ======================
// SISWA CONTROLLERS
// ======================
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\ProyekController as SiswaProyekController;

// ======================
// PUBLIC ROUTES
// ======================
Route::get('/', [PublicHomeController::class, 'index'])->name('home');

Route::get('/profile', [PublicProfileController::class, 'index'])->name('profile');

Route::get('/berita', [PublicBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PublicBeritaController::class, 'show'])->name('berita.show');

Route::get('/gallery', [PublicGalleryController::class, 'index'])->name('gallery');

// PROYEK PUBLIC (detail pakai slug)
Route::get('/proyek', [PublicProyekController::class, 'index'])->name('proyek.index');
Route::get('/proyek/{proyek:slug}', [PublicProyekController::class, 'show'])->name('proyek.show');

// AUTH
Auth::routes(['register' => false]);

// ======================
// ADMIN ROUTES
// ======================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // /admin → redirect ke /admin/dashboard
        Route::get('/', fn () => redirect()->route('admin.dashboard'));

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Beranda
        Route::resource('beranda', BerandaController::class)->except(['show']);

        // Profile Admin
        Route::get('profile', [AdminProfileController::class, 'index'])->name('profile.index');
        Route::get('profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [AdminProfileController::class, 'update'])->name('profile.update');

        // Staff (Guru)
        Route::resource('staffs', StaffController::class)->except(['show']);

        // Berita
        Route::resource('berita', AdminBeritaController::class)
            ->except(['show'])
            ->parameters(['berita' => 'berita']);

        Route::post('berita/{id}/toggle-featured', [AdminBeritaController::class, 'toggleFeatured'])
            ->name('berita.toggleFeatured');

        // Gallery
        Route::resource('gallery', AdminGalleryController::class)->except(['show']);

        // PROYEK PENGATURAN
        Route::get('proyek/pengaturan', [ProyekPengaturanController::class, 'edit'])
            ->name('proyek.pengaturan.edit');
        Route::put('proyek/pengaturan', [ProyekPengaturanController::class, 'update'])
            ->name('proyek.pengaturan.update');

        // PROYEK ADMIN CRUD (tanpa show)
        Route::resource('proyek', AdminProyekController::class)->except(['show']);

        // Approve / Reject proyek (POST)
        Route::post('proyek/{proyek}/approve', [AdminProyekController::class, 'approve'])
            ->name('proyek.approve');
        Route::post('proyek/{proyek}/reject', [AdminProyekController::class, 'reject'])
            ->name('proyek.reject');

        // USER MANAGEMENT
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('users-export', [UserController::class, 'export'])
            ->name('users.export');
        Route::post('users-import', [UserController::class, 'import'])
            ->name('users.import');

        // KELAS
        Route::resource('kelas', KelasController::class)->except(['show']);
    });

// ======================
// SISWA ROUTES (✅ dibuat eksplisit agar cocok dengan controller {idOrSlug})
// ======================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // /siswa -> redirect ke dashboard
        Route::get('/', fn () => redirect()->route('siswa.dashboard'));

        // Dashboard siswa
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
            ->name('dashboard');

        // Proyek siswa (pakai {idOrSlug} agar bisa ID/slug)
        Route::get('/proyek', [SiswaProyekController::class, 'index'])
            ->name('proyek.index');

        Route::get('/proyek/create', [SiswaProyekController::class, 'create'])
            ->name('proyek.create');

        Route::post('/proyek', [SiswaProyekController::class, 'store'])
            ->name('proyek.store');

        Route::get('/proyek/{idOrSlug}', [SiswaProyekController::class, 'show'])
            ->name('proyek.show');

        Route::get('/proyek/{idOrSlug}/edit', [SiswaProyekController::class, 'edit'])
            ->name('proyek.edit');

        Route::put('/proyek/{idOrSlug}', [SiswaProyekController::class, 'update'])
            ->name('proyek.update');

        Route::delete('/proyek/{idOrSlug}', [SiswaProyekController::class, 'destroy'])
            ->name('proyek.destroy');
    });
