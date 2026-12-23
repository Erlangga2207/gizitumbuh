<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CheckController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', HomeController::class)->name('home');
Route::get('/cek', [CheckController::class, 'create'])->name('check.create');
Route::post('/cek', [CheckController::class, 'store'])->middleware('throttle:check')->name('check.store');
Route::get('/edukasi', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/edukasi/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::view('/tentang', 'about')->name('about');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store']);
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store']);
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Orang tua (kepemilikan dicek lewat ChildPolicy)
Route::middleware('auth')->group(function () {
    Route::get('/dasbor', DashboardController::class)->name('dashboard');
    Route::redirect('/anak', '/dasbor');
    Route::resource('anak', ChildController::class)
        ->parameters(['anak' => 'child'])
        ->names('children')
        ->except('index');

    Route::scopeBindings()->group(function () {
        Route::post('/anak/{child}/pengukuran', [MeasurementController::class, 'store'])->name('children.measurements.store');
        Route::delete('/anak/{child}/pengukuran/{measurement}', [MeasurementController::class, 'destroy'])->name('children.measurements.destroy');
    });
});

// Admin
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/artikel');
    Route::resource('artikel', Admin\ArticleController::class)
        ->parameters(['artikel' => 'article'])
        ->names('articles')
        ->except('show');
    Route::get('/pemetaan', [Admin\MappingController::class, 'index'])->name('mappings.index');
    Route::post('/pemetaan', [Admin\MappingController::class, 'update'])->name('mappings.update');
});
