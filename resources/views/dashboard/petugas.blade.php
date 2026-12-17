<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f5f7f5;
            color: #24352b;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 270px;
            background: #153d2c;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 60;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        .main-content {
            margin-left: 270px;
            min-height: 100vh;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 47px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #c5d6cc;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-link i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .menu-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .menu-link.active {
            background: #23734b;
            color: white;
            box-shadow: inset 3px 0 #9be4b2;
        }

        .nav-label {
            color: #83a895;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            padding: 0 13px;
            margin-bottom: 10px;
        }

        /* HEADER */
        .page-header {
            background: white;
            border-bottom: 1px solid #e8eee9;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid #e7ede8;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(20,50,30,.025);
        }

        .stat-card {
            background: white;
            border: 1px solid #e7ede8;
            border-radius: 15px;
            padding: 21px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(20,50,30,.06);
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: #193b29;
        }

        .section-description {
            font-size: 12px;
            color: #89958d;
            margin-top: 5px;
        }

        /* PROFILE */
        .profile-menu summary {
            list-style: none;
        }

        .profile-menu summary::-webkit-details-marker {
            display: none;
        }

        /* MOBILE */
        .mobile-overlay {
            display: none;
        }

        @media(max-width: 1023px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-overlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 50;
                background: rgba(0,0,0,.45);
                opacity: 0;
                visibility: hidden;
                transition: .3s;
            }

            .mobile-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }

        /* FLOWER CHART */
        .flower-wrapper {
            position: relative;
            width: 100%;
            max-width: 350px;
            margin: 0 auto;
            padding: 8px;
        }

        #flowerChart {
            display: block;
            width: 100%;
            height: auto;
            overflow: visible;
        }

        .flower-petal {
            cursor: pointer;
            stroke: white;
            stroke-width: 5;
            stroke-linejoin: round;
            transition: filter .2s ease, stroke .2s ease;
            outline: none;
        }

        .flower-petal:hover {
            filter: brightness(1.12);
        }

        .flower-petal.selected {
            stroke: #153d2c;
            stroke-width: 7;
            filter: drop-shadow(0 4px 6px rgba(21,61,44,.2));
        }

        .flower-petal:focus-visible {
            stroke: #153d2c;
            stroke-width: 7;
        }

        /* FLOWER LEGEND */
        .flower-legend {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 14px;
            border: 1px solid #e7ede8;
            border-radius: 12px;
            background: white;
            transition: .2s;
            text-align: left;
            cursor: pointer;
        }

        .flower-legend:hover,
        .flower-legend.active {
            background: #f0fdf4;
            border-color: #86c99c;
            box-shadow: 0 0 0 2px rgba(134,201,156,.15);
        }

        .flower-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid #86c99c;
            outline-offset: 3px;
        }

        @media(max-width: 640px) {
            .flower-wrapper {
                max-width: 290px;
            }

            .stat-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

@php
    $total = $totalPengaduan ?? 0;
    $menungguCount = $menunggu ?? 0;
    $diprosesCount = $diproses ?? 0;
    $selesaiCount = $selesai ?? 0;
@endphp

{{-- SIDEBAR --}}
<aside id="sidebar" class="sidebar">

    <div class="px-6 py-6 border-b border-white/10">
        <div class="flex items-center gap-3">

            <div class="w-11 h-11 rounded-xl bg-green-700 flex items-center justify-center">
                <i data-lucide="leaf" class="w-6 h-6 text-green-200"></i>
            </div>

            <div>
                <h1 class="font-extrabold text-[15px]">
                    Palopo GreenCare
                </h1>

                <p class="text-[10px] text-green-300 mt-1 tracking-widest">
                    FIELD OPERATIONS
                </p>
            </div>

            <button id="closeSidebar"
                class="ml-auto lg:hidden p-2 hover:bg-white/10 rounded-lg"
                type="button"
                aria-label="Tutup menu">

                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

        </div>
    </div>

    {{-- ACCESS LEVEL --}}
    <div class="mx-4 mt-6 p-4 rounded-xl bg-white/[0.07] border border-white/10">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-green-700/60 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5 text-green-200"></i>
            </div>

            <div>
                <p class="text-[10px] text-green-300 tracking-wider">
                    ACCESS LEVEL
                </p>

                <p class="text-xs font-bold mt-1">
                    Field Officer
                </p>
            </div>

        </div>
    </div>

    {{-- MAIN MENU --}}
    <div class="px-4 mt-8">

        <p class="nav-label">MAIN WORKSPACE</p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.dashboard') }}"
                class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">

                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('petugas.pengaduan.index') }}"
                class="menu-link {{ request()->routeIs('petugas.pengaduan.*') && !request()->is('petugas/tindak-lanjut') ? 'active' : '' }}">

                <i data-lucide="clipboard-list"></i>
                <span>Pengaduan Ditugaskan</span>

                @if(($jumlahPengaduanPetugas ?? 0) > 0)
                    <span class="ml-auto text-[10px] bg-yellow-400 text-yellow-950 px-2 py-1 rounded-md">
                        {{ $jumlahPengaduanPetugas }}
                    </span>
                @endif

            </a>

            <a href="{{ url('/petugas/tindak-lanjut') }}"
                class="menu-link {{ request()->is('petugas/tindak-lanjut') ? 'active' : '' }}">

                <i data-lucide="refresh-cw"></i>
                <span>Tindak Lanjut</span>
            </a>

            <a href="{{ route('petugas.penyelesaian.index') }}"
                class="menu-link {{ request()->routeIs('petugas.penyelesaian.*') ? 'active' : '' }}">

                <i data-lucide="check-circle"></i>
                <span>Ringkasan Penyelesaian</span>
            </a>

        </nav>
    </div>

    {{-- INFORMATION MENU --}}
    <div class="px-4 mt-8">

        <p class="nav-label">SYSTEM INFORMATION</p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.informasi.index') }}"
                class="menu-link {{ request()->routeIs('petugas.informasi.*') ? 'active' : '' }}">

                <i data-lucide="user-round"></i>
                <span>Informasi Petugas</span>
            </a>

            <a href="{{ route('petugas.penugasan.index') }}"
                class="menu-link {{ request()->routeIs('petugas.penugasan.*') ? 'active' : '' }}">

                <i data-lucide="database"></i>
                <span>Data Penugasan</span>
            </a>

        </nav>
    </div>

    {{-- SYSTEM STATUS --}}
    <div class="mt-auto p-4">

        <div class="rounded-xl bg-green-950/40 border border-green-700/50 p-4">

            <div class="flex items-center gap-2">

                <span class="w-2 h-2 bg-green-400 rounded-full"></span>

                <p class="text-[10px] font-bold tracking-wider text-green-300">
                    SYSTEM OPERATIONAL
                </p>

            </div>

            <p class="text-[11px] leading-relaxed text-green-100/80 mt-3">
                Sistem operasional Palopo GreenCare siap digunakan.
            </p>

        </div>
    </div>

