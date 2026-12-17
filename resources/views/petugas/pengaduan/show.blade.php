<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengaduan | Palopo GreenCare</title>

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
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f3f7f4;
        }

        /* SIDEBAR */

        .sidebar {
            width: 270px;
            height: 100vh;
            height: 100dvh;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 60;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #153d2c;
            color: white;
            transition: transform .3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.2);
            border-radius: 10px;
        }

        .main-content {
            width: calc(100% - 270px);
            min-height: 100vh;
            margin-left: 270px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border-radius: 11px;
            color: #c7ddd0;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .menu-link:hover {
            color: white;
            background: rgba(255,255,255,.09);
        }

        .menu-link.active {
            color: white;
            background: #23734b;
            border-left: 3px solid #86efac;
        }

        .menu-link i {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* HEADER */

        .main-header {
            background: white;
            border-bottom: 1px solid #e5ece7;
        }

        /* HERO */

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(
                115deg,
                #14532d,
                #166534 55%,
                #15803d
            );
            border: 1px solid #166534;
            border-radius: 22px;
            padding: 32px 36px;
            min-height: 190px;
            box-shadow: 0 10px 25px rgba(20,83,45,.08);
        }

        .hero-section::before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            right: -100px;
            top: -250px;
            pointer-events: none;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.10);
            right: 90px;
            bottom: -190px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        /* CONTENT */

        .content-card {
            background: white;
            border: 1px solid #edf1ee;
            border-radius: 17px;
            box-shadow: 0 2px 8px rgba(15,23,42,.025);
        }

        .info-box {
            min-width: 0;
            background: #f8faf9;
            border: 1px solid #edf1ee;
            border-radius: 12px;
            padding: 15px;
        }

        .form-control {
            width: 100%;
            border: 1px solid #dce5df;
            border-radius: 11px;
            padding: 12px 14px;
            background: white;
            color: #334155;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #15803d;
            box-shadow: 0 0 0 3px rgba(34,197,94,.10);
        }

        .form-control:disabled {
            background: #f3f4f6;
            cursor: not-allowed;
        }

        /* STATUS */

        .status-menunggu {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
        }

        .status-diproses {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        .status-selesai {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        /* OVERLAY */

        .sidebar-overlay {
            display: none;
        }

        /* RESPONSIVE */

        @media(max-width:1023px) {
            .sidebar {
                width: min(270px, 85vw);
                transform: translateX(-105%);
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 10px 0 35px rgba(0,0,0,.2);
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            .sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15,23,42,.55);
                z-index: 50;
            }

            body.sidebar-active {
                overflow: hidden;
            }
        }

        @media(max-width:640px) {
            .hero-section {
                padding: 25px 22px;
                border-radius: 17px;
                min-height: 0;
            }

            .hero-section h1 {
                font-size: 26px;
                line-height: 1.3;
            }

            .main-header {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            main {
                padding: 18px !important;
            }

            .content-card > div {
                padding: 18px;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

<div id="overlay" class="sidebar-overlay"></div>

{{-- =========================================
     SIDEBAR PETUGAS
========================================= --}}

<aside id="adminSidebar" class="sidebar">

    {{-- LOGO --}}
    <div class="px-6 py-6 border-b border-white/10">

        <div class="flex items-center gap-3">

            <div class="w-11 h-11 rounded-xl bg-green-700/60 flex items-center justify-center">
                <i data-lucide="leaf" class="w-6 h-6 text-green-300"></i>
            </div>

            <div>
                <h1 class="font-bold text-[15px]">
                    Palopo GreenCare
                </h1>

                <p class="text-[10px] text-green-300 mt-1 tracking-wider">
                    FIELD OPERATIONS
                </p>
            </div>

            <button id="closeSidebar"
                type="button"
                aria-label="Tutup navigasi"
                class="lg:hidden ml-auto text-green-200">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>

        </div>

    </div>

    {{-- ACCESS LEVEL --}}
    <div class="mx-4 mt-6 p-4 rounded-xl bg-white/[0.07] border border-white/10">

        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-green-700/60 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5 text-green-300"></i>
            </div>

            <div>
                <p class="text-[10px] text-green-300">
                    ACCESS LEVEL
                </p>

                <p class="text-xs font-bold mt-1">
                    Petugas Lapangan
                </p>
            </div>

        </div>

    </div>

    {{-- MAIN WORKSPACE --}}
    <div class="px-4 mt-8">

        <p class="text-[10px] font-bold text-green-400 tracking-[2px] px-3 mb-3">
            MAIN WORKSPACE
        </p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.dashboard') }}"
                class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">

                <i data-lucide="layout-dashboard"></i>
                Dashboard

            </a>

            <a href="{{ route('petugas.pengaduan.index') }}"
                class="menu-link {{ request()->routeIs('petugas.pengaduan.index', 'petugas.pengaduan.show') && !request()->is('petugas/tindak-lanjut*') ? 'active' : '' }}">

                <i data-lucide="clipboard-list"></i>
                Pengaduan Ditugaskan

            </a>

            <a href="{{ url('/petugas/tindak-lanjut') }}"
                class="menu-link {{ request()->is('petugas/tindak-lanjut*') ? 'active' : '' }}">

                <i data-lucide="refresh-cw"></i>
                Tindak Lanjut

            </a>

            <a href="{{ route('petugas.penyelesaian.index') }}"
                class="menu-link {{ request()->routeIs('petugas.penyelesaian.*') ? 'active' : '' }}">

                <i data-lucide="check-circle"></i>
                Ringkasan Penyelesaian

            </a>

        </nav>

    </div>

    {{-- SYSTEM INFORMATION --}}
    <div class="px-4 mt-9">

        <p class="text-[10px] font-bold text-green-400 tracking-[2px] px-3 mb-3">
            SYSTEM INFORMATION
        </p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.informasi.index') }}"
                class="menu-link {{ request()->routeIs('petugas.informasi.*') ? 'active' : '' }}">

                <i data-lucide="user-round"></i>
                Informasi Petugas

            </a>

            <a href="{{ route('petugas.penugasan.index') }}"
                class="menu-link {{ request()->routeIs('petugas.penugasan.*') ? 'active' : '' }}">

                <i data-lucide="clipboard-check"></i>
                Data Penugasan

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
                Sistem penugasan Petugas Palopo GreenCare berjalan dan siap digunakan.
            </p>

        </div>

    </div>

</aside>


{{-- =========================================
     MAIN CONTENT
========================================= --}}

<div class="main-content">

    {{-- HEADER --}}
    <header class="main-header px-5 md:px-8 py-4 sticky top-0 z-40">

        <div class="flex items-center justify-between gap-3">

            <div class="flex items-center gap-3">

                <button id="openSidebar"
                    type="button"
                    aria-label="Buka navigasi"
                    class="lg:hidden w-9 h-9 rounded-lg bg-green-50 text-green-800 flex items-center justify-center">

                    <i data-lucide="menu" class="w-5 h-5"></i>

                </button>

                <div>

                    <p class="text-[10px] font-semibold text-gray-400 tracking-wider">
                        PALOPO GREENCARE / FIELD OPERATIONS
                    </p>

                    <h2 class="text-lg font-extrabold text-slate-900 mt-1">
                        Detail Pengaduan
                    </h2>

                </div>

            </div>

            <div class="flex items-center gap-3 md:gap-5">

                <div class="hidden sm:flex items-center gap-2 bg-green-50 px-4 py-2 rounded-lg">

                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>

                    <span class="text-[10px] font-bold text-green-800">
                        ONLINE
                    </span>

                </div>

                <div class="hidden sm:block w-px h-9 bg-gray-200"></div>

                <div class="text-right">

                    <p class="text-xs font-bold text-slate-900">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-[10px] text-gray-400 mt-1">
                        Petugas Palopo GreenCare
                    </p>

                </div>

                <div class="w-10 h-10 rounded-xl bg-green-100 border border-green-200 flex items-center justify-center">

                    <i data-lucide="user-round" class="w-5 h-5 text-green-800"></i>

                </div>

            </div>

        </div>

    </header>


    {{-- PAGE CONTENT --}}
    <main class="p-5 md:p-7 lg:p-9">

        {{-- BREADCRUMB --}}
        <div class="flex items-center gap-2 text-xs text-gray-400 mb-6 flex-wrap">

            <a href="{{ route('petugas.dashboard') }}"
                class="hover:text-green-700">

                Dashboard

            </a>

            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>

            <a href="{{ route('petugas.pengaduan.index') }}"
                class="hover:text-green-700">

                Pengaduan Ditugaskan

            </a>

            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>

            <span class="text-green-800 font-semibold">
                Detail Pengaduan
            </span>

        </div>


        {{-- HERO --}}
        <section class="hero-section mb-7">

            <div class="hero-content">

                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-white/10 border border-white/20 mb-5">

                    <i data-lucide="clipboard-list" class="w-4 h-4 text-green-200"></i>

                    <span class="text-[10px] font-bold text-white tracking-wider">
                        FIELD ASSIGNMENT DETAILS
                    </span>

                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold text-white">
                    Detail Pengaduan
                </h1>

                <p class="text-sm text-green-100 mt-3 max-w-2xl leading-relaxed">
                    Informasi lengkap laporan masyarakat serta proses tindak lanjut penanganan pengaduan lingkungan.
                </p>

            </div>

        </section>


        {{-- NOTIFIKASI BERHASIL --}}
        @if(session('success'))

            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-6 flex items-center gap-3">

                <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center shrink-0">

                    <i data-lucide="check-circle" class="w-5 h-5"></i>

                </div>

                <div>

                    <p class="text-sm font-bold">
                        Informasi Berhasil
                    </p>

                    <p class="text-xs mt-1">
                        {{ session('success') }}
                    </p>

                </div>

            </div>

        @endif


        {{-- NOTIFIKASI ERROR --}}
        @if(session('error'))

            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 flex items-center gap-3">

                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>

                <p class="text-sm">
                    {{ session('error') }}
                </p>

            </div>

        @endif


        {{-- VALIDASI --}}
        @if($errors->any())

            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-5 mb-6">

                <div class="flex items-center gap-2 mb-3">

                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>

                    <p class="font-bold text-sm">
                        Periksa Kembali Data Berikut
                    </p>

                </div>

                <ul class="list-disc pl-6 text-xs space-y-1">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- =====================================
             INFORMASI PENGADUAN
        ====================================== --}}

        <section class="content-card mb-7 overflow-hidden">

            <div class="p-6 border-b border-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div>

                        <p class="text-[9px] font-bold text-green-700 tracking-widest">
                            REPORT INFORMATION
                        </p>

                        <h2 class="text-lg font-extrabold text-slate-900 mt-2">
                            Informasi Pengaduan
                        </h2>

                        <p class="text-xs text-gray-400 mt-1">
                            Rincian laporan yang ditugaskan kepada Anda.
                        </p>

                    </div>

                    {{-- STATUS --}}
                    @if($pengaduan->status === 'menunggu')

                        <span class="inline-flex items-center gap-2 status-menunggu px-4 py-2 rounded-full text-xs font-bold w-fit">

                            <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                            Menunggu

                        </span>

                    @elseif($pengaduan->status === 'diproses')

                        <span class="inline-flex items-center gap-2 status-diproses px-4 py-2 rounded-full text-xs font-bold w-fit">

                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            Diproses

                        </span>

                    @elseif($pengaduan->status === 'selesai')

                        <span class="inline-flex items-center gap-2 status-selesai px-4 py-2 rounded-full text-xs font-bold w-fit">

                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            Selesai

                        </span>

                    @else

                        <span class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full text-xs font-bold w-fit">

                            {{ ucfirst($pengaduan->status) }}

                        </span>

                    @endif

                </div>

            </div>


            <div class="p-6">

                {{-- IDENTITAS LAPORAN --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

                    {{-- JUDUL --}}
                    <div class="info-box">

                        <div class="flex items-center gap-2 mb-3">

                            <i data-lucide="file-text" class="w-4 h-4 text-green-700"></i>

                            <p class="text-[10px] font-bold text-gray-400 tracking-wider">
                                JUDUL PENGADUAN
                            </p>

                        </div>

                        <p class="text-sm font-bold text-slate-800">
                            {{ $pengaduan->judul ?? '-' }}
                        </p>

                    </div>


                    {{-- KATEGORI MASTER --}}
                    <div class="info-box">

                        <div class="flex items-center gap-2 mb-3">

                            <i data-lucide="layers" class="w-4 h-4 text-green-700"></i>

                            <p class="text-[10px] font-bold text-gray-400 tracking-wider">
                                KATEGORI
                            </p>

                        </div>

                        <p class="text-sm font-bold text-slate-800">

                            {{ $pengaduan->kategoriMaster?->name ?? $pengaduan->kategori ?? '-' }}

                        </p>

                    </div>


                    {{-- LOKASI --}}
                    <div class="info-box">

                        <div class="flex items-center gap-2 mb-3">

                            <i data-lucide="map-pin" class="w-4 h-4 text-green-700"></i>

                            <p class="text-[10px] font-bold text-gray-400 tracking-wider">
                                LOKASI PENGADUAN
                            </p>

                        </div>

                        <p class="text-sm font-bold text-slate-800">
                            {{ $pengaduan->lokasi ?? '-' }}
                        </p>

                    </div>


                    {{-- TANGGAL --}}
                    <div class="info-box">

                        <div class="flex items-center gap-2 mb-3">

                            <i data-lucide="calendar-days" class="w-4 h-4 text-green-700"></i>

                            <p class="text-[10px] font-bold text-gray-400 tracking-wider">
                                TANGGAL PENGADUAN
                            </p>

                        </div>

                        <p class="text-sm font-bold text-slate-800">
                            {{ $pengaduan->created_at?->format('d F Y, H:i') ?? '-' }}
                        </p>

                    </div>

                </div>


                {{-- DESKRIPSI --}}
                <div class="mb-5">

                    <div class="flex items-center gap-2 mb-3">

                        <i data-lucide="align-left" class="w-4 h-4 text-green-700"></i>

                        <p class="text-xs font-bold text-slate-700">
                            Deskripsi Pengaduan
                        </p>

                    </div>

                    <div class="bg-[#f8faf9] border border-gray-100 rounded-xl p-5">

                        <p class="text-sm leading-7 text-slate-600 whitespace-pre-line">{{ $pengaduan->deskripsi ?? '-' }}</p>

                    </div>

                </div>


                {{-- FOTO BUKTI --}}
                @if($pengaduan->foto)

                    <div>

                        <div class="flex items-center gap-2 mb-3">

                            <i data-lucide="image" class="w-4 h-4 text-green-700"></i>

                            <p class="text-xs font-bold text-slate-700">
                                Foto Bukti Pengaduan
                            </p>

                        </div>

                        <div class="bg-[#f8faf9] border border-gray-100 rounded-xl p-4">

                            <a href="{{ asset('storage/' . $pengaduan->foto) }}"
                                target="_blank"
                                rel="noopener noreferrer">

                                <img
                                    src="{{ asset('storage/' . $pengaduan->foto) }}"
                                    alt="Foto bukti pengaduan"
                                    loading="lazy"
                                    class="max-w-full md:max-w-lg max-h-[420px] object-contain rounded-xl border border-gray-200 shadow-sm"
                                >

                            </a>

                            <p class="text-[10px] text-gray-400 mt-3">
                                Klik foto untuk melihat ukuran penuh.
                            </p>

                        </div>

                    </div>

                @else

                    <div class="bg-gray-50 border border-dashed border-gray-200 rounded-xl p-5">

                        <div class="flex items-center gap-3">

                            <i data-lucide="image-off" class="w-5 h-5 text-gray-400"></i>

                            <p class="text-xs text-gray-500">
                                Masyarakat tidak melampirkan foto bukti pengaduan.
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </section>


        {{-- =====================================
             FORM TINDAK LANJUT
        ====================================== --}}

        <section class="content-card mb-7 overflow-hidden">

            <div class="p-6 border-b border-gray-100">

                <p class="text-[9px] font-bold text-green-700 tracking-widest">
                    FIELD RESPONSE MANAGEMENT
                </p>

                <h2 class="text-lg font-extrabold text-slate-900 mt-2">
                    Tindak Lanjut Pengaduan
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Perbarui status dan masukkan catatan hasil penanganan.
                </p>

            </div>


            <div class="p-6">

                <form
                    action="{{ route('petugas.pengaduan.updateStatus', $pengaduan->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    {{-- STATUS --}}
                    <div class="mb-6">

                        <label for="status"
                            class="block text-xs font-bold text-slate-700 mb-2">

                            Status Penanganan

                        </label>

                        <select
                            name="status"
                            id="status"
                            required
                            class="form-control"
                        >

                            <option value="diproses"
                                @selected(old('status', $pengaduan->status === 'menunggu' ? 'diproses' : $pengaduan->status) === 'diproses')>

                                Diproses

                            </option>

                            <option value="selesai"
                                @selected(old('status', $pengaduan->status === 'menunggu' ? 'diproses' : $pengaduan->status) === 'selesai')>

                                Selesai

                            </option>

                        </select>

                        @error('status')

                            <p class="text-xs text-red-600 mt-2">
                                {{ $message }}
                            </p>

                        @enderror

                        <p class="text-[11px] text-gray-400 mt-2">
                            Pilih Diproses jika laporan sedang ditangani, atau Selesai jika penanganan telah selesai.
                        </p>

                    </div>


                    {{-- CATATAN --}}
                    <div class="mb-7">

                        <div class="flex items-center justify-between gap-3 mb-2">

                            <label for="catatan_petugas"
                                class="block text-xs font-bold text-slate-700">

                                Catatan Penanganan

                            </label>

                            <span class="text-[10px] text-gray-400 shrink-0">
                                Maksimal 5000 karakter
                            </span>

                        </div>

                        <textarea
                            name="catatan_petugas"
                            id="catatan_petugas"
                            rows="6"
                            maxlength="5000"
                            required
                            placeholder="Tuliskan hasil pemeriksaan atau tindakan yang telah dilakukan..."
                            class="form-control resize-y"
                        >{{ old('catatan_petugas', $pengaduan->catatan_petugas) }}</textarea>

                        @error('catatan_petugas')

                            <p class="text-xs text-red-600 mt-2">
                                {{ $message }}
                            </p>

                        @enderror

                        <p class="text-[11px] text-gray-400 mt-2">
                            Berikan informasi yang jelas mengenai tindakan yang telah dilakukan terhadap pengaduan.
                        </p>

                    </div>


                    {{-- ACTION BUTTON --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-5 border-t border-gray-100">

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-green-800 hover:bg-green-900 text-white px-6 py-3 rounded-xl text-xs font-bold transition shadow-sm"
                        >

                            <i data-lucide="save" class="w-4 h-4"></i>

                            Simpan Perubahan

                        </button>


                        <a
                            href="{{ route('petugas.pengaduan.index') }}"
                            class="inline-flex items-center justify-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 px-6 py-3 rounded-xl text-xs font-bold transition"
                        >

                            <i data-lucide="arrow-left" class="w-4 h-4"></i>

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </section>


        {{-- =====================================
             CATATAN PENANGANAN TERAKHIR
        ====================================== --}}

        <section class="content-card overflow-hidden">

            <div class="p-6 border-b border-gray-100">

                <p class="text-[9px] font-bold text-green-700 tracking-widest">
                    RESPONSE HISTORY
                </p>

                <h2 class="text-lg font-extrabold text-slate-900 mt-2">
                    Catatan Penanganan Terakhir
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Informasi hasil penanganan yang telah dicatat oleh petugas.
                </p>

            </div>


            <div class="p-6">

                @if($pengaduan->catatan_petugas)

                    <div class="flex gap-4 bg-green-50 border border-green-100 rounded-xl p-5">

                        <div class="w-10 h-10 shrink-0 bg-green-100 rounded-xl flex items-center justify-center">

                            <i data-lucide="clipboard-check" class="w-5 h-5 text-green-800"></i>

                        </div>

                        <div class="min-w-0">

                            <p class="text-xs font-bold text-green-900 mb-2">
                                Catatan Petugas
                            </p>

                            <p class="text-sm text-slate-700 leading-7 whitespace-pre-line">{{ $pengaduan->catatan_petugas }}</p>

                        </div>

                    </div>

                @else

                    <div class="bg-gray-50 border border-dashed border-gray-200 rounded-xl p-8 text-center">

                        <div class="w-12 h-12 bg-gray-100 rounded-xl mx-auto flex items-center justify-center">

                            <i data-lucide="notebook-pen" class="w-6 h-6 text-gray-400"></i>

                        </div>

                        <p class="text-sm font-bold text-gray-600 mt-4">
                            Belum Ada Catatan Penanganan
                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            Catatan hasil penanganan akan ditampilkan setelah petugas menyimpan perubahan.
                        </p>

                    </div>

                @endif

            </div>

        </section>


        {{-- FOOTER --}}
        <footer class="mt-8 pb-5 flex flex-col sm:flex-row justify-between gap-3">

            <p class="text-[10px] text-gray-400">
                © {{ date('Y') }} Palopo GreenCare. Field Operations System.
            </p>

            <a href="{{ route('petugas.pengaduan.index') }}"
                class="text-xs font-semibold text-green-800 hover:text-green-950">

                Kembali ke Daftar Pengaduan →

            </a>

        </footer>

    </main>

</div>


{{-- =========================================
     JAVASCRIPT
========================================= --}}

<script>

    // ICON
    lucide.createIcons();

    // SIDEBAR MOBILE
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('overlay');

    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar.classList.add('sidebar-open');
        overlay.classList.add('active');
        document.body.classList.add('sidebar-active');
    }

    function closeSidebar() {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('active');
        document.body.classList.remove('sidebar-active');
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

</script>

</body>
</html>
