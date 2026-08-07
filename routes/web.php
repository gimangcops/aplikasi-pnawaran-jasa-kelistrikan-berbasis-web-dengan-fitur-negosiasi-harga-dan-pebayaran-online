<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home']);
Route::get('layanan', [HomeController::class, 'layanan']);
Route::get('layanan/{id}', [HomeController::class, 'layanandetail']);
Route::get('tentang', [HomeController::class, 'tentang']);
Route::get('kontak', [HomeController::class, 'kontak']);

Route::get('/login', [AuthController::class, 'loginform']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'registerform']);
Route::post('/register', [AuthController::class, 'register']);

// ================= Customer =================
Route::middleware(['isLogin', 'role:customer'])->controller(HomeController::class)->group(function () {
    Route::get('pengajuan/create', 'pengajuanForm');
    Route::post('pengajuan', 'pengajuanStore');
    Route::get('riwayat', 'riwayat');
    Route::get('pengajuan/{id}', 'pengajuanDetail');
    Route::post('pengajuan/{id}/komentar', 'komentarStore');
    Route::post('penawaran/{id}/negosiasi', 'negosiasiStore');
    Route::post('penawaran/{id}/setuju', 'negosiasiSetuju');
    Route::post('invoice/{id}/pembayaran', 'pembayaranStore');
    Route::get('invoice/{id}/cetak', 'invoiceCetak');
    Route::get('penawaran/{id}/cetak', 'penawaranCetak');
    Route::get('profile', 'profile');
    Route::put('profileupdate', 'profileupdate');
});

// ================= Admin =================
Route::middleware(['isLogin', 'role:admin'])->prefix('admin')->controller(AdminController::class)->group(function () {
    Route::get('/dashboard', 'dashboard');

    // Profile
    Route::get('/profile', 'profile');
    Route::put('/profileupdate', 'profileupdate');

    // Layanan
    Route::get('/layanan', 'layanan');
    Route::get('/layanantambah', 'layanantambah');
    Route::post('/layanansimpan', 'layanansimpan');
    Route::get('/layananedit/{id}', 'layananedit');
    Route::put('/layananupdate/{id}', 'layananupdate');
    Route::delete('/layananhapus/{id}', 'layananhapus');

    // Pengajuan
    Route::get('/pengajuan', 'pengajuan');
    Route::get('/pengajuan/{id}', 'pengajuanDetail');
    Route::put('/pengajuan/{id}/tolak', 'pengajuanTolak');
    Route::post('/pengajuan/{id}/penawaran', 'penawaranStore');
    Route::post('/penawaran/{id}/negosiasi', 'negosiasiStore');
    Route::post('/penawaran/{id}/setuju', 'negosiasiSetuju');
    Route::put('/penawaran/{id}/tolak', 'negosiasiTolak');
    Route::put('/pembayaran/{id}/konfirmasi', 'pembayaranKonfirmasi');
    Route::post('/pengajuan/{id}/komentar', 'komentarStore');
    Route::get('/invoice/{id}/cetak', 'invoiceCetak');
    Route::get('/penawaran/{id}/cetak', 'penawaranCetak');

    // Laporan Transaksi
    Route::get('/laporantransaksi', 'laporantransaksi');
    Route::get('/cetaklaporantransaksi', 'cetaklaporantransaksi');

    // Customer
    Route::get('/customer', 'customer');
    Route::get('/customertambah', 'customertambah');
    Route::post('/customertambahsimpan', 'customertambahsimpan');
    Route::get('/customeredit/{id}', 'customeredit');
    Route::put('/customereditsimpan/{id}', 'customereditsimpan');
    Route::delete('/customerhapus/{id}', 'customerhapus');
});
