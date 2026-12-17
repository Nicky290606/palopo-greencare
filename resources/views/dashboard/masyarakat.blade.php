<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Masyarakat | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f8f5;
            color: #26382d;
        }

        .sidebar-link {
            transition: all .25s ease;
        }

        .sidebar-link:hover {
            background: #edf5ef;
            color: #246b4a;
            transform: translateX(4px);
        }

        .soft-shadow {
            box-shadow: 0 6px 25px rgba(40, 80, 55, .055);
        }

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 15%, rgba(255,255,255,.45), transparent 28%),
                linear-gradient(115deg, #dcefe0, #b9dcbf 55%, #e9f3e8);
            border: 1px solid #d7e9d9;
        }

        .hero-decoration {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(36,107,74,.13);
            pointer-events: none;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #eaf0eb;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(40,80,55,.045);
            transition: .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(40,80,55,.09);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 105px;
            height: 105px;
            right: -45px;
            bottom: -55px;
            border-radius: 50%;
            background: rgba(80,140,95,.055);
        }

        .service-card,
        .quick-action {
            transition: all .3s ease;
        }

        .service-card:hover,
        .quick-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 35px rgba(40,80,55,.09);
        }

        .section-label {
            color: #43805a;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 23px;
            font-weight: 750;
            color: #25382b;
            letter-spacing: -.5px;
        }

        .progress-track {
            height: 9px;
            background: #edf2ee;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            transition: width .5s ease;
        }

        .activity-row {
            transition: background .2s ease;
        }

        .activity-row:hover {
            background: #f8fbf8;
        }

        ::selection {
            background: #cdebd5;
            color: #103c2b;
        }

        @media(max-width: 640px) {
            .section-title {
                font-size: 20px;
            }
        }
    </style>
</head>

<body class="min-h-screen">
    

@php
    $user = auth()->user();

    $persentaseMenunggu = $totalPengaduan > 0
        ? round(($menunggu / $totalPengaduan) * 100)
        : 0;

    $persentaseDiproses = $totalPengaduan > 0
        ? round(($diproses / $totalPengaduan) * 100)
        : 0;

    $persentaseSelesai = $totalPengaduan > 0
        ? round(($selesai / $totalPengaduan) * 100)
        : 0;
@endphp

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    
<!-- SIDEBAR -->
<aside class="hidden md:flex w-64 bg-white border-r border-gray-100
              flex-col fixed inset-y-0 z-30 overflow-y-auto">

    <!-- LOGO -->
    <div class="px-6 py-7 border-b border-gray-100 shrink-0">
        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-2xl bg-green-100
                        text-green-800 flex items-center justify-center">
                <svg width="29" height="29" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M11 20A7 7 0 0 1 4 13C4 6 12 3 20 3c-1 8-4 16-11 17Z"/>
                    <path d="M8 16c2-3 5-5 9-7"/>
                </svg>
            </div>

            <div>
                <h1 class="font-extrabold text-green-950 text-base">
                    Palopo GreenCare
                </h1>
                <p class="text-xs text-gray-400 mt-1">
                    Environmental Care System
                </p>
            </div>

        </div>
    </div>

    <!-- MENU UTAMA -->
    <div class="px-5 py-7">

        <p class="text-xs font-bold tracking-widest text-gray-400
                  uppercase mb-5">
            Menu Utama
        </p>

        <nav class="space-y-2">

            <a href="{{ route('masyarakat.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl
                      bg-green-50 text-green-800 font-bold text-sm">

                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Dashboard

                <span class="ml-auto w-2 h-2 rounded-full bg-green-500"></span>
            </a>

            <a href="{{ route('pengaduan.create') }}"
               class="sidebar-link flex items-center gap-3 px-4 py-3
                      rounded-xl text-gray-500 font-medium text-sm">

                <i data-lucide="file-plus-2" class="w-5 h-5"></i>
                Buat Pengaduan
            </a>

            <a href="{{ route('pengaduan.riwayat') }}"
               class="sidebar-link flex items-center gap-3 px-4 py-3
                      rounded-xl text-gray-500 font-medium text-sm">

                <i data-lucide="history" class="w-5 h-5"></i>
                Riwayat Pengaduan
            </a>

        </nav>
    </div>

    <!-- GREEN COMMUNITY DI BAGIAN BAWAH -->
    <div class="mt-auto px-5 pb-6 pt-5">

        <div class="bg-gradient-to-br from-green-50 to-emerald-100
                    border border-green-100 rounded-2xl p-6">

            <div class="w-12 h-12 bg-white rounded-xl flex items-center
                        justify-center text-green-700 shadow-sm mb-4">

                <i data-lucide="sprout" class="w-6 h-6"></i>

            </div>

            <h3 class="font-bold text-gray-900 mb-2">
                Green Community
            </h3>

            <p class="text-sm text-gray-600 leading-relaxed">
                Satu laporan kecil dapat menjadi langkah besar untuk
                lingkungan yang lebih baik.
            </p>

        </div>

    </div>

