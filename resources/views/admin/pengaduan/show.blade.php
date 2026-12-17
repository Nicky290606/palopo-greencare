<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengaduan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#f5f8f5] min-h-screen">

@php
    $from = $from ?? request('from', 'pengaduan');

    $backUrl = match($from) {
        'dashboard' => route('admin.dashboard'),
        'menunggu' => route('admin.pengaduan.menunggu'),
        default => route('admin.pengaduan.index'),
    };

    $statusClass = match($pengaduan->status) {
        'menunggu' => 'bg-amber-100 text-amber-700',
        'diproses' => 'bg-blue-100 text-blue-700',
        'selesai' => 'bg-green-100 text-green-700',
        default => 'bg-gray-100 text-gray-600',
    };

    $daftarPetugas = $petugas ?? collect();
@endphp

<div class="max-w-6xl mx-auto px-5 py-8">

    <!-- HEADER -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

        <div>
            <p class="text-xs text-green-700 font-bold tracking-widest uppercase">
                PALOPO GREENCARE / ADMINISTRATOR
            </p>

            <h1 class="text-3xl font-extrabold text-gray-900 mt-2">
                Detail Pengaduan
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Informasi lengkap laporan masyarakat.
            </p>
        </div>

        <a href="{{ $backUrl }}"
           class="flex items-center gap-2 bg-white border border-gray-200
                  px-5 py-3 rounded-xl text-sm font-semibold
                  text-gray-700 hover:bg-gray-50 transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>

    </div>

    <!-- NOTIFIKASI UMUM -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700
                    p-4 rounded-xl text-sm mb-5">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('success_assign'))
        <div class="bg-green-50 border border-green-200 text-green-700
                    p-4 rounded-xl text-sm mb-5">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                {{ session('success_assign') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700
                    p-4 rounded-xl text-sm mb-5">

            <div class="flex items-center gap-2 font-bold mb-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                Terjadi kesalahan!
            </div>

            <ul class="list-disc pl-7 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <!-- DETAIL CARD -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- INFORMASI PENGADUAN -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-7 border border-gray-100">

            <div class="flex justify-between items-start gap-4 mb-6">

                <div>
                    <p class="text-xs text-gray-400 font-semibold">
                        NOMOR PENGADUAN
                    </p>

                    <h2 class="text-xl font-extrabold text-green-800 mt-2">
                        #{{ $pengaduan->id }}
                    </h2>
                </div>

                <span class="px-4 py-2 rounded-full text-xs font-bold {{ $statusClass }}">
                    {{ ucfirst($pengaduan->status) }}
                </span>

            </div>

            <hr class="border-gray-100 mb-6">

            <div class="space-y-6">

                <!-- JUDUL -->
                <div>
                    <p class="text-xs text-gray-400 font-semibold mb-2">
                        JUDUL PENGADUAN
                    </p>

                    <h3 class="text-xl font-bold text-gray-900">
                        {{ $pengaduan->judul }}
                    </h3>
                </div>

                <!-- INFORMASI -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-gray-400 font-semibold mb-2">
                            KATEGORI
                        </p>

                        <p class="text-sm font-semibold text-gray-700">
                            {{ ucfirst(str_replace('_', ' ', $pengaduan->kategori)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 font-semibold mb-2">
                            LOKASI KEJADIAN
                        </p>

                        <p class="text-sm font-semibold text-gray-700">
                            {{ $pengaduan->lokasi }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 font-semibold mb-2">
                            TANGGAL PENGADUAN
                        </p>

                        <p class="text-sm font-semibold text-gray-700">
                            {{ $pengaduan->created_at
                                ? $pengaduan->created_at->format('d F Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 font-semibold mb-2">
                            MASYARAKAT
                        </p>

                        <p class="text-sm font-semibold text-gray-700">
                            {{ $pengaduan->masyarakat?->name ?? 'Pengguna tidak tersedia' }}
                        </p>
                    </div>

                </div>

                <!-- DESKRIPSI -->
                <div>
                    <p class="text-xs text-gray-400 font-semibold mb-2">
                        DESKRIPSI PENGADUAN
                    </p>

                    <div class="bg-gray-50 rounded-2xl p-5 text-sm
                                text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $pengaduan->deskripsi }}
                    </div>
                </div>

                <!-- FOTO -->
                <div>
                    <p class="text-xs text-gray-400 font-semibold mb-3">
                        FOTO BUKTI PENGADUAN
                    </p>

                    @if($pengaduan->foto)

                        <a href="{{ asset('storage/' . $pengaduan->foto) }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <img
                                src="{{ asset('storage/' . $pengaduan->foto) }}"
                                alt="Foto bukti pengaduan"
                                class="w-full max-h-[400px] object-cover
                                       rounded-2xl border border-gray-200">
                        </a>

                        <p class="text-xs text-gray-400 mt-2">
                            Klik foto untuk melihat ukuran penuh.
                        </p>

                    @else

                        <div class="bg-gray-50 rounded-2xl p-8
                                    text-center text-gray-400">

                            <i data-lucide="image-off"
                               class="w-10 h-10 mx-auto mb-2"></i>

                            <p class="text-sm">
                                Tidak ada foto bukti.
                            </p>

                        </div>

                    @endif
                </div>

            </div>

        </div>

        <!-- PANEL KANAN -->
        <div class="space-y-6">

            <!-- UPDATE STATUS -->
            <div class="bg-white rounded-3xl p-7 border border-gray-100 h-fit">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-11 h-11 bg-green-100 text-green-700
                                rounded-xl flex items-center justify-center">

                        <i data-lucide="clipboard-check" class="w-6 h-6"></i>

                    </div>

                    <div>
                        <h3 class="font-extrabold text-gray-900">
                            Tindak Lanjut
                        </h3>

                        <p class="text-xs text-gray-400">
                            Perbarui status laporan
                        </p>
                    </div>

                </div>

                <form action="{{ route('admin.pengaduan.updateStatus', $pengaduan->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <input type="hidden" name="from" value="{{ $from }}">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Pengaduan
                    </label>

                    <select name="status"
                            required
                            class="w-full border border-gray-200 rounded-xl
                                   p-3 text-sm outline-none focus:border-green-600">

                        <option value="menunggu"
                            {{ old('status', $pengaduan->status) == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="diproses"
                            {{ old('status', $pengaduan->status) == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="selesai"
                            {{ old('status', $pengaduan->status) == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                    </select>

                    @error('status')
                        <p class="text-red-500 text-xs mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <label class="block text-sm font-semibold text-gray-700 mt-5 mb-2">
                        Catatan Tindak Lanjut
                    </label>

                    <textarea name="catatan_petugas"
                              rows="5"
                              placeholder="Tuliskan catatan tindak lanjut..."
                              class="w-full border border-gray-200 rounded-xl
                                     p-3 text-sm outline-none resize-none
                                     focus:border-green-600">{{ old('catatan_petugas', $pengaduan->catatan_petugas) }}</textarea>

                    @error('catatan_petugas')
                        <p class="text-red-500 text-xs mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            class="w-full mt-5 bg-green-700 hover:bg-green-800
                                   text-white rounded-xl py-3 font-bold
                                   text-sm flex items-center justify-center gap-2
                                   transition">

                        <i data-lucide="save" class="w-4 h-4"></i>
                        Simpan Perubahan

                    </button>

                </form>

            </div>

            <!-- PENUGASAN PETUGAS -->
            <div class="bg-white rounded-3xl p-7 border border-gray-100 h-fit">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-11 h-11 bg-green-100 text-green-700
                                rounded-xl flex items-center justify-center">

                        <i data-lucide="user-check" class="w-6 h-6"></i>

                    </div>

                    <div>
                        <h3 class="font-extrabold text-gray-900">
                            Penugasan Petugas
                        </h3>

                        <p class="text-xs text-gray-400">
                            Tentukan petugas penanganan
                        </p>
                    </div>

                </div>

                <!-- PETUGAS SAAT INI -->
                <div class="bg-green-50 rounded-xl p-4 mb-5 border border-green-100">

                    <p class="text-xs text-gray-400 font-semibold mb-2">
                        PETUGAS SAAT INI
                    </p>

                    <div class="flex items-center gap-2">

                        <i data-lucide="user" class="w-4 h-4 text-green-700"></i>

                        <p class="text-sm font-bold text-gray-800">
                            {{ $pengaduan->petugas?->name ?? 'Belum ditugaskan' }}
                        </p>

                    </div>

                </div>

                <!-- FORM PENUGASAN -->
                <form action="{{ route('admin.pengaduan.assign-petugas', $pengaduan->id) }}"
                      method="POST">

                    @csrf

                    <input type="hidden" name="from" value="{{ $from }}">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Petugas
                    </label>

                    <select name="petugas_id"
                            required
                            class="w-full border border-gray-200 rounded-xl
                                   p-3 text-sm outline-none focus:border-green-600">

                        <option value="">
                            -- Pilih Petugas --
                        </option>

                        @forelse($daftarPetugas as $user)

                            <option value="{{ $user->id }}"
                                {{ (string) old('petugas_id', $pengaduan->petugas_id) === (string) $user->id ? 'selected' : '' }}>

                                {{ $user->name }}

                            </option>

                        @empty

                            <option value="" disabled>
                                Belum ada akun petugas tersedia
                            </option>

                        @endforelse

                    </select>

                    @error('petugas_id')
                        <p class="text-red-500 text-xs mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            @if($daftarPetugas->isEmpty()) disabled @endif
                            class="w-full mt-4 bg-green-700 hover:bg-green-800
                                   disabled:bg-gray-400 disabled:cursor-not-allowed
                                   text-white rounded-xl py-3 font-bold text-sm
                                   flex items-center justify-center gap-2 transition">

                        <i data-lucide="user-plus" class="w-4 h-4"></i>

                        {{ $pengaduan->petugas_id ? 'Ganti Petugas' : 'Tugaskan Petugas' }}

                    </button>

                </form>

                @if($daftarPetugas->isEmpty())
                    <p class="text-xs text-amber-600 mt-3">
                        Belum ada akun dengan role petugas. Tambahkan akun petugas terlebih dahulu.
                    </p>
                @endif

            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="text-center text-xs text-gray-400 mt-10">
        © {{ date('Y') }} Palopo GreenCare.
        Environmental Care System.
    </footer>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
