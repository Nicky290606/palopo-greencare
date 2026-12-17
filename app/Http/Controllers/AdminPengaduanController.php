<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\WasteCategory;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPengaduanController extends Controller
{
    /**
     * Menampilkan seluruh pengaduan masyarakat.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['menunggu', 'diproses', 'selesai']),
            ],
            'kategori_id' => [
                'nullable',
                'integer',
                Rule::exists('waste_categories', 'id')
                    ->where('is_active', true),
            ],
        ]);

        $query = Pengaduan::with([
            'masyarakat',
            'petugas',
            'kategoriMaster',
        ])->latest();

        // Pencarian berdasarkan judul, lokasi, kategori, dan nama masyarakat.
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('kategoriMaster', function ($kategori) use ($keyword) {
                        $kategori->where('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('masyarakat', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter berdasarkan status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori master.
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $pengaduans = $query
            ->paginate(10)
            ->withQueryString();

        // Statistik pengaduan.
        $totalPengaduan = Pengaduan::count();

        $menunggu = Pengaduan::where('status', 'menunggu')->count();

        $diproses = Pengaduan::where('status', 'diproses')->count();

        $selesai = Pengaduan::where('status', 'selesai')->count();

        // Kategori aktif untuk pilihan filter.
        $kategoris = WasteCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.pengaduan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai',
            'kategoris'
        ));
    }

    /**
     * Menampilkan pengaduan berstatus menunggu.
     */
    public function menunggu()
    {
        $pengaduans = Pengaduan::with([
            'masyarakat',
            'petugas',
            'kategoriMaster',
        ])
            ->where('status', 'menunggu')
            ->latest()
            ->paginate(10);

        $totalMenunggu = Pengaduan::where('status', 'menunggu')
            ->count();

        return view('admin.pengaduan.menunggu', compact(
            'pengaduans',
            'totalMenunggu'
        ));
    }

    /**
     * Menampilkan detail pengaduan.
     */
    public function show(Request $request, Pengaduan $pengaduan)
    {
        $pengaduan->load([
            'masyarakat',
            'petugas',
            'kategoriMaster',
        ]);

        $petugas = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        $from = $request->query('from', 'pengaduan');

        if (!in_array($from, [
            'dashboard',
            'pengaduan',
            'menunggu',
        ], true)) {
            $from = 'pengaduan';
        }

        return view('admin.pengaduan.show', compact(
            'pengaduan',
            'from',
            'petugas'
        ));
    }

    /**
     * Menugaskan atau mengganti petugas pengaduan.
     */
    public function assignPetugas(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'petugas_id' => [
                'required',
                'integer',
                'exists:users,id,role,petugas',
            ],
            'from' => [
                'nullable',
                Rule::in(['dashboard', 'pengaduan', 'menunggu']),
            ],
        ], [
            'petugas_id.required' => 'Petugas wajib dipilih.',
            'petugas_id.integer' => 'ID petugas tidak valid.',
            'petugas_id.exists' => 'Akun yang dipilih tidak ditemukan atau bukan petugas.',
        ]);

        $pengaduan->update([
            'petugas_id' => $validated['petugas_id'],
        ]);

        $from = $validated['from'] ?? 'pengaduan';

        return redirect()
            ->route('admin.pengaduan.show', [
                'pengaduan' => $pengaduan->id,
                'from' => $from,
            ])
            ->with('success_assign', 'Petugas berhasil ditugaskan.');
    }

    /**
     * Memperbarui status dan catatan tindak lanjut.
     */
    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['menunggu', 'diproses', 'selesai']),
            ],
            'catatan_petugas' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'from' => [
                'nullable',
                Rule::in(['dashboard', 'pengaduan', 'menunggu']),
            ],
        ], [
            'status.required' => 'Status pengaduan wajib dipilih.',
            'status.in' => 'Status pengaduan tidak valid.',
            'catatan_petugas.max' => 'Catatan maksimal 5000 karakter.',
        ]);

        $data = [
            'status' => $validated['status'],
        ];

        if (array_key_exists('catatan_petugas', $validated)) {
            $data['catatan_petugas'] = $validated['catatan_petugas'];
        }

        $pengaduan->update($data);

        $from = $validated['from'] ?? 'pengaduan';

        return redirect()
            ->route('admin.pengaduan.show', [
                'pengaduan' => $pengaduan->id,
                'from' => $from,
            ])
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    
/**
 * Menghapus data pengaduan beserta foto.
 */
public function destroy(Pengaduan $pengaduan)
{
    // Simpan lokasi foto sebelum data dihapus.
    $foto = $pengaduan->foto;

    // Hapus data pengaduan dari database.
    $pengaduan->delete();

    // Hapus foto dari storage jika tersedia.
    if ($foto && Storage::disk('public')->exists($foto)) {
        Storage::disk('public')->delete($foto);
    }

    return redirect()
        ->route('admin.pengaduan.index')
        ->with('success', 'Pengaduan berhasil dihapus.');
}


}
