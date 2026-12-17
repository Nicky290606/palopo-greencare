
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Penugasan | Palopo GreenCare</title>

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
            min-width: 0;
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

        .menu-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .menu-link.active {
            background: #23734b;
            color: white;
            box-shadow: inset 3px 0 #9be4b2;
        }

        .menu-link i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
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

        .profile-menu summary {
            list-style: none;
        }

        .profile-menu summary::-webkit-details-marker {
            display: none;
        }

        .profile-menu[open] summary {
            color: #166534;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .assignment-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .assignment-table th {
            padding: 15px 16px;
            background: #f8faf9;
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .7px;
            white-space: nowrap;
            border-bottom: 1px solid #e8eee9;
        }

        .assignment-table td {
            padding: 16px;
            border-bottom: 1px solid #edf1ee;
            font-size: 12px;
            vertical-align: middle;
        }

        .assignment-table tbody tr:hover {
            background: #fafdfb;
        }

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
    </style>
</head>

<body class="min-h-screen">

@php
    /*
    |--------------------------------------------------------------------------
    | IDENTITAS PETUGAS
    |--------------------------------------------------------------------------
    */

    $userLogin = auth()->user();

    $namaPetugas = $userLogin->name ?? 'Petugas';
    $emailPetugas = $userLogin->email ?? '-';

    /*
    |--------------------------------------------------------------------------
    | STATISTIK DATA PENUGASAN
    |--------------------------------------------------------------------------
    | Mengambil data berdasarkan petugas yang sedang login.
    | Statistik dihitung langsung dari database agar tidak
    | bergantung sepenuhnya pada variabel controller.
    */

    $queryPenugasan = \App\Models\Pengaduan::where(
        'petugas_id',
        auth()->id()
    );

    $jumlahTotal = (clone $queryPenugasan)->count();

    $jumlahMenunggu = (clone $queryPenugasan)
        ->where('status', 'menunggu')
        ->count();

    $jumlahDiproses = (clone $queryPenugasan)
        ->where('status', 'diproses')
        ->count();

    $jumlahSelesai = (clone $queryPenugasan)
        ->where('status', 'selesai')
        ->count();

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
    <div class="px-4 mt-9">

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

    {{-- STATUS SISTEM --}}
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

{{-- OVERLAY MOBILE --}}
<div id="overlay" class="mobile-overlay"></div>

