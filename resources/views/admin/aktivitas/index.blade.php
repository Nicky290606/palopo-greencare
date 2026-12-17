<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aktivitas Sistem | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { box-sizing: border-box; }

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
            height: 100dvh;
            z-index: 50;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #153d2c;
            color: white;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            border-bottom: 1px solid rgba(255,255,255,.10);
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

        .hero-section {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    width: 100%;
    min-height: 255px;
    padding: 28px 36px;
    box-sizing: border-box;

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

        .stat-card, .filter-card, .table-card {
            background: white;
            border: 1px solid #e5eee6;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(22,61,39,.045);
        }

        .stat-card {
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(22,61,39,.09);
        }

        .status-login {
            background: #ecfdf5;
            color: #047857;
        }

        .status-logout {
            background: #eff6ff;
            color: #2563eb;
        }

        .status-create {
            background: #f0fdf4;
            color: #15803d;
        }

        .status-update {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-delete {
            background: #fef2f2;
            color: #dc2626;
        }

        .status-ubah-status {
    background: #eff6ff;
    color: #1d4ed8;
}

.status-update-catatan {
    background: #f5f3ff;
    color: #6d28d9;
}

.detail-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 100;
    background: rgba(15, 35, 24, .58);
    padding: 20px;
    align-items: center;
    justify-content: center;
}

.detail-modal.modal-open {
    display: flex;
}

.detail-modal-content {
    width: 100%;
    max-width: 650px;
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: 22px;
    box-shadow: 0 25px 70px rgba(0,0,0,.2);
}

.detail-data {
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    background: #f7faf7;
    border: 1px solid #e5eee6;
    border-radius: 12px;
    padding: 14px;
    color: #374151;
    font-size: 12px;
    line-height: 1.7;
}
        .sidebar-overlay { display: none; }

        @media(max-width:1023px) {
            .sidebar {
                width: min(293px,85vw);
                transform: translateX(-105%);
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

            body.sidebar-active { overflow: hidden; }
        }

        @media(max-width:639px) {
            main { padding: 18px !important; }

            .hero-section {
                min-height: 0;
                border-radius: 22px;
            }

            .hero-section::before { right: -340px; }
            .hero-section::after { right: -420px; }

            .hero-section h1 {
                font-size: 27px;
                line-height: 1.3;
            }
        }
 @media(max-width:639px) {
    .hero-section {
        min-height: 0;
        padding: 22px 20px;
        border-radius: 22px;
    }
}
        /* =====================================
   SIDEBAR NAVIGATION - GLOBAL STYLE
===================================== */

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

/* RESPONSIVE */
@media(max-width: 1023px) {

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

    .sidebar.open {
        transform: translateX(0);
    }

    .main {
        margin-left: 0 !important;
    }
}
    </style>
</head>

<body>

<aside id="adminSidebar" class="sidebar">

    <div class="sidebar-brand px-7 py-7 flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-green-900
                    text-green-300 flex items-center justify-center">
            <i data-lucide="leaf" class="w-7 h-7"></i>
        </div>

        <div class="flex-1">
            <h1 class="font-extrabold text-white text-base">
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
        <div class="rounded-2xl p-4 flex items-center gap-3"
             style="background:rgba(255,255,255,.055);
                    border:1px solid rgba(255,255,255,.12)">

            <div class="w-12 h-12 rounded-xl bg-green-800
                        flex items-center justify-center text-green-200">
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

    <!-- MAIN WORKSPACE -->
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
           class="nav-item {{ request()->routeIs('admin.pengaduan.*') ? 'nav-active' : '' }}">

            <i data-lucide="clipboard-list" class="w-5 h-5"></i>

            Pengelolaan Pengaduan

            @if(isset($menunggu) && $menunggu > 0)
                <span class="ml-auto bg-amber-400 text-green-950 text-[10px] px-2 py-1 rounded-md font-extrabold">
                    {{ $menunggu }}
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

    <div class="px-[18px] pb-5 pt-8 mt-auto">

        <div class="rounded-2xl p-4 mb-5"
             style="background:#164a32;border:1px solid #216b43">

            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                <p class="text-[11px] font-extrabold text-green-300">
                    AKTIVITAS SISTEM
                </p>
            </div>

            <p class="text-xs leading-relaxed text-green-100/75">
                Sistem Palopo GreenCare berjalan dan siap digunakan.
            </p>
        </div>


    </div>
</aside>

<div id="sidebarOverlay" class="sidebar-overlay"></div>

<div class="main-content">

    <header class="bg-white border-b border-gray-100
                   px-5 md:px-10 py-5">

        <div class="flex items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <button id="openSidebar"
                    class="lg:hidden w-11 h-11 rounded-xl
                           border border-gray-200 flex items-center
                           justify-center">

                    <i data-lucide="menu"></i>

                </button>

                <div>
                    <p class="text-xs text-gray-400 tracking-wide">
                        PALOPO GREENCARE / ADMINISTRATOR
                    </p>

                    <h2 class="text-xl md:text-2xl font-extrabold
                               text-gray-900 mt-2">
                        Aktivitas Sistem
                    </h2>

                    <p class="text-xs md:text-sm text-gray-400 mt-1">
                        Pantau riwayat aktivitas seluruh pengguna sistem.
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
    </header>

    <main class="p-4 sm:p-6 md:p-8 lg:p-10">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-2 text-sm mb-7">

            <a href="{{ route('admin.dashboard') }}"
               class="text-gray-400 hover:text-green-700">
                Dashboard
            </a>

            <i data-lucide="chevron-right"
               class="w-4 h-4 text-gray-400"></i>

            <span class="text-green-800 font-semibold">
                Aktivitas Sistem
            </span>

        </div>

        <!-- HERO -->
        <section class="hero-section">
    <div class="hero-content">

                <div class="inline-flex items-center gap-2
                            bg-white px-4 py-2 rounded-full
                            text-green-800 text-xs font-bold mb-5">

                    <i data-lucide="activity" class="w-4 h-4"></i>
                    AKTIVITAS SISTEM

                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold
                           leading-tight text-white">

                    Pantau dan Telusuri
                    <span class="text-green-200">
                        Aktivitas Sistem
                    </span>

                </h1>

                <p class="text-sm md:text-base mt-4 leading-relaxed
                          text-green-100">

                    Pantau seluruh aktivitas administrator dan masyarakat,
                    serta telusuri riwayat tindakan yang terjadi di
                    Palopo GreenCare

                </p>

            </div>
        </section>

        <!-- STATISTIK -->
        <section class="mt-9">

            <div class="mb-5">
                <p class="text-xs font-bold tracking-widest
                          text-green-700 uppercase">
                    RINGKASAN SISTEM
                </p>

                <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
                    Statistik Aktivitas
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2
                        xl:grid-cols-4 gap-5">

                <div class="stat-card p-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">
                            Total Aktivitas
                        </span>
                        <div class="w-11 h-11 rounded-xl bg-green-100
                                    text-green-700 flex items-center justify-center">
                            <i data-lucide="list-checks"></i>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-green-700 mt-4">
                        {{ number_format($totalAktivitas) }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Seluruh riwayat tercatat
                    </p>
                </div>

                <div class="stat-card p-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">
                            Aktivitas Hari Ini
                        </span>
                        <div class="w-11 h-11 rounded-xl bg-blue-50
                                    text-blue-600 flex items-center justify-center">
                            <i data-lucide="calendar-days"></i>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-blue-600 mt-4">
                        {{ number_format($aktivitasHariIni) }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Aktivitas pada hari ini
                    </p>
                </div>

                <div class="stat-card p-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">
                            Aktivitas Admin
                        </span>
                        <div class="w-11 h-11 rounded-xl bg-purple-50
                                    text-purple-600 flex items-center justify-center">
                            <i data-lucide="shield-check"></i>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-purple-600 mt-4">
                        {{ number_format($aktivitasAdmin) }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Dari akun administrator
                    </p>
                </div>

                <div class="stat-card p-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">
                            Aktivitas Login
                        </span>
                        <div class="w-11 h-11 rounded-xl bg-amber-50
                                    text-amber-600 flex items-center justify-center">
                            <i data-lucide="log-in"></i>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-amber-600 mt-4">
                        {{ number_format($aktivitasLogin) }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Total login yang tercatat
                    </p>
                </div>

            </div>
        </section>


<!-- ANALISIS DAN GRAFIK AKTIVITAS -->
<section class="mt-10">

    <div class="mb-6">
        <p class="text-xs font-bold tracking-widest text-green-700 uppercase">
            ANALISIS SISTEM
        </p>

        <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
            Analisis Aktivitas
        </h2>

        <p class="text-sm text-gray-400 mt-1">
            Visualisasi aktivitas pengguna dan penggunaan modul sistem.
        </p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        <!-- GRAFIK AKTIVITAS HARIAN -->
        <div class="xl:col-span-2 bg-white border border-gray-100
                    rounded-2xl p-6 shadow-sm">

            <div class="mb-6">
                <h3 class="font-extrabold text-gray-900">
                    Tren Aktivitas
                </h3>

                <p class="text-xs text-gray-400 mt-1">
                    Jumlah aktivitas berdasarkan tanggal
                </p>
            </div>

            <div class="relative h-[280px]">
                <canvas id="activityChart"></canvas>
            </div>

        </div>

        <!-- GRAFIK MODUL -->
        <div class="bg-white border border-gray-100
                    rounded-2xl p-6 shadow-sm">

            <div class="mb-6">
                <h3 class="font-extrabold text-gray-900">
                    Aktivitas Modul
                </h3>

                <p class="text-xs text-gray-400 mt-1">
                    Distribusi penggunaan modul
                </p>
            </div>

            <div class="relative h-[240px]">
                <canvas id="moduleChart"></canvas>
            </div>

        </div>

    </div>

    <!-- PENGGUNA TERAKTIF -->
    <div class="bg-white border border-gray-100
                rounded-2xl p-6 shadow-sm mt-5">

        <div class="mb-6">
            <p class="text-xs font-bold tracking-widest text-green-700">
                USER ANALYTICS
            </p>

            <h3 class="text-xl font-extrabold text-gray-900 mt-2">
                5 Pengguna Paling Aktif
            </h3>

            <p class="text-sm text-gray-400 mt-1">
                Pengguna dengan jumlah aktivitas tercatat terbanyak.
            </p>
        </div>

        @forelse($penggunaTeraktif as $index => $pengguna)

            <div class="flex items-center gap-4 py-4
                        border-b border-gray-100 last:border-0">

                <div class="w-10 h-10 rounded-xl
                            bg-green-100 text-green-800
                            flex items-center justify-center font-extrabold">

                    {{ $index + 1 }}

                </div>

                <div class="flex-1 min-w-0">

                    <p class="font-bold text-sm text-gray-800">
                        {{ $pengguna->nama }}
                    </p>

                    <div class="w-full h-2 bg-gray-100
                                rounded-full mt-2 overflow-hidden">

                        <div class="h-full bg-green-600 rounded-full"
                             style="width: {{ $penggunaTeraktif->first()->total > 0 ? ($pengguna->total / $penggunaTeraktif->first()->total) * 100 : 0 }}%">
                        </div>

                    </div>

                </div>

                <div class="text-right">
                    <p class="font-extrabold text-green-700">
                        {{ number_format($pengguna->total) }}
                    </p>

                    <p class="text-[10px] text-gray-400">
                        Aktivitas
                    </p>
                </div>

            </div>

        @empty

            <p class="text-center text-sm text-gray-400 py-8">
                Belum ada data aktivitas pengguna.
            </p>

        @endforelse

    </div>

</section>


        <!-- RIWAYAT -->
        <section class="mt-10">

            <div class="mb-6">
                <p class="text-xs font-bold tracking-widest
                          text-green-700 uppercase">
                    MONITORING SISTEM
                </p>

                <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
                    Riwayat Aktivitas
                </h2>

                <p class="text-sm text-gray-400 mt-1">
                    Telusuri aktivitas yang telah dilakukan di dalam sistem.
                </p>
            </div>

            <!-- FILTER -->
            <div class="filter-card p-5 md:p-6 mb-6">

                <form method="GET"
                      action="{{ route('admin.aktivitas.index') }}">

                    <div class="grid grid-cols-1 md:grid-cols-2
                                xl:grid-cols-4 gap-4">

                        <div class="xl:col-span-2">
                            <label class="block text-xs font-bold
                                          text-gray-600 mb-2">
                                Cari Aktivitas
                            </label>

                            <div class="relative">
                                <i data-lucide="search"
                                   class="absolute left-4 top-1/2
                                          -translate-y-1/2 w-5 h-5
                                          text-gray-400"></i>

                                <input type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Nama, aktivitas, deskripsi, IP..."
                                    class="w-full pl-12 pr-4 py-3 border
                                           border-gray-200 rounded-xl
                                           outline-none focus:border-green-500
                                           text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold
                                          text-gray-600 mb-2">
                                Modul
                            </label>

                            <select name="modul"
                                class="w-full px-4 py-3 border
                                       border-gray-200 rounded-xl
                                       bg-white text-sm outline-none">

                                <option value="">Semua Modul</option>

                                @foreach([
                                    'Autentikasi',
                                    'Pengguna',
                                    'Pengaduan',
                                    'Sistem'
                                ] as $modul)

                                    <option value="{{ $modul }}"
                                        @selected(request('modul') === $modul)>
                                        {{ $modul }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold
                                          text-gray-600 mb-2">
                                Jenis Aktivitas
                            </label>

                            <select name="aktivitas"
                                class="w-full px-4 py-3 border
                                       border-gray-200 rounded-xl
                                       bg-white text-sm outline-none">

                                <option value="">Semua Aktivitas</option>

                               @foreach([
    'login',
    'logout',
    'registrasi',
    'create',
    'update',
    'ubah_status',
    'update_catatan',
    'delete'
] as $jenis)

    <option value="{{ $jenis }}"
        @selected(request('aktivitas') === $jenis)>
        {{ match($jenis) {
            'ubah_status' => 'Perubahan Status',
            'update_catatan' => 'Perubahan Catatan',
            default => ucfirst($jenis),
        } }}
    </option>

                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold
                                          text-gray-600 mb-2">
                                Dari Tanggal
                            </label>

                            <input type="date"
                                name="tanggal_mulai"
                                value="{{ request('tanggal_mulai') }}"
                                class="w-full px-4 py-3 border
                                       border-gray-200 rounded-xl text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold
                                          text-gray-600 mb-2">
                                Sampai Tanggal
                            </label>

                            <input type="date"
                                name="tanggal_selesai"
                                value="{{ request('tanggal_selesai') }}"
                                class="w-full px-4 py-3 border
                                       border-gray-200 rounded-xl text-sm">
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-3 mt-5">

                        <button type="submit"
                            class="px-6 py-3 rounded-xl bg-green-700
                                   hover:bg-green-800 text-white
                                   text-sm font-bold flex items-center gap-2">

                            <i data-lucide="search" class="w-4 h-4"></i>
                            Terapkan Filter

                        </button>

                        <a href="{{ route('admin.aktivitas.index') }}"
                            class="px-6 py-3 rounded-xl bg-gray-100
                                   hover:bg-gray-200 text-gray-700
                                   text-sm font-semibold flex items-center gap-2">

                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            Reset

                        </a>

                        <a href="{{ route('admin.aktivitas.export-pdf', request()->query()) }}"
   class="px-6 py-3 rounded-xl bg-red-600
          hover:bg-red-700 text-white
          text-sm font-bold flex items-center gap-2">

    <i data-lucide="file-down" class="w-4 h-4"></i>
    Unduh PDF

</a>

                    </div>

                </form>
            </div>

            <!-- TABEL -->
            <div class="table-card overflow-hidden">

                <div class="p-6 border-b border-gray-100
                            flex justify-between items-center gap-3">

                    <div>
                        <h3 class="font-extrabold text-gray-900 text-lg">
                            Seluruh Riwayat
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Total {{ $aktivitas->total() }} aktivitas
                        </p>
                    </div>

                    <div class="hidden sm:flex items-center gap-2
                                text-xs text-green-700 bg-green-50
                                px-3 py-2 rounded-full">

                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        Monitoring Aktif

                    </div>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1000px] text-left">

                        <thead class="bg-[#f3f7f3]">
                            <tr class="text-xs text-gray-500">
                                <th class="px-6 py-5">NO</th>
                                <th class="px-6 py-5">PENGGUNA</th>
                                <th class="px-6 py-5">AKTIVITAS</th>
                                <th class="px-6 py-5">MODUL</th>
                                <th class="px-6 py-5">KETERANGAN</th>
                                <th class="px-6 py-5">IP ADDRESS</th>
                                <th class="px-6 py-5">WAKTU</th>
                                <th class="px-6 py-5">DETAIL</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($aktivitas as $index => $item)

                                <tr class="hover:bg-green-50/40 transition">

                                    <td class="px-6 py-5 text-sm text-gray-500">
                                        {{ $aktivitas->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-5 min-w-[170px]">
                                        <div class="flex items-center gap-3">

                                            <div class="w-10 h-10 rounded-full
                                                        bg-green-100 text-green-800
                                                        flex items-center justify-center
                                                        font-bold shrink-0">

                                                {{ strtoupper(substr($item->nama_pengguna ?? 'S',0,1)) }}

                                            </div>

                                            <div>
                                                <p class="text-sm font-bold text-gray-800">
                                                    {{ $item->nama_pengguna ?? 'Sistem' }}
                                                </p>

                                                <p class="text-xs text-gray-400">
                                                    {{ $item->user?->role ?? 'Akun tidak tersedia' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 whitespace-nowrap">

                                        @php
                                            $statusClass = match($item->aktivitas) {
    'login' => 'status-login',
    'logout' => 'status-logout',
    'create', 'registrasi' => 'status-create',
    'update' => 'status-update',
    'ubah_status' => 'status-ubah-status',
    'update_catatan' => 'status-update-catatan',
    'delete' => 'status-delete',
    default => 'bg-gray-100 text-gray-600',
};
                                        @endphp

                                        <span class="{{ $statusClass }}
                                                     px-3 py-1.5 rounded-full
                                                     text-xs font-bold">

                                            {{ match($item->aktivitas) {
    'ubah_status' => 'Perubahan Status',
    'update_catatan' => 'Perubahan Catatan',
    default => ucfirst($item->aktivitas),
} }}

                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $item->modul }}
                                    </td>

                                    <td class="px-6 py-5 min-w-[240px]">
                                        <p class="text-sm text-gray-700">
                                            {{ $item->deskripsi }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-5 text-xs text-gray-500">
                                        {{ $item->ip_address ?? '-' }}
                                    </td>

                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <p class="text-sm font-semibold text-gray-700">
                                            {{ $item->created_at->format('d/m/Y') }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $item->created_at->format('H:i:s') }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-5 text-center">

    <script type="application/json"
            id="activity-detail-{{ $item->id }}">{!! json_encode([
                'nama' => $item->nama_pengguna ?? 'Sistem',
                'aktivitas' => $item->aktivitas,
                'modul' => $item->modul,
                'deskripsi' => $item->deskripsi,
                'ip' => $item->ip_address ?? '-',
                'waktu' => $item->created_at?->format('d/m/Y H:i:s'),
                'data_lama' => $item->data_lama,
                'data_baru' => $item->data_baru,
            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <button
        type="button"
        onclick="showActivityDetail({{ $item->id }})"
        class="inline-flex items-center gap-2 px-4 py-2.5
               rounded-xl bg-green-50 text-green-700
               hover:bg-green-100 border border-green-200
               text-xs font-bold transition">

        <i data-lucide="eye" class="w-4 h-4"></i>

        Lihat Detail

    </button>

</td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center">

                                        <div class="flex flex-col items-center">
                                            <div class="w-16 h-16 rounded-2xl
                                                        bg-green-50 text-green-600
                                                        flex items-center justify-center mb-4">

                                                <i data-lucide="history"
                                                   class="w-8 h-8"></i>
                                            </div>

                                            <p class="font-bold text-gray-700">
                                                Belum Ada Aktivitas
                                            </p>

                                            <p class="text-xs text-gray-400 mt-2">
                                                Aktivitas sistem akan muncul di sini
                                                setelah tindakan tercatat.
                                            </p>
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <p class="px-5 py-3 text-xs text-gray-400 sm:hidden">
                    Geser tabel ke samping untuk melihat seluruh data.
                </p>

                @if($aktivitas->hasPages())
                    <div class="p-5 md:p-6 border-t border-gray-100 overflow-x-auto">
                        {{ $aktivitas->links() }}
                    </div>
                @endif

            </div>
        </section>

        <footer class="mt-10 pt-6 pb-5 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between gap-3">
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} Palopo GreenCare. All rights reserved.
                </p>

                <p class="text-xs text-green-700 font-semibold">
                    Environmental Care System
                </p>
            </div>
        </footer>

    </main>
</div>


<!-- MODAL DETAIL AKTIVITAS -->
<div id="activityModal" class="detail-modal">

    <div class="detail-modal-content">

        <!-- HEADER MODAL -->
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">

            <div>
                <p class="text-xs font-bold tracking-widest text-green-700">
                    SYSTEM MONITORING
                </p>

                <h3 class="text-xl font-extrabold text-gray-900 mt-2">
                    Detail Aktivitas
                </h3>
            </div>

            <button type="button"
                onclick="closeActivityDetail()"
                class="w-10 h-10 rounded-xl bg-gray-100
                       hover:bg-gray-200 flex items-center justify-center">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>
        </div>

        <!-- ISI MODAL -->
        <div class="p-6 space-y-5">

            <div>
                <p class="text-xs font-bold text-gray-400 mb-1">
                    PENGGUNA
                </p>

                <p id="detailNama" class="font-bold text-gray-800">
                    -
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="bg-green-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">
                        Aktivitas
                    </p>

                    <p id="detailAktivitas"
                       class="font-bold text-green-800">
                        -
                    </p>
                </div>

                <div class="bg-blue-50 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-1">
                        Modul
                    </p>

                    <p id="detailModul"
                       class="font-bold text-blue-800">
                        -
                    </p>
                </div>

            </div>

            <div>
                <p class="text-xs font-bold text-gray-400 mb-2">
                    KETERANGAN
                </p>

                <p id="detailDeskripsi"
                   class="text-sm text-gray-700 leading-relaxed">
                    -
                </p>
            </div>

            <!-- DATA PERUBAHAN -->
            <div id="detailPerubahan" class="space-y-4">

                <div>
                    <p class="text-xs font-bold text-red-600 mb-2">
                        DATA SEBELUM PERUBAHAN
                    </p>

                    <pre id="detailDataLama"
                         class="detail-data">Tidak ada data.</pre>
                </div>

                <div>
                    <p class="text-xs font-bold text-green-700 mb-2">
                        DATA SETELAH PERUBAHAN
                    </p>

                    <pre id="detailDataBaru"
                         class="detail-data">Tidak ada data.</pre>
                </div>

            </div>

            <!-- INFORMASI TAMBAHAN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4
                        border-t border-gray-100 pt-5">

                <div>
                    <p class="text-xs text-gray-400 mb-1">
                        IP ADDRESS
                    </p>

                    <p id="detailIp"
                       class="text-sm font-semibold text-gray-700">
                        -
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">
                        WAKTU
                    </p>

                    <p id="detailWaktu"
                       class="text-sm font-semibold text-gray-700">
                        -
                    </p>
                </div>

            </div>

        </div>

        <!-- FOOTER MODAL -->
        <div class="px-6 pb-6">

            <button type="button"
                onclick="closeActivityDetail()"
                class="w-full py-3 rounded-xl bg-green-700
                       hover:bg-green-800 text-white
                       font-bold text-sm">

                Tutup Detail

            </button>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    lucide.createIcons();


    // DATA GRAFIK DARI LARAVEL
    const tanggalAktivitas = @json($chartTanggal);
    const jumlahAktivitas = @json($chartJumlah);

    const namaModul = @json($chartModul);
    const jumlahModul = @json($chartModulJumlah);

    // GRAFIK TREN AKTIVITAS
    const activityCanvas = document.getElementById('activityChart');

    if (activityCanvas) {
        new Chart(activityCanvas, {
            type: 'line',

            data: {
                labels: tanggalAktivitas,

                datasets: [{
                    label: 'Jumlah Aktivitas',
                    data: jumlahAktivitas,
                    borderColor: '#15803d',
                    backgroundColor: 'rgba(21,128,61,0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#15803d'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#edf2ed'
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

    // GRAFIK DISTRIBUSI MODUL
    const moduleCanvas = document.getElementById('moduleChart');

    if (moduleCanvas) {
        new Chart(moduleCanvas, {
            type: 'doughnut',

            data: {
                labels: namaModul,

                datasets: [{
                    data: jumlahModul,
                    backgroundColor: [
                        '#15803d',
                        '#2563eb',
                        '#d97706',
                        '#7c3aed',
                        '#0891b2'
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18,
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    }


    window.showActivityDetail = function (id) {
    const dataElement = document.getElementById(
        'activity-detail-' + id
    );

    if (!dataElement) {
        alert('Data aktivitas tidak ditemukan.');
        return;
    }

    try {
        const data = JSON.parse(dataElement.textContent);

        document.getElementById('detailNama').textContent =
            data.nama || 'Sistem';

        document.getElementById('detailAktivitas').textContent =
            data.aktivitas || '-';

        document.getElementById('detailModul').textContent =
            data.modul || '-';

        document.getElementById('detailDeskripsi').textContent =
            data.deskripsi || '-';

        document.getElementById('detailIp').textContent =
            data.ip || '-';

        document.getElementById('detailWaktu').textContent =
            data.waktu || '-';

        document.getElementById('detailDataLama').textContent =
            formatActivityData(data.data_lama);

        document.getElementById('detailDataBaru').textContent =
            formatActivityData(data.data_baru);

        document.getElementById('activityModal')
            .classList.add('modal-open');

        document.body.style.overflow = 'hidden';

        lucide.createIcons();

   } catch (error) {
    console.error('Kesalahan detail aktivitas:', error);

    alert(
        'Gagal membaca detail aktivitas: ' + error.message
    );
}
};

function formatActivityData(value) {
    if (value === null || value === undefined || value === '') {
        return 'Tidak ada data.';
    }

    if (typeof value === 'string') {
        try {
            value = JSON.parse(value);
        } catch (error) {
            return value;
        }
    }

    return JSON.stringify(value, null, 4);
}

window.closeActivityDetail = function () {
    document.getElementById('activityModal')
        .classList.remove('modal-open');

    document.body.style.overflow = '';
};

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar?.classList.add('sidebar-open');
        overlay?.classList.add('overlay-open');
        document.body.classList.add('sidebar-active');
    }

    function closeSidebar() {
        sidebar?.classList.remove('sidebar-open');
        overlay?.classList.remove('overlay-open');
        document.body.classList.remove('sidebar-active');
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        if (typeof closeSidebar === 'function') {
            closeSidebar();
        }

        closeActivityDetail();
    }
});

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) closeSidebar();
    });
});
</script>


</body>
</html>
