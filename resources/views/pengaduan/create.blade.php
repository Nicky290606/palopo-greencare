
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Pengaduan | Palopo GreenCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .input-field {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 16px;
            background: #ffffff;
            color: #1f2937;
            outline: none;
            transition: all 0.2s ease;
        }

        .input-field:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.12);
        }

        .input-field::placeholder {
            color: #a1aab8;
        }

        .upload-area {
            border: 2px dashed #bbd9c4;
            background: #f7fcf8;
            transition: all 0.2s ease;
        }

        .upload-area:hover {
            border-color: #16a34a;
            background: #effaf1;
        }

        .submit-btn {
            background: linear-gradient(135deg, #15803d, #16a34a);
            transition: all 0.25s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.22);
        }
    </style>
</head>

<body class="bg-[#edf3ee] min-h-screen text-gray-800">

    <!-- HEADER -->
    <nav class="bg-white border-b border-green-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-4">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-green-100
                                flex items-center justify-center text-green-700">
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
        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto px-5 md:px-8 py-10 md:py-12">

        <!-- BREADCRUMB -->
        <div class="flex items-center gap-2 text-xs text-gray-400 mb-7">
            <i data-lucide="home" class="w-3.5 h-3.5"></i>
            <span>Dashboard</span>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-green-700 font-semibold">Buat Pengaduan</span>
        </div>


        

<!-- PAGE INTRO -->
<div class="mb-9">

    <!-- LABEL DAN TOMBOL KEMBALI -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">

        <!-- LABEL KIRI -->
        <div class="flex items-center gap-2">

            <span class="w-2.5 h-2.5 rounded-full bg-green-600"></span>

            <p class="text-xs font-bold tracking-[0.16em]
                      text-green-800 uppercase">
                Layanan Masyarakat
            </p>

        </div>

        <!-- TOMBOL KEMBALI KANAN -->
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2.5
                  bg-white border border-green-200
                  text-green-800 hover:bg-green-700
                  hover:text-white hover:border-green-700
                  font-semibold text-sm
                  px-5 py-3 rounded-xl
                  shadow-sm transition duration-200">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Kembali ke Dashboard

        </a>

    </div>

    <!-- JUDUL DAN DESKRIPSI -->
    <div class="flex flex-col md:flex-row md:items-end
                md:justify-between gap-5">

        <div>

            <h2 class="text-3xl md:text-4xl font-extrabold
                       tracking-tight text-gray-900">
                Buat Pengaduan
            </h2>

            <p class="text-gray-600 mt-3 max-w-2xl leading-relaxed">
                Sampaikan permasalahan lingkungan di sekitar Anda.
                Setiap laporan merupakan langkah nyata untuk
                mewujudkan Kota Palopo yang lebih bersih dan nyaman.
            </p>

        </div>

        <div class="flex items-center gap-3 bg-white border
                    border-green-200 rounded-2xl px-4 py-3
                    shadow-sm shrink-0">

            <div class="w-10 h-10 bg-green-100 rounded-xl
                        flex items-center justify-center text-green-800">

                <i data-lucide="clipboard-list" class="w-5 h-5"></i>

            </div>

            <div>
                <p class="text-xs text-gray-500">Layanan</p>

                <p class="text-sm font-bold text-green-900">
                    Pengaduan Lingkungan
                </p>
            </div>

        </div>

    </div>

</div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="flex items-start gap-3 bg-green-50
                        border border-green-200 rounded-2xl
                        p-5 mb-6">

                <div class="w-10 h-10 rounded-xl bg-green-100
                            flex items-center justify-center text-green-700 shrink-0">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>

                <div>
                    <p class="font-bold text-green-900">
                        Pengaduan Berhasil!
                    </p>

                    <p class="text-sm text-green-700 mt-1">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif


        <!-- ERROR MESSAGE -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200
                        rounded-2xl p-5 mb-6">

                <div class="flex items-center gap-2 text-red-700 mb-3">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>

                    <p class="font-bold">
                        Periksa kembali pengaduan Anda
                    </p>
                </div>

                <ul class="list-disc pl-6 text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        <!-- FORM CARD -->
        <div class="bg-white rounded-3xl border border-gray-100
                    shadow-[0_8px_35px_rgba(0,0,0,0.035)] overflow-hidden">

            <!-- CARD HEADER -->
            <div class="px-6 md:px-9 py-6 border-b border-gray-100
                        flex items-center justify-between gap-4">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 bg-green-50 rounded-xl
                                flex items-center justify-center text-green-700">
                        <i data-lucide="file-pen-line" class="w-5 h-5"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">
                            Formulir Pengaduan
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Lengkapi informasi laporan Anda
                        </p>
                    </div>

                </div>

                <span class="text-xs font-semibold text-green-700
                             bg-green-50 px-3 py-2 rounded-full">
                    Formulir Baru
                </span>

            </div>


            <!-- FORM -->
            <form action="{{ route('pengaduan.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="p-6 md:p-9">

                    <!-- SECTION 1 -->
                    <div class="mb-8">

                        <div class="flex items-center gap-3 mb-6">

                            <div class="w-8 h-8 rounded-lg bg-green-100
                                        text-green-700 flex items-center
                                        justify-center font-bold text-sm">
                                01
                            </div>

                            <div>
                                <h4 class="font-bold text-gray-800">
                                    Informasi Pengaduan
                                </h4>

                                <p class="text-xs text-gray-400 mt-0.5">
                                    Masukkan informasi utama permasalahan.
                                </p>
                            </div>

                        </div>


                        <!-- JUDUL -->
                        <div class="mb-6">

                            <label for="judul"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Judul Pengaduan
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">

                                <i data-lucide="file-text"
                                   class="absolute left-4 top-1/2 -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input type="text"
                                       id="judul"
                                       name="judul"
                                       value="{{ old('judul') }}"
                                       placeholder="Contoh: Sampah menumpuk di pinggir jalan"
                                       class="input-field pl-12"
                                       required>

                            </div>

                        </div>


                      
