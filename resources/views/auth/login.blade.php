
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .login-bg {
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
            padding: 12px 16px 12px 46px;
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

        .login-button {
            background: linear-gradient(135deg, #166534, #15803d);
            transition: all .25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(21,128,61,.22);
        }

        .decor-circle {
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }



/* =========================================
   PAL0PO GREENCARE - ORGANIC ABSTRACT
========================================= */

.photo-composition {
    position: relative;
    width: 100%;
    height: 175px;
    margin-top: 18px;
    isolation: isolate;
}

/* Lingkaran dekoratif */
.photo-composition::before {
    content: "";
    position: absolute;
    width: 175px;
    height: 175px;
    right: 2%;
    top: -12px;
    border: 1px solid rgba(190,242,100,.40);
    border-radius: 50%;
    z-index: -1;
}

.photo-composition::after {
    content: "";
    position: absolute;
    width: 90px;
    height: 90px;
    left: 5%;
    bottom: 5px;
    background: rgba(190,242,100,.12);
    filter: blur(28px);
    border-radius: 50%;
    z-index: -1;
}

/* Foto utama */
.photo-main {
    position: absolute;
    left: 5%;
    right: 4%;
    top: 9px;
    height: 150px;
    overflow: hidden;

    border-radius:
        34% 9% 31% 13% /
        19% 13% 22% 17%;

    border: 1px solid rgba(255,255,255,.38);

    box-shadow:
        0 16px 35px rgba(0,0,0,.20),
        0 0 0 6px rgba(255,255,255,.045);

    transform: rotate(-1deg);
    background: #166534;
}

/* Gambar gedung DLH */
.photo-main img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 52%;
    filter: saturate(.95) contrast(1.03);
    transition: transform .7s ease;
}

.photo-main:hover img {
    transform: scale(1.045);
}

/* Overlay transparan */
.photo-main::after {
    content: "";
    position: absolute;
    inset: 0;

    background: linear-gradient(
        to top,
        rgba(8,52,29,.68) 0%,
        rgba(8,52,29,.12) 48%,
        rgba(8,52,29,.04) 100%
    );

    pointer-events: none;
}

/* Garis lingkaran */
.photo-outline {
    position: absolute;
    width: 110px;
    height: 110px;
    right: 0;
    bottom: -2px;
    border: 1px solid rgba(217,249,157,.55);
    border-radius: 50%;
    z-index: -1;
}

/* Ikon daun */
.photo-leaf {
    position: absolute;
    right: 7%;
    top: 0;
    width: 34px;
    height: 34px;
    color: #d9f99d;
    transform: rotate(25deg);
    z-index: 2;
    opacity: .95;
}

/* Caption */
.photo-caption {
    position: absolute;
    z-index: 3;
    left: 10%;
    bottom: 19px;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 8px 13px;

    color: white;
    background: rgba(7,53,30,.72);

    border: 1px solid rgba(255,255,255,.22);
    border-radius: 30px;

    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);

    font-size: 10px;
    font-weight: 700;
    letter-spacing: .35px;
    max-width: 85%;
}

@media (max-width: 1023px) {
    .photo-composition {
        max-width: 480px;
        margin-left: auto;
        margin-right: auto;
    }
}

@media (max-width: 640px) {
    .photo-composition {
        height: 190px;
        margin-top: 20px;
    }

    .photo-main {
        height: 165px;
        left: 4%;
        right: 4%;
    }

    .photo-caption {
        left: 7%;
        bottom: 13px;
        font-size: 9px;
        padding: 7px 10px;
    }

    .photo-composition::before {
        width: 130px;
        height: 130px;
    }

    .photo-leaf {
        width: 27px;
        height: 27px;
    }
}

    </style>
</head>

<body class="login-bg min-h-screen flex items-center justify-center p-4 md:p-8">

   <main class="w-full max-w-5xl">

        <div class="grid lg:grid-cols-2 bg-white rounded-[30px]
                    overflow-hidden shadow-[0_20px_70px_rgba(20,83,45,0.12)]
                    min-h-[560px]">

            <!-- PANEL KIRI -->
            <section class="brand-panel relative overflow-hidden
                          text-white p-7 md:p-9 lg:p-10
                            flex flex-col justify-between">

                <!-- Ornamen -->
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

                <!-- Konten Utama -->
                <div class="relative z-10 py-12 lg:py-0">

                    <div class="inline-flex items-center gap-2
                                px-4 py-2 rounded-full
                                bg-white/10 border border-white/15
                                text-green-100 text-xs font-semibold mb-7">

                        <span class="w-2 h-2 rounded-full bg-lime-300"></span>

                        SISTEM INFORMASI LINGKUNGAN

                    </div>

                    <h2 class="text-3xl md:text-4xl
                               font-extrabold leading-tight">

                        Bersama Menjaga
                        <span class="text-lime-300">
                            Lingkungan
                        </span>
                        Kota Palopo.

                    </h2>

                    <p class="text-green-100 leading-relaxed
                              mt-6 max-w-md text-sm md:text-base">

                        Wujudkan lingkungan yang bersih, sehat,
                        dan nyaman melalui layanan pengaduan
                        lingkungan yang mudah dan transparan.

                    </p>

                

<!-- ORGANIC ABSTRACT DLH PHOTO -->

