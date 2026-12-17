<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pengelolaan Pengguna | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { box-sizing: border-box; }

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

        .sidebar {
            width: 293px;
            min-width: 293px;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #153d2c;
            color: white;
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
            transition: .2s ease;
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

        .nav-item.nav-active {
            color: white;
            background: #23734b;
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

        .nav-group > * + * {
            margin-top: 8px;
        }

        .main-content {
            width: calc(100% - 293px);
            min-width: 0;
            margin-left: 293px;
            background: #f3f7f3;
            min-height: 100vh;
        }

        .main-header {
            background: white;
            border-bottom: 1px solid #e3ebe4;
        }

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            min-height: 255px;
            padding: 32px 36px;
            background: linear-gradient(110deg,#14532d,#166534 55%,#15803d);
            border: 1px solid #166534;
            border-radius: 26px;
            box-shadow: 0 12px 30px rgba(20,83,45,.12);
        }

        .hero-section::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 570px;
            height: 570px;
            right: -110px;
            top: -285px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            box-shadow:
                0 0 0 38px rgba(255,255,255,.025),
                0 0 0 76px rgba(255,255,255,.035),
                0 0 0 114px rgba(255,255,255,.025);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 780px;
        }

        .total-card, .table-card {
            background: white;
            border: 1px solid #e5eee6;
            box-shadow: 0 5px 20px rgba(22,61,39,.045);
        }

        .total-card {
            border-radius: 20px;
            transition: .2s ease;
        }

        .total-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(22,61,39,.09);
        }

        .table-card {
            border-radius: 22px;
            overflow: hidden;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s ease;
            border: none;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        details summary::-webkit-details-marker {
            display: none;
        }

        @media (max-width: 1023px) {
            .sidebar {
                width: min(293px,85vw);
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

            .hero-section {
                min-height: 250px;
                padding: 27px 20px;
                border-radius: 20px;
            }

            .table-card {
                border-radius: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="min-h-screen">

    <!-- SIDEBAR -->

    <aside id="adminSidebar" class="sidebar">

        <div class="sidebar-brand px-7 py-7 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-green-900 text-green-300 flex items-center justify-center shrink-0">
                    <i data-lucide="leaf" class="w-7 h-7"></i>
                </div>

                <div>
                    <h1 class="font-extrabold text-white text-base">Palopo GreenCare</h1>
                    <p class="text-green-300 text-[11px] mt-1 tracking-wide">
                        ADMINISTRATION SYSTEM
                    </p>
                </div>
            </div>

            <button id="closeSidebar" type="button"
                class="lg:hidden p-2 rounded-lg hover:bg-white/10 text-white"
                aria-label="Tutup menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

        </div>

        <div class="px-5 pt-7">
            <div class="sidebar-card rounded-2xl p-4 flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-green-800 flex items-center justify-center text-green-200 shrink-0">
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

        <nav class="px-4 mt-8 flex-1">

            <p class="nav-label">MAIN WORKSPACE</p>

            <div class="nav-group">

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                    <i data-lucide="layout-dashboard"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.pengaduan.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengaduan.*') ? 'nav-active' : '' }}">
                    <i data-lucide="clipboard-list"></i>
                    Pengelolaan Pengaduan

                    @if(isset($menunggu) && $menunggu > 0)
                        <span class="ml-auto bg-amber-400 text-green-950 text-[10px] px-2 py-1 rounded-md font-extrabold">
                            {{ $menunggu }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.pengguna.index') }}"
                   class="nav-item {{ request()->routeIs('admin.pengguna.*') ? 'nav-active' : '' }}">
                    <i data-lucide="users"></i>
                    Pengelolaan Pengguna
                </a>

            </div>

            <div class="mt-9">
                <p class="nav-label">SYSTEM INFORMATION</p>

                <div class="nav-group">

                    <a href="{{ route('admin.aktivitas.index') }}"
                       class="nav-item {{ request()->routeIs('admin.aktivitas.*') ? 'nav-active' : '' }}">
                        <i data-lucide="activity"></i>
                        Aktivitas Sistem
                    </a>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'nav-active' : '' }}">
                        <i data-lucide="database"></i>
                        Data Laporan
                    </a>

                </div>
            </div>

        </nav>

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

    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- HEADER -->

        <header class="main-header px-5 md:px-10 py-5">

            <div class="flex items-center justify-between gap-4">

                <div class="flex items-center gap-3 min-w-0">

                    <button id="openSidebar" type="button"
                        class="lg:hidden w-11 h-11 shrink-0 flex items-center justify-center rounded-xl border border-gray-200 text-gray-700 hover:bg-green-50 transition"
                        aria-label="Buka menu navigasi"
                        aria-controls="adminSidebar"
                        aria-expanded="false">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <div class="min-w-0">
                        <p class="text-xs text-gray-400 uppercase tracking-wide">
                            PALOPO GREENCARE / ADMINISTRATOR
                        </p>

                        <h2 class="text-xl md:text-2xl font-extrabold text-gray-900 mt-2">
                            Pengelolaan Pengguna
                        </h2>

                        <p class="text-xs md:text-sm text-gray-400 mt-1">
                            Pengelolaan akun masyarakat terdaftar
                        </p>
                    </div>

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

        <!-- PAGE CONTENT -->

        <main class="p-4 sm:p-6 md:p-8 lg:p-10">

            <!-- BREADCRUMB -->

            <div class="flex items-center gap-3 text-sm mb-7">

                <a href="{{ route('admin.dashboard') }}"
                   class="text-gray-400 hover:text-green-700 transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline-block mr-1"></i>
                    Dashboard
                </a>

                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

                <span class="text-green-800 font-semibold">
                    Pengelolaan Pengguna
                </span>

            </div>

            <!-- HERO -->

            <section class="hero-section">

                <div class="hero-content">

                    <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-full text-green-800 text-xs font-bold mb-5">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        PENGELOLAAN PENGGUNA
                    </div>

                    <h1 class="text-3xl md:text-4xl font-extrabold leading-tight text-white">
                        Pantau dan Kelola
                        <span class="text-green-200">
                            Pengguna Sistem
                        </span>
                    </h1>

                    <p class="text-sm md:text-base mt-4 leading-relaxed text-green-100">
                        Kelola akun masyarakat yang terdaftar, lakukan verifikasi identitas, dan pantau status akun untuk menjaga keamanan serta kualitas data pengguna Palopo GreenCare.
                    </p>

                </div>
            </section>

            <!-- STATISTIK -->

            <section class="mb-9 mt-9">

                <div class="mb-5">
                    <p class="text-xs font-bold tracking-widest text-green-700 uppercase">
                        RINGKASAN PENGGUNA
                    </p>

                    <h2 class="text-2xl font-extrabold mt-2 text-gray-900">
                        Statistik Pengguna
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="total-card p-6">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                Total Masyarakat
                            </span>

                            <div class="w-11 h-11 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
                                <i data-lucide="users" class="w-5 h-5"></i>
                            </div>
                        </div>

                        <h3 class="text-3xl font-extrabold text-green-700 mt-4">
                            {{ $totalPengguna }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Semua akun masyarakat terdaftar
                        </p>
                    </div>

                </div>
            </section>

            <!-- TABEL PENGGUNA -->

            <section class="table-card">

                <div class="p-5 md:p-7 border-b border-gray-100">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h2 class="font-extrabold text-gray-900 text-lg">
                                Data Akun Masyarakat
                            </h2>

                            <p class="text-xs text-gray-400 mt-1">
                                Daftar pengguna dan status verifikasi akun masyarakat.
                            </p>
                        </div>

                        <!-- SEARCH -->

                        <form action="{{ route('admin.pengguna.index') }}"
                              method="GET"
                              class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">

                            <div class="relative w-full sm:w-72">

                                <i data-lucide="search"
                                   class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>

                                <input type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari nama atau email..."
                                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500">

                            </div>

                            <button type="submit"
                                class="px-5 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold transition flex items-center justify-center gap-2">

                                <i data-lucide="search" class="w-4 h-4"></i>
                                Cari

                            </button>

                            @if(request('search'))

                                <a href="{{ route('admin.pengguna.index') }}"
                                   class="px-5 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold text-center transition">
                                    Reset
                                </a>

                            @endif

                        </form>

                    </div>

                </div>

                <!-- NOTIFIKASI -->

                @if(session('success'))
                    <div class="mx-5 mt-5 p-4 rounded-xl bg-green-50 border border-green-200 flex items-center gap-3 text-green-800">
                        <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
                        <p class="text-sm font-semibold">
                            {{ session('success') }}
                        </p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mx-5 mt-5 p-4 rounded-xl bg-red-50 border border-red-200 flex items-center gap-3 text-red-800">
                        <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
                        <p class="text-sm font-semibold">
                            {{ session('error') }}
                        </p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mx-5 mt-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                        <p class="text-sm font-semibold">
                            {{ $errors->first() }}
                        </p>
                    </div>
                @endif

                <!-- TABLE -->

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px] text-left">

                        <thead class="bg-[#f3f7f3]">
                            <tr class="text-xs text-gray-500">
                                <th class="px-6 py-5 font-semibold">No.</th>
                                <th class="px-6 py-5 font-semibold">Nama Pengguna</th>
                                <th class="px-6 py-5 font-semibold">Email</th>
                                <th class="px-6 py-5 font-semibold">Tanggal Daftar</th>
                                <th class="px-6 py-5 font-semibold">Status Akun</th>
                                <th class="px-6 py-5 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($pengguna as $index => $item)

                                <tr class="hover:bg-green-50/40 transition">

                                    <td class="px-6 py-5 text-sm text-gray-500">
                                        {{ $pengguna->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">

                                            <div class="w-10 h-10 rounded-full bg-green-100 text-green-800 font-bold flex items-center justify-center flex-shrink-0">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-bold text-sm text-gray-900">
                                                    {{ $item->name }}
                                                </p>
                                                <p class="text-xs text-gray-400">
                                                    Masyarakat
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $item->email }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-500">
                                        {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <!-- STATUS -->

                                    <td class="px-6 py-5">

                                        @if($item->status_akun === 'terverifikasi')

                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold whitespace-nowrap">
                                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                                Terverifikasi
                                            </span>

                                        @elseif($item->status_akun === 'ditolak')

                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-bold whitespace-nowrap">
                                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                                Ditolak
                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold whitespace-nowrap">
                                                <i data-lucide="clock" class="w-3 h-3"></i>
                                                Belum Diverifikasi
                                            </span>

                                        @endif

                                    </td>

                                    <!-- AKSI -->

                                    <td class="px-6 py-5">

                                        <div class="flex items-center justify-center gap-2">

                                            @if($item->status_akun !== 'terverifikasi')

                                                <form action="{{ route('admin.pengguna.updateStatus', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin memverifikasi akun {{ addslashes($item->name) }}?')">

                                                    @csrf
                                                    @method('PUT')

                                                    <input type="hidden" name="status_akun" value="terverifikasi">

                                                    <button type="submit"
                                                        class="action-button bg-green-50 hover:bg-green-100 text-green-700">

                                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                        Verifikasi

                                                    </button>

                                                </form>

                                            @endif

                                            @if($item->status_akun !== 'ditolak')

                                                <form action="{{ route('admin.pengguna.updateStatus', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menolak akun {{ addslashes($item->name) }}?')">

                                                    @csrf
                                                    @method('PUT')

                                                    <input type="hidden" name="status_akun" value="ditolak">

                                                    <button type="submit"
                                                        class="action-button bg-red-50 hover:bg-red-100 text-red-700">

                                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                                        Tolak

                                                    </button>

                                                </form>

                                            @endif

                                            @if($item->status_akun === 'terverifikasi')
                                                <span class="text-xs text-green-700 font-semibold">
                                                    Aktif
                                                </span>
                                            @elseif($item->status_akun === 'ditolak')
                                                <span class="text-xs text-red-600 font-semibold">
                                                    Ditolak
                                                </span>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center">

                                        <div class="flex flex-col items-center text-gray-400">
                                            <i data-lucide="users" class="w-12 h-12 mb-3"></i>

                                            <p class="font-semibold">
                                                Tidak ada data pengguna
                                            </p>

                                            <p class="text-xs mt-1">
                                                @if(request('search'))
                                                    Tidak ditemukan pengguna dengan kata kunci tersebut.
                                                @else
                                                    Belum ada masyarakat yang terdaftar.
                                                @endif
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

                <!-- PAGINATION -->

                @if($pengguna->hasPages())

                    <div class="p-5 md:p-6 border-t border-gray-100">
                        {{ $pengguna->appends(request()->query())->links() }}
                    </div>

                @endif

            </section>

            <!-- FOOTER -->

            <footer class="mt-10 pt-6 pb-5 border-t border-gray-200">

                <div class="flex flex-col sm:flex-row justify-between items-center gap-3">

                    <p class="text-xs text-gray-400">
                        © {{ date('Y') }} Palopo GreenCare. All rights reserved.
                    </p>

                    <div class="flex items-center gap-2 text-xs text-green-700 font-semibold">
                        <i data-lucide="leaf" class="w-4 h-4"></i>
                        Environmental Care System
                    </div>

                </div>

            </footer>

        </main>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (window.lucide) {
        lucide.createIcons();
    }

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar?.classList.add('sidebar-open');
        overlay?.classList.add('overlay-open');
        document.body.classList.add('sidebar-active');

        openButton?.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar?.classList.remove('sidebar-open');
        overlay?.classList.remove('overlay-open');
        document.body.classList.remove('sidebar-active');

        openButton?.setAttribute('aria-expanded', 'false');
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    sidebar?.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 1024) {
                closeSidebar();
            }
        });
    });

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