</aside>


    <!-- MAIN -->
    <main class="flex-1 md:ml-64 min-w-0">

        <!-- HEADER -->
        <header class="relative z-50 bg-white border-b border-gray-100
               px-5 md:px-10 py-5">

            <div class="flex justify-between items-center">

                <div>
                    <p class="text-xs text-gray-400 font-medium">
                        PALOPO GREENCARE / MASYARAKAT
                    </p>

                    <h2 class="text-xl font-extrabold text-gray-800 mt-1">
                        Dashboard
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Pusat informasi dan layanan pengaduan lingkungan
                    </p>
                </div>

              
<!-- PROFIL DROPDOWN -->
<div class="relative z-[100]">

    <button type="button"
            id="profileButton"
            aria-expanded="false"
            class="flex items-center gap-3 rounded-xl p-2
                   hover:bg-green-50 transition cursor-pointer">

        <!-- Nama Pengguna -->
        <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">
                {{ $user->name }}
            </p>

            <p class="text-xs text-green-700 mt-1">
                Masyarakat
            </p>
        </div>

        <!-- Foto Profil / Inisial -->
        <div class="w-11 h-11 rounded-full bg-green-100
                    text-green-800 flex items-center justify-center
                    font-bold text-lg border-2 border-green-200">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <i data-lucide="chevron-down"
           class="w-4 h-4 text-gray-500"></i>

    </button>

    <!-- MENU DROPDOWN -->
    <div id="profileMenu"
         class="hidden absolute right-0 top-full mt-3 w-60
                bg-white rounded-2xl shadow-xl border
                border-gray-100 p-2 z-[999]">

        <div class="px-3 py-3 border-b border-gray-100 mb-2">
            <p class="text-sm font-bold text-gray-800">
                {{ $user->name }}
            </p>

            <p class="text-xs text-gray-500">
                Akun Masyarakat
            </p>
        </div>

        <!-- LIHAT PROFIL -->
        <a href="{{ route('masyarakat.profil') }}"
           class="flex items-center gap-3 px-3 py-3 rounded-xl
                  text-sm text-gray-700 hover:bg-green-50
                  hover:text-green-700 transition">

            <i data-lucide="user-round" class="w-5 h-5"></i>
            <span>Lihat Profil</span>

        </a>

        <!-- KELUAR AKUN -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-3
                           rounded-xl text-sm text-red-600
                           hover:bg-red-50 transition">

                <i data-lucide="log-out" class="w-5 h-5"></i>
                <span>Keluar dari Akun</span>

            </button>
        </form>

    </div>
