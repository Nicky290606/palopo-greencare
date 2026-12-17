
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Administrator | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #edf4ef;
            color: #193c2a;
        }

        .profile-card {
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(21, 61, 44, .06);
        }

        .profile-banner {
            background: linear-gradient(110deg, #15803d, #10b981);
            position: relative;
            overflow: hidden;
        }

        .profile-banner::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -80px;
            top: -170px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.04),
                0 0 0 75px rgba(255,255,255,.03);
        }

        .info-card {
            background: #f3f8f4;
            border: 1px solid #d9f3e1;
            border-radius: 16px;
            padding: 20px;
            min-height: 92px;
        }

        .back-button {
            border: 1px solid #a7f3c3;
            transition: .2s;
        }

        .back-button:hover {
            background: #e0f7e8;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

@php
    $admin = auth()->user();
    $initial = strtoupper(substr($admin->name ?? 'A', 0, 1));
@endphp

<div class="min-h-screen px-5 py-9 md:px-10 xl:px-14">

    <div class="max-w-6xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 mb-8">

            <div>

                <p class="text-[10px] font-extrabold text-green-800 tracking-widest uppercase mb-3">
                    ACCOUNT / ADMINISTRATOR
                </p>

                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                    Profil Administrator
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Informasi akun administrator Palopo GreenCare.
                </p>

            </div>

           <a href="{{ $returnTo }}"
   class="back-button inline-flex items-center justify-center gap-3 bg-white rounded-xl px-5 py-3 text-xs font-bold text-green-800">

    <i data-lucide="arrow-left" class="w-4 h-4"></i>

    Kembali

</a>
        </div>


        <!-- PROFILE CARD -->
        <section class="profile-card bg-white">

            <!-- PROFILE BANNER -->
            <div class="profile-banner px-7 md:px-9 py-8 md:py-9">

                <div class="relative z-10 flex items-center gap-5">

                    <!-- AVATAR -->
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full bg-white text-green-800 flex items-center justify-center text-3xl font-extrabold border-4 border-white/40 shadow-lg flex-shrink-0">

                        {{ $initial }}

                    </div>

                    <!-- ADMIN NAME -->
                    <div class="text-white">

                        <h2 class="text-xl md:text-2xl font-extrabold">
                            {{ $admin->name }}
                        </h2>

                        <p class="text-xs md:text-sm text-green-50 mt-2">
                            Administrator Palopo GreenCare
                        </p>

                        <div class="inline-flex items-center gap-2 mt-3 bg-white/15 rounded-full px-3 py-1">

                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>

                            <span class="text-[10px] font-bold">
                                SYSTEM ADMINISTRATOR
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PROFILE CONTENT -->
            <div class="p-6 md:p-9">

                <div class="mb-6">

                    <h3 class="text-base font-extrabold text-gray-900">
                        Informasi Pribadi
                    </h3>

                    <p class="text-xs text-gray-400 mt-1">
                        Informasi akun administrator yang terdaftar dalam sistem.
                    </p>

                </div>


                <!-- INFORMATION GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- NAME -->
                    <div class="info-card">

                        <div class="flex items-center gap-2 text-green-700 mb-3">

                            <i data-lucide="user-round" class="w-4 h-4"></i>

                            <span class="text-[11px]">
                                Nama Lengkap
                            </span>

                        </div>

                        <p class="text-sm font-extrabold text-gray-800">
                            {{ $admin->name }}
                        </p>

                    </div>


                    <!-- EMAIL -->
                    <div class="info-card">

                        <div class="flex items-center gap-2 text-green-700 mb-3">

                            <i data-lucide="mail" class="w-4 h-4"></i>

                            <span class="text-[11px]">
                                Alamat Email
                            </span>

                        </div>

                        <p class="text-sm font-extrabold text-gray-800 break-all">
                            {{ $admin->email }}
                        </p>

                    </div>


                    <!-- ACCOUNT TYPE -->
                    <div class="info-card">

                        <div class="flex items-center gap-2 text-green-700 mb-3">

                            <i data-lucide="shield-check" class="w-4 h-4"></i>

                            <span class="text-[11px]">
                                Jenis Akun
                            </span>

                        </div>

                        <p class="text-sm font-extrabold text-gray-800">
                            Administrator
                        </p>

                    </div>


                    <!-- JOIN DATE -->
                    <div class="info-card">

                        <div class="flex items-center gap-2 text-green-700 mb-3">

                            <i data-lucide="calendar-days" class="w-4 h-4"></i>

                            <span class="text-[11px]">
                                Bergabung Sejak
                            </span>

                        </div>

                        <p class="text-sm font-extrabold text-gray-800">

                            {{ $admin->created_at
                                ? $admin->created_at->translatedFormat('d F Y')
                                : '-' }}

                        </p>

                    </div>

                </div>


                <!-- ACCOUNT INFORMATION -->
                <div class="mt-7 p-5 md:p-6 rounded-2xl bg-green-50 border border-green-200">

                    <div class="flex items-start gap-3">

                        <div class="w-9 h-9 rounded-xl bg-green-100 text-green-700 flex items-center justify-center flex-shrink-0">

                            <i data-lucide="info" class="w-5 h-5"></i>

                        </div>

                        <div>

                            <h4 class="text-sm font-extrabold text-gray-800">
                                Informasi Akun
                            </h4>

                            <p class="text-xs text-gray-600 mt-2 leading-relaxed">
                                Anda terdaftar sebagai administrator sistem Palopo GreenCare.
                                Gunakan akun ini untuk mengelola pengaduan masyarakat,
                                memantau aktivitas sistem, mengelola pengguna,
                                dan mengakses data laporan lingkungan.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="mt-8 text-center">

            <div class="flex items-center justify-center gap-2 text-green-800">

                <i data-lucide="leaf" class="w-4 h-4"></i>

                <span class="text-[11px] font-extrabold">
                    Palopo GreenCare
                </span>

            </div>

            <p class="text-[11px] text-gray-500 mt-2">
                © {{ date('Y') }} Palopo GreenCare.
                Bersama Menjaga Lingkungan Kota Palopo.
            </p>

        </footer>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        lucide.createIcons();
    });
</script>

</body>
</html>
