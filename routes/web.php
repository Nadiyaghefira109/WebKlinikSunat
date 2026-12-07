<?php

use App\Http\Controllers\Admin\AntreanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PaketSunatController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\PosterController;
use App\Http\Controllers\AntreanPublikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Medis\DashboardController as MedisDashboardController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Pasien & Pengunjung Umum)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/paket-layanan', [HomeController::class, 'paket'])->name('paket');
Route::get('/jadwal-dokter', [HomeController::class, 'jadwal'])->name('jadwal');
Route::get('/tentang-kami', [HomeController::class, 'tentang'])->name('tentang');
Route::post('/ulasan', [HomeController::class, 'storeUlasan'])->name('ulasan.store');

// Pendaftaran Mandiri Online Pasien
Route::get('/daftar-sunat', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/daftar-sunat', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/api/cek-homecare', [PendaftaranController::class, 'cekHomecare'])->name('api.cek.homecare');
Route::get('/tiket/{token}', [PendaftaranController::class, 'tiket'])->name('pendaftaran.tiket');
Route::get('/lacak-pendaftaran', [PendaftaranController::class, 'lacak'])->name('pendaftaran.lacak');

// Modul Transaksi & Pembayaran Terintegrasi (Xendit Sandbox & COD)
Route::get('/pembayaran/instruksi', [PembayaranController::class, 'instruksi'])->name('pembayaran.instruksi');
Route::get('/pembayaran/status/{reference_id}', [PembayaranController::class, 'checkStatus'])->name('pembayaran.status');
Route::post('/pembayaran/simulasi/{reference_id}', [PembayaranController::class, 'simulateSuccess'])->name('pembayaran.simulasi');
Route::get('/pembayaran/ewallet-simulator', [PembayaranController::class, 'ewalletSimulator'])->name('pembayaran.ewallet.simulator');
Route::get('/pembayaran/sukses', [PembayaranController::class, 'sukses'])->name('pembayaran.sukses');

// Display Layar Antrean Publik (Screen TV Ruang Tunggu)
Route::get('/display-antrean', [AntreanPublikController::class, 'display'])->name('antrean.display');
Route::get('/api/antrean-realtime', [AntreanPublikController::class, 'realtime'])->name('api.antrean.realtime');

/*
|--------------------------------------------------------------------------
| Autentikasi Pengguna (Admin, Dokter, Tenaga Medis)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Profil Akun & Keamanan Kata Sandi (Semua Pengguna Terautentikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Modul Administrator (Staf Administrasi & Manajemen Klinik)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/notifikasi-pendaftar', [AdminDashboardController::class, 'notifikasiTerbaru'])->name('api.notifikasiPendaftar');
    Route::post('/hari-libur', [AdminDashboardController::class, 'storeHariLibur'])->name('hari-libur.store');
    Route::delete('/hari-libur/{id}', [AdminDashboardController::class, 'destroyHariLibur'])->name('hari-libur.destroy');

    // Manajemen Pendaftaran & Pasien
    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/riwayat', [AdminPendaftaranController::class, 'riwayat'])->name('pendaftaran.riwayat');
    Route::get('/pendaftaran/{id}', [AdminPendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::patch('/pendaftaran/{id}/status', [AdminPendaftaranController::class, 'updateStatus'])->name('pendaftaran.updateStatus');
    Route::patch('/pendaftaran/{id}/pembayaran', [AdminPendaftaranController::class, 'updatePembayaran'])->name('pendaftaran.updatePembayaran');
    Route::get('/pendaftaran/{id}/cetak', [AdminPendaftaranController::class, 'cetak'])->name('pendaftaran.cetak');
    Route::post('/pendaftaran/{id}/kirim-wa', [AdminPendaftaranController::class, 'kirimWa'])->name('pendaftaran.kirimWa');
    Route::delete('/pendaftaran/{id}', [AdminPendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

    // Manajemen Antrean Harian & Pemanggilan
    Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
    Route::post('/antrean/toggle-status', [AntreanController::class, 'toggleStatus'])->name('antrean.toggleStatus');
    Route::post('/antrean/lanjut-berikutnya', [AntreanController::class, 'lanjutAntreanBerikutnya'])->name('antrean.lanjutBerikutnya');
    Route::post('/antrean/{id}/panggil', [AntreanController::class, 'panggil'])->name('antrean.panggil');
    Route::post('/antrean/{id}/mulai', [AntreanController::class, 'mulaiTindakan'])->name('antrean.mulai');
    Route::post('/antrean/{id}/selesai', [AntreanController::class, 'selesaiTindakan'])->name('antrean.selesai');

    // Manajemen Paket Sunat & Biaya
    Route::resource('paket', PaketSunatController::class)->except(['show']);

    // Manajemen Dokter & Tenaga Medis
    Route::resource('dokter', DokterController::class)->except(['show']);

    // Rekap Laporan & Export/Print
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Kelola Poster Pembuka Website
    Route::get('/poster', [PosterController::class, 'edit'])->name('poster.edit');
    Route::put('/poster', [PosterController::class, 'update'])->name('poster.update');
});

/*
|--------------------------------------------------------------------------
| Modul Tenaga Medis (Dokter - Dashboard Ruang Bedah)
|--------------------------------------------------------------------------
*/
Route::middleware(['medis'])->prefix('medis')->name('medis.')->group(function () {
    Route::get('/', [MedisDashboardController::class, 'index'])->name('dashboard');
});
