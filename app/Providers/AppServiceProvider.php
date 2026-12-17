<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Pengaduan;
use App\Observers\AktivitasObserver;
use App\Services\AktivitasLogger;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // =====================================
        // GLOBAL DATA SIDEBAR ADMIN
        // =====================================

        View::composer(['dashboard.admin', 'admin.*'], function ($view) {

            if (auth()->check() && auth()->user()->role === 'admin') {

                $menunggu = Pengaduan::where('status', 'menunggu')
                    ->count();

                $view->with('menunggu', $menunggu);
                $view->with('jumlahMenungguAdmin', $menunggu);
            }

        });


        // =====================================
        // GLOBAL DATA SIDEBAR PETUGAS
        // =====================================

        View::composer('*', function ($view) {

            $jumlahPengaduanPetugas = 0;

            if (auth()->check() && auth()->user()->role === 'petugas') {

                $jumlahPengaduanPetugas = Pengaduan::where(
                    'petugas_id',
                    auth()->id()
                )->count();

            }

            $view->with(
                'jumlahPengaduanPetugas',
                $jumlahPengaduanPetugas
            );

        });


        // =====================================
        // OBSERVER MODEL
        // =====================================

        User::observe(AktivitasObserver::class);

        Pengaduan::observe(AktivitasObserver::class);


        // =====================================
        // CATAT AKTIVITAS LOGIN
        // =====================================

        Event::listen(Login::class, function (Login $event) {

            AktivitasLogger::catat(
                'login',
                'Autentikasi',
                'Pengguna berhasil masuk ke dalam sistem.',
                null,
                null,
                null,
                $event->user
            );

        });


        // =====================================
        // CATAT AKTIVITAS LOGOUT
        // =====================================

        Event::listen(Logout::class, function (Logout $event) {

            AktivitasLogger::catat(
                'logout',
                'Autentikasi',
                'Pengguna telah keluar dari sistem.',
                null,
                null,
                null,
                $event->user
            );

        });

    }
}
