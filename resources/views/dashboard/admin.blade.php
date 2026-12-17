<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administration Center | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f3f6f4;
            color: #1d3026;
        }

        .sidebar {
            width: 290px;
            min-width: 290px;
            background: #153d2c;
            color: white;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main {
            margin-left: 290px;
            min-width: 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 52px;
            padding: 13px 15px;
            color: #c3d5ca;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 11px;
            transition: all .2s ease;
            cursor: pointer;
        }

        .nav-item i {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .nav-active {
            color: white !important;
            background: #23734b !important;
            box-shadow: inset 3px 0 #8de0a9;
        }

        .nav-label {
            display: block;
            color: #83a895;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 0 14px;
            margin-bottom: 12px;
        }

        .sidebar nav {
            flex: 1;
        }

        .sidebar nav .space-y-2 > * + * {
            margin-top: 8px;
        }

        .panel {
            background: white;
            border: 1px solid #e7ede8;
            border-radius: 17px;
            box-shadow: 0 3px 12px rgba(25,55,35,.025);
        }

        .kpi {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #e7ede8;
            border-radius: 16px;
            padding: 21px;
            transition: .25s;
        }

        .kpi:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(25,55,35,.07);
        }

        .kpi::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -35px;
            bottom: -50px;
            border-radius: 50%;
            background: var(--soft);
        }

        .kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--soft);
            color: var(--accent);
        }

        .kpi-value {
            font-size: 30px;
            font-weight: 800;
            color: #183b29;
            margin-top: 20px;
        }

        .section-heading {
            font-size: 18px;
            font-weight: 800;
            color: #193c2a;
        }

        .section-sub {
            font-size: 12px;
            color: #8a9a90;
            margin-top: 5px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
        }

        .waiting {
            background: #fff5df;
            color: #b77913;
        }

        .processing {
            background: #eaf2ff;
            color: #3266c5;
        }

        .completed {
            background: #e7f8ed;
            color: #16804a;
        }

        .table-row:hover {
            background: #f6faf7;
        }

        .admin-header {
            background: white;
            border-bottom: 1px solid #e7ede8;
        }

        .content-title {
            font-size: 24px;
            font-weight: 800;
            color: #193c2a;
            letter-spacing: -.5px;
        }

        .mobile-overlay {
            display: none;
        }

        @media(max-width: 1023px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 60;
                height: 100dvh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform .3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .mobile-overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 50;
                opacity: 0;
                visibility: hidden;
                transition: .3s;
            }

            .mobile-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }

        @media(max-width: 640px) {
            .content-title {
                font-size: 21px;
            }

            .kpi-value {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

@php
    $waitingPercent = $totalPengaduan > 0
        ? round(($menunggu / $totalPengaduan) * 100)
        : 0;

    $processingPercent = $totalPengaduan > 0
        ? round(($diproses / $totalPengaduan) * 100)
        : 0;

    $completedPercent = $totalPengaduan > 0
        ? round(($selesai / $totalPengaduan) * 100)
        : 0;
@endphp

<div class="min-h-screen">

    <!-- SIDEBAR ADMIN -->
    <aside id="sidebar" class="sidebar fixed inset-y-0 left-0 flex flex-col">

        <!-- BRAND -->
        <div class="px-6 py-6 border-b border-white/10 flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-green-500/20 text-green-300 flex items-center justify-center">
                    <i data-lucide="leaf" class="w-6 h-6"></i>
                </div>

                <div>
                    <h1 class="font-extrabold text-white text-sm">
                        Palopo GreenCare
                    </h1>

                    <p class="text-[10px] text-green-200/60 mt-1">
                        ADMINISTRATION SYSTEM
                    </p>
                </div>

            </div>

            <button id="closeSidebar"
                type="button"
                class="lg:hidden p-2 rounded-lg text-green-200 hover:bg-white/10"
                aria-label="Tutup sidebar">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>

        </div>

        <!-- ADMIN IDENTITY -->
        <div class="mx-4 mt-6 p-4 rounded-xl bg-white/5 border border-white/10">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-green-500/20 text-green-200 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>

                <div>
                    <p class="text-[10px] text-green-200/60 font-bold tracking-wider">
                        ACCESS LEVEL
                    </p>

                    <p class="text-xs font-bold text-white mt-1">
                        System Administrator
                    </p>
                </div>

            </div>

        </div>

        <!-- NAVIGATION -->
        <nav class="px-4 mt-8 flex-1">

            <p class="nav-label">MAIN WORKSPACE</p>

            <div class="space-y-2">

                <!-- DASHBOARD -->
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    Dashboard

                </a>

                <!-- PENGELOLAAN PENGADUAN -->
                <a href="{{ route('admin.pengaduan.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengaduan.index') || request()->routeIs('admin.pengaduan.show') ? 'nav-active' : '' }}">

                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>

                    Pengelolaan Pengaduan

                    @if(isset($jumlahMenungguAdmin) && $jumlahMenungguAdmin > 0)
                        <span class="ml-auto bg-amber-400 text-green-950 text-[10px] px-2 py-1 rounded-md font-extrabold">
                            {{ $jumlahMenungguAdmin }}
                        </span>
                    @endif

                </a>

                <!-- PENGELOLAAN PENGGUNA -->
                <a href="{{ route('admin.pengguna.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengguna.*') ? 'nav-active' : '' }}">

                    <i data-lucide="users" class="w-5 h-5"></i>
                    Pengelolaan Pengguna

                </a>

            </div>

            <!-- SYSTEM INFORMATION -->
            <div class="mt-9">

                <p class="nav-label">SYSTEM INFORMATION</p>

                <div class="space-y-2">

                    <!-- AKTIVITAS SISTEM -->
                    <a href="{{ route('admin.aktivitas.index') }}"
                       class="nav-item {{ request()->routeIs('admin.aktivitas.*') ? 'nav-active' : '' }}">

                        <i data-lucide="activity" class="w-5 h-5"></i>
                        Aktivitas Sistem

                    </a>

                    <!-- DATA LAPORAN -->
                    <a href="{{ route('admin.laporan.index') }}"
                       class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'nav-active' : '' }}">

                        <i data-lucide="database" class="w-5 h-5"></i>
                        Data Laporan

                    </a>

                </div>

            </div>

        </nav>

        <!-- SIDEBAR FOOTER -->
        <div class="p-4">

            <div class="rounded-xl bg-green-900/50 border border-green-700/40 p-4 mb-4">

                <div class="flex items-center gap-2 text-green-300">

                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>

                    <span class="text-[10px] font-bold tracking-wider">
                        SYSTEM OPERATIONAL
                    </span>

                </div>

                <p class="text-[11px] text-green-100/70 mt-2 leading-relaxed">
                    Sistem Palopo GreenCare berjalan dan siap digunakan.
                </p>

            </div>

        </div>

    </aside>

    <div id="overlay" class="mobile-overlay"></div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- HEADER -->
        <header class="admin-header sticky top-0 z-30">

            <div class="px-5 md:px-8 py-4 flex items-center justify-between gap-4">

                <div class="flex items-center gap-3">

                    <button id="openSidebar"
                        class="lg:hidden p-2 rounded-lg bg-green-50 text-green-800"
                        aria-expanded="false">

                        <i data-lucide="menu" class="w-5 h-5"></i>

                    </button>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold tracking-wider uppercase">
                            Palopo GreenCare / Administration
                        </p>

                        <h2 class="text-lg font-extrabold text-gray-900 mt-1">
                            Control Center
                        </h2>
                    </div>

                </div>

                <div class="flex items-center gap-4">

                    <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg bg-green-50 text-green-800">

                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>

                        <span class="text-[10px] font-bold">
                            ONLINE
                        </span>

                    </div>

                    <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

                    <div class="flex items-center gap-3">

                        <div class="text-right hidden sm:block">

                            <p class="text-xs font-extrabold text-gray-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-[10px] text-gray-400 mt-1">
                                Administrator
                            </p>

                        </div>

                        <div class="relative">

                            <details class="relative">

                                <summary class="list-none cursor-pointer flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-xl bg-green-100 border border-green-200 text-green-800 flex items-center justify-center font-extrabold">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>

                                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>

                                </summary>

                                <div class="absolute right-0 top-14 w-56 bg-white border border-gray-100 rounded-xl shadow-xl py-2 z-50">

                                    <div class="px-4 py-3 border-b border-gray-100">

                                        <p class="text-xs font-extrabold text-gray-800">
                                            {{ auth()->user()->name }}
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-1">
                                            Administrator
                                        </p>

                                    </div>

                                    <a href="{{ route('admin.profil.index', ['return_to' => url()->full()]) }}"
                                       class="flex items-center gap-3 px-4 py-3 text-xs font-semibold text-gray-700 hover:bg-green-50 hover:text-green-800 transition">

                                        <i data-lucide="user-round" class="w-4 h-4"></i>
                                        Lihat Profil

                                    </a>

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                            class="w-full flex items-center gap-3 px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50 transition">

                                            <i data-lucide="log-out" class="w-4 h-4"></i>
                                            Keluar dari Sistem

                                        </button>

                                    </form>

                                </div>

                            </details>

                        </div>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="p-4 md:p-7 xl:p-9">

            <!-- HEADER DASHBOARD -->
            <section class="w-full mb-8">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                    <div class="flex-1 min-w-0">

                        <div class="flex items-center gap-2 mb-5">

                            <i data-lucide="shield-check" class="w-4 h-4 text-green-700"></i>

                            <p class="text-xs font-extrabold tracking-widest uppercase text-green-700">
                                ADMINISTRASI OVERVIEW
                            </p>

                        </div>

                        <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                            Pusat Kendali Administrator
                        </h1>

                        <p class="text-sm md:text-base text-gray-500 mt-3">
                            Pantau, evaluasi, dan kelola seluruh aktivitas pelayanan lingkungan.
                        </p>

                    </div>

                    <!-- TANGGAL SISTEM -->
                    <div class="flex justify-start md:justify-end flex-shrink-0">

                        <div class="bg-white border border-gray-200 rounded-2xl px-6 py-4 min-w-[190px]">

                            <p class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
                                Tanggal Sistem
                            </p>

                            <p class="text-sm font-bold text-gray-900 mt-2 whitespace-nowrap">
                                {{ now()->translatedFormat('d F Y') }}
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            <!-- ALERT / PRIORITY -->
            @if($menunggu > 0)

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 mb-7">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        </div>

                        <div>
                            <p class="text-sm font-extrabold text-amber-900">
                                Perhatian: Ada {{ $menunggu }} pengaduan menunggu
                            </p>

                            <p class="text-xs text-amber-800/70 mt-1">
                                Periksa laporan masyarakat dan lakukan tindak lanjut.
                            </p>
                        </div>

                    </div>

                    <!-- PERUBAHAN: MENUJU HALAMAN KHUSUS PENGADUAN MENUNGGU -->
                    <a href="{{ route('admin.pengaduan.menunggu') }}"
                       class="text-xs font-extrabold text-amber-800 hover:underline whitespace-nowrap">

                        Tinjau Sekarang →

                    </a>

                </div>

            @else

                <div class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl px-5 py-4 mb-7">

                    <i data-lucide="check-circle" class="w-5 h-5 text-green-700"></i>

                    <p class="text-sm font-bold text-green-800">
                        Tidak ada pengaduan yang menunggu tindak lanjut.
                    </p>

                </div>

            @endif

            <!-- KPI -->
            <section>

                <div class="flex items-center justify-between mb-5">

                    <div>
                        <h2 class="section-heading">
                            Ringkasan Operasional
                        </h2>

                        <p class="section-sub">
                            Indikator utama pengelolaan Palopo GreenCare
                        </p>
                    </div>

                    <span class="text-[10px] text-gray-400 font-semibold hidden sm:block">
                        DATA AKTUAL SISTEM
                    </span>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                    <!-- TOTAL PENGGUNA -->
                    <div class="kpi" style="--accent:#16804a;--soft:#e8f7ed">

                        <div class="flex items-center justify-between">

                            <p class="text-xs font-bold text-gray-500">
                                Total Pengguna
                            </p>

                            <div class="kpi-icon">
                                <i data-lucide="users" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <p class="kpi-value">
                            {{ $totalPengguna }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-2">
                            Akun masyarakat terdaftar
                        </p>

                    </div>

                    <!-- TOTAL LAPORAN -->
                    <div class="kpi" style="--accent:#3266c5;--soft:#eaf2ff">

                        <div class="flex items-center justify-between">

                            <p class="text-xs font-bold text-gray-500">
                                Total Laporan
                            </p>

                            <div class="kpi-icon">
                                <i data-lucide="files" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <p class="kpi-value">
                            {{ $totalPengaduan }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-2">
                            Semua laporan masuk
                        </p>

                    </div>

                    <!-- MENUNGGU -->
                    <div class="kpi" style="--accent:#c17b16;--soft:#fff4df">

                        <div class="flex items-center justify-between">

                            <p class="text-xs font-bold text-gray-500">
                                Menunggu
                            </p>

                            <div class="kpi-icon">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <p class="kpi-value text-amber-600">
                            {{ $menunggu }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-2">
                            Belum ditindaklanjuti
                        </p>

                    </div>

                    <!-- DIPROSES -->
                    <div class="kpi" style="--accent:#3266c5;--soft:#eaf2ff">

                        <div class="flex items-center justify-between">

                            <p class="text-xs font-bold text-gray-500">
                                Diproses
                            </p>

                            <div class="kpi-icon">
                                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <p class="kpi-value text-blue-600">
                            {{ $diproses }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-2">
                            Sedang ditindaklanjuti
                        </p>

                    </div>

                    <!-- SELESAI -->
                    <div class="kpi" style="--accent:#16804a;--soft:#e8f7ed">

                        <div class="flex items-center justify-between">

                            <p class="text-xs font-bold text-gray-500">
                                Selesai
                            </p>

                            <div class="kpi-icon">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <p class="kpi-value text-green-700">
                            {{ $selesai }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-2">
                            Laporan telah diselesaikan
                        </p>

                    </div>

                </div>

            </section>

            <!-- ANALYTICS -->
            <section id="analisis" class="grid grid-cols-1 xl:grid-cols-3 gap-5 mt-8">

                <!-- CHART -->
                <div class="panel p-6 xl:col-span-2">

                    <div class="flex items-start justify-between gap-3 mb-6">

                        <div>
                            <p class="text-[10px] font-extrabold tracking-widest text-green-700">
                                PERFORMANCE MONITORING
                            </p>

                            <h2 class="section-heading mt-2">
                                Analisis Status Pengaduan
                            </h2>

                            <p class="section-sub">
                                Distribusi laporan berdasarkan status penanganan.
                            </p>
                        </div>

                        <div class="p-3 rounded-xl bg-green-50 text-green-700">
                            <i data-lucide="chart-pie" class="w-5 h-5"></i>
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-5">

                        <div class="h-64 relative">
                            <canvas id="adminChart"></canvas>
                        </div>

                        <div class="space-y-5">

                            <!-- MENUNGGU -->
                            <div>

                                <div class="flex justify-between items-center mb-2">

                                    <span class="text-xs font-semibold text-gray-600">
                                        Menunggu
                                    </span>

                                    <span class="text-xs font-extrabold text-amber-600">
                                        {{ $waitingPercent }}%
                                    </span>

                                </div>

                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-400 rounded-full"
                                         style="width: {{ $waitingPercent }}%"></div>
                                </div>

                                <p class="text-[10px] text-gray-400 mt-2">
                                    {{ $menunggu }} laporan
                                </p>

                            </div>

                            <!-- DIPROSES -->
                            <div>

                                <div class="flex justify-between items-center mb-2">

                                    <span class="text-xs font-semibold text-gray-600">
                                        Diproses
                                    </span>

                                    <span class="text-xs font-extrabold text-blue-600">
                                        {{ $processingPercent }}%
                                    </span>

                                </div>

                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full"
                                         style="width: {{ $processingPercent }}%"></div>
                                </div>

                                <p class="text-[10px] text-gray-400 mt-2">
                                    {{ $diproses }} laporan
                                </p>

                            </div>

                            <!-- SELESAI -->
                            <div>

                                <div class="flex justify-between items-center mb-2">

                                    <span class="text-xs font-semibold text-gray-600">
                                        Selesai
                                    </span>

                                    <span class="text-xs font-extrabold text-green-600">
                                        {{ $completedPercent }}%
                                    </span>

                                </div>

                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full"
                                         style="width: {{ $completedPercent }}%"></div>
                                </div>

                                <p class="text-[10px] text-gray-400 mt-2">
                                    {{ $selesai }} laporan
                                </p>

                            </div>

                            <div class="border-t border-gray-100 pt-4 flex justify-between items-center">

                                <span class="text-xs text-gray-500 font-semibold">
                                    Total Pengaduan
                                </span>

                                <span class="text-xl font-extrabold text-green-800">
                                    {{ $totalPengaduan }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- OPERATIONAL SUMMARY -->
                <div class="panel p-6">

                    <p class="text-[10px] font-extrabold tracking-widest text-green-700">
                        OPERATIONAL OVERVIEW
                    </p>

                    <h2 class="section-heading mt-2">
                        Kondisi Sistem
                    </h2>

                    <p class="section-sub mb-6">
                        Ringkasan kondisi layanan saat ini.
                    </p>

                    <div class="space-y-4">

                        <!-- REGISTRASI -->
                        <div class="p-4 bg-green-50 rounded-xl border border-green-100">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 bg-green-100 text-green-700 rounded-xl flex items-center justify-center">
                                    <i data-lucide="users" class="w-5 h-5"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-gray-700">
                                        Registrasi Pengguna
                                    </p>

                                    <p class="text-[10px] text-green-700 mt-1">
                                        Data pengguna tersedia
                                    </p>
                                </div>

                            </div>

                        </div>

                        <!-- LAYANAN -->
                        <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center">
                                    <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-gray-700">
                                        Layanan Pengaduan
                                    </p>

                                    <p class="text-[10px] text-blue-700 mt-1">
                                        {{ $totalPengaduan }} laporan tercatat
                                    </p>
                                </div>

                            </div>

                        </div>

                        <!-- ANTREAN -->
                        <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center">
                                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold text-gray-700">
                                        Antrean Penanganan
                                    </p>

                                    <p class="text-[10px] text-amber-700 mt-1">
                                        {{ $menunggu }} laporan menunggu
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- TOMBOL PANEL PENGADUAN TETAP KE HALAMAN LAMA -->
                    <a href="{{ route('admin.pengaduan.index') }}"
                       class="mt-5 w-full flex justify-center items-center gap-2 bg-green-800 hover:bg-green-900 text-white rounded-xl py-3 text-xs font-bold transition">

                        Buka Panel Pengaduan

                        <i data-lucide="arrow-right" class="w-4 h-4"></i>

                    </a>

                </div>

            </section>

            <!-- RECENT REPORT TABLE -->
            <section id="pengaduan" class="mt-9">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">

                    <div>

                        <p class="text-[10px] font-extrabold tracking-widest text-green-700">
                            REPORT MANAGEMENT
                        </p>

                        <h2 class="section-heading mt-2">
                            Monitoring Pengaduan
                        </h2>

                        <p class="section-sub">
                            Daftar laporan masyarakat yang masuk ke sistem.
                        </p>

                    </div>

                    <a href="{{ route('admin.pengaduan.index') }}"
                       class="flex items-center gap-2 text-xs font-extrabold text-green-700 hover:text-green-900">

                        Lihat Seluruh Data

                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>

                    </a>

                </div>

                <div class="panel overflow-hidden">

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[850px] text-left">

                            <thead class="bg-[#f6f8f6]">

                                <tr class="text-[10px] uppercase tracking-wider text-gray-500">

                                    <th class="px-6 py-4 font-extrabold">ID</th>
                                    <th class="px-6 py-4 font-extrabold">Informasi Laporan</th>
                                    <th class="px-6 py-4 font-extrabold">Kategori</th>
                                    <th class="px-6 py-4 font-extrabold">Lokasi</th>
                                    <th class="px-6 py-4 font-extrabold">Tanggal</th>
                                    <th class="px-6 py-4 font-extrabold">Status</th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse($pengaduanTerbaru as $item)

                                    <tr class="table-row transition cursor-pointer hover:bg-green-50"
                                        onclick="window.location.href='{{ route('admin.pengaduan.show', ['pengaduan' => $item->id, 'from' => 'dashboard']) }}'"
                                        title="Klik untuk melihat detail pengaduan #{{ $item->id }}">

                                        <td class="px-6 py-5 text-xs font-bold text-gray-400">
                                            #{{ $item->id }}
                                        </td>

                                        <td class="px-6 py-5">

                                            <p class="text-xs font-extrabold text-gray-800">
                                                {{ $item->judul }}
                                            </p>

                                            <p class="text-[10px] text-gray-400 mt-1">
                                                Pengaduan masyarakat
                                            </p>

                                        </td>

                                        <td class="px-6 py-5 text-xs text-gray-600">
                                            {{ ucfirst(str_replace('_', ' ', $item->kategori)) }}
                                        </td>

                                        <td class="px-6 py-5 text-xs text-gray-600">

                                            <div class="flex items-center gap-2">

                                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-green-700"></i>

                                                {{ $item->lokasi }}

                                            </div>

                                        </td>

                                        <td class="px-6 py-5 text-xs text-gray-500">
                                            {{ $item->created_at->format('d M Y') }}
                                        </td>

                                        <td class="px-6 py-5">

                                            @if($item->status === 'menunggu')

                                                <span class="badge-status waiting">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span>
                                                    Menunggu
                                                </span>

                                            @elseif($item->status === 'diproses')

                                                <span class="badge-status processing">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2"></span>
                                                    Diproses
                                                </span>

                                            @elseif($item->status === 'selesai')

                                                <span class="badge-status completed">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span>
                                                    Selesai
                                                </span>

                                            @else

                                                <span class="badge-status bg-gray-100 text-gray-600">
                                                    {{ ucfirst($item->status) }}
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="px-6 py-14 text-center">

                                            <i data-lucide="inbox" class="w-10 h-10 text-gray-300 mx-auto"></i>

                                            <p class="text-sm font-bold text-gray-600 mt-3">
                                                Belum ada laporan
                                            </p>

                                            <p class="text-xs text-gray-400 mt-1">
                                                Data pengaduan akan tampil di sini.
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/60">

                        <p class="text-[10px] text-gray-400">
                            Menampilkan data pengaduan terbaru Palopo GreenCare.
                        </p>

                    </div>

                </div>

            </section>

            <!-- USER MANAGEMENT SUMMARY -->
            <section id="pengguna" class="mt-9">

                <div class="mb-5">

                    <p class="text-[10px] font-extrabold tracking-widest text-green-700">
                        USER MANAGEMENT
                    </p>

                    <h2 class="section-heading mt-2">
                        Manajemen Pengguna
                    </h2>

                    <p class="section-sub">
                        Ringkasan data akun masyarakat yang terdaftar.
                    </p>

                </div>

                <div class="panel p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-700 flex items-center justify-center">
                            <i data-lucide="users-round" class="w-7 h-7"></i>
                        </div>

                        <div>

                            <h3 class="font-extrabold text-gray-800">
                                Total Akun Masyarakat
                            </h3>

                            <p class="text-xs text-gray-400 mt-1">
                                Jumlah pengguna yang telah terdaftar dalam sistem.
                            </p>

                        </div>

                    </div>

                    <div class="bg-green-50 border border-green-100 px-7 py-4 rounded-xl text-center">

                        <p class="text-[10px] text-green-700 font-extrabold tracking-widest">
                            REGISTERED USERS
                        </p>

                        <p class="text-3xl font-extrabold text-green-800 mt-1">
                            {{ $totalPengguna }}
                        </p>

                    </div>

                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-12 pt-6 border-t border-gray-200">

                <div class="flex flex-col sm:flex-row justify-between items-center gap-3">

                    <p class="text-[11px] text-gray-400">
                        © {{ date('Y') }} Palopo GreenCare Administration System.
                    </p>

                    <div class="flex items-center gap-2 text-[11px] text-green-700 font-bold">

                        <i data-lucide="shield-check" class="w-4 h-4"></i>

                        Administrator Workspace

                    </div>

                </div>

            </footer>

        </main>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    lucide.createIcons();

    // ADMIN ANALYTICS CHART
    const chartElement = document.getElementById('adminChart');

    if (chartElement && window.Chart) {

        const waiting = {{ (int) $menunggu }};
        const processing = {{ (int) $diproses }};
        const completed = {{ (int) $selesai }};

        new Chart(chartElement, {

            type: 'doughnut',

            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai'],

                datasets: [{
                    data: [waiting, processing, completed],

                    backgroundColor: [
                        '#eab44c',
                        '#4b83d5',
                        '#26975d'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 5,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '73%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#153d2c',
                        padding: 12,
                        cornerRadius: 8
                    }
                }
            },

            plugins: [{
                id: 'chartCenter',

                afterDraw(chart) {

                    const {ctx, chartArea} = chart;

                    if (!chartArea) return;

                    const x = (chartArea.left + chartArea.right) / 2;
                    const y = (chartArea.top + chartArea.bottom) / 2;

                    const total = waiting + processing + completed;

                    ctx.save();

                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';

                    ctx.fillStyle = '#193c2a';
                    ctx.font = 'bold 30px Segoe UI';
                    ctx.fillText(total, x, y - 8);

                    ctx.fillStyle = '#94a39a';
                    ctx.font = '11px Segoe UI';
                    ctx.fillText('Total Laporan', x, y + 17);

                    ctx.restore();

                }
            }]

        });

    }

    // MOBILE SIDEBAR
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const open = document.getElementById('openSidebar');
    const close = document.getElementById('closeSidebar');

    function closeSidebar() {

        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';

        if (open) {
            open.setAttribute('aria-expanded', 'false');
        }

    }

    function openSidebar() {

        sidebar.classList.add('open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';

        if (open) {
            open.setAttribute('aria-expanded', 'true');
        }

    }

    if (open) {
        open.addEventListener('click', openSidebar);
    }

    if (close) {
        close.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    sidebar.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });

});
</script>

</body>
</html>
