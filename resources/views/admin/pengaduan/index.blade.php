<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengelolaan Pengaduan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f7f3;
        }

        /* =====================================
           SIDEBAR ADMINISTRATOR
        ===================================== */

        .sidebar {
            width: 290px;
            min-width: 290px;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #153d2c;
            color: #ffffff;
            border-right: 1px solid rgba(255,255,255,.08);
            transition: transform .3s ease;
        }

        .sidebar-brand {
            border-bottom: 1px solid rgba(255,255,255,.10);
        }

        .sidebar-card {
            background: rgba(255,255,255,.055);
            border: 1px solid rgba(255,255,255,.12);
        }

        .operational-card {
            background: #164a32;
            border: 1px solid #216b43;
        }

        .nav-item {
            display: flex !important;
            align-items: center !important;
            gap: 13px !important;
            width: 100%;
            min-height: 52px;
            padding: 13px 15px !important;
            color: #c3d5ca !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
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
            color: white !important;
        }

        .nav-item.nav-active {
            color: white !important;
            background: #23734b !important;
            box-shadow: inset 3px 0 #8de0a9;
        }

        .nav-label {
            display: block;
            color: #83a895;
            font-size: 10px !important;
            font-weight: 800 !important;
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

        .logout-button {
            color: #fecaca;
        }

        .logout-button:hover {
            background: rgba(239,68,68,.12);
        }

        /* =====================================
           OVERLAY SIDEBAR
        ===================================== */

        .sidebar-overlay {
            display: none;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main-content {
            width: calc(100% - 290px);
            min-width: 0;
            margin-left: 290px;
            background: #f3f7f3;
        }

        /* =====================================
           HEADER
        ===================================== */

        .main-header {
            background: #ffffff;
            border-bottom: 1px solid #e3ebe4;
        }

        /* =====================================
           HERO SECTION - GLOBAL STANDARD
        ===================================== */

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            min-height: 255px;
            padding: 28px 36px;
            box-sizing: border-box;

            display: flex;
            align-items: flex-start;

            background: linear-gradient(
                110deg,
                #14532d,
                #166534 55%,
                #15803d
            );

            border: 1px solid #166534;
            border-radius: 28px;
            box-shadow: 0 12px 30px rgba(20,83,45,.12);
        }

        /* ORNAMEN ABSTRAK */

        .hero-section::before {
            content: "";
            position: absolute;
            z-index: 0;
            width: 570px;
            height: 570px;
            right: -110px;
            top: -285px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.15);

            box-shadow:
                0 0 0 38px rgba(255,255,255,.025),
                0 0 0 76px rgba(255,255,255,.035),
                0 0 0 114px rgba(255,255,255,.025),
                0 0 0 152px rgba(255,255,255,.018);

            pointer-events: none;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            z-index: 0;
            width: 650px;
            height: 650px;
            right: -250px;
            top: -100px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.13);

            box-shadow:
                0 0 0 42px rgba(255,255,255,.025),
                0 0 0 84px rgba(255,255,255,.035),
                0 0 0 126px rgba(255,255,255,.02);

            pointer-events: none;
        }

        /* KONTEN HERO */

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 780px;
        }

        /* LABEL HERO */

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            color: #166534;
            border: 1px solid #dcfce7;
            border-radius: 999px;
            padding: 7px 13px;
            margin-bottom: 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .2px;
            box-shadow: 0 2px 6px rgba(0,0,0,.04);
        }

        /* JUDUL DAN DESKRIPSI HERO */

        .hero-section h1 {
            color: #ffffff;
            position: relative;
        }

        .hero-section h1 span {
            color: #bbf7d0;
        }

        .hero-section p {
            color: #e1f4e6;
            position: relative;
        }

        /* =====================================
           STATISTIK
        ===================================== */

        .stat-card {
            min-width: 0;
            background: #ffffff;
            border: 1px solid #e5eee6;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(22,61,39,.045);
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(22,61,39,.09);
        }

        .status-menunggu {
            background: #fff7e6;
            color: #c47a00;
        }

        .status-diproses {
            background: #eff6ff;
            color: #2563eb;
        }

        .status-selesai {
            background: #ecfdf5;
            color: #059669;
        }

        /* =====================================
           FILTER DAN TABEL
        ===================================== */

        .filter-card,
        .table-card {
            background: #ffffff;
            border: 1px solid #e5eee6;
            border-radius: 24px;
            box-shadow: 0 5px 20px rgba(22,61,39,.035);
        }

        .table-card {
            overflow: hidden;
        }

        main h2,
        main h3 {
            letter-spacing: -.025em;
        }

        /* =====================================
           RESPONSIVE TABLET DAN MOBILE
        ===================================== */

        @media (max-width: 1023px) {
            .sidebar {
                width: min(290px, 85vw);
                min-width: 0;
                transform: translateX(-105%);
                box-shadow: none;
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 10px 0 35px rgba(0,0,0,.2);
            }

            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(10,30,19,.65);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: .3s ease;
            }

            .sidebar-overlay.overlay-open {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            body.sidebar-active {
                overflow: hidden;
            }
        }

        @media (max-width: 639px) {
            .main-header {
                padding: 16px !important;
            }

            main {
                padding: 18px !important;
            }

            .stat-card {
                padding: 20px;
            }

            .hero-section {
                min-height: 0;
                padding: 24px 20px !important;
                border-radius: 22px;
            }

            .hero-section::before {
                right: -340px;
            }

            .hero-section::after {
                right: -420px;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-section h1 {
                font-size: 27px;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .filter-card {
                padding: 18px !important;
            }

            .table-heading {
                padding: 18px !important;
            }

            .breadcrumb {
                flex-wrap: wrap;
                font-size: 12px;
            }

            .filter-buttons button,
            .filter-buttons a {
                flex: 1 1 100%;
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            .header-title {
                font-size: 17px !important;
            }

            .header-description {
                font-size: 11px !important;
            }

            .hero-section h1 {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen">

<div class="min-h-screen">

    <!-- =====================================
         SIDEBAR ADMINISTRATOR
    ====================================== -->

    <aside id="adminSidebar" class="sidebar">

        <!-- BRAND -->
        <div class="sidebar-brand px-7 py-7 flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-green-900
                            text-green-300 flex items-center justify-center shrink-0">
                    <i data-lucide="leaf" class="w-7 h-7"></i>
                </div>

                <div>
                    <h1 class="font-extrabold text-white text-base">
                        Palopo GreenCare
                    </h1>

                    <p class="text-green-300 text-[11px] mt-1 tracking-wide">
                        ADMINISTRATION SYSTEM
                    </p>
                </div>

            </div>

            <button id="closeSidebar"
                type="button"
                class="lg:hidden p-2 rounded-lg hover:bg-white/10 text-white"
                aria-label="Tutup menu">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>

        </div>

        <!-- ACCESS LEVEL -->
        <div class="px-5 pt-7">

            <div class="sidebar-card rounded-2xl p-4 flex items-center gap-3">

                <div class="w-12 h-12 rounded-xl bg-green-800
                            flex items-center justify-center text-green-200 shrink-0">

                    <i data-lucide="shield-check" class="w-6 h-6"></i>

                </div>

                <div>
                    <p class="text-[10px] tracking-wider text-green-300 font-semibold">
                        ACCESS LEVEL
                    </p>

                    <p class="text-sm font-bold text-white mt-1">
                        System Administrator
                    </p>
                </div>

            </div>

        </div>

        <!-- NAVIGATION -->
        <nav class="px-4 mt-8 flex-1">

            <p class="nav-label">MAIN WORKSPACE</p>

            <div class="space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    Dashboard

                </a>

                <a href="{{ route('admin.pengaduan.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengaduan.*') ? 'nav-active' : '' }}">

                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    Pengelolaan Pengaduan

                    @if(isset($menunggu) && $menunggu > 0)
                        <span class="ml-auto bg-amber-400 text-green-950 text-[10px] px-2 py-1 rounded-md font-extrabold">
                            {{ $menunggu }}
                        </span>
                    @endif

                </a>

                <a href="{{ route('admin.pengguna.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengguna.*') ? 'nav-active' : '' }}">

                    <i data-lucide="users" class="w-5 h-5"></i>
                    Pengelolaan Pengguna

                </a>

            </div>

            <div class="mt-9">

                <p class="nav-label">SYSTEM INFORMATION</p>

                <div class="space-y-2">

                    <a href="{{ route('admin.aktivitas.index') }}"
                       class="nav-item {{ request()->routeIs('admin.aktivitas.*') ? 'nav-active' : '' }}">

                        <i data-lucide="activity" class="w-5 h-5"></i>
                        Aktivitas Sistem

                    </a>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'nav-active' : '' }}">

                        <i data-lucide="database" class="w-5 h-5"></i>
                        Data Laporan

                    </a>

                </div>

            </div>

        </nav>

        <!-- BOTTOM SIDEBAR -->
        <div class="px-[18px] pb-5 pt-8 mt-auto">

            <div class="operational-card rounded-2xl p-4 mb-5">

                <div class="flex items-center gap-2 mb-3">

                    <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>

                    <p class="text-[11px] font-extrabold tracking-wide text-green-300">
                        SYSTEM OPERATIONAL
                    </p>

                </div>

                <p class="text-xs leading-relaxed text-green-100/75">
                    Sistem Palopo GreenCare berjalan dan siap digunakan.
                </p>

            </div>

        </div>

    </aside>

    <!-- OVERLAY -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- =====================================
         MAIN CONTENT
    ====================================== -->

    <div class="main-content">

        <!-- HEADER -->
        <header class="main-header relative z-30 px-5 md:px-10 py-5">

            <div class="flex items-center justify-between gap-4">

                <div class="flex items-center gap-3 min-w-0">

                    <button id="openSidebar"
                        type="button"
                        class="lg:hidden w-11 h-11 shrink-0
                               flex items-center justify-center
                               rounded-xl border border-gray-200
                               text-gray-700 hover:bg-green-50 transition"
                        aria-label="Buka menu navigasi"
                        aria-controls="adminSidebar"
                        aria-expanded="false">

                        <i data-lucide="menu" class="w-6 h-6"></i>

                    </button>

                    <div class="min-w-0">

                        <p class="text-xs text-gray-400 uppercase tracking-wide">
                            PALOPO GREENCARE / ADMINISTRATOR
                        </p>

                        <h2 class="text-xl md:text-2xl font-extrabold
                                   text-gray-900 mt-2">
                            Pengelolaan Pengaduan
                        </h2>

                        <p class="text-xs md:text-sm text-gray-400 mt-1">
                            Kelola seluruh laporan lingkungan masyarakat Kota Palopo.
                        </p>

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

        <!-- =====================================
             PAGE CONTENT
        ====================================== -->

        <main class="p-4 sm:p-6 md:p-8 lg:p-10">

            <!-- BREADCRUMB -->
            <div class="breadcrumb flex items-center gap-2 text-sm mb-7">

                <a href="{{ route('admin.dashboard') }}"
                   class="text-gray-400 hover:text-green-700">
                    Dashboard
                </a>

                <i data-lucide="chevron-right"
                   class="w-4 h-4 text-gray-400"></i>

                <span class="text-green-800 font-semibold">
                    Pengelolaan Pengaduan
                </span>

            </div>

            <!-- HERO -->
<section class="hero-section">
    <div class="hero-content">

        <div class="inline-flex items-center gap-2
                    bg-white px-4 py-2 rounded-full
                    text-green-800 text-xs font-bold mb-5">

            <i data-lucide="file-text" class="w-4 h-4"></i>
            PENGELOLAAN PENGGUNA

        </div>

        <h1 class="text-3xl md:text-4xl font-extrabold
                   leading-tight text-white">

            Pantau dan Kelola
            <span class="text-green-200">
                Pengaduan Masyarakat
            </span>

        </h1>

        <p class="text-sm md:text-base mt-4 leading-relaxed
                  text-green-100">

           Kelola laporan permasalahan lingkungan, pantau proses penanganan, dan pastikan setiap pengaduan mendapatkan tindak lanjut



        </p>

    </div>
</section>

</section>

            <!-- STATISTIK -->
            <section class="mt-9">

                <div class="mb-5">

                    <p class="text-xs font-bold tracking-widest text-green-700 uppercase">
                        RINGKASAN PENGADUAN
                    </p>

                    <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
                        Statistik Pengaduan
                    </h2>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <!-- TOTAL -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-center">

                            <span class="text-sm text-gray-500">
                                Total Pengaduan
                            </span>

                            <div class="w-11 h-11 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
                                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <h3 class="text-3xl font-extrabold text-green-700 mt-4">
                            {{ $totalPengaduan }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Semua laporan masyarakat
                        </p>

                    </div>

                    <!-- MENUNGGU -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-center">

                            <span class="text-sm text-gray-500">
                                Menunggu
                            </span>

                            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <h3 class="text-3xl font-extrabold text-amber-600 mt-4">
                            {{ $menunggu }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Belum ditindaklanjuti
                        </p>

                    </div>

                    <!-- DIPROSES -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-center">

                            <span class="text-sm text-gray-500">
                                Diproses
                            </span>

                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <h3 class="text-3xl font-extrabold text-blue-600 mt-4">
                            {{ $diproses }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Sedang ditangani
                        </p>

                    </div>

                    <!-- SELESAI -->
                    <div class="stat-card p-6">

                        <div class="flex justify-between items-center">

                            <span class="text-sm text-gray-500">
                                Selesai
                            </span>

                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="circle-check" class="w-5 h-5"></i>
                            </div>

                        </div>

                        <h3 class="text-3xl font-extrabold text-emerald-600 mt-4">
                            {{ $selesai }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Berhasil diselesaikan
                        </p>

                    </div>

                </div>

            </section>

            <!-- DAFTAR PENGADUAN -->
            <section class="mt-10">

                <div class="mb-6">

                    <p class="text-xs font-bold tracking-widest text-green-700 uppercase">
                        DATA MASYARAKAT
                    </p>

                    <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
                        Daftar Pengaduan
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        Cari dan periksa laporan yang masuk ke sistem.
                    </p>

                </div>

                <!-- PESAN SUKSES -->
                @if(session('success'))

                    <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 flex items-center gap-3">

                        <i data-lucide="circle-check" class="w-5 h-5"></i>

                        {{ session('success') }}

                    </div>

                @endif

                <!-- FILTER -->
                <div class="filter-card p-5 md:p-6 mb-6">

                    <form action="{{ route('admin.pengaduan.index') }}" method="GET">

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                            <!-- SEARCH -->
                            <div class="xl:col-span-2">

                                <label class="text-xs font-bold text-gray-600 mb-2 block">
                                    Cari Pengaduan
                                </label>

                                <div class="relative">

                                    <i data-lucide="search"
                                       class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                                    <input type="text"
                                           name="search"
                                           value="{{ request('search') }}"
                                           placeholder="Judul, lokasi, kategori, nama pelapor..."
                                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100 text-sm">

                                </div>

                            </div>

                            <!-- STATUS -->
                            <div>

                                <label class="text-xs font-bold text-gray-600 mb-2 block">
                                    Filter Status
                                </label>

                                <select name="status"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-500 text-sm bg-white">

                                    <option value="">Semua Status</option>

                                    <option value="menunggu"
                                        {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="diproses"
                                        {{ request('status') == 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="selesai"
                                        {{ request('status') == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                </select>

                            </div>

                           
<!-- KATEGORI -->
<div>

    <label class="text-xs font-bold text-gray-600 mb-2 block">
        Filter Kategori
    </label>

    <select name="kategori_id"
            class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-500 text-sm bg-white">

        <option value="">Semua Kategori</option>

        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                {{ (string) request('kategori_id') === (string) $kategori->id ? 'selected' : '' }}>
                {{ $kategori->name }}
            </option>
        @endforeach

    </select>

</div>


                        <!-- BUTTON FILTER -->
                        <div class="filter-buttons flex flex-wrap gap-3 mt-5">

                            <button type="submit"
                                    class="px-6 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold flex items-center gap-2 transition">

                                <i data-lucide="search" class="w-4 h-4"></i>
                                Terapkan Filter

                            </button>

                            <a href="{{ route('admin.pengaduan.index') }}"
                               class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold flex items-center gap-2 transition">

                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                Reset

                            </a>

                        </div>

                    </form>

                </div>

                <!-- TABLE -->
                <div class="table-card">

                    <!-- TABLE HEADER -->
                    <div class="table-heading p-6 border-b border-gray-100 flex justify-between items-center gap-3">

                        <div class="min-w-0">

                            <h3 class="font-extrabold text-gray-900 text-lg">
                                Seluruh Laporan
                            </h3>

                            <p class="text-xs text-gray-400 mt-1">
                                Total hasil: {{ $pengaduans->total() }} pengaduan
                            </p>

                        </div>

                        <div class="hidden sm:flex items-center gap-2 text-xs text-green-700 bg-green-50 px-3 py-2 rounded-full shrink-0">

                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            Data Sistem

                        </div>

                    </div>

                    <!-- TABLE SCROLL -->
                    <div class="overflow-x-auto w-full">

                        <table class="w-full min-w-[1050px] text-left">

                            <thead class="bg-[#f3f7f3]">

                                <tr class="text-xs text-gray-500">

                                    <th class="px-6 py-5 font-semibold">ID</th>

                                    <th class="px-6 py-5 font-semibold">
                                        Pengaduan
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Pelapor
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Kategori
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Lokasi
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Tanggal
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Status
                                    </th>

                                    <th class="px-6 py-5 font-semibold">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse($pengaduans as $item)

                                    <tr class="hover:bg-green-50/40 transition">

                                        <!-- ID -->
                                        <td class="px-6 py-5 text-sm font-semibold text-gray-500">
                                            #{{ $item->id }}
                                        </td>

                                        <!-- PENGADUAN -->
                                        <td class="px-6 py-5 min-w-[200px]">

                                            <p class="font-bold text-sm text-gray-900">
                                                {{ $item->judul }}
                                            </p>

                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 55) }}
                                            </p>

                                        </td>

                                        <!-- PELAPOR -->
                                        <td class="px-6 py-5 min-w-[150px]">

                                            <p class="text-sm font-semibold text-gray-700">
                                                {{ $item->masyarakat?->name ?? 'Pengguna tidak tersedia' }}
                                            </p>

                                            <p class="text-xs text-gray-400 mt-1">
                                                Masyarakat
                                            </p>

                                        </td>

                                        
<!-- KATEGORI MASTER -->
<td class="px-6 py-5 text-sm text-gray-600">
    {{ $item->kategoriMaster?->name ?? $item->kategori ?? '-' }}
</td>


                                        <!-- LOKASI -->
                                        <td class="px-6 py-5 text-sm text-gray-600 min-w-[150px]">
                                            {{ $item->lokasi }}
                                        </td>

                                        <!-- TANGGAL -->
                                        <td class="px-6 py-5 text-sm text-gray-500 whitespace-nowrap">
                                            {{ $item->created_at->format('d/m/Y') }}
                                        </td>

                                        <!-- STATUS -->
                                        <td class="px-6 py-5 whitespace-nowrap">

                                            @if($item->status === 'menunggu')

                                                <span class="status-menunggu px-3 py-1.5 rounded-full text-xs font-bold">
                                                    Menunggu
                                                </span>

                                            @elseif($item->status === 'diproses')

                                                <span class="status-diproses px-3 py-1.5 rounded-full text-xs font-bold">
                                                    Diproses
                                                </span>

                                            @elseif($item->status === 'selesai')

                                                <span class="status-selesai px-3 py-1.5 rounded-full text-xs font-bold">
                                                    Selesai
                                                </span>

                                            @else

                                                <span class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full text-xs font-bold">
                                                    {{ ucfirst($item->status) }}
                                                </span>

                                            @endif

                                        </td>

                                      
<!-- AKSI -->
<td class="px-6 py-5">

    <div class="flex items-center gap-2">

        <!-- TOMBOL DETAIL -->
        <a href="{{ route('admin.pengaduan.show', $item->id) }}"
           class="inline-flex items-center gap-2 bg-green-50 hover:bg-green-100 text-green-800 px-4 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition">

            <i data-lucide="eye" class="w-4 h-4"></i>
            Detail

        </a>

        <!-- TOMBOL HAPUS -->
        <form action="{{ route('admin.pengaduan.destroy', $item->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition">

                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Hapus

            </button>

        </form>

    </div>

</td>


                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="8" class="px-6 py-16 text-center">

                                            <div class="flex flex-col items-center text-gray-400">

                                                <i data-lucide="inbox" class="w-14 h-14 mb-4"></i>

                                                <p class="font-bold text-gray-600">
                                                    Tidak ada pengaduan ditemukan
                                                </p>

                                                <p class="text-xs mt-2">
                                                    Coba ubah kata kunci atau filter pencarian.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- MOBILE TABLE INFO -->
                    <p class="px-5 py-3 text-xs text-gray-400 sm:hidden">
                        Geser tabel ke samping untuk melihat seluruh data.
                    </p>

                    <!-- PAGINATION -->
                    @if($pengaduans->hasPages())

                        <div class="p-5 md:p-6 border-t border-gray-100 overflow-x-auto">
                            {{ $pengaduans->links() }}
                        </div>

                    @endif

                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-10 pt-6 pb-5 border-t border-gray-200">

                <div class="flex flex-col sm:flex-row justify-between gap-3">

                    <p class="text-xs text-gray-400">
                        © {{ date('Y') }} Palopo GreenCare.
                        All rights reserved.
                    </p>

                    <p class="text-xs text-green-700 font-semibold">
                        Environmental Care System
                    </p>

                </div>

            </footer>

        </main>

    </div>

</div>

<!-- =====================================
     JAVASCRIPT SIDEBAR
====================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    lucide.createIcons();

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {

        if (!sidebar || !overlay) return;

        sidebar.classList.add('sidebar-open');
        overlay.classList.add('overlay-open');

        document.body.classList.add('sidebar-active');

        if (openButton) {
            openButton.setAttribute('aria-expanded', 'true');
        }

    }

    function closeSidebar() {

        if (!sidebar || !overlay) return;

        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('overlay-open');

        document.body.classList.remove('sidebar-active');

        if (openButton) {
            openButton.setAttribute('aria-expanded', 'false');
        }

    }

    if (openButton) {
        openButton.addEventListener('click', openSidebar);
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    if (sidebar) {

        sidebar.querySelectorAll('a').forEach(function (link) {

            link.addEventListener('click', function () {

                if (window.innerWidth < 1024) {
                    closeSidebar();
                }

            });

        });

    }

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeSidebar();
        }

    });

    window.addEventListener('resize', function () {

        if (window.innerWidth >= 1024) {
            closeSidebar();
        }

    });

});
</script>

</body>
</html>
