
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Laporan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f3f7f3;
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 293px;
            height: 100vh;
            z-index: 50;
            display: flex;
            flex-direction: column;
            background: #153d2c;
            color: white;
            overflow-y: auto;
            transition: .3s;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 52px;
            padding: 13px 16px;
            border-radius: 12px;
            color: #c9ded1;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .menu-link:hover {
            background: #20543c;
            color: white;
        }

        .menu-active {
            background: #24764f;
            color: white;
            border-left: 4px solid #86efac;
            padding-left: 12px;
        }

        .sidebar-label {
            color: #91b9a2;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .main-content {
            width: calc(100% - 293px);
            margin-left: 293px;
            min-height: 100vh;
        }

        .card {
            background: white;
            border: 1px solid #e5eee6;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(22,61,39,.045);
        }

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            min-height: 255px;
            padding: 28px 36px;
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

        .hero-section::before {
            content: "";
            position: absolute;
            z-index: 0;
            width: 570px;
            height: 570px;
            right: -110px;
            top: -285px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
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
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            box-shadow:
                0 0 0 42px rgba(255,255,255,.025),
                0 0 0 84px rgba(255,255,255,.035),
                0 0 0 126px rgba(255,255,255,.02);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 780px;
        }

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

        .hero-section h1 {
            color: #ffffff;
            position: relative;
            font-weight: 800;
        }

        .hero-section h1 span {
            color: #bbf7d0;
        }

        .hero-section p {
            color: #e1f4e6;
            position: relative;
        }

        .stat-card {
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .filter-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce8df;
            border-radius: 10px;
            outline: none;
            background: white;
        }

        .filter-input:focus {
            border-color: #16834b;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .overlay {
            display: none;
        }

        /* BADGE JENIS MODUL */

        .module-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .module-auth {
            background: #dcfce7;
            color: #15803d;
        }

        .module-pengaduan {
            background: #fee2e2;
            color: #dc2626;
        }

        .module-pengguna {
            background: #dbeafe;
            color: #2563eb;
        }

        .module-default {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* SIDEBAR NAVIGATION */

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

        @media(max-width:1023px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 60;
                width: 290px;
                min-width: 290px;
                height: 100dvh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform .3s ease;
            }

            .sidebar.sidebar-open,
            .sidebar.open {
                transform: translateX(0);
            }

            .main-content,
            .main {
                width: 100%;
                margin-left: 0 !important;
            }

            .overlay {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(0,0,0,.5);
            }

            .overlay.active {
                display: block;
            }
        }

        @media(max-width:640px) {
            .hero-section {
                min-height: 0;
                padding: 22px 20px;
                border-radius: 22px;
            }

            .hero-section::before {
                right: -62%;
                opacity: .7;
            }

            .hero-section::after {
                right: -35%;
            }

            .hero-section h1 {
                font-size: 27px;
                line-height: 1.3;
            }
        }
    </style>
</head>

<body>

<div id="overlay" class="overlay"></div>

