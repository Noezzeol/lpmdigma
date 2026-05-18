<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DivisionImageController;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

// Public Pages
Route::get('/divisi', [DivisionImageController::class, 'publicIndex'])->name('divisi');

Route::get('/tim', [HomeController::class, 'team'])->name('tim');

Route::get('/pimpinan-umum', [HomeController::class, 'pimpinanUmum'])->name('pimpinan.umum');

Route::get('/pimpinan-redaksi', [HomeController::class, 'pimpinanRedaksi'])->name('pimpinan.redaksi');

Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/presensi', function () {
        return view('presensi');
    })->name('presensi');

    // User Account Settings (the previous profile page)
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::post('/settings', [ProfileController::class, 'update'])->name('settings.update');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Informasi Publik
    Route::resource('division-images', DivisionImageController::class);
    Route::resource('team', \App\Http\Controllers\Admin\TeamMemberController::class)->names('admin.team');
    Route::get('leadership/{position_key}/edit', [\App\Http\Controllers\Admin\LeadershipController::class, 'edit'])->name('admin.leadership.edit');
    Route::put('leadership/{id}', [\App\Http\Controllers\Admin\LeadershipController::class, 'update'])->name('admin.leadership.update');

    // Slider images
    Route::resource('slider-images', \App\Http\Controllers\Admin\SliderController::class);
    
    // Gallery images
    Route::resource('gallery-images', \App\Http\Controllers\Admin\GalleryController::class);
    
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
});