{{-- MAIN CONTENT --}}
<div class="main-content min-h-screen">

    {{-- HEADER --}}
    <header class="page-header sticky top-0 z-30">

        <div class="px-5 md:px-8 py-4 flex items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <button id="openSidebar"
                    type="button"
                    class="lg:hidden p-2 rounded-lg bg-green-50 text-green-800"
                    aria-label="Buka sidebar">

                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">
                        Palopo GreenCare / Petugas
                    </p>

                    <h2 class="text-lg font-extrabold text-gray-900 mt-1">
                        Data Penugasan
                    </h2>
                </div>

            </div>

            {{-- HEADER KANAN --}}
            <div class="flex items-center gap-3">

                <div class="hidden sm:flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg">

                    <span class="w-2 h-2 rounded-full bg-green-500"></span>

                    <span class="text-[10px] font-bold text-green-800">
                        ONLINE
                    </span>

                </div>

                <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

                {{-- PROFIL --}}
                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">

                        <p class="text-xs font-bold text-gray-800">
                            {{ $namaPetugas }}
                        </p>

                        <p class="text-[10px] text-gray-400 mt-1">
                            Field Officer
                        </p>

                    </div>

                    <details class="profile-menu relative">

                        <summary class="cursor-pointer flex items-center gap-2">

                            <div class="w-10 h-10 rounded-xl bg-green-100 border border-green-200 text-green-800 flex items-center justify-center font-extrabold">
                                {{ strtoupper(substr($namaPetugas, 0, 1)) }}
                            </div>

                            <i data-lucide="chevron-down"
                                class="w-4 h-4 text-gray-500"></i>

                        </summary>

                        <div class="absolute right-0 top-14 w-56 bg-white border border-gray-100 rounded-xl shadow-xl py-2 z-50">

                            <div class="px-4 py-3 border-b border-gray-100">

                                <p class="text-xs font-bold text-gray-800">
                                    {{ $namaPetugas }}
                                </p>

                                <p class="text-[10px] text-gray-400 mt-1">
                                    {{ $emailPetugas }}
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

    {{-- CONTENT --}}
    <main class="p-5 md:p-8">

        {{-- PAGE INTRO --}}
        <section class="mb-7">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <div class="flex items-center gap-2 mb-3">

                        <i data-lucide="database" class="w-4 h-4 text-green-700"></i>

                        <p class="text-[10px] font-extrabold tracking-widest text-green-700 uppercase">
                            Assignment Overview
                        </p>

                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        Data Penugasan
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Pantau seluruh pengaduan yang telah ditugaskan kepada petugas.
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

       
{{-- RINGKASAN STATISTIK --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7">

    {{-- TOTAL PENUGASAN --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-5 overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-green-600"></div>

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500">
                    Total Penugasan
                </p>

                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ $totalPenugasan }}
                </h3>

                <p class="text-xs text-slate-400 mt-2">
                    Seluruh pengaduan
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                <i data-lucide="clipboard-list" class="w-7 h-7 text-green-700"></i>
            </div>
        </div>
    </div>

    {{-- MENUNGGU --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-5 overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400"></div>

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500">
                    Menunggu
                </p>

                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ $menunggu }}
                </h3>

                <p class="text-xs text-slate-400 mt-2">
                    Belum ditangani
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center">
                <i data-lucide="clock" class="w-7 h-7 text-amber-600"></i>
            </div>
        </div>
    </div>

    {{-- DIPROSES --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-5 overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-blue-500"></div>

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500">
                    Diproses
                </p>

                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ $diproses }}
                </h3>

                <p class="text-xs text-slate-400 mt-2">
                    Sedang ditangani
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                <i data-lucide="refresh-cw" class="w-7 h-7 text-blue-600"></i>
            </div>
        </div>
    </div>

    {{-- SELESAI --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-5 overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-green-600"></div>

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500">
                    Selesai
                </p>

                <h3 class="text-3xl font-extrabold text-slate-800 mt-3">
                    {{ $selesai }}
                </h3>

                <p class="text-xs text-slate-400 mt-2">
                    Telah diselesaikan
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                <i data-lucide="circle-check" class="w-7 h-7 text-green-600"></i>
            </div>
        </div>
    </div>

</section>


        {{-- DAFTAR PENUGASAN --}}
        <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="p-6 md:p-7 border-b border-gray-100">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center">
                            <i data-lucide="database" class="w-5 h-5 text-green-700"></i>
                        </div>

                        <div>

                            <h3 class="font-extrabold text-slate-900">
                                Riwayat Penugasan
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                Daftar pengaduan yang menjadi tanggung jawab Anda.
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg">

                        <i data-lucide="file-text" class="w-4 h-4 text-gray-500"></i>

                        <span class="text-xs font-semibold text-gray-600">
                            {{ $pengaduans->total() }} Data
                        </span>

                    </div>

                </div>

            </div>

            {{-- TABEL --}}
            <div class="table-wrapper">

                <table class="assignment-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Informasi Pengaduan</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Laporan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengaduans as $index => $pengaduan)

                            <tr>

                                <td class="font-bold text-slate-500">
                                    {{ $pengaduans->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="min-w-[170px]">

                                        <p class="font-bold text-slate-800 text-xs">
                                            {{ $pengaduan->judul }}
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-1">
                                            ID Pengaduan: #{{ $pengaduan->id }}
                                        </p>

                                    </div>
                                </td>

                                <td>
                                    <div class="flex items-center gap-2 min-w-[130px]">

                                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                            <i data-lucide="user-round" class="w-4 h-4"></i>
                                        </div>

                                        <span class="font-semibold text-slate-700 text-xs">
                                            {{ $pengaduan->masyarakat->name ?? 'Tidak tersedia' }}
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <span class="inline-flex px-2.5 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-[10px] font-bold">
                                        {{ $pengaduan->kategori ?: 'Umum' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="flex items-center gap-1.5 min-w-[130px] text-slate-600">

                                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-red-500 shrink-0"></i>

                                        <span class="text-xs">
                                            {{ $pengaduan->lokasi ?: '-' }}
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    <div class="min-w-[110px]">

                                        <p class="text-xs font-semibold text-slate-700">
                                            {{ $pengaduan->created_at?->format('d/m/Y') ?? '-' }}
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-1">
                                            {{ $pengaduan->created_at?->format('H:i') ?? '' }}
                                        </p>

                                    </div>
                                </td>

                                <td>

                                    @if ($pengaduan->status === 'menunggu')

                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-700 text-[10px] font-bold whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Menunggu
                                        </span>

                                    @elseif ($pengaduan->status === 'diproses')

                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-[10px] font-bold whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            Diproses
                                        </span>

                                    @elseif ($pengaduan->status === 'selesai')

                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-green-50 text-green-700 text-[10px] font-bold whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Selesai
                                        </span>

                                    @else

                                        <span class="inline-flex px-2.5 py-1.5 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-bold">
                                            {{ ucfirst($pengaduan->status ?? 'Tidak diketahui') }}
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <a href="{{ route('petugas.pengaduan.show', $pengaduan->id) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition text-[11px] font-bold whitespace-nowrap">

                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="py-16 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                                            <i data-lucide="clipboard-list" class="w-8 h-8 text-gray-400"></i>
                                        </div>

                                        <h4 class="font-bold text-slate-700 text-sm">
                                            Belum Ada Data Penugasan
                                        </h4>

                                        <p class="text-xs text-gray-400 mt-2 max-w-sm">
                                            Saat ini belum terdapat pengaduan yang ditugaskan kepada akun Anda.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($pengaduans->hasPages())

                <div class="px-6 py-5 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">

                    <p class="text-xs text-gray-500">
                        Menampilkan
                        <span class="font-bold text-gray-800">
                            {{ $pengaduans->firstItem() }} - {{ $pengaduans->lastItem() }}
                        </span>
                        dari
                        <span class="font-bold text-gray-800">
                            {{ $pengaduans->total() }}
                        </span>
                        penugasan
                    </p>

                    <div class="text-sm">
                        {{ $pengaduans->links() }}
                    </div>

                </div>

            @endif

        </section>

        {{-- CATATAN --}}
        <section class="mt-6 bg-green-50 border border-green-100 rounded-xl p-4">

            <div class="flex items-start gap-3">

                <i data-lucide="info" class="w-5 h-5 text-green-700 shrink-0 mt-0.5"></i>

                <div>

                    <h4 class="text-xs font-bold text-green-800">
                        Informasi Data Penugasan
                    </h4>

                    <p class="text-xs text-green-700 leading-relaxed mt-1">
                        Halaman ini menampilkan seluruh pengaduan yang ditugaskan kepada akun petugas yang sedang login. Status pengaduan diperbarui sesuai proses penanganan yang dilakukan.
                    </p>

                </div>

            </div>

        </section>

        {{-- FOOTER --}}
        <footer class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-4 pb-5">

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
        sidebar?.classList.add('open');
        overlay?.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('active');
        document.body.style.overflow = '';
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('click', function (event) {

        document.querySelectorAll('.profile-menu').forEach(function (menu) {

            if (!menu.contains(event.target)) {
                menu.removeAttribute('open');
            }

        });

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeSidebar();

            document.querySelectorAll('.profile-menu').forEach(function (menu) {
                menu.removeAttribute('open');
            });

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
