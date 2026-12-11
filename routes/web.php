<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilPerusahaanController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/project/{slug}', [HomeController::class, 'detailArtikel'])->name('artikel.detail');
Route::get('/produk/{slug}', [HomeController::class, 'detailProduk'])->name('produk.detail');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('artikel', ArtikelController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('galeri', GaleriController::class)->only(['index', 'store', 'destroy']);
    Route::get('/profil', [ProfilPerusahaanController::class, 'index'])->name('profil.index');
    Route::put('/profil/{profil}', [ProfilPerusahaanController::class, 'update'])->name('profil.update');
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
});