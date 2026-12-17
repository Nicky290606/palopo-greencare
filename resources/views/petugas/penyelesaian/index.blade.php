
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ringkasan Penyelesaian | Palopo GreenCare</title>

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

        .page-header {
            background: white;
            border-bottom: 1px solid #e8eee9;
        }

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

        .mobile-overlay {
            display: none;
        }

        .profile-menu summary {
            list-style: none;
        }

        .profile-menu summary::-webkit-details-marker {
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
    </style>
</head>

<body>

@php
    $total = $totalPengaduan ?? 0;
    $diprosesCount = $totalDiproses ?? 0;
    $selesaiCount = $totalSelesai ?? 0;

    $persentaseSelesai = $total > 0
        ? round(($selesaiCount / $total) * 100)
        : 0;
@endphp

{{-- SIDEBAR --}}
<aside id="sidebar" class="sidebar">

    {{-- LOGO --}}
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
                type="button">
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

    {{-- SYSTEM INFORMATION --}}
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

    {{-- SYSTEM OPERATIONAL --}}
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

{{-- MOBILE OVERLAY --}}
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
                        Ringkasan Penyelesaian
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
                        <i data-lucide="check-circle" class="w-4 h-4 text-green-700"></i>

                        <p class="text-[10px] font-extrabold tracking-widest text-green-700 uppercase">
                            Completion Overview
                        </p>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        Ringkasan Penyelesaian
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Pantau hasil penanganan dan riwayat pengaduan yang telah diselesaikan.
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

        {{-- STATISTICS --}}
        <section class="mb-8">

            <div class="mb-5">
                <h2 class="section-title">Statistik Penyelesaian</h2>

                <p class="section-description">
                    Ringkasan pengaduan berdasarkan status penanganan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- TOTAL --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-gray-500">
                            Total Pengaduan
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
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

                {{-- SELESAI --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-gray-500">
                            Pengaduan Selesai
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <p class="text-3xl font-extrabold text-green-700 mt-5">
                        {{ $selesaiCount }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Berhasil diselesaikan
                    </p>

                </div>

                {{-- DIPROSES --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-gray-500">
                            Dalam Proses
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <p class="text-3xl font-extrabold text-amber-600 mt-5">
                        {{ $diprosesCount }}
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Masih dalam penanganan
                    </p>

                </div>

                {{-- PERSENTASE --}}
                <div class="stat-card">

                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-gray-500">
                            Tingkat Penyelesaian
                        </p>

                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="trending-up" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <p class="text-3xl font-extrabold text-emerald-600 mt-5">
                        {{ $persentaseSelesai }}%
                    </p>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Persentase pengaduan selesai
                    </p>

                </div>

            </div>
        </section>

        {{-- COMPLETION PROGRESS --}}
        <section class="panel p-5 md:p-6 mb-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

                <div>
                    <h2 class="section-title">
                        Kinerja Penyelesaian
                    </h2>

                    <p class="section-description">
                        Perbandingan pengaduan selesai dengan seluruh penugasan.
                    </p>
                </div>

                <span class="text-xs font-bold text-green-700 bg-green-50 px-4 py-2 rounded-lg w-fit">
                    {{ $persentaseSelesai }}% Selesai
                </span>

            </div>

            <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">

                <div class="bg-green-600 h-3 rounded-full transition-all duration-500"
                    style="width: {{ $persentaseSelesai }}%">
                </div>

            </div>

            <div class="flex justify-between items-center mt-3 text-[11px] text-gray-500">

                <span>
                    {{ $selesaiCount }} pengaduan selesai
                </span>

                <span>
                    {{ $total }} total pengaduan
                </span>

            </div>

        </section>

        {{-- COMPLETED REPORTS --}}
        <section class="panel overflow-hidden mb-8">

            <div class="p-5 md:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100">

                <div>
                    <h2 class="section-title">
                        Riwayat Pengaduan Selesai
                    </h2>

                    <p class="section-description">
                        Daftar pengaduan yang telah berhasil ditangani oleh petugas.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold text-green-700 bg-green-50 px-4 py-2.5 rounded-lg w-fit">

                    <i data-lucide="check-circle" class="w-4 h-4"></i>

                    {{ $selesaiCount }} Pengaduan

                </div>

            </div>

            <div class="p-5 md:p-6">

                {{-- SEARCH --}}
                <form action="{{ route('petugas.penyelesaian.index') }}"
                    method="GET"
                    class="mb-6">

                    <div class="flex flex-col sm:flex-row gap-2">

                        <div class="relative w-full sm:max-w-md">

                            <i data-lucide="search"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400">
                            </i>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari judul, lokasi, kategori, atau pelapor..."
                                class="w-full border border-gray-200 rounded-lg pl-10 pr-4 py-3 text-xs outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100"
                            >

                        </div>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg text-xs font-bold transition">

                            <i data-lucide="search" class="w-4 h-4"></i>
                            Cari

                        </button>

                        @if(request()->filled('search'))
                            <a href="{{ route('petugas.penyelesaian.index') }}"
                                class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-3 rounded-lg text-xs font-bold transition">

                                <i data-lucide="x" class="w-4 h-4"></i>
                                Reset

                            </a>
                        @endif

                    </div>

                </form>

                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-left whitespace-nowrap">

                        <thead class="bg-gray-50">

                            <tr class="text-[10px] uppercase tracking-wider text-gray-500">

                                <th class="px-5 py-4 font-bold">No.</th>
                                <th class="px-5 py-4 font-bold">Pengaduan</th>
                                <th class="px-5 py-4 font-bold">Pelapor</th>
                                <th class="px-5 py-4 font-bold">Lokasi</th>
                                <th class="px-5 py-4 font-bold">Tanggal Update</th>
                                <th class="px-5 py-4 font-bold">Status</th>
                                <th class="px-5 py-4 font-bold text-center">Aksi</th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse($pengaduans as $item)

                                <tr class="hover:bg-green-50/40 transition">

                                    <td class="px-5 py-4 text-xs text-gray-500">
                                        {{ $pengaduans->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">

                                        <p class="text-xs font-bold text-gray-800">
                                            {{ $item->judul }}
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-1">
                                            {{ $item->kategori ?? '-' }}
                                        </p>

                                    </td>

                                    <td class="px-5 py-4 text-xs text-gray-600">
                                        {{ $item->masyarakat->name ?? $item->masyarakat->nama_pengguna ?? 'Tidak tersedia' }}
                                    </td>

                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-2 text-xs text-gray-600">

                                            <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>

                                            {{ $item->lokasi ?? 'Tidak tersedia' }}

                                        </div>

                                    </td>

                                    <td class="px-5 py-4 text-xs text-gray-500">
                                        {{ $item->updated_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">

                                        <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1.5 rounded-full text-[10px] font-bold">

                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>

                                            Selesai

                                        </span>

                                    </td>

                                    <td class="px-5 py-4 text-center">

                                        <a href="{{ route('petugas.pengaduan.show', $item->id) }}"
                                            class="inline-flex items-center gap-2 bg-green-50 hover:bg-green-100 text-green-700 px-3 py-2 rounded-lg text-[10px] font-bold transition">

                                            <i data-lucide="eye" class="w-4 h-4"></i>

                                            Detail

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="px-6 py-14 text-center">

                                        <div class="w-14 h-14 mx-auto bg-green-50 rounded-xl flex items-center justify-center">

                                            <i data-lucide="clipboard-x" class="w-7 h-7 text-green-600"></i>

                                        </div>

                                        <p class="text-sm font-bold text-gray-700 mt-4">
                                            @if(request()->filled('search'))
                                                Pengaduan Tidak Ditemukan
                                            @else
                                                Belum Ada Pengaduan Selesai
                                            @endif
                                        </p>

                                        <p class="text-xs text-gray-400 mt-2">
                                            @if(request()->filled('search'))
                                                Coba gunakan kata kunci pencarian lainnya.
                                            @else
                                                Pengaduan yang telah diselesaikan akan muncul di sini.
                                            @endif
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                @if($pengaduans->hasPages())

                    <div class="mt-6 pt-5 border-t border-gray-100">

                        {{ $pengaduans->links() }}

                    </div>

                @endif

                @if(($jumlahPengaduanPetugas ?? 0) > 0)
    <span class="ml-auto text-[10px] bg-yellow-400 text-yellow-950 px-2 py-1 rounded-md">
        {{ $jumlahPengaduanPetugas }}
    </span>
@endif

            </div>

        </section>

        {{-- INFORMATION --}}
        <section class="bg-green-50 border border-green-100 rounded-xl p-5 flex gap-3 mb-8">

            <div class="w-10 h-10 shrink-0 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">

                <i data-lucide="info" class="w-5 h-5"></i>

            </div>

            <div>

                <h3 class="text-sm font-bold text-green-900">
                    Informasi Penyelesaian
                </h3>

                <p class="text-xs text-green-800 mt-2 leading-relaxed">
                    Halaman ini menampilkan seluruh pengaduan yang telah
                    diselesaikan oleh petugas. Pilih tombol Detail untuk
                    melihat informasi pengaduan dan catatan penanganan
                </p>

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
