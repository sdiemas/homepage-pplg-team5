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

Route::get('/proyek', [PublicProyekController::class, 'index'])->name('proyek.index');
Route::get('/proyek/{proyek:slug}', [PublicProyekController::class, 'show'])->name('proyek.show');


// ======================
// AUTH ROUTES
// ======================
Auth::routes(['register' => false]);


// ======================
// ADMIN ROUTES
// ======================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // redirect /admin -> /admin/dashboard
        Route::get('/', fn () => redirect()->route('admin.dashboard'));

        // dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // beranda admin (CRUD)
        Route::resource('beranda', BerandaController::class)->except(['show']);


        // ======================
        // PROFILE
        // ======================
        Route::get('profile', [AdminProfileController::class, 'index'])->name('profile.index');
        Route::get('profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [AdminProfileController::class, 'update'])->name('profile.update');


        // ======================
        // STAFF (CRUD + EXCEL)
        // ======================
        Route::resource('staffs', StaffController::class)->except(['show']);

        Route::get('staffs/export', [StaffController::class, 'export'])
            ->name('staffs.export');

        Route::post('staffs/import', [StaffController::class, 'import'])
            ->name('staffs.import');

        // legacy (optional)
        Route::get('staffs-export', fn () => redirect()->route('admin.staffs.export'))
            ->name('staffs.export.legacy');


        // ======================
        // BERITA
        // ======================
        Route::resource('berita', AdminBeritaController::class)
            ->except(['show'])
            ->parameters(['berita' => 'berita']);

        Route::post('berita/{berita}/toggle-featured',
            [AdminBeritaController::class, 'toggleFeatured']
        )->name('berita.toggleFeatured');


        // ======================
        // GALLERY
        // ======================
        Route::resource('gallery', AdminGalleryController::class)->except(['show']);


        // ======================
        // PROYEK
        // ======================
        Route::get('proyek/pengaturan', [ProyekPengaturanController::class, 'edit'])
            ->name('proyek.pengaturan.edit');

        Route::put('proyek/pengaturan', [ProyekPengaturanController::class, 'update'])
            ->name('proyek.pengaturan.update');

        Route::resource('proyek', AdminProyekController::class)->except(['show']);

        Route::get('proyek/{proyek}/preview', [AdminProyekController::class, 'preview'])
            ->name('proyek.preview');

        Route::post('proyek/{proyek}/approve', [AdminProyekController::class, 'approve'])
            ->name('proyek.approve');

        Route::post('proyek/{proyek}/reject', [AdminProyekController::class, 'reject'])
            ->name('proyek.reject');


        // ======================
        // USERS (CRUD + EXCEL)
        // ======================
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('users/export', [UserController::class, 'export'])
            ->name('users.export');

        Route::post('users/import', [UserController::class, 'import'])
            ->name('users.import');

        // legacy
        Route::get('users-export', fn () => redirect()->route('admin.users.export'))
            ->name('users.export.legacy');

        Route::post('users-import', [UserController::class, 'import'])
            ->name('users.import.legacy');


        // ======================
        // KELAS
        // ======================
        Route::resource('kelas', KelasController::class)->except(['show']);
    });


// ======================
// SISWA ROUTES
// ======================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // redirect /siswa -> /siswa/dashboard
        Route::get('/', fn () => redirect()->route('siswa.dashboard'));

        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
            ->name('dashboard');

        // proyek siswa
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
