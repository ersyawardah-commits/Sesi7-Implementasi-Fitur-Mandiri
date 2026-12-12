
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dapur\PesananController as DapurPesananController;
use App\Http\Controllers\Kasir\MenuController;
use App\Http\Controllers\Kasir\PembayaranController;
use App\Http\Controllers\Pelanggan\PesananController;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return view('pilih-role');
})->name('pilih.role');

// PELANGGAN
Route::get('/pelanggan', [RoleController::class, 'pelanggan'])
    ->name('pelanggan');

Route::post('/pelanggan', [RoleController::class, 'prosesPelanggan'])
    ->name('pelanggan.proses');

Route::get('/pelanggan/menu', [RoleController::class, 'menuPelanggan'])
    ->name('menu.pelanggan');

Route::post('/pelanggan/logout', [RoleController::class, 'logoutPelanggan'])
    ->name('pelanggan.logout');

// KASIR / ADMIN
Route::get('/login/kasir', [RoleController::class, 'loginKasir'])
    ->name('login.kasir');

Route::post('/login/kasir', [RoleController::class, 'prosesLogin'])
    ->defaults('role', 'kasir')
    ->name('login.kasir.proses');

Route::get('/kasir/dashboard', [RoleController::class, 'dashboardKasir'])
    ->name('dashboard.kasir');

// PETUGAS DAPUR
Route::get('/login/dapur', [RoleController::class, 'loginDapur'])
    ->name('login.dapur');

Route::post('/login/dapur', [RoleController::class, 'prosesLogin'])
    ->defaults('role', 'dapur')
    ->name('login.dapur.proses');

Route::get('/dapur/dashboard', [RoleController::class, 'dashboardDapur'])
    ->name('dashboard.dapur');

// LOGOUT STAF
Route::post('/logout', [RoleController::class, 'logout'])
    ->name('logout');

// FITUR KASIR / ADMIN (hanya role kasir)
Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::resource('menu', MenuController::class)->except('show');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/{order}', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// FITUR PETUGAS DAPUR (hanya role dapur)
Route::middleware('role:dapur')->prefix('dapur')->name('dapur.')->group(function () {
    Route::get('/pesanan', [DapurPesananController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{order}/status', [DapurPesananController::class, 'update'])->name('pesanan.update');
});

// FITUR PELANGGAN (hanya pelanggan yang sudah mengisi nama dan nomor HP)
Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{order}', [PesananController::class, 'show'])->name('pesanan.show');
});
