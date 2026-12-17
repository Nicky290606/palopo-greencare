<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    // Menampilkan formulir pengaduan
    public function create()
    {
        $kategoris = WasteCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pengaduan.create', compact('kategoris'));
    }

    // Menyimpan pengaduan masyarakat
    public function store(Request $request)
    {
        // Validasi data pengaduan
        $validated = $request->validate([
            'judul' => [
                'required',
                'string',
                'min:5',
                'max:255'
            ],

            'kategori_id' => [
                'required',
                'integer',
                Rule::exists('waste_categories', 'id')
                    ->where('is_active', true)
            ],

            'deskripsi' => [
                'required',
                'string',
                'min:10',
                'max:5000'
            ],

            'lokasi' => [
                'required',
                'string',
                'max:255'
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],

        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'judul.min' => 'Judul minimal 5 karakter.',

            'kategori_id.required' => 'Silakan pilih kategori pengaduan.',
            'kategori_id.integer' => 'Kategori pengaduan tidak valid.',
            'kategori_id.exists' => 'Kategori tidak tersedia atau sudah tidak aktif.',

            'deskripsi.required' => 'Deskripsi pengaduan wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',

            'lokasi.required' => 'Lokasi kejadian wajib diisi.',

            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Mengambil kategori berdasarkan ID yang dipilih
        $kategori = WasteCategory::where('is_active', true)
            ->findOrFail($validated['kategori_id']);

        // Upload foto pengaduan
        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store(
                'pengaduan',
                'public'
            );
        }

        // Menyimpan data pengaduan
        Pengaduan::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],

            // Menyimpan ID dan nama kategori
            'kategori_id' => $kategori->id,
            'kategori' => $kategori->name,

            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'foto' => $foto,
            'status' => 'menunggu',
        ]);

        return redirect()->route('pengaduan.create')
            ->with(
                'success',
                'Pengaduan berhasil dikirim. Terima kasih atas partisipasi Anda.'
            );
    }

    // Menampilkan riwayat pengaduan masyarakat
    
public function riwayat()
{
    $pengaduans = Pengaduan::with('kategoriMaster')
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

    return view('pengaduan.riwayat', compact('pengaduans'));
}

}