<!-- KATEGORI -->
<div class="mb-6">

    <label for="kategori_id"
           class="block text-sm font-semibold text-gray-700 mb-2">
        Kategori Pengaduan
        <span class="text-red-500">*</span>
    </label>

    <div class="relative">

        <i data-lucide="layers"
           class="absolute left-4 top-1/2 -translate-y-1/2
                  w-5 h-5 text-gray-400 pointer-events-none"></i>

        <select name="kategori_id"
                id="kategori_id"
                class="input-field pl-12 appearance-none"
                required>

            <option value="">-- Pilih Kategori Pengaduan --</option>

            @forelse($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                    @selected((string) old('kategori_id') === (string) $kategori->id)>
                    {{ $kategori->name }}
                </option>
            @empty
                <option value="" disabled>
                    Belum ada kategori yang tersedia
                </option>
            @endforelse

        </select>

        <i data-lucide="chevron-down"
           class="absolute right-4 top-1/2 -translate-y-1/2
                  w-4 h-4 text-gray-400 pointer-events-none"></i>

    </div>

    @error('kategori_id')
        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
    @enderror

</div>


                        <!-- LOKASI -->
                        <div class="mb-6">

                            <label for="lokasi"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Lokasi Kejadian
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">

                                <i data-lucide="map-pin"
                                   class="absolute left-4 top-1/2 -translate-y-1/2
                                          w-5 h-5 text-gray-400"></i>

                                <input type="text"
                                       name="lokasi"
                                       id="lokasi"
                                       value="{{ old('lokasi') }}"
                                       placeholder="Masukkan alamat atau lokasi kejadian"
                                       class="input-field pl-12"
                                       required>

                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                <i data-lucide="info" class="inline w-3 h-3"></i>
                                Tuliskan lokasi secara jelas agar petugas mudah menemukannya.
                            </p>

                        </div>


                        <!-- DESKRIPSI -->
                        <div>

                            <label for="deskripsi"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Deskripsi Pengaduan
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea name="deskripsi"
                                      id="deskripsi"
                                      rows="5"
                                      placeholder="Jelaskan permasalahan lingkungan yang terjadi, kondisi lokasi, waktu kejadian, dan informasi pendukung lainnya..."
                                      class="input-field resize-y"
                                      required>{{ old('deskripsi') }}</textarea>

                            <p class="text-xs text-gray-400 mt-2">
                                Berikan penjelasan yang lengkap agar laporan mudah dipahami.
                            </p>

                        </div>

                    </div>


                    <!-- DIVIDER -->
                    <div class="border-t border-gray-100 my-8"></div>


                    <!-- SECTION 2 -->
                    <div>

                        <div class="flex items-center gap-3 mb-6">

                            <div class="w-8 h-8 rounded-lg bg-green-100
                                        text-green-700 flex items-center
                                        justify-center font-bold text-sm">
                                02
                            </div>

                            <div>
                                <h4 class="font-bold text-gray-800">
                                    Bukti Pendukung
                                </h4>

                                <p class="text-xs text-gray-400 mt-0.5">
                                    Lampirkan foto kondisi lingkungan.
                                </p>
                            </div>

                        </div>


                        <!-- UPLOAD FOTO -->
                        <label for="foto"
                               class="upload-area rounded-2xl p-7 md:p-9
                                      flex flex-col items-center justify-center
                                      text-center cursor-pointer">

                            <div class="w-16 h-16 rounded-2xl bg-green-100
                                        text-green-700 flex items-center
                                        justify-center mb-4">

                                <i data-lucide="cloud-upload" class="w-8 h-8"></i>

                            </div>

                            <h5 class="font-bold text-gray-800">
                                Unggah Foto Bukti Pengaduan
                            </h5>

                            <p class="text-sm text-gray-500 mt-2">
                                Klik untuk memilih foto dari perangkat Anda
                            </p>

                            <span class="text-xs text-gray-400 mt-3
                                         bg-white border border-gray-200
                                         rounded-full px-4 py-2">
                                JPG, JPEG, PNG · Maksimal 2 MB
                            </span>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   accept=".jpg,.jpeg,.png"
                                   class="hidden">

                        </label>


                        <!-- PREVIEW -->
                        <div id="preview-container" class="hidden mt-5">

                            <div class="flex items-center justify-between mb-3">

                                <p class="text-sm font-semibold text-gray-700">
                                    Pratinjau Foto
                                </p>

                                <button type="button"
                                        id="remove-preview"
                                        class="text-xs font-semibold text-red-500 hover:text-red-700">
                                    Hapus Foto
                                </button>

                            </div>

                            <div class="relative bg-gray-50 rounded-2xl
                                        border border-gray-200 p-3">

                                <img id="preview-image"
                                     src=""
                                     alt="Pratinjau foto pengaduan"
                                     class="max-h-64 mx-auto rounded-xl object-contain">

                                <p id="file-name"
                                   class="text-xs text-gray-500 text-center mt-3">
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- INFORMATION -->
                    <div class="mt-9 bg-green-50 border border-green-100
                                rounded-2xl p-5">

                        <div class="flex items-start gap-3">

                            <div class="w-9 h-9 rounded-xl bg-white
                                        text-green-700 flex items-center
                                        justify-center shrink-0">

                                <i data-lucide="shield-check" class="w-5 h-5"></i>

                            </div>

                            <div>
                                <h5 class="text-sm font-bold text-green-900">
                                    Informasi Pengaduan
                                </h5>

                                <p class="text-xs text-green-800 mt-1 leading-relaxed">
                                    Pastikan informasi yang Anda masukkan benar
                                    dan sesuai dengan kondisi di lapangan.
                                    Laporan akan diteruskan untuk proses
                                    penanganan oleh petugas terkait.
                                </p>
                            </div>

                        </div>

                    </div>


                    <!-- BUTTON -->
                    <div class="flex flex-col-reverse sm:flex-row
                                justify-end gap-3 mt-9 pt-7
                                border-t border-gray-100">

                        <a href="{{ route('dashboard') }}"
                           class="px-6 py-3 rounded-xl border border-gray-200
                                  text-gray-600 font-semibold text-sm
                                  text-center hover:bg-gray-50 transition">

                            Batalkan

                        </a>

                        <button type="submit"
                                class="submit-btn inline-flex items-center
                                       justify-center gap-2 text-white
                                       font-bold text-sm px-8 py-3.5
                                       rounded-xl shadow-sm">

                            <i data-lucide="send" class="w-4 h-4"></i>

                            Kirim Pengaduan

                        </button>

                    </div>

                </div>

            </form>

        </div>


        <!-- FOOTER -->
        <footer class="text-center mt-9 pb-5">

            <div class="flex items-center justify-center gap-2
                        text-green-700 mb-2">

                <i data-lucide="leaf" class="w-4 h-4"></i>

                <span class="font-bold text-sm">
                    Palopo GreenCare
                </span>

            </div>

            <p class="text-xs text-gray-400">
                © {{ date('Y') }} Palopo GreenCare.
                Bersama Menjaga Lingkungan Kota Palopo.
            </p>

        </footer>

    </main>


    <!-- JAVASCRIPT -->
    <script>
        lucide.createIcons();

        const fotoInput = document.getElementById('foto');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');
        const fileName = document.getElementById('file-name');
        const removeButton = document.getElementById('remove-preview');

        let currentImageUrl = null;

        fotoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png'];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, atau PNG.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal adalah 2 MB.');
                this.value = '';
                return;
            }

            if (currentImageUrl) {
                URL.revokeObjectURL(currentImageUrl);
            }

            currentImageUrl = URL.createObjectURL(file);

            previewImage.src = currentImageUrl;
            fileName.textContent = file.name;

            previewContainer.classList.remove('hidden');
        });

        removeButton.addEventListener('click', function () {

            fotoInput.value = '';

            previewImage.src = '';

            if (currentImageUrl) {
                URL.revokeObjectURL(currentImageUrl);
                currentImageUrl = null;
            }

            previewContainer.classList.add('hidden');

        });
    </script>

</body>
</html>
