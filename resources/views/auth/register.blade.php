<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .register-bg {
            background:
                radial-gradient(circle at 10% 10%, rgba(34,197,94,.09), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(21,128,61,.08), transparent 30%),
                #f1f6f2;
        }

        .brand-panel {
            background: linear-gradient(145deg, #14532d, #166534, #15803d);
        }

        .input-field {
            width: 100%;
            padding: 10px 16px 10px 46px;
            border: 1px solid #dce7df;
            border-radius: 12px;
            background: #f9fbf9;
            color: #1f2937;
            outline: none;
            transition: .2s ease;
        }

        .input-field:focus {
            border-color: #16a34a;
            background: white;
            box-shadow: 0 0 0 4px rgba(34,197,94,.10);
        }

        .register-button {
            background: linear-gradient(135deg, #166534, #15803d);
            transition: all .25s ease;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(21,128,61,.22);
        }

        /* =====================================
           ABSTRACT ORGANIC DECORATION
        ===================================== */

        .decor-circle {
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .abstract-art {
            position: relative;
            width: 100%;
            height: 175px;
            margin-top: 18px;
            overflow: hidden;
            isolation: isolate;
        }

        /* Garis lengkung utama */
        .abstract-art::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 210px;
            left: 5%;
            top: 5px;
            border: 1px solid rgba(190,242,100,.38);
            border-radius: 50%;
            transform: rotate(-22deg);
        }

        /* Garis lengkung kedua */
        .abstract-art::after {
            content: "";
            position: absolute;
            width: 290px;
            height: 170px;
            right: -8%;
            bottom: 0;
            border: 1px solid rgba(255,255,255,.20);
            border-radius: 50%;
            transform: rotate(28deg);
        }

        .abstract-line {
            position: absolute;
            border: 1px solid rgba(190,242,100,.35);
            border-radius: 50%;
            pointer-events: none;
        }

        .abstract-line.one {
            width: 190px;
            height: 190px;
            right: 7%;
            top: -25px;
        }

        .abstract-line.two {
            width: 125px;
            height: 125px;
            left: 15%;
            bottom: -35px;
            border-color: rgba(255,255,255,.22);
        }

        .abstract-line.three {
            width: 250px;
            height: 95px;
            left: 25%;
            top: 65px;
            transform: rotate(-28deg);
            border-color: rgba(255,255,255,.16);
        }

        .abstract-dot {
            position: absolute;
            width: 8px;
            height: 8px;
            background: #bef264;
            border-radius: 50%;
            right: 22%;
            top: 35%;
            box-shadow: 0 0 18px rgba(190,242,100,.65);
        }

        .abstract-content {
            position: absolute;
            left: 7%;
            bottom: 30px;
            z-index: 2;
        }

        @media (max-width: 1023px) {
            .abstract-art {
                max-width: 480px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 640px) {
            .abstract-art {
                height: 170px;
                margin-top: 15px;
            }

            .abstract-art::before {
                width: 260px;
                height: 150px;
            }

            .abstract-line.one {
                width: 130px;
                height: 130px;
            }
        }
    </style>
</head>

<body class="register-bg min-h-screen flex items-center justify-center p-3 md:p-4">

    <main class="w-full max-w-5xl">

        <div class="grid lg:grid-cols-2 bg-white rounded-[30px]
                    overflow-hidden shadow-[0_20px_70px_rgba(20,83,45,0.12)]
                    min-h-[738px]">

            <!-- =================================
                 PANEL KIRI: BRANDING
            ================================== -->

            <section class="brand-panel relative overflow-hidden
                            text-white p-7 md:p-9 lg:p-10
                            flex flex-col justify-between">

                <!-- Ornamen latar -->
                <div class="decor-circle w-80 h-80 -top-28 -right-24"></div>
                <div class="decor-circle w-64 h-64 -bottom-24 -left-20"></div>
                <div class="decor-circle w-40 h-40 top-1/2 -right-16"></div>

                <!-- Logo -->
                <div class="relative z-10">

                    <div class="flex items-center gap-3">

                        <div class="w-12 h-12 rounded-2xl
                                    bg-white/15 border border-white/20
                                    flex items-center justify-center">

                            <i data-lucide="leaf" class="w-7 h-7"></i>

                        </div>

                        <div>
                            <h1 class="text-xl font-extrabold">
                                Palopo GreenCare
                            </h1>

                            <p class="text-xs text-green-100">
                                Environmental Care System
                            </p>
                        </div>

                    </div>

                </div>

                <!-- Konten utama -->
                <div class="relative z-10 py-12 lg:py-0">

                    <div class="inline-flex items-center gap-2
                                px-4 py-2 rounded-full
                                bg-white/10 border border-white/15
                                text-green-100 text-xs font-semibold mb-7">

                        <span class="w-2 h-2 rounded-full bg-lime-300"></span>

                        BERGABUNG BERSAMA KAMI

                    </div>

                    <h2 class="text-3xl md:text-4xl
                               font-extrabold leading-tight">

                        Mulai Peduli
                        <span class="text-lime-300">
                            Lingkungan
                        </span>
                        Kota Palopo.

                    </h2>

                    <p class="text-green-100 leading-relaxed
                              mt-6 max-w-md text-sm md:text-base">

                        Bergabunglah bersama masyarakat Kota Palopo
                        untuk mewujudkan lingkungan yang bersih,
                        sehat, dan nyaman melalui Palopo GreenCare.

                    </p>

                    <!-- ABSTRACT ORGANIC DECORATION -->

                    <div class="abstract-art">

                        <div class="abstract-line one"></div>
                        <div class="abstract-line two"></div>
                        <div class="abstract-line three"></div>

                        <div class="abstract-dot"></div>

                        <div class="abstract-content">

                            <div class="flex items-center gap-3 mb-4">

                                <div class="w-11 h-11 rounded-xl
                                            bg-white/10 border border-white/15
                                            flex items-center justify-center">

                                    <i data-lucide="sprout"
                                       class="w-6 h-6 text-lime-300"></i>

                                </div>

                                <div>
                                    <p class="text-sm font-bold">
                                        Satu Langkah untuk Lingkungan
                                    </p>

                                    <p class="text-xs text-green-200 mt-1">
                                        Bersama membangun Palopo yang lebih hijau.
                                    </p>
                                </div>

                            </div>

                            <div class="flex gap-2 items-center">

                                <span class="w-8 h-[2px] bg-lime-300"></span>

                                <span class="text-[10px] tracking-[.2em]
                                             font-semibold text-green-200">
                                    GREEN COMMUNITY
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Footer panel -->
                <div class="relative z-10 border-t border-white/15 pt-6">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl
                                    bg-white/10 flex items-center
                                    justify-center">

                            <i data-lucide="heart-handshake"
                               class="w-5 h-5 text-lime-200"></i>

                        </div>

                        <div>
                            <p class="text-sm font-bold">
                                Peduli Lingkungan, Peduli Masa Depan
                            </p>

                            <p class="text-xs text-green-200 mt-1">
                                Bersama membangun Palopo yang lebih hijau.
                            </p>
                        </div>

                    </div>

                </div>

            </section>


            <!-- =================================
                 PANEL KANAN: REGISTRASI
            ================================== -->

            <section class="p-6 md:p-8 lg:p-9
                flex flex-col justify-center">

                <div class="max-w-md w-full mx-auto">

                    <!-- Heading -->
                    <div class="mb-4">

                        <div class="w-11 h-11 rounded-2xl
                                    bg-green-100 text-green-800
                                    flex items-center justify-center mb-6">

                            <i data-lucide="user-round-plus"
                               class="w-7 h-7"></i>

                        </div>

                        <p class="text-xs font-bold tracking-[.18em]
                                  text-green-700 uppercase mb-3">

                            SELAMAT DATANG

                        </p>

                        <h2 class="text-2xl font-extrabold
                                   text-gray-900 tracking-tight">

                            Buat Akun Baru

                        </h2>

                        <p class="text-sm text-gray-500 mt-3 leading-relaxed">

                            Daftarkan diri Anda untuk menggunakan
                            layanan Palopo GreenCare.

                        </p>

                    </div>


                    <!-- NOTIFIKASI ERROR -->
                    @if($errors->any())

                        <div class="flex items-start gap-3
                                    bg-red-50 border border-red-200
                                    text-red-700 rounded-xl p-4 mb-6">

                            <i data-lucide="alert-circle"
                               class="w-5 h-5 shrink-0 mt-0.5"></i>

                            <div class="text-sm">

                                <p class="font-bold mb-2">
                                    Registrasi belum berhasil.
                                </p>

                                <ul class="list-disc pl-5 space-y-1">

                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    @endif


                    <!-- FORM REGISTRASI -->
                    <form action="{{ route('register.process') }}"
                          method="POST"
                          class="space-y-2.5">

                        @csrf

                        <!-- NAMA LENGKAP -->
                        <div>

                            <label for="name"
                                   class="block text-sm font-semibold
                                          text-gray-700 mb-1">

                                Nama Lengkap

                            </label>

                            <div class="relative">

                                <i data-lucide="user"
                                   class="absolute left-4 top-1/2
                                          -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="name"
                                    placeholder="Masukkan nama lengkap"
                                    class="input-field"
                                >

                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div>

                            <label for="email"
                                   class="block text-sm font-semibold
                                          text-gray-700 mb-2">

                                Alamat Email

                            </label>

                            <div class="relative">

                                <i data-lucide="mail"
                                   class="absolute left-4 top-1/2
                                          -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="input-field"
                                >

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <label for="password"
                                   class="block text-sm font-semibold
                                          text-gray-700 mb-2">

                                Password

                            </label>

                            <div class="relative">

                                <i data-lucide="lock"
                                   class="absolute left-4 top-1/2
                                          -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="input-field pr-12"
                                >

                                <button
                                    type="button"
                                    class="toggle-password absolute right-4
                                           top-1/2 -translate-y-1/2
                                           text-gray-400 hover:text-green-700"
                                    data-target="password"
                                    aria-label="Tampilkan password">

                                    <i data-lucide="eye"
                                       class="w-5 h-5"></i>

                                </button>

                            </div>

                        </div>


                        <!-- KONFIRMASI PASSWORD -->
                        <div>

                            <label for="password_confirmation"
                                   class="block text-sm font-semibold
                                          text-gray-700 mb-2">

                                Konfirmasi Password

                            </label>

                            <div class="relative">

                                <i data-lucide="shield-check"
                                   class="absolute left-4 top-1/2
                                          -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="input-field pr-12"
                                >

                                <button
                                    type="button"
                                    class="toggle-password absolute right-4
                                           top-1/2 -translate-y-1/2
                                           text-gray-400 hover:text-green-700"
                                    data-target="password_confirmation"
                                    aria-label="Tampilkan konfirmasi password">

                                    <i data-lucide="eye"
                                       class="w-5 h-5"></i>

                                </button>

                            </div>

                        </div>


                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="register-button w-full flex items-center
                                   justify-center gap-3 text-white
                                   font-bold py-3 rounded-xl shadow-md">

                            <span>Daftar Sekarang</span>

                            <i data-lucide="arrow-right"
                               class="w-5 h-5"></i>

                        </button>

                    </form>


                    <!-- LOGIN -->
                    <div class="text-center mt-3">

                        <p class="text-sm text-gray-500">

                            Sudah memiliki akun?

                            <a href="{{ route('login') }}"
                               class="text-green-700 font-bold
                                      hover:text-green-900
                                      hover:underline transition">

                                Masuk sekarang

                            </a>

                        </p>

                    </div>


                    <!-- FOOTER -->
                    <div class="mt-4 pt-3 border-t border-gray-100
            text-center">

                        <div class="flex items-center
                                    justify-center gap-2
                                    text-green-800 mb-2">

                            <i data-lucide="leaf"
                               class="w-4 h-4"></i>

                            <span class="text-sm font-bold">
                                Palopo GreenCare
                            </span>

                        </div>

                        <p class="text-xs text-gray-400">
                            © {{ date('Y') }} Palopo GreenCare.
                            All rights reserved.
                        </p>

                    </div>

                </div>

            </section>

        </div>

    </main>


    <!-- JAVASCRIPT -->
    <script>
        lucide.createIcons();

        // Toggle password dan konfirmasi password
        document.querySelectorAll('.toggle-password').forEach(button => {

            button.addEventListener('click', function () {

                const targetId = this.dataset.target;
                const input = document.getElementById(targetId);

                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                this.innerHTML = isPassword
                    ? '<i data-lucide="eye-off" class="w-5 h-5"></i>'
                    : '<i data-lucide="eye" class="w-5 h-5"></i>';

                this.setAttribute(
                    'aria-label',
                    isPassword
                        ? 'Sembunyikan password'
                        : 'Tampilkan password'
                );

                lucide.createIcons();

            });

        });
    </script>

</body>
</html>
