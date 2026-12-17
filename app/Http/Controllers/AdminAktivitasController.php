<?php

namespace App\Http\Controllers;

use App\Models\AktivitasSistem;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminAktivitasController extends Controller
{
    /**
     * Query utama untuk pencarian dan filter.
     */
    private function filteredQuery(Request $request): Builder
    {
        $query = AktivitasSistem::query()->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_pengguna', 'like', "%{$search}%")
                  ->orWhere('aktivitas', 'like', "%{$search}%")
                  ->orWhere('modul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', $request->aktivitas);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        return $query;
    }

    /**
     * Halaman aktivitas sistem.
     */
    public function index(Request $request)
    {
        $baseQuery = $this->filteredQuery($request);

        // RIWAYAT AKTIVITAS
        $aktivitas = (clone $baseQuery)
            ->paginate(10)
            ->withQueryString();

        // STATISTIK UTAMA
        $totalAktivitas = AktivitasSistem::count();

        $aktivitasHariIni = AktivitasSistem::whereDate(
            'created_at',
            today()
        )->count();

        $aktivitasAdmin = AktivitasSistem::whereHas(
            'user',
            fn ($q) => $q->where('role', 'admin')
        )->count();

        $aktivitasLogin = AktivitasSistem::where(
            'aktivitas',
            'login'
        )->count();

        // GRAFIK AKTIVITAS BERDASARKAN TANGGAL
        $aktivitasPerHari = (clone $baseQuery)
            ->reorder()
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('tanggal')
            ->get();

        $chartTanggal = $aktivitasPerHari
            ->pluck('tanggal')
            ->map(fn ($tanggal) => \Carbon\Carbon::parse($tanggal)
                ->format('d/m/Y'))
            ->values();

        $chartJumlah = $aktivitasPerHari
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values();

        // REKAP AKTIVITAS PER MODUL
        $rekapModul = (clone $baseQuery)
            ->reorder()
            ->selectRaw('COALESCE(modul, "Lainnya") as nama_modul, COUNT(*) as total')
            ->groupBy('modul')
            ->orderByDesc('total')
            ->get();

        $chartModul = $rekapModul
            ->pluck('nama_modul')
            ->values();

        $chartModulJumlah = $rekapModul
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values();

        // 5 PENGGUNA PALING AKTIF
        $penggunaTeraktif = (clone $baseQuery)
            ->reorder()
            ->selectRaw('COALESCE(nama_pengguna, "Sistem") as nama, COUNT(*) as total')
            ->groupBy('nama_pengguna')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('admin.aktivitas.index', compact(
            'aktivitas',
            'totalAktivitas',
            'aktivitasHariIni',
            'aktivitasAdmin',
            'aktivitasLogin',
            'chartTanggal',
            'chartJumlah',
            'chartModul',
            'chartModulJumlah',
            'penggunaTeraktif'
        ));
    }

    /**
     * Ekspor aktivitas sistem ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $aktivitas = $this->filteredQuery($request)->get();

        $tanggalCetak = now();

        $pdf = Pdf::loadView(
            'admin.aktivitas.pdf',
            compact('aktivitas', 'tanggalCetak')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-aktivitas-palopo-greencare-' .
            $tanggalCetak->format('Ymd-His') . '.pdf'
        );
    }
}
