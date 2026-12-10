<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ReportController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Data pelanggan
Route::resource('pelanggan', PelangganController::class);

// Data layanan
Route::resource('layanan', LayananController::class);

// Data transaksi
Route::resource('transaksi', TransaksiController::class);

// Detail transaksi
Route::resource('detail-transaksi', DetailTransaksiController::class);

// Data pembayaran
Route::resource('pembayaran', PembayaranController::class);

// Laporan laundry
Route::get('/laporan', [ReportController::class, 'index'])
    ->name('laporan.index');
