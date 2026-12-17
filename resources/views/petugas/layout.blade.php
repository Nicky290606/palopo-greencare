<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Palopo GreenCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar {
            width: 285px;
            background: #123f2d;
        }
        .main-content { margin-left: 285px; }
        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 11px;
            color: #c7ddd0;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }
        .menu-link:hover, .menu-link.active {
            color: white;
            background: #23784e;
        }
        .menu-link.active {
            border-left: 3px solid #86efac;
        }
        @media(max-width: 1023px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>

<body class="bg-[#f3f7f4] min-h-screen text-slate-800">

<aside class="sidebar fixed inset-y-0 left-0 z-40 flex flex-col text-white">

    <div class="px-6 py-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-green-700/60 flex items-center justify-center">
                <i data-lucide="leaf" class="w-6 h-6 text-green-300"></i>
            </div>
            <div>
                <h1 class="font-bold text-[15px]">Palopo GreenCare</h1>
                <p class="text-[10px] text-green-300 mt-1 tracking-wider">
                    FIELD OPERATIONS
                </p>
            </div>
        </div>
    </div>

    <div class="mx-4 mt-6 p-4 rounded-xl bg-white/[0.07] border border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-green-700/60 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5 text-green-300"></i>
            </div>
            <div>
                <p class="text-[10px] text-green-300 tracking-wider">ACCESS LEVEL</p>
                <p class="text-xs font-bold mt-1">Field Officer</p>
            </div>
        </div>
    </div>

    <div class="px-4 mt-8">
        <p class="text-[10px] font-bold text-green-400 tracking-[2px] px-3 mb-3">
            MAIN WORKSPACE
        </p>

        <nav class="space-y-2">

            <a href="{{ route('petugas.dashboard') }}"
               class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                Dashboard
            </a>

            <a href="{{ route('petugas.pengaduan.index') }}"
               class="menu-link {{ request()->routeIs('petugas.pengaduan.*') ? 'active' : '' }}">
                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                <span>Pengaduan Ditugaskan</span>
                <span class="ml-auto bg-yellow-400 text-yellow-950 text-[10px] font-bold px-2 py-1 rounded-md">
                    {{ $jumlahPenugasan ?? 0 }}
                </span>
            </a>

            <a href="{{ route('petugas.monitoring.index') }}"
               class="menu-link {{ request()->routeIs('petugas.monitoring.*') ? 'active' : '' }}">
                <i data-lucide="activity" class="w-5 h-5"></i>
                Monitoring Penanganan
            </a>

            <a href="{{ route('petugas.penyelesaian.index') }}"
               class="menu-link {{ request()->routeIs('petugas.penyelesaian.*') ? 'active' : '' }}">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                Ringkasan Penyelesaian
            </a>

        </nav>
    </div>

    <div class="px-4 mt-9">
        <p class="text-[10px] font-bold text-green-400 tracking-[2px] px-3 mb-3">
            SYSTEM INFORMATION
        </p>

        <nav class="space-y-2">
            <a href="{{ route('petugas.informasi.index') }}"
               class="menu-link {{ request()->routeIs('petugas.informasi.*') ? 'active' : '' }}">
                <i data-lucide="user-round" class="w-5 h-5"></i>
                Informasi Petugas
            </a>

            <a href="{{ route('petugas.penugasan.index') }}"
               class="menu-link {{ request()->routeIs('petugas.penugasan.*') ? 'active' : '' }}">
                <i data-lucide="database" class="w-5 h-5"></i>
                Data Penugasan
            </a>
        </nav>
    </div>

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

<div class="main-content min-h-screen">

    <header class="bg-white border-b border-gray-100 px-5 md:px-8 py-4 sticky top-0 z-30">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-semibold text-gray-400 tracking-wider">
                    PALOPO GREENCARE / FIELD OPERATIONS
                </p>
                <h2 class="text-lg font-extrabold text-slate-900 mt-1">
                    @yield('title')
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-xs font-bold text-slate-900">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-1">Field Officer</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-100 border border-green-200 flex items-center justify-center">
                    <i data-lucide="user-round" class="w-5 h-5 text-green-800"></i>
                </div>
            </div>
        </div>
    </header>

    <main class="p-5 md:p-8 lg:p-9">

        @yield('content')

        <footer class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-4 pb-5">
            <p class="text-[10px] text-gray-400">
                © {{ date('Y') }} Palopo GreenCare. Field Operations System.
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl text-xs font-bold">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Keluar dari Sistem
                </button>
            </form>
        </footer>

    </main>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
