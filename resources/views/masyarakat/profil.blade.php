
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#edf3ee] min-h-screen">

    <!-- HEADER -->
    <header class="bg-white border-b border-green-200 shadow-sm px-6 py-5">

        <div class="max-w-5xl mx-auto flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-green-100
                            text-green-700 flex items-center justify-center">

                    <i data-lucide="leaf" class="w-6 h-6"></i>

                </div>

                <div>
                    <h1 class="font-extrabold text-green-900">
                        Palopo GreenCare
                    </h1>

                    <p class="text-xs text-gray-500">
                        Environmental Care System
                    </p>
                </div>

            </div>

        </div>

    </header>


    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto px-5 py-10">

        <!-- PAGE INTRO -->
        <div class="mb-8">

            <!-- LABEL DAN TOMBOL KEMBALI -->
            <div class="flex flex-wrap items-center justify-between
                        gap-4 mb-5">

                <p class="text-xs font-bold tracking-widest text-green-800">
                    AKUN SAYA
                </p>

                <!-- TOMBOL KEMBALI -->
                <a href="{{ route('masyarakat.dashboard') }}"
                   class="inline-flex items-center gap-2.5
                          bg-white border border-green-200
                          text-green-800 hover:bg-green-700
                          hover:text-white hover:border-green-700
                          font-semibold text-sm
                          px-5 py-3 rounded-xl
                          shadow-sm transition duration-200">

                    <i data-lucide="arrow-left" class="w-4 h-4"></i>

                    Kembali 

                </a>

            </div>


            <!-- JUDUL -->
            <h2 class="text-3xl font-extrabold text-gray-900">
                Profil Pengguna
            </h2>

            <p class="text-sm text-gray-600 mt-2">
                Informasi akun masyarakat Palopo GreenCare.
            </p>

        </div>


        <!-- PROFILE CARD -->
        <div class="bg-white rounded-3xl border border-green-100
                    shadow-[0_8px_30px_rgba(20,83,45,0.05)]
                    overflow-hidden">

            <!-- PROFILE HEADER -->
            <div class="bg-gradient-to-r from-green-700 to-emerald-500
                        p-8 text-white">

                <div class="flex items-center gap-5">

                    <div class="w-20 h-20 rounded-full bg-white
                                text-green-800 flex items-center
                                justify-center text-3xl font-extrabold
                                border-4 border-white/40">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>

                    <div>

                        <h3 class="text-2xl font-extrabold">
                            {{ $user->name }}
                        </h3>

                        <p class="text-sm text-green-100 mt-1">
                            Masyarakat Palopo GreenCare
                        </p>

                    </div>

                </div>

            </div>


            <!-- PROFILE INFORMATION -->
            <div class="p-7 md:p-9">

                <h3 class="font-bold text-gray-800 text-lg mb-6">
                    Informasi Pribadi
                </h3>

                <div class="grid md:grid-cols-2 gap-6">


                    <!-- NAMA -->
                    <div class="bg-[#f4f8f5] border border-green-100
                                rounded-2xl p-5">

                        <div class="flex items-center gap-2
                                    text-green-700 mb-3">

                            <i data-lucide="user-round" class="w-5 h-5"></i>

                            <span class="text-xs font-semibold">
                                Nama Lengkap
                            </span>

                        </div>

                        <p class="font-bold text-gray-800">
                            {{ $user->name }}
                        </p>

                    </div>


                    <!-- EMAIL -->
                    <div class="bg-[#f4f8f5] border border-green-100
                                rounded-2xl p-5">

                        <div class="flex items-center gap-2
                                    text-green-700 mb-3">

                            <i data-lucide="mail" class="w-5 h-5"></i>

                            <span class="text-xs font-semibold">
                                Alamat Email
                            </span>

                        </div>

                        <p class="font-bold text-gray-800 break-all">
                            {{ $user->email }}
                        </p>

                    </div>


                    <!-- JENIS AKUN -->
                    <div class="bg-[#f4f8f5] border border-green-100
                                rounded-2xl p-5">

                        <div class="flex items-center gap-2
                                    text-green-700 mb-3">

                            <i data-lucide="shield-check" class="w-5 h-5"></i>

                            <span class="text-xs font-semibold">
                                Jenis Akun
                            </span>

                        </div>

                        <p class="font-bold text-gray-800">
                            Masyarakat
                        </p>

                    </div>


                    <!-- TANGGAL BERGABUNG -->
                    <div class="bg-[#f4f8f5] border border-green-100
                                rounded-2xl p-5">

                        <div class="flex items-center gap-2
                                    text-green-700 mb-3">

                            <i data-lucide="calendar-days" class="w-5 h-5"></i>

                            <span class="text-xs font-semibold">
                                Bergabung Sejak
                            </span>

                        </div>

                        <p class="font-bold text-gray-800">
                            {{ $user->created_at?->format('d F Y') ?? '-' }}
                        </p>

                    </div>

                </div>


                <!-- ACCOUNT INFORMATION -->
                <div class="mt-8 p-5 rounded-2xl bg-green-50
                            border border-green-200">

                    <div class="flex items-start gap-3">

                        <i data-lucide="info"
                           class="w-5 h-5 text-green-700 mt-0.5"></i>

                        <div>

                            <h4 class="font-bold text-green-900 text-sm">
                                Informasi Akun
                            </h4>

                            <p class="text-sm text-green-800 mt-1 leading-relaxed">
                                Anda terdaftar sebagai pengguna masyarakat
                                Palopo GreenCare. Gunakan akun ini untuk
                                menyampaikan dan memantau pengaduan lingkungan.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-500 mt-8 pb-5">

            <div class="flex items-center justify-center gap-2
                        text-green-800 font-bold mb-2">

                <i data-lucide="leaf" class="w-4 h-4"></i>

                Palopo GreenCare

            </div>

            © {{ date('Y') }} Palopo GreenCare.
            Bersama Menjaga Lingkungan Kota Palopo.

        </footer>

    </main>


    <!-- ICON INITIALIZATION -->
    <script>
        lucide.createIcons();
    </script>

</body>
</html>
