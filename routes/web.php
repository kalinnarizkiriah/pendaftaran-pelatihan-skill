<?php

use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\admin\PelatihanController as AdminPelatihanController;
use App\Http\Controllers\admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\admin\SertifikatController as AdminSertifikatController;
use App\Http\Controllers\AuthController as LoginController;
use App\Http\Controllers\instruktur\AbsensiController as InstrukturAbsensiController;
use App\Http\Controllers\instruktur\DashboardController as InstrukturDashboardController;
use App\Http\Controllers\instruktur\NilaiController as InstrukturNilaiController;
use App\Http\Controllers\peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\peserta\PendaftaranController as PesertaPendaftaranController;
use App\Http\Controllers\peserta\SertifikatController as PesertaSertifikatController;
use App\Http\Middleware\CekAdmin;
use App\Http\Middleware\CekInstruktur;
use App\Http\Middleware\CekPeserta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Setiap buka http://127.0.0.1:8000/ selalu diarahkan ke halaman Login terlebih dahulu
Route::get('/', function () {
    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    return redirect()->route('login');
});

// Login & Register (hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::prefix('login')->group(function () {
        Route::get('/', [LoginController::class, 'showLogin'])->name('login');
        Route::post('/', [LoginController::class, 'login'])->name('login.post');
    });

    Route::prefix('register')->group(function () {
        Route::get('/', [LoginController::class, 'showRegister'])->name('register');
        Route::post('/', [LoginController::class, 'register'])->name('register.post');
    });
});

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

// Frontend Peserta (Hanya bisa diakses setelah login sebagai Peserta)
Route::middleware(['auth', CekPeserta::class])->group(function () {
    Route::get('/katalog', [PesertaDashboardController::class, 'index'])->name('home');
    Route::get('/pelatihan/{pelatihan}', [PesertaDashboardController::class, 'show'])->name('peserta.pelatihan.show');
});

// Admin
Route::prefix('admin')->as('admin.')->middleware(['auth', CekAdmin::class])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('kategori')->group(function () {
        Route::get('/', [AdminKategoriController::class, 'index'])->name('kategori.index');
        Route::get('/create', [AdminKategoriController::class, 'create'])->name('kategori.create');
        Route::post('/create', [AdminKategoriController::class, 'store'])->name('kategori.store');
        Route::get('/update/{kategori}', [AdminKategoriController::class, 'edit'])->name('kategori.edit');
        Route::put('/update/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/delete/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
    });

    Route::prefix('pelatihan')->group(function () {
        Route::get('/', [AdminPelatihanController::class, 'index'])->name('pelatihan.index');
        Route::get('/create', [AdminPelatihanController::class, 'create'])->name('pelatihan.create');
        Route::post('/create', [AdminPelatihanController::class, 'store'])->name('pelatihan.store');
        Route::get('/show/{pelatihan}', [AdminPelatihanController::class, 'show'])->name('pelatihan.show');
        Route::get('/update/{pelatihan}', [AdminPelatihanController::class, 'edit'])->name('pelatihan.edit');
        Route::put('/update/{pelatihan}', [AdminPelatihanController::class, 'update'])->name('pelatihan.update');
        Route::delete('/delete/{pelatihan}', [AdminPelatihanController::class, 'destroy'])->name('pelatihan.destroy');
    });

    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::patch('/{pendaftaran}/status', [AdminPendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');
        Route::delete('/{pendaftaran}', [AdminPendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    });

    Route::prefix('sertifikat')->group(function () {
        Route::get('/', [AdminSertifikatController::class, 'index'])->name('sertifikat.index');
        Route::get('/create', [AdminSertifikatController::class, 'create'])->name('sertifikat.create');
        Route::post('/create', [AdminSertifikatController::class, 'store'])->name('sertifikat.store');
    });
});

// Instruktur
Route::prefix('instruktur')->as('instruktur.')->middleware(['auth', CekInstruktur::class])->group(function () {
    Route::get('/', [InstrukturDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('absensi')->group(function () {
        Route::get('/', [InstrukturAbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/{pelatihan}', [InstrukturAbsensiController::class, 'create'])->name('absensi.create');
        Route::post('/{pelatihan}', [InstrukturAbsensiController::class, 'store'])->name('absensi.store');
    });

    Route::prefix('nilai')->group(function () {
        Route::get('/', [InstrukturNilaiController::class, 'index'])->name('nilai.index');
        Route::get('/{pelatihan}', [InstrukturNilaiController::class, 'edit'])->name('nilai.edit');
        Route::post('/{pelatihan}', [InstrukturNilaiController::class, 'store'])->name('nilai.store');
        Route::delete('/{pelatihan}/mingguan/{nilaiMingguan}', [InstrukturNilaiController::class, 'destroyMingguan'])
            ->name('nilai.mingguan.destroy');
    });
});

// Peserta
Route::prefix('peserta')->as('peserta.')->middleware(['auth', CekPeserta::class])->group(function () {
    Route::get('/', function () {
        return redirect()->route('home');
    })->name('dashboard');

    Route::prefix('pendaftaran')->group(function () {
        Route::get('/', [PesertaPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::post('/create', [PesertaPendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::patch('/cancel/{pendaftaran}', [PesertaPendaftaranController::class, 'cancel'])->name('pendaftaran.cancel');
    });

    Route::prefix('sertifikat')->group(function () {
        Route::get('/', [PesertaSertifikatController::class, 'index'])->name('sertifikat.index');
        Route::get('/show/{sertifikat}', [PesertaSertifikatController::class, 'show'])->name('sertifikat.show');
    });
});