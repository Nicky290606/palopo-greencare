<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // DASHBOARD ADMIN
        if ($user->role === 'admin') {

            $totalPengguna = User::where('role', 'masyarakat')->count();

            $totalPengaduan = Pengaduan::count();

            $menunggu = Pengaduan::where('status', 'menunggu')->count();

            $diproses = Pengaduan::where('status', 'diproses')->count();

            $selesai = Pengaduan::where('status', 'selesai')->count();

            $pengaduanTerbaru = Pengaduan::with(['masyarakat', 'petugas'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalPengguna',
                'totalPengaduan',
                'menunggu',
                'diproses',
                'selesai',
                'pengaduanTerbaru'
            ));
        }

        // DASHBOARD PETUGAS
        if ($user->role === 'petugas') {

            $query = Pengaduan::where('petugas_id', $user->id);

            $totalPengaduan = (clone $query)->count();

            $menunggu = (clone $query)
                ->where('status', 'menunggu')
                ->count();

            $diproses = (clone $query)
                ->where('status', 'diproses')
                ->count();

            $selesai = (clone $query)
                ->where('status', 'selesai')
                ->count();

            $pengaduanTerbaru = (clone $query)
                ->with('masyarakat')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.petugas', compact(
                'totalPengaduan',
                'menunggu',
                'diproses',
                'selesai',
                'pengaduanTerbaru'
            ));
        }

        // DASHBOARD MASYARAKAT
        if ($user->role === 'masyarakat') {

            $query = Pengaduan::where('user_id', $user->id);

            $totalPengaduan = (clone $query)->count();

            $menunggu = (clone $query)
                ->where('status', 'menunggu')
                ->count();

            $diproses = (clone $query)
                ->where('status', 'diproses')
                ->count();

            $selesai = (clone $query)
                ->where('status', 'selesai')
                ->count();

            $pengaduanTerbaru = (clone $query)
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.masyarakat', compact(
                'totalPengaduan',
                'menunggu',
                'diproses',
                'selesai',
                'pengaduanTerbaru'
            ));
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }
}