<div class="photo-composition">

    <!-- Ornamen lingkaran -->
    <div class="photo-outline"></div>

    <!-- Ornamen daun -->
    <i data-lucide="leaf"
       class="photo-leaf">
    </i>

    <!-- Foto utama gedung DLH Palopo -->
    <div class="photo-main">

        <img
            src="{{ asset('images/dlh-palopo.png') }}"
            alt="Gedung Dinas Lingkungan Hidup Kota Palopo"
            loading="eager"
        >

    </div>

    <!-- Caption foto -->
    <div class="photo-caption">

        <i data-lucide="leaf"
           class="w-4 h-4 text-lime-300">
        </i>

        <span>
            DINAS LINGKUNGAN HIDUP KOTA PALOPO
        </span>

    </div>

</div>


                <!-- Footer Panel -->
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


            <!-- PANEL KANAN: LOGIN -->
            <section class="p-7 md:p-9 lg:p-10
                flex flex-col justify-center">

                <div class="max-w-md w-full mx-auto">

                    <!-- Heading -->
                    <div class="mb-6">

                        <div class="w-12 h-12 rounded-2xl
                                    bg-green-100 text-green-800
                                    flex items-center justify-center mb-6">

                            <i data-lucide="user-round"
                               class="w-7 h-7"></i>

                        </div>

                        <p class="text-xs font-bold tracking-[.18em]
                                  text-green-700 uppercase mb-3">

                            SELAMAT DATANG KEMBALI

                        </p>

                        <h2 class="text-2xl font-extrabold
                                   text-gray-900 tracking-tight">

                            Masuk ke Akun Anda

                        </h2>

                        <p class="text-sm text-gray-500 mt-3 leading-relaxed">

                            Silakan masukkan email dan password
                            untuk melanjutkan ke Palopo GreenCare.

                        </p>

                    </div>


                  
                    <!-- NOTIFIKASI SUKSES -->
                    @if(session('success'))
                        <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4">

                            <i data-lucide="check-circle-2"
                               class="w-5 h-5 text-green-600 shrink-0 mt-0.5"></i>

                            <div>
                                <p class="text-sm font-bold text-green-800 mb-1">
                                    Informasi Berhasil
                                </p>

                                <p class="text-sm text-green-700">
                                    {{ session('success') }}
                                </p>
                            </div>

                        </div>
                    @endif


                    <!-- NOTIFIKASI ERROR -->
                    @if($errors->any())

                        @php
                            $loginError = $errors->first();
                            $errorLower = strtolower($loginError);

                            $isPending = str_contains($errorLower, 'belum diverifikasi')
                                      || str_contains($errorLower, 'menunggu verifikasi');

                            $isRejected = str_contains($errorLower, 'ditolak');
                        @endphp

                        <div class="mb-5 flex items-start gap-3 rounded-xl border p-4
                            {{ $isPending ? 'border-amber-200 bg-amber-50' : 'border-red-200 bg-red-50' }}">

                            @if($isPending)
                                <i data-lucide="clock"
                                   class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
                            @elseif($isRejected)
                                <i data-lucide="shield-x"
                                   class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
                            @else
                                <i data-lucide="alert-circle"
                                   class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
                            @endif

                            <div class="min-w-0">

                                <p class="text-sm font-bold mb-1
                                    {{ $isPending ? 'text-amber-800' : 'text-red-800' }}">

                                    @if($isPending)
                                        Akun Menunggu Verifikasi
                                    @elseif($isRejected)
                                        Verifikasi Akun Ditolak
                                    @else
                                        Login Belum Berhasil
                                    @endif

                                </p>

                                <ul class="text-sm space-y-1
                                    {{ $isPending ? 'text-amber-700' : 'text-red-700' }}">

                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>
                        </div>

                    @endif

                    <!-- FORM LOGIN -->
                    <form action="{{ route('login.process') }}"
                          method="POST"
                          class="space-y-5">

                        @csrf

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
                                    autofocus
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="input-field"
                                >

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <div class="flex justify-between
                                        items-center mb-2">

                                <label for="password"
                                       class="text-sm font-semibold
                                              text-gray-700">

                                    Password

                                </label>

                            </div>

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
                                    autocomplete="current-password"
                                    placeholder="Masukkan password Anda"
                                    class="input-field pr-12"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute right-4 top-1/2
                                           -translate-y-1/2
                                           text-gray-400 hover:text-green-700"
                                    aria-label="Tampilkan password">

                                    <i data-lucide="eye"
                                       class="w-5 h-5"></i>

                                </button>

                            </div>

                        </div>


                        <!-- REMEMBER -->
                        <div class="flex items-center justify-between pt-1">

                            <label class="flex items-center gap-2
                                          cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="w-4 h-4 accent-green-700
                                           rounded cursor-pointer"
                                >

                                <span class="text-sm text-gray-600">
                                    Ingat saya
                                </span>

                            </label>

                            <span class="text-xs text-gray-400">
                                Akun Palopo GreenCare
                            </span>

                        </div>


                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="login-button w-full flex items-center
                                   justify-center gap-3 text-white
                                   font-bold py-3 rounded-xl shadow-md">

                            <span>Masuk ke Akun</span>

                            <i data-lucide="arrow-right"
                               class="w-5 h-5"></i>

                        </button>

                    </form>


                    <!-- REGISTER -->
                    <div class="text-center mt-8">

                        <p class="text-sm text-gray-500">

                            Belum memiliki akun?

                            <a href="{{ route('register') }}"
                               class="text-green-700 font-bold
                                      hover:text-green-900
                                      hover:underline transition">

                                Daftar sekarang

                            </a>

                        </p>

                    </div>


                    <!-- FOOTER -->
                    <div class="mt-10 pt-6 border-t border-gray-100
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

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            this.innerHTML = isPassword
                ? '<i data-lucide="eye-off" class="w-5 h-5"></i>'
                : '<i data-lucide="eye" class="w-5 h-5"></i>';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            lucide.createIcons();
        });
    </script>

</body>
</html>