<!-- SIDEBAR -->
<aside id="adminSidebar" class="sidebar">

    <div class="px-7 py-7 flex items-center gap-3 border-b border-white/10">

        <div class="w-12 h-12 rounded-2xl bg-green-900 text-green-300 flex items-center justify-center">
            <i data-lucide="leaf" class="w-7 h-7"></i>
        </div>

        <div class="flex-1">
            <h1 class="font-extrabold text-white">
                Palopo GreenCare
            </h1>

            <p class="text-green-300 text-[11px] mt-1">
                ADMINISTRATION SYSTEM
            </p>
        </div>

        <button id="closeSidebar" class="lg:hidden p-2">
            <i data-lucide="x"></i>
        </button>
    </div>

    <div class="px-5 pt-7">
        <div class="rounded-2xl p-4 flex items-center gap-3 bg-white/5 border border-white/10">

            <div class="w-12 h-12 rounded-xl bg-green-800 flex items-center justify-center text-green-200">
                <i data-lucide="shield-check"></i>
            </div>

            <div>
                <p class="text-[10px] tracking-wider text-green-300">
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

    <div class="px-[18px] pb-5 pt-8 mt-auto">

        <div class="rounded-2xl p-4 mb-5 bg-green-900/50 border border-green-700">

            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>

                <p class="text-[11px] font-extrabold text-green-300">
                    SYSTEM OPERATIONAL
                </p>
            </div>

            <p class="text-xs leading-relaxed text-green-100/75">
                Sistem Palopo GreenCare berjalan dan siap digunakan.
            </p>
        </div>

    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-100 px-5 md:px-9 py-5 flex items-center gap-4">

        <button id="openSidebar" class="lg:hidden p-2 rounded-lg bg-green-50 text-green-800">
            <i data-lucide="menu"></i>
        </button>

        <div class="flex-1">

            <p class="text-xs text-gray-400 uppercase tracking-wide">
                PALOPO GREENCARE / ADMINISTRATOR
            </p>

            <h2 class="font-extrabold text-gray-900 text-2xl mt-1">
                Data Laporan
            </h2>

            <p class="text-sm text-gray-400 mt-1 hidden md:block">
                Pantau, analisis, dan evaluasi laporan aktivitas sistem Palopo GreenCare.
            </p>

        </div>

        <div class="flex items-center gap-4">

            <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-lg bg-green-50 text-green-800">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-bold">ONLINE</span>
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

    </header>

    <div class="p-5 md:p-9 space-y-7">

        <!-- BREADCRUMB -->
        <nav class="flex items-center gap-3 text-sm" aria-label="Breadcrumb">

            <a href="{{ route('admin.dashboard') }}"
               class="text-gray-400 hover:text-green-700 transition">
                Dashboard
            </a>

            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

            <span class="font-semibold text-green-800">
                Data Laporan
            </span>

        </nav>

        <!-- HERO -->
        <section class="hero-section">

            <div class="hero-content">

                <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-full text-green-800 text-xs font-bold mb-5">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    DATA LAPORAN
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-white">
                    Pantau dan Kelola
                    <span class="text-green-200">
                        Data Laporan
                    </span>
                </h1>

                <p class="text-sm md:text-base mt-4 leading-relaxed text-green-100">
                    Pantau, analisis, dan evaluasi seluruh aktivitas sistem Palopo GreenCare melalui laporan yang tersusun berdasarkan periode waktu.
                </p>

            </div>

        </section>

        <!-- FILTER PERIODE -->
        <section class="card p-6">

            <div class="flex items-center gap-3 mb-6">

                <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center text-green-700">
                    <i data-lucide="calendar-days"></i>
                </div>

                <div>
                    <h3 class="font-bold text-gray-800">
                        Filter Periode Laporan
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Tentukan periode data yang ingin dianalisis.
                    </p>
                </div>

            </div>

            <form action="{{ route('admin.laporan.index') }}"
                  method="GET"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- PILIH PERIODE -->
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-2">
                        Periode
                    </label>

                    <select name="periode" id="periode" class="filter-input">

                        <option value="harian" {{ $periode == 'harian' ? 'selected' : '' }}>
                            Harian
                        </option>

                        <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>
                            Mingguan
                        </option>

                        <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>
                            Bulanan
                        </option>

                        <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>
                            Tahunan
                        </option>

                    </select>
                </div>

                <!-- FILTER HARIAN -->
                <div id="filterTanggal">
                    <label class="text-xs font-bold text-gray-600 block mb-2">
                        Tanggal
                    </label>

                    <input type="date"
                           name="tanggal"
                           value="{{ $tanggal }}"
                           class="filter-input">
                </div>

                <!-- FILTER MINGGUAN -->
<div id="filterMinggu" class="hidden md:col-span-2 grid grid-cols-2 gap-3">

    <div>
        <label class="text-xs font-bold text-gray-600 block mb-2">
            Bulan dan Tahun
        </label>

        <input type="month"
               id="bulanMinggu"
               name="bulan_minggu"
               value="{{ $bulanMinggu }}"
               class="filter-input">
    </div>

    <div>
        <label class="text-xs font-bold text-gray-600 block mb-2">
            Minggu Ke-
        </label>

        <select name="minggu"
                id="nomorMinggu"
                class="filter-input">

            @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}"
                    {{ (int) $minggu === $i ? 'selected' : '' }}>
                    Minggu {{ $i }}
                </option>
            @endfor

        </select>
    </div>

