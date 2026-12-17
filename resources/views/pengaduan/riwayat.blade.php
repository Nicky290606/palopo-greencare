
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pengaduan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .report-card {
            transition: all 0.25s ease;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(20, 83, 45, 0.09);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .info-box {
            background: #f4f8f5;
            border: 1px solid #e5eee7;
            border-radius: 14px;
            padding: 15px;
        }

        .info-label {
            font-size: 12px;
            color: #718078;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 700;
            color: #243b2d;
            word-break: break-word;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body class="bg-[#edf3ee] min-h-screen text-gray-800">

    <!-- HEADER -->
    <nav class="bg-white border-b border-green-200 shadow-sm">

        <div class="max-w-7xl mx-auto px-5 md:px-8 py-4">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-green-100
                            flex items-center justify-center text-green-800">

                    <i data-lucide="leaf" class="w-6 h-6"></i>

                </div>

                <div>
                    <h1 class="text-lg font-extrabold text-green-900">
                        Palopo GreenCare
                    </h1>

                    <p class="text-xs text-gray-500">
                        Layanan Pengaduan Lingkungan
                    </p>
                </div>

            </div>

        </div>

    </nav>


    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto px-5 md:px-8 py-10 md:py-12">

        <!-- PAGE INTRO -->
        <div class="mb-9">

            <!-- LABEL DAN TOMBOL KEMBALI -->
            <div class="flex flex-wrap items-center justify-between
                        gap-4 mb-6">

                <div class="flex items-center gap-2">

                    <span class="w-2.5 h-2.5 rounded-full bg-green-600"></span>

                    <p class="text-xs font-bold tracking-[0.16em]
                              text-green-800 uppercase">
                        Layanan Masyarakat
                    </p>

                </div>

                <a href="{{ route('masyarakat.dashboard') }}"
                   class="inline-flex items-center gap-2.5
                          bg-white border border-green-200
                          text-green-800 hover:bg-green-700
                          hover:text-white hover:border-green-700
                          font-semibold text-sm px-5 py-3
                          rounded-xl shadow-sm transition duration-200">

                    <i data-lucide="arrow-left" class="w-4 h-4"></i>

                    Kembali ke Dashboard

                </a>

            </div>


            <!-- JUDUL -->
            <div class="flex flex-col md:flex-row
                        md:items-end md:justify-between gap-5">

                <div>

                    <h2 class="text-3xl md:text-4xl font-extrabold
                               tracking-tight text-gray-900">
                        Riwayat Pengaduan
                    </h2>

                    <p class="text-gray-600 mt-3 max-w-2xl leading-relaxed">
                        Pantau seluruh laporan permasalahan lingkungan
                        yang telah Anda kirimkan melalui Palopo GreenCare.
                    </p>

                </div>


                <!-- INFORMASI RIWAYAT -->
                <div class="flex items-center gap-3 bg-white
                            border border-green-200 rounded-2xl
                            px-4 py-3 shadow-sm shrink-0">

                    <div class="w-10 h-10 bg-green-100 rounded-xl
                                flex items-center justify-center
                                text-green-800">

                        <i data-lucide="clipboard-list" class="w-5 h-5"></i>

                    </div>

                    <div>
                        <p class="text-xs text-gray-500">
                            Total Pengaduan
                        </p>

                        <p class="text-sm font-extrabold text-green-900">
                            {{ $pengaduans->total() }} Laporan
                        </p>
                    </div>

                </div>

            </div>

        </div>


        <!-- DAFTAR PENGADUAN -->
        <div class="space-y-6">

            @forelse ($pengaduans as $pengaduan)

                @php

                    $status = strtolower($pengaduan->status ?? '');

                    $statusConfig = match ($status) {

                        'menunggu' => [
                            'class' => 'bg-amber-100 text-amber-800',
                            'dot' => 'bg-amber-500',
                            'label' => 'Menunggu',
                            'icon' => 'clock'
                        ],

                        'diproses' => [
                            'class' => 'bg-blue-100 text-blue-800',
                            'dot' => 'bg-blue-500',
                            'label' => 'Diproses',
                            'icon' => 'loader-circle'
                        ],

                        'selesai' => [
                            'class' => 'bg-green-100 text-green-800',
                            'dot' => 'bg-green-600',
                            'label' => 'Selesai',
                            'icon' => 'check-circle-2'
                        ],

                        default => [
                            'class' => 'bg-gray-100 text-gray-700',
                            'dot' => 'bg-gray-500',
                            'label' => ucfirst($status ?: 'Belum diketahui'),
                            'icon' => 'info'
                        ],

                    };

                @endphp


                <!-- REPORT CARD -->
                <div class="report-card bg-white rounded-3xl
                            border border-green-100
                            shadow-[0_8px_30px_rgba(20,83,45,0.045)]
                            overflow-hidden">


                    <!-- CARD HEADER -->
                    <div class="px-6 md:px-8 py-6
                                border-b border-gray-100">

                        <div class="flex flex-col sm:flex-row
                                    sm:items-center justify-between gap-4">

                            <div class="flex items-start gap-3">

                                <div class="w-11 h-11 rounded-xl
                                            bg-green-100 text-green-800
                                            flex items-center justify-center
                                            shrink-0">

                                    <i data-lucide="file-text" class="w-5 h-5"></i>

                                </div>

                                <div>

                                    <h3 class="text-lg md:text-xl
                                               font-extrabold text-green-950">

                                        {{ $pengaduan->judul }}

                                    </h3>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Nomor Pengaduan: #{{ $pengaduan->id }}
                                    </p>

                                </div>

                            </div>


                            <!-- STATUS -->
                            <span class="status-badge {{ $statusConfig['class'] }}">

                                <span class="w-2 h-2 rounded-full
                                             {{ $statusConfig['dot'] }}">
                                </span>

                                {{ $statusConfig['label'] }}

                            </span>

                        </div>

                    </div>


                    <!-- CARD BODY -->
                    <div class="p-6 md:p-8">


                        <!-- INFORMASI PENGADUAN -->
                        <div class="grid sm:grid-cols-2
                                    lg:grid-cols-3 gap-4">


                            
<!-- KATEGORI -->
<div class="info-box">

    <div class="flex items-center gap-2 mb-3">

        <i data-lucide="layers"
           class="w-4 h-4 text-green-700"></i>

        <p class="info-label mb-0">
            Kategori Pengaduan
        </p>

    </div>

    <p class="info-value">
        {{ $pengaduan->kategoriMaster?->name
            ?? $pengaduan->kategori
            ?? '-' }}
    </p>

</div>



                            <!-- LOKASI -->
                            <div class="info-box">

                                <div class="flex items-center gap-2 mb-3">

                                    <i data-lucide="map-pin"
                                       class="w-4 h-4 text-green-700"></i>

                                    <p class="info-label mb-0">
                                        Lokasi Kejadian
                                    </p>

                                </div>

                                <p class="info-value">
                                    {{ $pengaduan->lokasi }}
                                </p>

                            </div>


                            <!-- TANGGAL -->
                            <div class="info-box">

                                <div class="flex items-center gap-2 mb-3">

                                    <i data-lucide="calendar-days"
                                       class="w-4 h-4 text-green-700"></i>

                                    <p class="info-label mb-0">
                                        Tanggal Pengaduan
                                    </p>

                                </div>

                                <p class="info-value">
                                    {{ $pengaduan->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </p>

                            </div>


                        </div>


                        <!-- DESKRIPSI -->
                        <div class="mt-7">

                            <div class="flex items-center gap-2 mb-3">

                                <i data-lucide="align-left"
                                   class="w-5 h-5 text-green-700"></i>

                                <h4 class="font-bold text-gray-800 text-sm">
                                    Deskripsi Pengaduan
                                </h4>

                            </div>

                            <div class="bg-[#f7faf7] border border-green-100
                                        rounded-2xl p-5">

                                <p class="text-sm text-gray-700 leading-relaxed
                                          whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>

                            </div>

                        </div>


                        <!-- FOTO BUKTI -->
                        @if ($pengaduan->foto)

                            <div class="mt-7">

                                <div class="flex items-center gap-2 mb-3">

                                    <i data-lucide="image"
                                       class="w-5 h-5 text-green-700"></i>

                                    <h4 class="font-bold text-gray-800 text-sm">
                                        Foto Bukti Pengaduan
                                    </h4>

                                </div>

                                <div class="inline-block bg-gray-50
                                            border border-gray-200
                                            rounded-2xl p-2">

                                    <a href="{{ asset('storage/' . $pengaduan->foto) }}"
                                       target="_blank"
                                       rel="noopener noreferrer">

                                        <img
                                            src="{{ asset('storage/' . $pengaduan->foto) }}"
                                            alt="Foto bukti pengaduan"
                                            loading="lazy"
                                            class="w-full sm:w-72 h-52
                                                   object-cover rounded-xl
                                                   hover:opacity-90 transition"
                                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">

                                        <div class="hidden w-full sm:w-72 h-52
                                                    rounded-xl bg-red-50
                                                    text-red-700 flex-col
                                                    items-center justify-center
                                                    text-center p-4">

                                            <i data-lucide="image-off"
                                               class="w-8 h-8 mb-2"></i>

                                            <p class="text-sm font-semibold">
                                                Foto tidak dapat dimuat
                                            </p>

                                            <p class="text-xs mt-1">
                                                Periksa lokasi penyimpanan foto.
                                            </p>

                                        </div>

                                    </a>

                                </div>

                            </div>

                        @endif


                        <!-- CATATAN PETUGAS -->
                        @if ($pengaduan->catatan_petugas)

                            <div class="mt-7 bg-blue-50
                                        border border-blue-100
                                        rounded-2xl p-5">

                                <div class="flex items-start gap-3">

                                    <div class="w-10 h-10 bg-white
                                                rounded-xl flex items-center
                                                justify-center text-blue-700
                                                shrink-0">

                                        <i data-lucide="message-square"
                                           class="w-5 h-5"></i>

                                    </div>

                                    <div>

                                        <h4 class="font-bold text-blue-900 text-sm">
                                            Catatan Petugas
                                        </h4>

                                        <p class="text-sm text-blue-800
                                                  mt-2 leading-relaxed
                                                  whitespace-pre-line">
                                            {{ $pengaduan->catatan_petugas }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                        @endif


                    </div>


                    <!-- CARD FOOTER -->
                    <div class="px-6 md:px-8 py-4
                                bg-[#f7faf7] border-t border-gray-100">

                        <div class="flex items-center gap-2
                                    text-xs text-gray-500">

                            <i data-lucide="shield-check"
                               class="w-4 h-4 text-green-700"></i>

                            <span>
                                Laporan tercatat di sistem Palopo GreenCare.
                            </span>

                        </div>

                    </div>

                </div>


            @empty


                <!-- EMPTY STATE -->
                <div class="bg-white rounded-3xl
                            border border-green-100
                            shadow-sm p-10 md:p-16 text-center">

                    <div class="w-20 h-20 rounded-3xl
                                bg-green-100 text-green-700
                                flex items-center justify-center
                                mx-auto mb-6">

                        <i data-lucide="clipboard-list"
                           class="w-10 h-10"></i>

                    </div>

                    <h3 class="text-2xl font-extrabold text-gray-800">
                        Belum Ada Pengaduan
                    </h3>

                    <p class="text-gray-500 text-sm mt-3
                              max-w-md mx-auto leading-relaxed">

                        Anda belum mengirimkan laporan pengaduan.
                        Mari bersama menjaga kebersihan dan kelestarian
                        lingkungan Kota Palopo.

                    </p>

                    <a href="{{ route('pengaduan.create') }}"
                       class="inline-flex items-center justify-center
                              gap-2 mt-7 px-7 py-3.5
                              rounded-xl text-white font-bold text-sm
                              bg-green-700 hover:bg-green-800
                              shadow-sm transition">

                        <i data-lucide="plus-circle" class="w-4 h-4"></i>

                        Buat Pengaduan

                    </a>

                </div>


            @endforelse

        </div>


        <!-- PAGINATION -->
        @if ($pengaduans->hasPages())

            <div class="mt-8 bg-white rounded-2xl
                        border border-green-100
                        p-4 pagination-wrapper">

                {{ $pengaduans->links() }}

            </div>

        @endif


        <!-- FOOTER -->
        <footer class="text-center mt-10 pb-5">

            <div class="flex items-center justify-center
                        gap-2 text-green-800 mb-2">

                <i data-lucide="leaf" class="w-4 h-4"></i>

                <span class="font-bold text-sm">
                    Palopo GreenCare
                </span>

            </div>

            <p class="text-xs text-gray-500">
                © {{ date('Y') }} Palopo GreenCare.
                Bersama Menjaga Lingkungan Kota Palopo.
            </p>

        </footer>

    </main>


    <!-- LUCIDE ICONS -->
    <script>
        lucide.createIcons();
    </script>

</body>
</html>
