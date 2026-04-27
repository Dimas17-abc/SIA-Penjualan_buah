<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AkuntansiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

// Route untuk login/logout (sederhana)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Penjualan
    Route::prefix('penjualan')->name('penjualan.')->group(function () {
        Route::get('/', [PenjualanController::class, 'index'])->name('index');
        Route::get('/create', [PenjualanController::class, 'create'])->name('create');
        Route::post('/', [PenjualanController::class, 'store'])->name('store');
        Route::get('/{id}', [PenjualanController::class, 'show'])->name('show');
        Route::delete('/{id}', [PenjualanController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/invoice', [PenjualanController::class, 'printInvoice'])->name('invoice');
        Route::post('/{id}/bayar-piutang', [PenjualanController::class, 'bayarPiutang'])->name('bayar-piutang');

        // API untuk produk cepat (opsional)
        Route::post('/quick-store-produk', [PenjualanController::class, 'quickStoreProduk'])->name('quick-store-produk');
        Route::get('/get-produk-list', [PenjualanController::class, 'getProdukList'])->name('get-produk-list');
    });

    // Produk (resource routes + API untuk quick add)
    Route::resource('produk', ProdukController::class);
    Route::post('/produk/quick-store', [ProdukController::class, 'quickStore'])->name('produk.quickStore');
    Route::get('/produk/get-latest', [ProdukController::class, 'getLatest'])->name('produk.getLatest');
    Route::get('/produk/search', [ProdukController::class, 'search'])->name('produk.search');

    // Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/penjualan', [LaporanController::class, 'penjualan'])->name('penjualan');
        Route::get('/produk', [LaporanController::class, 'produk'])->name('produk');
        Route::get('/pelanggan', [LaporanController::class, 'pelanggan'])->name('pelanggan');
        Route::get('/keuangan', [LaporanController::class, 'keuangan'])->name('keuangan');
        Route::post('penjualan/export', [LaporanController::class, 'exportPenjualan'])->name('export');
        Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard'); // Ini yang benar
    });

    // Akuntansi (hanya admin)
    Route::middleware(['role:admin'])->prefix('akuntansi')->name('akuntansi.')->group(function () {
        Route::get('/jurnal', [AkuntansiController::class, 'jurnal'])->name('jurnal');
        Route::get('/buku-besar', [AkuntansiController::class, 'bukuBesar'])->name('buku-besar');
        Route::get('/neraca', [AkuntansiController::class, 'neraca'])->name('neraca');
        Route::get('/labarugi', [AkuntansiController::class, 'labaRugi'])->name('labarugi');
    });

    // Users (hanya admin)
    Route::middleware(['role:admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});