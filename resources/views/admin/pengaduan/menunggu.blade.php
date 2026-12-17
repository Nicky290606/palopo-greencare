
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Menunggu | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background: #f4f7f4;
        }

        .hero-section {
            min-height: 230px;
            padding: 28px 36px;
            background: linear-gradient(120deg, #14532d, #166534 55%, #15803d);
            border: 1px solid #166534;
            border-radius: 28px;
            box-shadow: 0 12px 30px rgba(20, 83, 45, .12);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            width: 570px;
            height: 570px;
            border-radius: 50%;
            background: rgba(255,255,255,.045);
            right: -110px;
            top: -285px;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            width: 650px;
            height: 650px;
            border-radius: 50%;
            background: rgba(255,255,255,.035);
            right: -250px;
            top: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        @media(max-width: 640px) {
            .hero-section {
                padding: 22px 20px;
                border-radius: 22px;
            }
        }
    </style>
</head>

<body class="min-h-screen">

    <div class="max-w-[1600px] mx-auto p-4 md:p-8">

        <!-- HEADER -->
        <header class="flex flex-col sm:flex-row sm:items-center
                       justify-between gap-4 mb-8">

            <div>
                <p class="text-xs font-bold tracking-[2px] text-green-800">
                    PALOPO GREENCARE
                </p>

                <h1 class="text-xl font-extrabold text-gray-800 mt-1">
                    ADMINISTRATOR
                </h1>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5
                      bg-white border border-gray-200 rounded-xl
                      text-sm font-semibold text-gray-600
                      hover:bg-gray-50 transition">

                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali 
            </a>
        </header>


        <!-- HERO -->
        <section class="hero-section mb-8">

            <div class="hero-content">

                <div class="inline-flex items-center gap-2
                            bg-white/10 border border-white/20
                            rounded-full px-3 py-2 mb-5">

                    <i data-lucide="clock"
                       class="w-4 h-4 text-amber-300"></i>

                    <span class="text-white text-xs font-semibold">
                        TINDAK LANJUT PENGADUAN
                    </span>
                </div>

                <h2 class="text-2xl md:text-3xl font-extrabold
                           text-white mb-3">
                    Pengaduan Menunggu
                </h2>

                <p class="text-green-100 text-sm md:text-base
                          max-w-2xl leading-relaxed">
                    Daftar laporan masyarakat yang belum mendapatkan
                    tindak lanjut. Periksa laporan untuk memastikan
                    setiap pengaduan segera ditangani.
                </p>

            </div>

        </section>


        <!-- STATISTIK -->
        <section class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-5 mb-8">

            <!-- TOTAL MENUNGGU -->
            <div class="bg-white border border-gray-100
                        rounded-2xl p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Pengaduan Menunggu
                        </p>

                        <h3 class="text-3xl font-extrabold
                                   text-gray-800 mt-2">
                            {{ $totalMenunggu }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-2">
                            Laporan belum ditindaklanjuti
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl
                                bg-amber-100 flex items-center
                                justify-center">

                        <i data-lucide="clipboard-list"
                           class="w-6 h-6 text-amber-700"></i>
                    </div>

                </div>
            </div>

            <!-- INFORMASI -->
            <div class="bg-white border border-gray-100
                        rounded-2xl p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-xl
                                bg-green-100 flex items-center
                                justify-center">

                        <i data-lucide="shield-check"
                           class="w-6 h-6 text-green-700"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            Sistem Pengaduan
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Palopo GreenCare
                        </p>
                    </div>

                </div>
            </div>

            <!-- STATUS -->
            <div class="bg-white border border-gray-100
                        rounded-2xl p-5 shadow-sm">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-xl
                                bg-blue-100 flex items-center
                                justify-center">

                        <i data-lucide="activity"
                           class="w-6 h-6 text-blue-700"></i>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            Status Pemantauan
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Pengaduan aktif dipantau
                        </p>
                    </div>

                </div>
            </div>

        </section>


        <!-- DAFTAR PENGADUAN -->
        <section class="bg-white border border-gray-100
                        rounded-2xl shadow-sm overflow-hidden">

            <!-- HEADER TABEL -->
            <div class="p-5 md:p-6 border-b border-gray-100
                        flex flex-col sm:flex-row
                        sm:items-center justify-between gap-3">

                <div>
                    <h3 class="text-lg font-extrabold text-gray-800">
                        Daftar Pengaduan Menunggu
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Seluruh laporan yang belum diproses
                    </p>
                </div>

                <span class="inline-flex items-center gap-2
                             bg-amber-50 text-amber-800
                             border border-amber-200
                             px-3 py-2 rounded-xl
                             text-xs font-bold">

                    <span class="w-2 h-2 bg-amber-500
                                 rounded-full"></span>

                  {{ $totalMenunggu }} Laporan
                </span>

            </div>


            <!-- ISI -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[900px]">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                No
                            </th>

                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Pelapor
                            </th>

                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Judul Pengaduan
                            </th>

                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Kategori
                            </th>

                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Lokasi
                            </th>

                            <th class="px-6 py-4 text-left text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Tanggal
                            </th>

                            <th class="px-6 py-4 text-center text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Status
                            </th>

                            <th class="px-6 py-4 text-center text-xs
                                       font-bold uppercase tracking-wider
                                       text-gray-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-gray-100">

@forelse ($pengaduans as $item)

                            <tr class="hover:bg-gray-50/80 transition">

                                <!-- NOMOR -->
                                <td class="px-6 py-4 text-sm
                                           font-semibold text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <!-- PELAPOR -->
                                <td class="px-6 py-4">

                                    <div class="text-sm font-bold
                                                text-gray-800">

                                        {{ $item->masyarakat->name
                                            ?? $item->masyarakat->nama
                                            ?? 'Pengguna' }}
                                    </div>

                                    <div class="text-xs text-gray-400 mt-1">
                                        Pelapor
                                    </div>

                                </td>

                                <!-- JUDUL -->
                                <td class="px-6 py-4">

                                    <p class="text-sm font-semibold
                                              text-gray-700
                                              max-w-[220px]">
                                        {{ $item->judul }}
                                    </p>

                                </td>

                                <!-- KATEGORI -->
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $item->kategori }}
                                </td>

                                <!-- LOKASI -->
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-1.5
                                                text-sm text-gray-600
                                                max-w-[180px]">

                                        <i data-lucide="map-pin"
                                           class="w-3.5 h-3.5 shrink-0
                                                  text-gray-400"></i>

                                        <span>
                                            {{ $item->lokasi }}
                                        </span>
                                    </div>

                                </td>

                                <!-- TANGGAL -->
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $item->created_at
                                        ? $item->created_at->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-4 text-center">

                                    <span class="inline-flex items-center gap-1.5
                                                 px-2.5 py-1 rounded-full
                                                 bg-amber-100 text-amber-800
                                                 text-xs font-bold">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full bg-amber-500"></span>

                                        Menunggu
                                    </span>

                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-4 text-center">

                                    <a href="{{ route('admin.pengaduan.show', [
    'pengaduan' => $item->id,
    'from' => 'menunggu'
]) }}"
                                       class="inline-flex items-center gap-1.5
                                              px-3 py-2 rounded-lg
                                              bg-green-700 text-white
                                              text-xs font-bold
                                              hover:bg-green-800
                                              transition whitespace-nowrap">

                                        <i data-lucide="eye"
                                           class="w-3.5 h-3.5"></i>

                                        Lihat Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-16">

                                    <div class="flex flex-col
                                                items-center justify-center
                                                text-center">

                                        <div class="w-16 h-16
                                                    bg-green-50
                                                    rounded-2xl
                                                    flex items-center
                                                    justify-center mb-4">

                                            <i data-lucide="clipboard-check"
                                               class="w-8 h-8 text-green-600"></i>
                                        </div>

                                        <h4 class="font-bold text-gray-700">
                                            Tidak Ada Pengaduan Menunggu
                                        </h4>

                                        <p class="text-sm text-gray-400
                                                  mt-2 max-w-sm">
                                            Semua laporan telah ditangani
                                            atau saat ini belum ada laporan
                                            masuk yang menunggu tindak lanjut.
                                        </p>

                                        <a href="{{ route('admin.pengaduan.index') }}"
                                           class="mt-5 text-sm font-bold
                                                  text-green-700
                                                  hover:text-green-800">
                                            Buka Pengelolaan Pengaduan
                                            <span aria-hidden="true">→</span>
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER -->
            <div class="px-5 py-4 border-t border-gray-100
                        bg-gray-50 flex flex-col sm:flex-row
                        justify-between gap-2">

                <p class="text-xs text-gray-400">
                    Palopo GreenCare · Administrator
                </p>

                <p class="text-xs text-gray-400">
                    Menampilkan {{ $pengaduans->total() }} laporan menunggu
                </p>

            </div>

        </section>

    </div>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>
