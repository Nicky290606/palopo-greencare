<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PetugasPengaduanController extends Controller
{
    /**
     * MENGAMBIL PENGADUAN KHUSUS PETUGAS LOGIN
     */
    private function pengaduanPetugas()
    {
        return Pengaduan::where('petugas_id', auth()->id());
    }

    /**
     * DAFTAR PENGADUAN PETUGAS
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:menunggu,diproses,selesai'],
        ]);

        $query = $this->pengaduanPetugas()
            ->with('masyarakat')
            ->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('masyarakat', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query
            ->paginate(10)
            ->withQueryString();

        $totalPengaduan = $this->pengaduanPetugas()->count();

        $menunggu = $this->pengaduanPetugas()
            ->where('status', 'menunggu')
            ->count();

        $diproses = $this->pengaduanPetugas()
            ->where('status', 'diproses')
            ->count();

        $selesai = $this->pengaduanPetugas()
            ->where('status', 'selesai')
            ->count();

        return view('petugas.pengaduan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    /**
     * MONITORING PENANGANAN
     */
    public function monitoring()
    {
        $pengaduans = $this->pengaduanPetugas()
            ->with('masyarakat')
            ->whereIn('status', ['menunggu', 'diproses'])
            ->latest()
            ->paginate(10);

        $totalPengaduan = $this->pengaduanPetugas()->count();

        $menunggu = $this->pengaduanPetugas()
            ->where('status', 'menunggu')
            ->count();

        $diproses = $this->pengaduanPetugas()
            ->where('status', 'diproses')
            ->count();

        return view('petugas.monitoring.index', compact(
            'pengaduans',
            'totalPengaduan',
            'menunggu',
            'diproses'
        ));
    }

    /**
     * TINDAK LANJUT PENGADUAN
     */
    public function tindakLanjut(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = $this->pengaduanPetugas()
            ->with('masyarakat')
            ->where('status', 'diproses');

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('masyarakat', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $pengaduans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPengaduan = $this->pengaduanPetugas()->count();

        $totalDiproses = $this->pengaduanPetugas()
            ->where('status', 'diproses')
            ->count();

        $totalSelesai = $this->pengaduanPetugas()
            ->where('status', 'selesai')
            ->count();

        return view('petugas.tindak-lanjut.index', compact(
            'pengaduans',
            'totalPengaduan',
            'totalDiproses',
            'totalSelesai'
        ));
    }

    /**
     * RINGKASAN PENYELESAIAN
     */
    public function penyelesaian(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // Statistik seluruh pengaduan petugas
        $totalPengaduan = $this->pengaduanPetugas()->count();

        $totalDiproses = $this->pengaduanPetugas()
            ->where('status', 'diproses')
            ->count();

        $totalSelesai = $this->pengaduanPetugas()
            ->where('status', 'selesai')
            ->count();

        // Daftar pengaduan selesai
        $query = $this->pengaduanPetugas()
            ->with('masyarakat')
            ->where('status', 'selesai');

        // Pencarian
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhereHas('masyarakat', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $pengaduans = $query
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.penyelesaian.index', compact(
            'pengaduans',
            'totalPengaduan',
            'totalDiproses',
            'totalSelesai'
        ));
    }

    
/**
 * INFORMASI PETUGAS
 */
public function informasi()
{
    $petugas = auth()->user();

    $totalPengaduan = $this->pengaduanPetugas()->count();

    $menunggu = $this->pengaduanPetugas()
        ->where('status', 'menunggu')
        ->count();

    $diproses = $this->pengaduanPetugas()
        ->where('status', 'diproses')
        ->count();

    $selesai = $this->pengaduanPetugas()
        ->where('status', 'selesai')
        ->count();

    return view('petugas.informasi.index', compact(
        'petugas',
        'totalPengaduan',
        'menunggu',
        'diproses',
        'selesai'
    ));
}


/**
 * DATA PENUGASAN
 */
public function penugasan()
{
    $petugasId = auth()->id();

    $query = Pengaduan::where('petugas_id', $petugasId);

    // Daftar pengaduan
    $pengaduans = (clone $query)
        ->with('masyarakat')
        ->latest()
        ->paginate(10);

    // Statistik
    $totalPenugasan = (clone $query)->count();

    $menunggu = (clone $query)
        ->where('status', 'menunggu')
        ->count();

    $diproses = (clone $query)
        ->where('status', 'diproses')
        ->count();

    $selesai = (clone $query)
        ->where('status', 'selesai')
        ->count();

    return view('petugas.penugasan.index', compact(
        'pengaduans',
        'totalPenugasan',
        'menunggu',
        'diproses',
        'selesai'
    ));
}


    /**
     * DETAIL PENGADUAN
     */
    public function show($id)
    {
        $pengaduan = $this->pengaduanPetugas()
            ->with(['masyarakat', 'petugas'])
            ->findOrFail($id);

        return view('petugas.pengaduan.show', compact('pengaduan'));
    }

    /**
     * MEMPERBARUI STATUS PENGADUAN
     */
    public function updateStatus(Request $request, $id)
    {
        $pengaduan = $this->pengaduanPetugas()
            ->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:diproses,selesai'],
            'catatan_petugas' => ['required', 'string', 'max:5000'],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
            'catatan_petugas.required' => 'Catatan penanganan wajib diisi.',
            'catatan_petugas.max' => 'Catatan maksimal 5000 karakter.',
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'catatan_petugas' => $validated['catatan_petugas'],
        ]);

        return redirect()
            ->route('petugas.pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}