</aside>

<div id="overlay" class="mobile-overlay"></div>

{{-- MAIN CONTENT --}}
<div class="main-content">

    {{-- HEADER --}}
    <header class="page-header sticky top-0 z-30">

        <div class="px-5 md:px-8 py-4 flex items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <button id="openSidebar"
                    type="button"
                    class="lg:hidden p-2 rounded-lg bg-green-50 text-green-800"
                    aria-label="Buka menu">

                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div>

                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                        Palopo GreenCare / Petugas
                    </p>

                    <h2 class="text-lg font-extrabold text-gray-900 mt-1">
                        Dashboard
                    </h2>

                </div>
            </div>

            <div class="flex items-center gap-3">

                <div class="hidden sm:flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg">

                    <span class="w-2 h-2 rounded-full bg-green-500"></span>

                    <span class="text-[10px] font-bold text-green-800">
                        ONLINE
                    </span>

                </div>

                <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">

                        <p class="text-xs font-bold text-gray-800">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-1">
                            Field Officer
                        </p>

                    </div>

                    {{-- PROFILE DROPDOWN --}}
                    <details class="profile-menu relative">

                        <summary class="cursor-pointer flex items-center gap-2">

                            <div class="w-10 h-10 rounded-xl bg-green-100 border border-green-200 text-green-800 flex items-center justify-center font-extrabold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>

                        </summary>

                        <div class="absolute right-0 top-14 w-56 bg-white border border-gray-100 rounded-xl shadow-xl py-2 z-50">

                            <div class="px-4 py-3 border-b border-gray-100">

                                <p class="text-xs font-bold text-gray-800">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-[10px] text-gray-400 mt-1">
                                    Field Officer
                                </p>

                            </div>


                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50">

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

    {{-- PAGE CONTENT --}}
    <main class="p-5 md:p-8">

        {{-- PAGE INTRO --}}
        <section class="mb-7">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <div class="flex items-center gap-2 mb-3">

                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-green-700"></i>

                        <p class="text-[10px] font-extrabold tracking-widest text-green-700 uppercase">
                            Field Operations Overview
                        </p>

                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        Selamat Datang, {{ auth()->user()->name }}
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Pantau dan kelola pengaduan lingkungan yang menjadi tanggung jawab Anda.
                    </p>

                </div>

                <div class="panel px-5 py-4">

                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        Tanggal Sistem
                    </p>

                    <p class="text-sm font-bold text-gray-800 mt-2">
                        {{ now()->translatedFormat('d F Y') }}
                    </p>

                </div>

            </div>
        </section>

        {{-- NOTIFICATION --}}
        @if($menungguCount > 0)

            <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 mb-7">

                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>

                <div class="min-w-0">

                    <p class="text-sm font-bold text-amber-900">
                        {{ $menungguCount }} pengaduan menunggu penanganan
                    </p>

                    <p class="text-xs text-amber-800 mt-1">
                        Silakan periksa daftar pengaduan yang ditugaskan kepada Anda.
                    </p>

                </div>

                <a href="{{ route('petugas.pengaduan.index') }}"
                    class="ml-auto text-xs font-bold text-amber-800 whitespace-nowrap hover:underline">

                    Periksa

                </a>

            </div>

        @else

            <div class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl px-5 py-4 mb-7">

                <div class="w-10 h-10 rounded-xl bg-green-100 text-green-700 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>

                <div>

                    <p class="text-sm font-bold text-green-800">
                        Tidak ada pengaduan yang menunggu
                    </p>

                    <p class="text-xs text-green-700 mt-1">
                        Penugasan Anda telah masuk tahap penanganan atau selesai.
                    </p>

                </div>

            </div>

        @endif

        {{-- STATISTICS --}}
        <section class="mb-8">

            <div class="mb-5">

                <h2 class="section-title">
                    Ringkasan Operasional
                </h2>

                <p class="section-description">
                    Statistik pengaduan berdasarkan penugasan Anda.
                </p>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- TOTAL --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">

                        <p class="text-xs font-semibold text-gray-500">
                            Total Penugasan
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                        </div>

                    </div>

                    <p class="text-3xl font-extrabold text-gray-900 mt-5">
                        {{ $total }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Seluruh pengaduan ditugaskan
                    </p>

                </div>

                {{-- MENUNGGU --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">

                        <p class="text-xs font-semibold text-gray-500">
                            Menunggu
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>

                    </div>

                    <p class="text-3xl font-extrabold text-amber-600 mt-5">
                        {{ $menungguCount }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Belum ditindaklanjuti
                    </p>

                </div>

                {{-- DIPROSES --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">

                        <p class="text-xs font-semibold text-gray-500">
                            Diproses
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                        </div>

                    </div>

                    <p class="text-3xl font-extrabold text-blue-600 mt-5">
                        {{ $diprosesCount }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Sedang dalam penanganan
                    </p>

                </div>

                {{-- SELESAI --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">

                        <p class="text-xs font-semibold text-gray-500">
                            Selesai
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>

                    </div>

                    <p class="text-3xl font-extrabold text-emerald-600 mt-5">
                        {{ $selesaiCount }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Pengaduan telah diselesaikan
                    </p>

                </div>

            </div>
        </section>

        {{-- RECENT REPORTS --}}
        <section class="panel overflow-hidden mb-8">

            <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100">

                <div>

                    <h2 class="section-title">
                        Pengaduan Terbaru
                    </h2>

                    <p class="section-description">
                        Daftar pengaduan terbaru yang ditugaskan kepada Anda.
                    </p>

                </div>

                <a href="{{ route('petugas.pengaduan.index') }}"
                    class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg text-xs font-bold transition">

                    Lihat Semua

                    <i data-lucide="arrow-right" class="w-4 h-4"></i>

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left whitespace-nowrap">

                    <thead class="bg-gray-50">

                        <tr class="text-[10px] uppercase tracking-wider text-gray-500">

                            <th class="px-6 py-4 font-bold">No.</th>
                            <th class="px-6 py-4 font-bold">Pengaduan</th>
                            <th class="px-6 py-4 font-bold">Pelapor</th>
                            <th class="px-6 py-4 font-bold">Lokasi</th>
                            <th class="px-6 py-4 font-bold">Tanggal</th>
                            <th class="px-6 py-4 font-bold">Status</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($pengaduanTerbaru ?? [] as $index => $item)

                            <tr class="hover:bg-green-50/40 transition">

                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-6 py-4">

                                    <p class="text-xs font-bold text-gray-800">
                                        {{ $item->judul ?? '-' }}
                                    </p>

                                    <p class="text-[10px] text-gray-400 mt-1">
                                        {{ $item->kategori ?? '-' }}
                                    </p>

                                </td>

                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $item->masyarakat->name ?? $item->masyarakat->nama_pengguna ?? 'Tidak tersedia' }}
                                </td>

                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $item->lokasi ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($item->status === 'menunggu')

                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-1.5 rounded-full text-[10px] font-bold">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                            Menunggu
                                        </span>

                                    @elseif($item->status === 'diproses')

                                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-[10px] font-bold">
                                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                                            Diproses
                                        </span>

                                    @elseif($item->status === 'selesai')

                                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1.5 rounded-full text-[10px] font-bold">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                            Selesai
                                        </span>

                                    @else

                                        <span class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full text-[10px] font-bold">
                                            {{ ucfirst($item->status ?? 'Tidak diketahui') }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-14 text-center">

                                    <div class="w-12 h-12 mx-auto bg-green-50 rounded-xl flex items-center justify-center">

                                        <i data-lucide="inbox" class="w-6 h-6 text-green-600"></i>

                                    </div>

                                    <p class="text-sm font-bold text-gray-700 mt-4">
                                        Belum Ada Pengaduan
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Pengaduan yang ditugaskan akan muncul di sini.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/70">

                <p class="text-[10px] text-gray-400">
                    Menampilkan maksimal 5 pengaduan terbaru.
                </p>

            </div>

        </section>

        {{-- MONITORING DAN GRAFIK --}}
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-8">

            {{-- FLOWER CHART --}}
            <div class="panel p-5 md:p-6 xl:col-span-2">

                <div class="flex items-center justify-between mb-5">

                    <div>

                        <h2 class="section-title">
                            Analisis Status Pengaduan
                        </h2>

                        <p class="section-description">
                            Visualisasi tiga status pengaduan petugas.
                        </p>

                    </div>

                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                        <i data-lucide="flower-2" class="w-5 h-5"></i>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">

                    {{-- GRAFIK BUNGA --}}
                    <div>

                        <div class="flower-wrapper">

                            <svg id="flowerChart"
                                viewBox="0 0 420 340"
                                class="w-full h-auto"
                                xmlns="http://www.w3.org/2000/svg">

                                {{-- KELOPAK MENUNGGU --}}
                                <path
                                    data-status="menunggu"
                                    class="flower-petal"
                                    d="M210 174
                                       C183 158 145 139 145 91
                                       C145 48 173 20 210 20
                                       C247 20 275 48 275 91
                                       C275 139 237 158 210 174 Z"
                                    fill="#F59E0B"
                                    transform="rotate(0 210 174)"
                                    role="button"
                                    tabindex="0"
                                    aria-label="Pilih status Menunggu"
                                    aria-pressed="false"
                                />

                                {{-- KELOPAK DIPROSES --}}
                                <path
                                    data-status="diproses"
                                    class="flower-petal"
                                    d="M210 174
                                       C183 158 145 139 145 91
                                       C145 48 173 20 210 20
                                       C247 20 275 48 275 91
                                       C275 139 237 158 210 174 Z"
                                    fill="#3B82F6"
                                    transform="rotate(240 210 174)"
                                    role="button"
                                    tabindex="0"
                                    aria-label="Pilih status Diproses"
                                    aria-pressed="false"
                                />

                                {{-- KELOPAK SELESAI --}}
                                <path
                                    data-status="selesai"
                                    class="flower-petal"
                                    d="M210 174
                                       C183 158 145 139 145 91
                                       C145 48 173 20 210 20
                                       C247 20 275 48 275 91
                                       C275 139 237 158 210 174 Z"
                                    fill="#16A34A"
                                    transform="rotate(120 210 174)"
                                    role="button"
                                    tabindex="0"
                                    aria-label="Pilih status Selesai"
                                    aria-pressed="false"
                                />

                            </svg>

                        </div>

                    </div>

                    {{-- LEGENDA --}}
                    <div class="space-y-4">

                        {{-- TOTAL PENGADUAN --}}
                        <div class="bg-green-50 border border-green-100 rounded-xl p-4">

                            <p class="text-[10px] font-bold text-green-700 uppercase">
                                Total Pengaduan
                            </p>

                            <p class="text-3xl font-extrabold text-green-900 mt-2">
                                {{ $total }}
                            </p>

                            <p class="text-[10px] text-green-700 mt-1">
                                Seluruh penugasan Anda
                            </p>

                        </div>

                        {{-- MENUNGGU --}}
                        <button type="button"
                            class="flower-legend"
                            data-status="menunggu"
                            aria-pressed="false">

                            <span class="flower-dot bg-amber-400"></span>

                            <span class="flex-1">

                                <span class="block text-xs font-bold text-gray-700">
                                    Menunggu
                                </span>

                                <span class="block text-[10px] text-gray-400 mt-1">
                                    Belum ditindaklanjuti
                                </span>

                            </span>

                            <span class="text-lg font-extrabold text-amber-600">
                                {{ $menungguCount }}
                            </span>

                        </button>

                        {{-- DIPROSES --}}
                        <button type="button"
                            class="flower-legend"
                            data-status="diproses"
                            aria-pressed="false">

                            <span class="flower-dot bg-blue-500"></span>

                            <span class="flex-1">

                                <span class="block text-xs font-bold text-gray-700">
                                    Diproses
                                </span>

                                <span class="block text-[10px] text-gray-400 mt-1">
                                    Sedang dalam penanganan
                                </span>

                            </span>

                            <span class="text-lg font-extrabold text-blue-600">
                                {{ $diprosesCount }}
                            </span>

                        </button>

                        {{-- SELESAI --}}
                        <button type="button"
                            class="flower-legend"
                            data-status="selesai"
                            aria-pressed="false">

                            <span class="flower-dot bg-green-500"></span>

                            <span class="flex-1">

                                <span class="block text-xs font-bold text-gray-700">
                                    Selesai
                                </span>

                                <span class="block text-[10px] text-gray-400 mt-1">
                                    Telah diselesaikan
                                </span>

                            </span>

                            <span class="text-lg font-extrabold text-green-600">
                                {{ $selesaiCount }}
                            </span>

                        </button>

                    </div>

                </div>

            </div>

            {{-- AKSES CEPAT --}}
            <div class="panel p-6">

                <h2 class="section-title">
                    Akses Cepat
                </h2>

                <p class="section-description mb-5">
                    Akses fitur operasional petugas.
                </p>

                <div class="space-y-3">

                    <a href="{{ route('petugas.pengaduan.index') }}"
                        class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:bg-green-50 hover:border-green-200 transition">

                        <div class="w-10 h-10 rounded-lg bg-green-50 text-green-700 flex items-center justify-center">
                            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                        </div>

                        <div class="flex-1">

                            <p class="text-xs font-bold text-gray-800">
                                Pengaduan Ditugaskan
                            </p>

                            <p class="text-[10px] text-gray-400 mt-1">
                                Periksa daftar pengaduan
                            </p>

                        </div>

                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

                    </a>

                    <a href="{{ url('/petugas/tindak-lanjut') }}"
                        class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:bg-green-50 hover:border-green-200 transition">

                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                            <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                        </div>

                        <div class="flex-1">

                            <p class="text-xs font-bold text-gray-800">
                                Tindak Lanjut
                            </p>

                            <p class="text-[10px] text-gray-400 mt-1">
                                Kelola penanganan pengaduan
                            </p>

                        </div>

                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

                    </a>

                    <a href="{{ route('petugas.penyelesaian.index') }}"
                        class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:bg-green-50 hover:border-green-200 transition">

                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>

                        <div class="flex-1">

                            <p class="text-xs font-bold text-gray-800">
                                Ringkasan Penyelesaian
                            </p>

                            <p class="text-[10px] text-gray-400 mt-1">
                                Lihat pengaduan selesai
                            </p>

                        </div>

                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

                    </a>

                </div>

            </div>

        </section>

        {{-- FOOTER --}}
        <footer class="mt-8 pt-5 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-3">

            <p class="text-[10px] text-gray-400">
                © {{ date('Y') }} Palopo GreenCare. Field Operations System.
            </p>

            <p class="text-[10px] text-gray-400">
                Sistem Informasi Pengelolaan Pengaduan Lingkungan
            </p>

        </footer>

    </main>
</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =================================
       ICON
    ================================= */

    if (window.lucide) {
        lucide.createIcons();
    }

    /* =================================
       INTERAKSI GRAFIK BUNGA
    ================================= */

    const petals = document.querySelectorAll('.flower-petal');
    const legends = document.querySelectorAll('.flower-legend');

    function selectStatus(status) {

        // Reset dan pilih kelopak
        petals.forEach(function (petal) {

            const selected = petal.dataset.status === status;

            petal.classList.toggle('selected', selected);
            petal.setAttribute(
                'aria-pressed',
                selected ? 'true' : 'false'
            );

        });

        // Reset dan pilih kartu legenda
        legends.forEach(function (legend) {

            const selected = legend.dataset.status === status;

            legend.classList.toggle('active', selected);
            legend.setAttribute(
                'aria-pressed',
                selected ? 'true' : 'false'
            );

        });

    }

    // KLIK KELOPAK BUNGA
    petals.forEach(function (petal) {

        petal.addEventListener('click', function () {
            selectStatus(this.dataset.status);
        });

        // Dukungan keyboard
        petal.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                selectStatus(this.dataset.status);

            }

        });

    });

    // KLIK KARTU LEGENDA
    legends.forEach(function (legend) {

        legend.addEventListener('click', function () {

            selectStatus(this.dataset.status);

        });

    });


    /* =================================
       MOBILE SIDEBAR
    ================================= */

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {

        sidebar.classList.add('open');
        overlay.classList.add('active');

        document.body.style.overflow = 'hidden';

    }

    function closeSidebar() {

        sidebar.classList.remove('open');
        overlay.classList.remove('active');

        document.body.style.overflow = '';

    }

    openButton?.addEventListener('click', openSidebar);

    closeButton?.addEventListener('click', closeSidebar);

    overlay?.addEventListener('click', closeSidebar);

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