</div>

            </div>

        </header>


        <!-- CONTENT -->
        <section class="p-5 md:p-9 max-w-7xl mx-auto">

            <!-- HERO -->
            <div class="hero rounded-3xl p-7 md:p-10">

                <div class="hero-decoration w-72 h-72 -right-20 -top-36"></div>
                <div class="hero-decoration w-80 h-80 -right-28 -top-32"></div>

                <div class="relative z-10 grid lg:grid-cols-5
                            items-center gap-6">

                    <div class="lg:col-span-3">

                        <div class="inline-flex items-center gap-2
                                    bg-white/70 border border-white
                                    px-3 py-2 rounded-full">

                            <i data-lucide="leaf"
                               class="w-4 h-4 text-green-700"></i>

                            <span class="text-xs font-bold text-green-800
                                         tracking-wider">
                                PALOPO GREENCARE
                            </span>

                        </div>

                        <h1 class="text-3xl md:text-4xl font-extrabold
                                   text-green-950 mt-5 leading-tight">

                            Bersama Mewujudkan

                            <span class="text-green-700">
                                Palopo Lebih Hijau.
                            </span>

                        </h1>

                        <p class="text-sm md:text-base text-green-900/75
                                  mt-4 leading-relaxed max-w-xl">

                            Halo <strong>{{ $user->name }}</strong>.
                            Selamat datang di pusat layanan pengaduan
                            masyarakat Palopo GreenCare. Mari bersama
                            menjaga lingkungan yang bersih, sehat,
                            dan nyaman.

                        </p>

                        <div class="flex flex-wrap items-center gap-3 mt-7">

                            <a href="{{ route('pengaduan.create') }}"
                               class="inline-flex items-center gap-3
                                      bg-green-700 hover:bg-green-800
                                      text-white px-6 py-3.5 rounded-xl
                                      text-sm font-bold shadow-lg
                                      shadow-green-900/10 transition">

                                <i data-lucide="file-plus-2" class="w-4 h-4"></i>

                                Buat Pengaduan

                                <i data-lucide="arrow-right" class="w-4 h-4"></i>

                            </a>

                            <a href="{{ route('pengaduan.riwayat') }}"
                               class="inline-flex items-center gap-2
                                      bg-white/80 hover:bg-white
                                      text-green-900 px-5 py-3.5
                                      rounded-xl text-sm font-bold transition">

                                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                                Lihat Riwayat

                            </a>

                        </div>

                    </div>


                    <!-- HERO ILLUSTRATION -->
                    <div class="lg:col-span-2 flex justify-center
                                items-center relative">

                        <div class="absolute w-56 h-56 md:w-64 md:h-64
                                    bg-white/40 rounded-full"></div>

                        <div class="relative z-10 w-full max-w-xs">

                            <svg viewBox="0 0 340 260"
                                 xmlns="http://www.w3.org/2000/svg"
                                 class="w-full">

                                <circle cx="170" cy="130" r="108"
                                        fill="#ffffff" opacity=".55"/>

                                <path d="M30 230Q170 190 310 230"
                                      stroke="#78A985" stroke-width="5"
                                      stroke-linecap="round"/>

                                <path d="M160 225C130 165 145 90 215 45
                                         C240 125 230 190 160 225Z"
                                      fill="#43845A"/>

                                <path d="M160 220C170 150 190 95 215 45"
                                      stroke="#E3F3E4" stroke-width="5"
                                      fill="none"/>

                                <path d="M185 155L155 125M195 125L225 95"
                                      stroke="#E3F3E4" stroke-width="4"
                                      stroke-linecap="round"/>

                                <path d="M130 225C75 190 70 130 100 85
                                         C145 125 155 180 130 225Z"
                                      fill="#8FBE91"/>

                                <path d="M130 220L100 85"
                                      stroke="#4B8658" stroke-width="4"
                                      fill="none"/>

                                <path d="M235 225C205 185 220 140 270 115
                                         C290 175 270 210 235 225Z"
                                      fill="#A8CFA8"/>

                                <path d="M235 220L270 115"
                                      stroke="#4B8658" stroke-width="4"
                                      fill="none"/>

                                <circle cx="75" cy="75" r="8"
                                        fill="#D5B66F"/>

                                <circle cx="275" cy="55" r="6"
                                        fill="#D5B66F"/>

                                <path d="M45 120Q55 105 65 120"
                                      stroke="#43845A" stroke-width="3"
                                      fill="none"/>

                                <path d="M275 170Q290 155 305 170"
                                      stroke="#43845A" stroke-width="3"
                                      fill="none"/>

                            </svg>

                            <div class="absolute bottom-1 left-0
                                        bg-white/90 rounded-xl px-4 py-3
                                        shadow-lg">

                                <p class="text-xs text-gray-500">
                                    Gerakan Bersama
                                </p>

                                <p class="text-sm font-extrabold text-green-800">
                                    Palopo Lebih Hijau
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- STATISTIK -->
            <div class="mt-9">

                <div class="flex flex-wrap justify-between
                            items-end gap-3 mb-5">

                    <div>
                        <p class="section-label">Ringkasan Aktivitas</p>

                        <h2 class="section-title mt-2">
                            Statistik Pengaduan
                        </h2>
                    </div>

                    <span class="text-xs text-gray-400">
                        Data pengaduan akun Anda
                    </span>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2
                            xl:grid-cols-4 gap-5">

                    <!-- TOTAL -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-start">

                            <div>
                                <p class="text-sm text-gray-500 font-semibold">
                                    Total Pengaduan
                                </p>

                                <h3 class="text-4xl font-extrabold
                                           text-gray-800 mt-3">
                                    {{ $totalPengaduan }}
                                </h3>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-green-100
                                        text-green-700 flex items-center
                                        justify-center">

                                <i data-lucide="clipboard-list" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <p class="text-xs text-gray-400">
                                Seluruh laporan yang Anda kirim
                            </p>
                        </div>

                    </div>


                    <!-- MENUNGGU -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-start">

                            <div>
                                <p class="text-sm text-gray-500 font-semibold">
                                    Menunggu
                                </p>

                                <h3 class="text-4xl font-extrabold
                                           text-amber-600 mt-3">
                                    {{ $menunggu }}
                                </h3>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-amber-50
                                        text-amber-600 flex items-center
                                        justify-center">

                                <i data-lucide="clock-3" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <p class="text-xs text-gray-400">
                                Menunggu tindak lanjut petugas
                            </p>
                        </div>

                    </div>


                    <!-- DIPROSES -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-start">

                            <div>
                                <p class="text-sm text-gray-500 font-semibold">
                                    Diproses
                                </p>

                                <h3 class="text-4xl font-extrabold
                                           text-blue-600 mt-3">
                                    {{ $diproses }}
                                </h3>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-blue-50
                                        text-blue-600 flex items-center
                                        justify-center">

                                <i data-lucide="refresh-cw" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <p class="text-xs text-gray-400">
                                Sedang ditangani petugas
                            </p>
                        </div>

                    </div>


                    <!-- SELESAI -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-start">

                            <div>
                                <p class="text-sm text-gray-500 font-semibold">
                                    Selesai
                                </p>

                                <h3 class="text-4xl font-extrabold
                                           text-emerald-600 mt-3">
                                    {{ $selesai }}
                                </h3>
                            </div>

                            <div class="w-12 h-12 rounded-2xl bg-emerald-50
                                        text-emerald-600 flex items-center
                                        justify-center">

                                <i data-lucide="circle-check" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100">
                            <p class="text-xs text-gray-400">
                                Pengaduan telah ditangani
                            </p>
                        </div>

                    </div>

                </div>
            </div>


            <!-- GRAFIK DAN RINGKASAN -->
            <div class="grid lg:grid-cols-5 gap-5 mt-9">

                <!-- GRAFIK -->
                <div class="lg:col-span-3 bg-white rounded-3xl
                            border border-gray-100 p-6 md:p-7 soft-shadow">

                    <div class="flex justify-between items-start gap-3">

                        <div>
                            <p class="section-label">Analisis Laporan</p>

                            <h2 class="text-xl font-extrabold
                                       text-gray-800 mt-2">
                                Perkembangan Pengaduan
                            </h2>

                            <p class="text-xs text-gray-400 mt-2">
                                Distribusi pengaduan berdasarkan status
                            </p>
                        </div>

                        <div class="w-11 h-11 rounded-xl bg-green-50
                                    text-green-700 flex items-center justify-center">

                            <i data-lucide="chart-no-axes-combined"
                               class="w-6 h-6"></i>

                        </div>

                    </div>

                    <div class="mt-8 space-y-6">

                        <!-- MENUNGGU -->
                        <div>
                            <div class="flex justify-between items-center mb-2">

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-amber-400"></span>

                                    <span class="text-sm font-semibold text-gray-600">
                                        Menunggu
                                    </span>
                                </div>

                                <span class="text-sm font-bold text-gray-800">
                                    {{ $menunggu }}

                                    <span class="text-gray-400 font-normal">
                                        ({{ $persentaseMenunggu }}%)
                                    </span>
                                </span>

                            </div>

                            <div class="progress-track">
                                <div class="progress-fill bg-amber-400"
                                     style="width: {{ $persentaseMenunggu }}%">
                                </div>
                            </div>
                        </div>


                        <!-- DIPROSES -->
                        <div>
                            <div class="flex justify-between items-center mb-2">

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-blue-400"></span>

                                    <span class="text-sm font-semibold text-gray-600">
                                        Diproses
                                    </span>
                                </div>

                                <span class="text-sm font-bold text-gray-800">
                                    {{ $diproses }}

                                    <span class="text-gray-400 font-normal">
                                        ({{ $persentaseDiproses }}%)
                                    </span>
                                </span>

                            </div>

                            <div class="progress-track">
                                <div class="progress-fill bg-blue-400"
                                     style="width: {{ $persentaseDiproses }}%">
                                </div>
                            </div>
                        </div>


                        <!-- SELESAI -->
                        <div>
                            <div class="flex justify-between items-center mb-2">

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>

                                    <span class="text-sm font-semibold text-gray-600">
                                        Selesai
                                    </span>
                                </div>

                                <span class="text-sm font-bold text-gray-800">
                                    {{ $selesai }}

                                    <span class="text-gray-400 font-normal">
                                        ({{ $persentaseSelesai }}%)
                                    </span>
                                </span>

                            </div>

                            <div class="progress-track">
                                <div class="progress-fill bg-emerald-500"
                                     style="width: {{ $persentaseSelesai }}%">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-8 bg-green-50 rounded-2xl p-4
                                flex items-center justify-between gap-3">

                        <div>
                            <p class="text-xs text-green-700 font-semibold">
                                Total seluruh laporan
                            </p>

                            <p class="text-2xl font-extrabold text-green-900 mt-1">
                                {{ $totalPengaduan }}
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-white
                                    text-green-700 flex items-center justify-center">

                            <i data-lucide="files" class="w-6 h-6"></i>

                        </div>

                    </div>

                </div>


                <!-- RINGKASAN -->
                <div class="lg:col-span-2 rounded-3xl p-6 md:p-7
                            bg-gradient-to-br from-green-600 to-green-500
                            text-white soft-shadow relative overflow-hidden">

                    <div class="absolute w-52 h-52 rounded-full
                                border border-white/10 -right-16 -top-16">
                    </div>

                    <div class="absolute w-64 h-64 rounded-full
                                border border-white/10 -right-20 -top-20">
                    </div>

                    <div class="relative z-10">

                        <p class="text-xs font-bold tracking-widest
                                  text-green-100 uppercase">
                            Kepedulian Lingkungan
                        </p>

                        <h2 class="text-2xl font-extrabold mt-3 leading-tight">
                            Setiap Laporan
                            Berarti.
                        </h2>

                        <p class="text-sm text-green-50 leading-relaxed mt-4">
                            Partisipasi masyarakat merupakan bagian
                            penting dalam menciptakan lingkungan
                            Kota Palopo yang bersih dan sehat.
                        </p>

                        <div class="mt-8 bg-white/15 border border-white/20
                                    rounded-2xl p-5 backdrop-blur-sm">

                            <p class="text-xs text-green-100">
                                Total kontribusi Anda
                            </p>

                            <div class="flex items-end gap-2 mt-2">

                                <span class="text-4xl font-extrabold">
                                    {{ $totalPengaduan }}
                                </span>

                                <span class="text-sm text-green-100 mb-1">
                                    Pengaduan
                                </span>

                            </div>

                        </div>

                        <a href="{{ route('pengaduan.create') }}"
                           class="mt-6 flex items-center justify-between
                                  bg-white text-green-800 rounded-xl
                                  px-5 py-3.5 font-bold text-sm
                                  hover:bg-green-50 transition">

                            Sampaikan Pengaduan

                            <i data-lucide="arrow-right" class="w-5 h-5"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- LAYANAN CEPAT -->
            <div class="mt-11">

                <div class="mb-6">
                    <p class="section-label">Layanan Masyarakat</p>

                    <h2 class="section-title mt-2">
                        Akses Layanan GreenCare
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Pilih layanan yang ingin Anda gunakan.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-5">

                    <!-- BUAT PENGADUAN -->
                    <a href="{{ route('pengaduan.create') }}"
                       class="service-card bg-white border border-gray-100
                              rounded-3xl p-7 soft-shadow">

                        <div class="flex justify-between items-start">

                            <div class="w-14 h-14 rounded-2xl bg-green-100
                                        text-green-800 flex items-center
                                        justify-center">

                                <i data-lucide="file-pen-line" class="w-7 h-7"></i>

                            </div>

                            <i data-lucide="arrow-up-right"
                               class="w-5 h-5 text-green-700"></i>

                        </div>

                        <h3 class="text-xl font-extrabold text-gray-800 mt-6">
                            Buat Pengaduan
                        </h3>

                        <p class="text-sm text-gray-500 leading-relaxed mt-3">
                            Laporkan permasalahan sampah, drainase,
                            pencemaran, dan kerusakan lingkungan
                            yang terjadi di sekitar Anda.
                        </p>

                        <div class="mt-7 pt-5 border-t border-gray-100
                                    flex justify-between items-center">

                            <span class="text-sm font-bold text-green-800">
                                Mulai Buat Laporan
                            </span>

                            <i data-lucide="arrow-right"
                               class="w-4 h-4 text-green-800"></i>

                        </div>

                    </a>


                    <!-- RIWAYAT -->
                    <a href="{{ route('pengaduan.riwayat') }}"
                       class="service-card bg-white border border-gray-100
                              rounded-3xl p-7 soft-shadow">

                        <div class="flex justify-between items-start">

                            <div class="w-14 h-14 rounded-2xl bg-blue-50
                                        text-blue-700 flex items-center
                                        justify-center">

                                <i data-lucide="history" class="w-7 h-7"></i>

                            </div>

                            <i data-lucide="arrow-up-right"
                               class="w-5 h-5 text-blue-700"></i>

                        </div>

                        <h3 class="text-xl font-extrabold text-gray-800 mt-6">
                            Riwayat Pengaduan
                        </h3>

                        <p class="text-sm text-gray-500 leading-relaxed mt-3">
                            Periksa seluruh laporan yang telah dikirim
                            dan pantau perkembangan proses penanganan
                            oleh petugas.
                        </p>

                        <div class="mt-7 pt-5 border-t border-gray-100
                                    flex justify-between items-center">

                            <span class="text-sm font-bold text-blue-800">
                                Lihat Riwayat Laporan
                            </span>

                            <i data-lucide="arrow-right"
                               class="w-4 h-4 text-blue-800"></i>

                        </div>

                    </a>

                </div>

            </div>


            <!-- PENGADUAN TERBARU -->
            <div class="mt-11">

                <div class="flex flex-col sm:flex-row
                            sm:justify-between sm:items-end gap-3 mb-6">

                    <div>
                        <p class="section-label">Aktivitas Terbaru</p>

                        <h2 class="section-title mt-2">
                            Pengaduan Terakhir
                        </h2>

                        <p class="text-sm text-gray-500 mt-2">
                            Informasi laporan lingkungan yang telah Anda kirim.
                        </p>
                    </div>

                    <a href="{{ route('pengaduan.riwayat') }}"
                       class="inline-flex items-center gap-2 text-sm
                              font-bold text-green-700 hover:text-green-900">

                        Lihat Semua Pengaduan

                        <i data-lucide="arrow-right" class="w-4 h-4"></i>

                    </a>

                </div>

                <div class="bg-white rounded-3xl border border-gray-100
                            soft-shadow overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100
                                flex justify-between items-center">

                        <div>
                            <h3 class="font-bold text-gray-800">
                                Daftar Aktivitas
                            </h3>

                            <p class="text-xs text-gray-400 mt-1">
                                Pembaruan laporan terbaru
                            </p>
                        </div>

                        <span class="text-xs bg-green-50 text-green-800
                                     font-bold px-3 py-2 rounded-full">

                            {{ $totalPengaduan }} Laporan

                        </span>

                    </div>

                    @forelse($pengaduanTerbaru as $item)

                        @php
                            $statusClass = match($item->status) {
                                'menunggu' => 'bg-amber-50 text-amber-700',
                                'diproses' => 'bg-blue-50 text-blue-700',
                                'selesai' => 'bg-emerald-50 text-emerald-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp

                        

                        <div class="activity-row p-5 md:px-6
                                    border-b border-gray-100 last:border-0
                                    flex flex-col sm:flex-row
                                    sm:items-center justify-between gap-4">

                            <div class="flex items-start gap-4 min-w-0">

                                <div class="w-12 h-12 shrink-0 rounded-2xl
                                            bg-green-50 text-green-800
                                            flex items-center justify-center">

                                    <i data-lucide="file-text" class="w-6 h-6"></i>

                                </div>

                                <div class="min-w-0">

                                    <h3 class="font-bold text-gray-800 truncate">
                                        {{ $item->judul }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ ucfirst($item->kategori) }}

                                        <span class="mx-1">•</span>

                                        {{ $item->lokasi }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-2">
                                        {{ $item->created_at->format('d M Y, H:i') }}
                                    </p>

                                </div>

                            </div>

                            <div class="sm:text-right shrink-0">

                                <span class="inline-flex px-4 py-2
                                             rounded-full text-xs
                                             font-bold {{ $statusClass }}">

                                    {{ ucfirst($item->status) }}

                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="px-6 py-14 text-center">

                            <div class="w-20 h-20 rounded-full bg-green-50
                                        flex items-center justify-center
                                        mx-auto text-green-600">

                                <i data-lucide="leaf" class="w-9 h-9"></i>

                            </div>

                            <h3 class="font-extrabold text-gray-800 mt-5">
                                Belum Ada Pengaduan
                            </h3>

                            <p class="text-sm text-gray-500 mt-2">
                                Anda belum mengirimkan laporan lingkungan.
                            </p>

                            <a href="{{ route('pengaduan.create') }}"
                               class="inline-flex items-center gap-2 mt-5 px-6 py-3
                                      rounded-xl bg-green-700 text-white text-sm
                                      font-bold hover:bg-green-800 transition">

                                <i data-lucide="file-plus-2" class="w-4 h-4"></i>
                                Buat Pengaduan

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>


            <!-- PROSEDUR -->
            <div class="mt-11">

                <div class="mb-6">
                    <p class="section-label">Prosedur Pelayanan</p>

                    <h2 class="section-title mt-2">
                        Bagaimana Pengaduan Diproses?
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Ikuti tahapan pelayanan pengaduan berikut.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-5">

                    <!-- TAHAP 1 -->
                    <div class="bg-white rounded-3xl p-6
                                border border-gray-100 soft-shadow">

                        <div class="flex justify-between items-center">

                            <span class="text-4xl font-extrabold text-green-700">
                                01
                            </span>

                            <div class="w-12 h-12 rounded-2xl bg-green-50
                                        text-green-700 flex items-center justify-center">

                                <i data-lucide="file-pen-line" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <h3 class="font-extrabold text-gray-800 mt-6">
                            Kirim Pengaduan
                        </h3>

                        <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                            Isi formulir pengaduan dengan informasi,
                            lokasi, dan bukti yang jelas.
                        </p>

                    </div>


                    <!-- TAHAP 2 -->
                    <div class="bg-white rounded-3xl p-6
                                border border-gray-100 soft-shadow">

                        <div class="flex justify-between items-center">

                            <span class="text-4xl font-extrabold text-blue-600">
                                02
                            </span>

                            <div class="w-12 h-12 rounded-2xl bg-blue-50
                                        text-blue-700 flex items-center justify-center">

                                <i data-lucide="search-check" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <h3 class="font-extrabold text-gray-800 mt-6">
                            Verifikasi dan Proses
                        </h3>

                        <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                            Petugas melakukan pemeriksaan dan
                            menindaklanjuti laporan yang masuk.
                        </p>

                    </div>


                    <!-- TAHAP 3 -->
                    <div class="bg-white rounded-3xl p-6
                                border border-gray-100 soft-shadow">

                        <div class="flex justify-between items-center">

                            <span class="text-4xl font-extrabold text-emerald-600">
                                03
                            </span>

                            <div class="w-12 h-12 rounded-2xl bg-emerald-50
                                        text-emerald-700 flex items-center justify-center">

                                <i data-lucide="circle-check" class="w-6 h-6"></i>

                            </div>

                        </div>

                        <h3 class="font-extrabold text-gray-800 mt-6">
                            Hasil Penanganan
                        </h3>

                        <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                            Masyarakat dapat memantau hasil dan
                            perkembangan penanganan pengaduan.
                        </p>

                    </div>

                </div>

            </div>


            <!-- FOOTER -->
            <footer class="mt-14 pt-7 pb-3 border-t border-gray-200
                           flex flex-col sm:flex-row
                           justify-between gap-3">

                <div>
                    <p class="text-sm font-bold text-green-800">
                        Palopo GreenCare
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        © {{ date('Y') }} Hak Cipta Dilindungi.
                    </p>
                </div>

                <p class="text-xs text-gray-400 inline-flex items-center gap-2">

                    <i data-lucide="leaf" class="w-4 h-4 text-green-600"></i>

                    Bersama Menjaga Lingkungan Kota Palopo

                </p>

            </footer>

        </section>

    </main>

</div>
<script>
    
document.addEventListener('DOMContentLoaded', function () {

    const profileButton = document.getElementById('profileButton');
    const profileMenu = document.getElementById('profileMenu');

    // Memastikan elemen profil ditemukan
    if (profileButton && profileMenu) {

        // Klik tombol profil
        profileButton.addEventListener('click', function (event) {

            event.stopPropagation();

            const isHidden = profileMenu.classList.contains('hidden');

            profileMenu.classList.toggle('hidden');

            profileButton.setAttribute(
                'aria-expanded',
                isHidden ? 'true' : 'false'
            );

        });

        // Menutup dropdown ketika klik di luar menu
        document.addEventListener('click', function (event) {

            if (
                !profileButton.contains(event.target) &&
                !profileMenu.contains(event.target)
            ) {

                profileMenu.classList.add('hidden');

                profileButton.setAttribute('aria-expanded', 'false');

            }

        });

    }

    // Menampilkan ikon Lucide
    lucide.createIcons();

});

</script>

</body>
</html>
