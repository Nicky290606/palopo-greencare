<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminPenggunaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // Mengambil data masyarakat
        $query = User::where('role', 'masyarakat')
            ->latest();

        // Fitur pencarian
if ($request->filled('search')) {
    $keyword = $request->search;

    $query->where(function ($q) use ($keyword) {
        $q->where('name', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%");
    });
}

        // Pagination pengguna
        $pengguna = $query->paginate(10)->withQueryString();

        // Total masyarakat terdaftar
        $totalPengguna = User::where('role', 'masyarakat')->count();

        // Jumlah pengaduan menunggu penanganan
      $menunggu = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.pengguna.index', compact(
            'pengguna',
            'totalPengguna',
            'menunggu'
        ));
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status_akun' => [
                'required',
                'in:terverifikasi,ditolak'
            ],
        ]);

        // Hanya akun masyarakat yang dapat diubah
        if ($user->role !== 'masyarakat') {
            abort(404);
        }

        // Simpan status akun
        $user->status_akun = $validated['status_akun'];
        $user->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                $validated['status_akun'] === 'terverifikasi'
                    ? 'Akun pengguna berhasil diverifikasi.'
                    : 'Akun pengguna berhasil ditolak.'
            );
    }
}
