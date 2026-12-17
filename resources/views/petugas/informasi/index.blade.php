
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Petugas | Palopo GreenCare</title>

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
            min-width: 0;
        }

        /* MENU SIDEBAR */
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

        /* HEADER */
        .page-header {
            background: white;
            border-bottom: 1px solid #e8eee9;
        }

        /* DROPDOWN PROFIL */
        .profile-menu summary {
            list-style: none;
        }

        .profile-menu summary::-webkit-details-marker {
            display: none;
        }

        .profile-menu[open] summary {
            color: #166534;
        }

        /* OVERLAY MOBILE */
        .mobile-overlay {
            display: none;
        }

        /* RESPONSIVE */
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
    $userLogin = auth()->user();

    $namaPetugas = $petugas->name
        ?? $petugas->nama_pengguna
        ?? $userLogin->name
        ?? 'Petugas';

    $emailPetugas = $petugas->email
        ?? $userLogin->email
        ?? '-';

    $idPetugas = $petugas->id
        ?? $userLogin->id
        ?? '-';

    $jumlahPenugasanSidebar = \App\Models\Pengaduan::where(
        'petugas_id',
        $userLogin->id
    )->count();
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

        <p class="nav-label">
            MAIN WORKSPACE
        </p>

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

        <p class="nav-label">
            SYSTEM INFORMATION
        </p>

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

            {{-- HEADER KIRI --}}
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
                        Informasi Petugas
                    </h2>
                </div>

            </div>

            {{-- HEADER KANAN --}}
            <div class="flex items-center gap-3">

                {{-- STATUS ONLINE --}}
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

                        {{-- DROPDOWN PROFIL --}}
                        <div class="absolute right-0 top-14 w-56 bg-white border border-gray-100 rounded-xl shadow-xl py-2 z-50">

                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-xs font-bold text-gray-800">
                                    {{ $namaPetugas }}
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

    {{-- CONTENT --}}
    <main class="p-5 md:p-8 lg:p-9">

        {{-- HEADER HALAMAN --}}
        <section class="mb-7">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2 h-2 rounded-full bg-green-600"></span>

                        <p class="text-[11px] font-bold text-green-700 tracking-[2px]">
                            OFFICER INFORMATION
                        </p>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                        Informasi Petugas
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Informasi akun, hak akses, dan ringkasan aktivitas petugas.
                    </p>

                </div>

                {{-- STATUS DAN TANGGAL SISTEM --}}
                <div class="flex flex-wrap items-center gap-3">

                    <div class="inline-flex items-center gap-2 px-4 py-3 bg-green-50 border border-green-100 rounded-xl">
                        <i data-lucide="shield-check" class="w-5 h-5 text-green-700"></i>

                        <span class="text-xs font-bold text-green-800">
                            Akun Petugas Aktif
                        </span>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl px-5 py-3 shadow-sm">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Tanggal Sistem
                        </p>

                        <p class="text-sm font-bold text-gray-800 mt-2">
                            {{ now()->locale('id')->translatedFormat('d F Y') }}
                        </p>
                    </div>

                </div>

            </div>

        </section>

        {{-- PROFIL PETUGAS --}}
        <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-7">

            {{-- PROFILE BANNER --}}
            <div class="relative overflow-hidden bg-gradient-to-r from-[#073b25] via-[#11643b] to-[#168047] px-7 md:px-9 py-8">

                <div class="absolute right-8 top-1/2 -translate-y-1/2 opacity-[0.07]">
                    <i data-lucide="leaf" class="w-48 h-48"></i>
                </div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-5">

                    <div class="w-20 h-20 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <i data-lucide="user-round" class="w-11 h-11 text-white"></i>
                    </div>

                    <div class="text-white">

                        <p class="text-[11px] font-bold tracking-[2px] text-green-200 mb-2">
                            PROFIL PETUGAS
                        </p>

                        <h2 class="text-2xl font-extrabold">
                            {{ $namaPetugas }}
                        </h2>

                        <div class="flex flex-wrap items-center gap-2 mt-3">

                            <span class="inline-flex items-center gap-1.5 bg-white/15 border border-white/10 px-3 py-1.5 rounded-full text-[11px] font-medium">
                                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                                Field Officer
                            </span>

                            <span class="inline-flex items-center gap-1.5 bg-white/15 border border-white/10 px-3 py-1.5 rounded-full text-[11px] font-medium">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                Petugas
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            {{-- DETAIL AKUN --}}
            <div class="p-6 md:p-8">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                        <i data-lucide="contact-round" class="w-5 h-5 text-green-700"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">
                            Detail Informasi Akun
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Data pengguna yang terdaftar dalam sistem.
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- NAMA --}}
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-200 bg-[#fbfcfb]">

                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                            <i data-lucide="user-round" class="w-5 h-5 text-green-700"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-1">
                                Nama Petugas
                            </p>

                            <p class="font-bold text-slate-800 text-sm break-words">
                                {{ $namaPetugas }}
                            </p>
                        </div>

                    </div>

                    {{-- EMAIL --}}
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-200 bg-[#fbfcfb]">

                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5 text-blue-700"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-1">
                                Alamat Email
                            </p>

                            <p class="font-bold text-slate-800 text-sm break-all">
                                {{ $emailPetugas }}
                            </p>
                        </div>

                    </div>

                    {{-- ID --}}
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-200 bg-[#fbfcfb]">

                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                            <i data-lucide="fingerprint" class="w-5 h-5 text-amber-700"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-1">
                                ID Pengguna
                            </p>

                            <p class="font-bold text-slate-800 text-sm">
                                {{ $idPetugas }}
                            </p>
                        </div>

                    </div>

                    {{-- HAK AKSES --}}
                    <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-200 bg-[#fbfcfb]">

                        <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-5 h-5 text-purple-700"></i>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-1">
                                Hak Akses
                            </p>

                            <p class="font-bold text-green-700 text-sm">
                                Petugas
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- RINGKASAN AKTIVITAS --}}
        <section class="mb-7">

            <div class="mb-5">
                <h3 class="text-lg font-extrabold text-slate-900">
                    Ringkasan Aktivitas
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Statistik pengaduan yang menjadi tanggung jawab Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                {{-- MENUNGGU --}}
                <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-5 overflow-hidden">

                    <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400"></div>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm font-semibold text-slate-500">
                                Menunggu
                            </p>

                            <h4 class="text-3xl font-extrabold text-slate-800 mt-3">
                                {{ $menunggu ?? 0 }}
                            </h4>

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

                            <h4 class="text-3xl font-extrabold text-slate-800 mt-3">
                                {{ $diproses ?? 0 }}
                            </h4>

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

                            <h4 class="text-3xl font-extrabold text-slate-800 mt-3">
                                {{ $selesai ?? 0 }}
                            </h4>

                            <p class="text-xs text-slate-400 mt-2">
                                Telah diselesaikan
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center">
                            <i data-lucide="circle-check" class="w-7 h-7 text-green-600"></i>
                        </div>

                    </div>
                </div>

            </div>

        </section>

        {{-- INFORMASI TUGAS DAN TANGGUNG JAWAB --}}
        <section class="grid grid-cols-1 xl:grid-cols-5 gap-5 mb-5">

            {{-- ALUR PENANGANAN --}}
            <div class="xl:col-span-3 bg-white rounded-2xl border border-gray-200 shadow-sm p-6 md:p-7">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center">
                        <i data-lucide="workflow" class="w-5 h-5 text-green-700"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">
                            Alur Penanganan Pengaduan
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Tahapan pekerjaan petugas.
                        </p>
                    </div>

                </div>

                <div class="space-y-5">

                    {{-- TAHAP 1 --}}
                    <div class="flex gap-4">

                        <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                            <i data-lucide="inbox" class="w-5 h-5 text-green-700"></i>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-slate-900">
                                01. Menerima Pengaduan
                            </h4>

                            <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                Memeriksa pengaduan masyarakat yang telah ditugaskan oleh admin.
                            </p>
                        </div>

                    </div>

                    {{-- TAHAP 2 --}}
                    <div class="flex gap-4">

                        <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                            <i data-lucide="file-pen-line" class="w-5 h-5 text-blue-600"></i>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-slate-900">
                                02. Melakukan Tindak Lanjut
                            </h4>

                            <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                Menangani pengaduan sesuai penugasan dan kondisi di lapangan.
                            </p>
                        </div>

                    </div>

                    {{-- TAHAP 3 --}}
                    <div class="flex gap-4">

                        <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                            <i data-lucide="camera" class="w-5 h-5 text-amber-600"></i>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-slate-900">
                                03. Melengkapi Dokumentasi
                            </h4>

                            <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                Menambahkan bukti dokumentasi kegiatan penanganan pengaduan.
                            </p>
                        </div>

                    </div>

                    {{-- TAHAP 4 --}}
                    <div class="flex gap-4">

                        <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                            <i data-lucide="file-check" class="w-5 h-5 text-purple-600"></i>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-slate-900">
                                04. Menyelesaikan Pengaduan
                            </h4>

                            <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                Mengisi ringkasan hasil penanganan setelah pekerjaan selesai.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- TANGGUNG JAWAB --}}
            <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm p-6 md:p-7">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5 text-amber-700"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-900">
                            Tanggung Jawab
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Ketentuan petugas.
                        </p>
                    </div>

                </div>

                <div class="space-y-4">

                    @foreach ([
                        'Menangani pengaduan sesuai penugasan.',
                        'Memperbarui status penanganan secara berkala.',
                        'Menyertakan dokumentasi yang sesuai.',
                        'Mengisi ringkasan penyelesaian dengan benar.'
                    ] as $tanggungJawab)

                        <div class="flex items-start gap-3">

                            <div class="w-7 h-7 rounded-lg bg-green-50 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-4 h-4 text-green-700"></i>
                            </div>

                            <p class="text-sm text-slate-600 leading-relaxed pt-1">
                                {{ $tanggungJawab }}
                            </p>

                        </div>

                    @endforeach

                </div>

                {{-- CATATAN --}}
                <div class="mt-7 p-4 rounded-xl bg-green-50 border border-green-100">

                    <div class="flex items-start gap-3">

                        <i data-lucide="info" class="w-5 h-5 text-green-700 shrink-0 mt-0.5"></i>

                        <p class="text-xs text-green-800 leading-relaxed">
                            Pastikan seluruh proses penanganan tercatat dengan baik dalam sistem Palopo GreenCare.
                        </p>

                    </div>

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

    // ICON
    lucide.createIcons();

    // SIDEBAR MOBILE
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

    // DROPDOWN PROFIL
    document.addEventListener('click', function (event) {

        document.querySelectorAll('.profile-menu').forEach(function (menu) {

            if (!menu.contains(event.target)) {
                menu.removeAttribute('open');
            }

        });

    });

    // TUTUP DENGAN TOMBOL ESCAPE
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeSidebar();

            document.querySelectorAll('.profile-menu').forEach(function (menu) {
                menu.removeAttribute('open');
            });

        }

    });

    // RESET SIDEBAR SAAT LAYAR DIPERBESAR
    window.addEventListener('resize', function () {

        if (window.innerWidth >= 1024) {
            closeSidebar();
        }

    });

});
</script>

</body>
</html>