</div>

                <!-- FILTER BULANAN -->
                <div id="filterBulan" class="hidden">
                    <label class="text-xs font-bold text-gray-600 block mb-2">
                        Bulan
                    </label>

                    <input type="month"
                           name="bulan"
                           value="{{ $bulan }}"
                           class="filter-input">
                </div>

                <!-- FILTER TAHUNAN -->
                <div id="filterTahun" class="hidden">
                    <label class="text-xs font-bold text-gray-600 block mb-2">
                        Tahun
                    </label>

                    <input type="number"
                           name="tahun"
                           min="2020"
                           max="{{ now()->year }}"
                           value="{{ $tahun }}"
                           class="filter-input">
                </div>

                <div class="flex items-end gap-2">

                    <button type="submit"
                            class="flex-1 bg-green-700 hover:bg-green-800 text-white rounded-xl px-4 py-3 font-bold text-sm flex items-center justify-center gap-2">

                        <i data-lucide="filter" class="w-4 h-4"></i>
                        Terapkan

                    </button>

                </div>

            </form>

        </section>

        <!-- STATISTIK -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <!-- TOTAL AKTIVITAS -->
            <div class="card stat-card p-5">

                <div class="flex justify-between items-center mb-5">

                    <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
                        <i data-lucide="activity"></i>
                    </div>

                    <span class="text-xs text-green-700 font-semibold">
                        Aktivitas
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-gray-800">
                    {{ number_format($totalAktivitas) }}
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    Total aktivitas sistem
                </p>

            </div>

            <!-- TOTAL PENGGUNA -->
            <div class="card stat-card p-5">

                <div class="flex justify-between items-center mb-5">

                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                        <i data-lucide="users"></i>
                    </div>

                    <span class="text-xs text-blue-700 font-semibold">
                        Pengguna
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-gray-800">
                    {{ number_format($totalPengguna) }}
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    Pengguna yang beraktivitas
                </p>

            </div>

            <!-- TOTAL LOGIN -->
            <div class="card stat-card p-5">

                <div class="flex justify-between items-center mb-5">

                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i data-lucide="log-in"></i>
                    </div>

                    <span class="text-xs text-amber-700 font-semibold">
                        Login
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-gray-800">
                    {{ number_format($totalLogin) }}
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    Total aktivitas login
                </p>

            </div>

            <!-- TOTAL MODUL -->
            <div class="card stat-card p-5">

                <div class="flex justify-between items-center mb-5">

                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                        <i data-lucide="layers"></i>
                    </div>

                    <span class="text-xs text-purple-700 font-semibold">
                        Modul
                    </span>

                </div>

                <h3 class="text-3xl font-extrabold text-gray-800">
                    {{ number_format($totalModul) }}
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    Modul yang digunakan
                </p>

            </div>

        </section>

        <!-- GRAFIK AKTIVITAS -->
        <section class="card p-6">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-7">

                <div>
                    <h3 class="font-bold text-gray-800 text-lg">
                        Grafik Aktivitas Sistem
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Visualisasi aktivitas berdasarkan periode laporan.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs text-green-700 bg-green-50 rounded-lg px-3 py-2">
                    <span class="w-2 h-2 rounded-full bg-green-600"></span>
                    Aktivitas Sistem
                </div>

            </div>

            <div class="relative h-72">
                <canvas id="activityChart"></canvas>
            </div>

        </section>

        <!-- REKAP MODUL -->
        <section class="card p-6">

            <div class="mb-6">
                <h3 class="font-bold text-gray-800 text-lg">
                    Rekap Penggunaan Modul
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    Jumlah aktivitas berdasarkan modul sistem.
                </p>
            </div>

            @forelse($rekapModul as $item)

                <div class="mb-5">

                    <div class="flex justify-between text-sm mb-2">

                        <span class="font-semibold text-gray-700">
                            {{ $item['modul'] }}
                        </span>

                        <span class="font-bold text-green-700">
                            {{ $item['total'] }} aktivitas
                        </span>

                    </div>

                    <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">

                        <div class="h-full bg-green-600 rounded-full"
                             style="width: {{ $totalAktivitas > 0 ? ($item['total'] / $totalAktivitas) * 100 : 0 }}%">
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-8 text-gray-400">
                    Belum terdapat data penggunaan modul.
                </div>

            @endforelse

        </section>

        <!-- TABEL LAPORAN -->
        <section class="card overflow-hidden">

            <div class="p-6 flex flex-wrap justify-between items-center gap-4 border-b border-gray-100">

                <div>
                    <h3 class="font-bold text-gray-800 text-lg">
                        Rincian Data Laporan
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Daftar aktivitas yang tercatat dalam periode terpilih.
                    </p>
                </div>

                <a href="{{ route('admin.laporan.export-pdf', request()->query()) }}"
                   class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl text-sm font-bold">

                    <i data-lucide="file-down" class="w-4 h-4"></i>
                    Unduh PDF

                </a>

            </div>

            <div class="table-scroll">

                <table class="w-full text-sm text-left">

                    <thead class="bg-green-50 text-green-900">

                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Aktivitas</th>
                            <th class="px-6 py-4">Modul</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4">Waktu</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($aktivitas as $index => $item)

                            <tr class="hover:bg-green-50/50">

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $aktivitas->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $item->nama_pengguna ?? 'Pengguna' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $item->aktivitas }}
                                </td>

                                <td class="px-6 py-4">

                                    @php
                                        $namaModul = strtolower(trim($item->modul ?? ''));

                                        if ($namaModul === 'autentikasi') {
                                            $warnaModul = 'module-auth';
                                        } elseif ($namaModul === 'pengaduan') {
                                            $warnaModul = 'module-pengaduan';
                                        } elseif ($namaModul === 'pengguna') {
                                            $warnaModul = 'module-pengguna';
                                        } else {
                                            $warnaModul = 'module-default';
                                        }
                                    @endphp

                                    <span class="module-badge {{ $warnaModul }}">
                                        {{ $item->modul ?? 'Lainnya' }}
                                    </span>

                                </td>

                                <td class="px-6 py-4 text-gray-600 max-w-xs">
                                    {{ $item->deskripsi ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    {{ $item->created_at?->format('d/m/Y H:i') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-400">

                                    <i data-lucide="file-search" class="mx-auto mb-3 w-10 h-10"></i>

                                    <p class="font-semibold">
                                        Belum ada data aktivitas.
                                    </p>

                                    <p class="text-xs mt-1">
                                        Tidak ditemukan aktivitas pada periode ini.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="p-5 border-t border-gray-100">
                {{ $aktivitas->links() }}
            </div>

        </section>

        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-400 py-5">
            © {{ date('Y') }} Palopo GreenCare. Administration System.
        </footer>

    </div>

</main>

<!-- JAVASCRIPT -->
<script>

    // ICON
    lucide.createIcons();

    // SIDEBAR MOBILE
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('overlay');

    const openSidebar = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');

    openSidebar.addEventListener('click', () => {
        sidebar.classList.add('sidebar-open');
        overlay.classList.add('active');
    });

    closeSidebarBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    function closeSidebar() {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('active');
    }

    // FILTER PERIODE
const periode = document.getElementById('periode');

function updateFilter() {

    const value = periode.value;

    document.getElementById('filterTanggal')
        .classList.toggle('hidden', value !== 'harian');

    document.getElementById('filterMinggu')
        .classList.toggle('hidden', value !== 'mingguan');

    document.getElementById('filterBulan')
        .classList.toggle('hidden', value !== 'bulanan');

    document.getElementById('filterTahun')
        .classList.toggle('hidden', value !== 'tahunan');
}

periode.addEventListener('change', updateFilter);
updateFilter();

    // GRAFIK AKTIVITAS
    const labels = @json($labels);
    const values = @json($chartData);

    const canvas = document.getElementById('activityChart');

    if (canvas) {

        new Chart(canvas, {

            type: 'bar',

            data: {

                labels: labels,

                datasets: [{

                    label: 'Jumlah Aktivitas',

                    data: values,

                    backgroundColor: 'rgba(21, 128, 61, 0.80)',

                    borderColor: '#15803d',

                    borderWidth: 1,

                    borderRadius: 6,

                    borderSkipped: false,

                    maxBarThickness: 45

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: true
                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        grid: {
                            color: '#e5e7eb'
                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        });

    }

</script>

</body>
</html>
