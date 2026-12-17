<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetugasPengaduanController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminAktivitasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AdminPenggunaController;

// =============================================
// HALAMAN UTAMA
// =============================================
Route::get('/', function () {
    return redirect()->route(
        auth()->check() ? 'dashboard' : 'login'
    );
});

// =============================================
// LOGIN DAN REGISTRASI
// =============================================
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// =============================================
// SEMUA HALAMAN SETELAH LOGIN
// =============================================
Route::middleware('auth')->group(function () {

    // DASHBOARD BERDASARKAN ROLE
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // =============================================
    // ADMINISTRATOR
    // =============================================
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

        Route::delete('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'destroy'])
    ->name('pengaduan.destroy');

            // DASHBOARD ADMIN
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // =====================================
            // PENGELOLAAN PENGADUAN
            // =====================================

            // Semua pengaduan
            Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])
                ->name('pengaduan.index');

            // Halaman khusus pengaduan yang menunggu
            Route::get('/pengaduan-menunggu', [AdminPengaduanController::class, 'menunggu'])
                ->name('pengaduan.menunggu');

           // Detail pengaduan
Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])
    ->name('pengaduan.show');

// Penugasan petugas
Route::post('/pengaduan/{pengaduan}/assign-petugas', [AdminPengaduanController::class, 'assignPetugas'])
    ->name('pengaduan.assign-petugas');

// Update status pengaduan
Route::put('/pengaduan/{pengaduan}/status', [AdminPengaduanController::class, 'updateStatus'])
    ->name('pengaduan.updateStatus');

            // =====================================
            // PENGELOLAAN PENGGUNA
            // =====================================

            // Daftar pengguna
            Route::get('/pengguna', [AdminPenggunaController::class, 'index'])
                ->name('pengguna.index');

            // Verifikasi status akun pengguna
            Route::put('/pengguna/{user}/status', [AdminPenggunaController::class, 'updateStatus'])
                ->name('pengguna.updateStatus');

            // =====================================
            // AKTIVITAS SISTEM
            // =====================================

            Route::get('/aktivitas', [AdminAktivitasController::class, 'index'])
                ->name('aktivitas.index');

            // Export aktivitas ke PDF
            Route::get('/aktivitas/export-pdf', [AdminAktivitasController::class, 'exportPdf'])
                ->name('aktivitas.export-pdf');

            // =====================================
            // PROFIL ADMINISTRATOR
            // =====================================

            Route::get('/profil', function () {

                $returnTo = request()->query('return_to');

                $parsedUrl = is_string($returnTo)
                    ? parse_url($returnTo)
                    : false;

                $isValidReturnUrl = $parsedUrl
                    && isset($parsedUrl['host'])
                    && strtolower($parsedUrl['host']) === strtolower(request()->getHost())
                    && in_array($parsedUrl['scheme'] ?? '', ['http', 'https'], true);

                return view('admin.profil.index', [
                    'user' => auth()->user(),
                    'returnTo' => $isValidReturnUrl
                        ? $returnTo
                        : route('admin.dashboard')
                ]);

            })->name('profil.index');

            // =====================================
            // DATA LAPORAN
            // =====================================

            Route::get('/laporan', [AdminLaporanController::class, 'index'])
                ->name('laporan.index');

            // Export laporan ke PDF
            Route::get('/laporan/export-pdf', [AdminLaporanController::class, 'exportPdf'])
                ->name('laporan.export-pdf');

        });

// =============================================
// PETUGAS
// =============================================
Route::middleware('role:petugas')
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // DASHBOARD PETUGAS
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // DAFTAR PENGADUAN DITUGASKAN
        Route::get('/pengaduan', [PetugasPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        // DETAIL PENGADUAN
        Route::get('/pengaduan/{id}', [PetugasPengaduanController::class, 'show'])
            ->whereNumber('id')
            ->name('pengaduan.show');

        // UPDATE STATUS DAN CATATAN PENANGANAN
        Route::put('/pengaduan/{id}/status', [PetugasPengaduanController::class, 'updateStatus'])
            ->whereNumber('id')
            ->name('pengaduan.updateStatus');

        // MONITORING PENANGANAN
Route::get('/monitoring', [PetugasPengaduanController::class, 'monitoring'])
    ->name('monitoring.index');

// RINGKASAN PENYELESAIAN
Route::get('/penyelesaian', [PetugasPengaduanController::class, 'penyelesaian'])
    ->name('penyelesaian.index');

// INFORMASI PETUGAS
Route::get('/informasi', [PetugasPengaduanController::class, 'informasi'])
    ->name('informasi.index');

// DATA PENUGASAN
Route::get('/penugasan', [PetugasPengaduanController::class, 'penugasan'])
    ->name('penugasan.index');

    // TINDAK LANJUT PENGADUAN
Route::get('/tindak-lanjut', [PetugasPengaduanController::class, 'tindakLanjut'])
    ->name('tindak-lanjut.index');

    });


    // =============================================
    // MASYARAKAT
    // =============================================
    Route::middleware('role:masyarakat')->group(function () {

        // DASHBOARD MASYARAKAT
        Route::get('/masyarakat/dashboard', [DashboardController::class, 'index'])
            ->name('masyarakat.dashboard');

        // PROFIL MASYARAKAT
        Route::get('/masyarakat/profil', function () {
            return view('masyarakat.profil', [
                'user' => auth()->user()
            ]);
        })->name('masyarakat.profil');

        // =====================================
        // PENGADUAN MASYARAKAT
        // =====================================

        // Form membuat pengaduan
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
            ->name('pengaduan.create');

        // Simpan pengaduan
        Route::post('/pengaduan', [PengaduanController::class, 'store'])
            ->name('pengaduan.store');

        // Riwayat pengaduan
        Route::get('/pengaduan/riwayat', [PengaduanController::class, 'riwayat'])
            ->name('pengaduan.riwayat');

    });

});
