<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaduan Ditugaskan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { box-sizing: border-box; }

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
        }

        .main-content {
            margin-left: 270px;
            min-height: 100vh;
        }

        /* MENU */
        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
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

        /* STATISTICS */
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

        /* FORM */
        .form-control {
            width: 100%;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #334155;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #15803d;
            box-shadow: 0 0 0 3px rgba(34,197,94,.10);
        }

        /* TABLE */
        .table-row {
            transition: background .2s;
        }

        .table-row:hover {
            background: #f5faf6;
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

        @media(max-width:1023px) {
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
    </style>
</head>

<body>

@php
    $total = $totalPengaduan ?? 0;
    $menungguCount = $menunggu ?? 0;
    $diprosesCount = $diproses ?? 0;
    $selesaiCount = $selesai ?? 0;

    $isAssignedPage = request()->routeIs('petugas.pengaduan.index')
        && !request()->filled('status');

    $progressMenunggu = $total > 0
        ? round(($menungguCount / $total) * 100) : 0;

    $progressDiproses = $total > 0
        ? round(($diprosesCount / $total) * 100) : 0;

    $progressSelesai = $total > 0
        ? round(($selesaiCount / $total) * 100) : 0;
@endphp

{{-- SIDEBAR --}}
<aside id="sidebar" class="sidebar">

    {{-- BRAND --}}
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
                type="button"
                class="ml-auto lg:hidden p-2 hover:bg-white/10 rounded-lg"
                aria-label="Tutup sidebar">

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

    {{-- MAIN WORKSPACE --}}
    <div class="px-4 mt-8">

        <p class="nav-label">MAIN WORKSPACE</p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.dashboard') }}"
                class="menu-link">

                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>

            </a>

            <a href="{{ route('petugas.pengaduan.index') }}"
                class="menu-link {{ $isAssignedPage ? 'active' : '' }}">

                <i data-lucide="clipboard-list"></i>
                <span>Pengaduan Ditugaskan</span>

                @if(($jumlahPengaduanPetugas ?? 0) > 0)
    <span class="ml-auto text-[10px] bg-yellow-400 text-yellow-950 px-2 py-1 rounded-md">
        {{ $jumlahPengaduanPetugas }}
    </span>
@endif

            </a>

            <a href="{{ url('/petugas/tindak-lanjut') }}"
                class="menu-link {{ request()->is('petugas/tindak-lanjut*') ? 'active' : '' }}">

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

    {{-- SYSTEM INFORMATION --}}
    <div class="px-4 mt-8">

        <p class="nav-label">SYSTEM INFORMATION</p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.informasi.index') }}"
                class="menu-link">

                <i data-lucide="user-round"></i>
                <span>Informasi Petugas</span>

            </a>

            <a href="{{ route('petugas.penugasan.index') }}"
                class="menu-link">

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
                    class="lg:hidden p-2 rounded-lg bg-green-50 text-green-800">

                    <i data-lucide="menu" class="w-5 h-5"></i>

                </button>

                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                        Palopo GreenCare / Petugas
                    </p>

                    <h2 class="text-lg font-extrabold text-gray-900 mt-1">
                        Pengelolaan Pengaduan
                    </h2>
                </div>

            </div>

            <div class="flex items-center gap-3">

                <div class="hidden sm:flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    <span class="text-[10px] font-bold text-green-800">ONLINE</span>
                </div>

                <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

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
    </header>

    {{-- PAGE CONTENT --}}
    <main class="p-5 md:p-8">

        {{-- PAGE INTRO --}}
        <section class="mb-7">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <div class="flex items-center gap-2 mb-3">

                        <i data-lucide="clipboard-list" class="w-4 h-4 text-green-700"></i>

                        <p class="text-[10px] font-extrabold tracking-widest text-green-700 uppercase">
                            Field Operations Overview
                        </p>

                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        Pengaduan Ditugaskan
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Kelola dan pantau pengaduan masyarakat yang menjadi tanggung jawab Anda.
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

        {{-- FLASH MESSAGE --}}
        @if(session('success'))

            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 flex items-center gap-3">

                <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>

                <p class="text-sm font-medium">
                    {{ session('success') }}
                </p>

            </div>

        @endif

        @if(session('error'))

            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 flex items-center gap-3">

                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>

                <p class="text-sm font-medium">
                    {{ session('error') }}
                </p>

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
                        Seluruh tugas Anda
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
                        Belum ditangani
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
                        Berhasil diselesaikan
                    </p>

                </div>

            </div>

        </section>

        {{-- REPORT TABLE --}}
        <section class="panel overflow-hidden">

            {{-- TABLE HEADER --}}
            <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100">

                <div>

                    <h2 class="section-title">
                        Daftar Pengaduan Masyarakat
                    </h2>

                    <p class="section-description">
                        Daftar pengaduan yang menjadi tanggung jawab Anda.
                    </p>

                </div>

                <div class="bg-green-50 border border-green-100 text-green-800 px-4 py-2 rounded-lg">

                    <p class="text-xs font-bold">
                        {{ $pengaduans->total() }} Pengaduan
                    </p>

                </div>

            </div>

            {{-- SEARCH AND FILTER --}}
            <form action="{{ route('petugas.pengaduan.index') }}"
                method="GET"
                class="p-5 bg-gray-50 border-b border-gray-100">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">

                    {{-- SEARCH --}}
                    <div class="lg:col-span-7 relative">

                        <i data-lucide="search"
                            class="w-4 h-4 text-gray-400 absolute left-3 top-3.5"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul, lokasi, kategori, atau nama pelapor..."
                            class="form-control pl-10">

                    </div>

                    {{-- STATUS FILTER --}}
                    <div class="lg:col-span-3">

                        <select name="status" class="form-control">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="menunggu" @selected(request('status') === 'menunggu')>
                                Menunggu
                            </option>

                            <option value="diproses" @selected(request('status') === 'diproses')>
                                Diproses
                            </option>

                            <option value="selesai" @selected(request('status') === 'selesai')>
                                Selesai
                            </option>

                        </select>

                    </div>

                    {{-- BUTTON --}}
                    <div class="lg:col-span-2 flex gap-2">

                        <button type="submit"
                            class="flex-1 bg-green-700 hover:bg-green-800 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2">

                            <i data-lucide="search" class="w-4 h-4"></i>
                            Cari

                        </button>

                        <a href="{{ route('petugas.pengaduan.index') }}"
                            class="px-4 bg-white border border-gray-200 rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-100 flex items-center justify-center"
                            title="Reset filter">

                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>

                        </a>

                    </div>

                </div>

            </form>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-left whitespace-nowrap">

                    <thead class="bg-gray-50">

                        <tr class="text-[10px] uppercase tracking-wider text-gray-500">

                            <th class="px-6 py-4 font-bold">No.</th>

                            <th class="px-6 py-4 font-bold">Judul Pengaduan</th>

                            <th class="px-6 py-4 font-bold">Pelapor</th>

                            <th class="px-6 py-4 font-bold">Lokasi</th>

                            <th class="px-6 py-4 font-bold">Tanggal</th>

                            <th class="px-6 py-4 font-bold">Status</th>

                            <th class="px-6 py-4 font-bold text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($pengaduans as $index => $item)

                            <tr class="table-row">

                                {{-- NUMBER --}}
                                <td class="px-6 py-5 text-xs text-gray-500">
                                    {{ $pengaduans->firstItem() + $index }}
                                </td>

                                {{-- TITLE --}}
                                <td class="px-6 py-5">

                                    <p class="text-xs font-bold text-gray-800 max-w-[250px] truncate">
                                        {{ $item->judul }}
                                    </p>

                                    <p class="text-[10px] text-gray-400 mt-1">
                                        {{ ucfirst(str_replace('_', ' ', $item->kategori ?? '-')) }}
                                    </p>

                                </td>

                                {{-- REPORTER --}}
                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-2">

                                        <div class="w-8 h-8 rounded-full bg-green-50 text-green-700 flex items-center justify-center">

                                            <i data-lucide="user-round" class="w-4 h-4"></i>

                                        </div>

                                        <span class="text-xs text-gray-600">
                                            {{ $item->masyarakat->name ?? $item->masyarakat->nama_pengguna ?? 'Tidak tersedia' }}
                                        </span>

                                    </div>

                                </td>

                                {{-- LOCATION --}}
                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-2 max-w-[190px]">

                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gray-400 shrink-0"></i>

                                        <span class="text-xs text-gray-600 truncate">
                                            {{ $item->lokasi ?? '-' }}
                                        </span>

                                    </div>

                                </td>

                                {{-- DATE --}}
                                <td class="px-6 py-5 text-xs text-gray-500">
                                    {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-5">

                                    @if($item->status === 'menunggu')

                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-100 px-3 py-1.5 rounded-full text-[10px] font-bold">

                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu

                                        </span>

                                    @elseif($item->status === 'diproses')

                                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-100 px-3 py-1.5 rounded-full text-[10px] font-bold">

                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            Diproses

                                        </span>

                                    @elseif($item->status === 'selesai')

                                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 border border-green-100 px-3 py-1.5 rounded-full text-[10px] font-bold">

                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Selesai

                                        </span>

                                    @else

                                        <span class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full text-[10px] font-bold">
                                            {{ ucfirst($item->status ?? 'Tidak diketahui') }}
                                        </span>

                                    @endif

                                </td>

                                {{-- ACTION --}}
                                <td class="px-6 py-5 text-center">

                                    <a href="{{ route('petugas.pengaduan.show', $item->id) }}"
                                        class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg text-[10px] font-bold transition">

                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="px-6 py-14 text-center">

                                    <div class="w-12 h-12 mx-auto bg-green-50 rounded-xl flex items-center justify-center">

                                        <i data-lucide="inbox" class="w-6 h-6 text-green-600"></i>

                                    </div>

                                    <p class="text-sm font-bold text-gray-700 mt-4">
                                        Tidak Ada Pengaduan Ditemukan
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Belum ada pengaduan yang ditugaskan atau sesuai pencarian Anda.
                                    </p>

                                    <a href="{{ route('petugas.pengaduan.index') }}"
                                        class="inline-flex items-center gap-2 mt-5 text-xs font-bold text-green-800 hover:text-green-950">

                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                        Tampilkan Semua Pengaduan

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-5 border-t border-gray-100">

                {{ $pengaduans->appends(request()->query())->links() }}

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

    lucide.createIcons();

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
