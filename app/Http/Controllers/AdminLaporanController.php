<?php

namespace App\Http\Controllers;

use App\Models\AktivitasSistem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminLaporanController extends Controller
{
    /**
     * Memvalidasi parameter filter laporan yang dikirim melalui query string.
     */
    private function validateFilters(Request $request): void
    {
        $request->validate([
            'periode' => ['sometimes', 'required', 'in:harian,mingguan,bulanan,tahunan'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'bulan_minggu' => ['nullable', 'date_format:Y-m'],
            'minggu' => ['nullable', 'integer', 'between:1,5'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'tahun' => ['nullable', 'integer', 'between:2000,' . now()->year],
        ]);
    }

    /**
     * Menghasilkan rentang minggu kalender dalam bulan.
     *
     * Pembagian minggu mengikuti halaman filter:
     * Minggu 1 = tanggal 1-7, Minggu 2 = tanggal 8-14,
     * Minggu 3 = tanggal 15-21, Minggu 4 = tanggal 22-28,
     * Minggu 5 = tanggal 29 sampai akhir bulan.
     */
    private function getMonthlyWeekRange(string $month, int $week): array
    {
        $monthDate = Carbon::createFromFormat('!Y-m', $month);
        $daysInMonth = $monthDate->daysInMonth;
        $maxWeek = (int) ceil($daysInMonth / 7);

        $week = max(1, min($week, $maxWeek));

        $startDay = (($week - 1) * 7) + 1;
        $endDay = min($startDay + 6, $daysInMonth);

        $start = $monthDate->copy()->day($startDay)->startOfDay();
        $end = $monthDate->copy()->day($endDay)->endOfDay();

        return [
            'week' => $week,
            'start' => $start,
            'end' => $end,
            'start_day' => $startDay,
            'end_day' => $endDay,
        ];
    }

    /**
     * Mengambil query aktivitas sesuai periode yang dipilih.
     */
    private function filteredQuery(Request $request)
    {
        $period = $request->input('periode', 'harian');
        $query = AktivitasSistem::query();

        if ($period === 'harian') {
            $date = $request->input('tanggal', now()->format('Y-m-d'));

            $query->whereBetween('created_at', [
                Carbon::createFromFormat('!Y-m-d', $date)->startOfDay(),
                Carbon::createFromFormat('!Y-m-d', $date)->endOfDay(),
            ]);
        } elseif ($period === 'mingguan') {
            $month = $request->input('bulan_minggu', now()->format('Y-m'));
            $week = (int) $request->input(
                'minggu',
                (int) ceil(now()->day / 7)
            );

            $range = $this->getMonthlyWeekRange($month, $week);

            $query->whereBetween('created_at', [
                $range['start'],
                $range['end'],
            ]);
        } elseif ($period === 'bulanan') {
            $month = $request->input('bulan', now()->format('Y-m'));
            $date = Carbon::createFromFormat('!Y-m', $month);

            $query->whereBetween('created_at', [
                $date->copy()->startOfMonth()->startOfDay(),
                $date->copy()->endOfMonth()->endOfDay(),
            ]);
        } elseif ($period === 'tahunan') {
            $year = (int) $request->input('tahun', now()->year);

            $query->whereBetween('created_at', [
                Carbon::create($year, 1, 1)->startOfDay(),
                Carbon::create($year, 12, 31)->endOfDay(),
            ]);
        }

        return $query;
    }

    /**
     * Halaman utama laporan aktivitas.
     */
    public function index(Request $request)
    {
        $this->validateFilters($request);

        $period = $request->input('periode', 'harian');
        $date = $request->input('tanggal', now()->format('Y-m-d'));
        $monthForWeek = $request->input('bulan_minggu', now()->format('Y-m'));
        $week = (int) $request->input(
            'minggu',
            (int) ceil(now()->day / 7)
        );
        $month = $request->input('bulan', now()->format('Y-m'));
        $year = (int) $request->input('tahun', now()->year);

        $weeklyRange = $this->getMonthlyWeekRange($monthForWeek, $week);
        $week = $weeklyRange['week'];

        $query = $this->filteredQuery($request);

        $aktivitas = (clone $query)
            ->with('user')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $allActivities = (clone $query)->get();

        $totalAktivitas = $allActivities->count();

        $totalPengguna = $allActivities
            ->pluck('user_id')
            ->filter()
            ->unique()
            ->count();

        $totalLogin = $allActivities
            ->filter(fn ($item) => str_contains(
                strtolower($item->aktivitas ?? ''),
                'login'
            ))
            ->count();

        $totalModul = $allActivities
            ->pluck('modul')
            ->filter()
            ->unique()
            ->count();

        $rekapModul = $allActivities
            ->groupBy(fn ($item) => $item->modul ?: 'Lainnya')
            ->map(fn ($items, $module) => [
                'modul' => $module,
                'total' => $items->count(),
            ])
            ->values();

        if ($period === 'harian') {
            $labels = array_map(
                fn ($hour) => sprintf('%02d:00', $hour),
                range(0, 23)
            );

            $chartData = collect(range(0, 23))->map(
                fn ($hour) => $allActivities
                    ->filter(fn ($item) => $item->created_at?->hour === $hour)
                    ->count()
            );
        } elseif ($period === 'mingguan') {
            $labels = range(
                $weeklyRange['start_day'],
                $weeklyRange['end_day']
            );

            $chartData = collect($labels)->map(
                fn ($day) => $allActivities
                    ->filter(fn ($item) => $item->created_at?->day === $day)
                    ->count()
            );
        } elseif ($period === 'bulanan') {
            $daysInMonth = Carbon::createFromFormat('!Y-m', $month)->daysInMonth;
            $labels = range(1, $daysInMonth);

            $chartData = collect($labels)->map(
                fn ($day) => $allActivities
                    ->filter(fn ($item) => $item->created_at?->day === $day)
                    ->count()
            );
        } else {
            $labels = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
            ];

            $chartData = collect(range(1, 12))->map(
                fn ($monthNumber) => $allActivities
                    ->filter(fn ($item) => $item->created_at?->month === $monthNumber)
                    ->count()
            );
        }

        return view('admin.laporan.index', [
            'periode' => $period,
            'tanggal' => $date,
            'minggu' => $week,
            'bulanMinggu' => $monthForWeek,
            'bulan' => $month,
            'tahun' => $year,
            'aktivitas' => $aktivitas,
            'totalAktivitas' => $totalAktivitas,
            'totalPengguna' => $totalPengguna,
            'totalLogin' => $totalLogin,
            'totalModul' => $totalModul,
            'rekapModul' => $rekapModul,
            'labels' => $labels,
            'chartData' => $chartData,
        ]);
    }

    /**
     * Mengunduh laporan aktivitas sesuai filter dalam bentuk PDF.
     */
    public function exportPdf(Request $request)
    {
        $this->validateFilters($request);

        $allActivities = $this->filteredQuery($request)
            ->with('user')
            ->latest()
            ->get();

        $totalAktivitas = $allActivities->count();

        $totalPengguna = $allActivities
            ->pluck('user_id')
            ->filter()
            ->unique()
            ->count();

        $period = $request->input('periode', 'harian');

        if ($period === 'harian') {
            $date = $request->input('tanggal', now()->format('Y-m-d'));

            $periodLabel = Carbon::createFromFormat('!Y-m-d', $date)
                ->locale('id')
                ->translatedFormat('d F Y');
        } elseif ($period === 'mingguan') {
            $month = $request->input('bulan_minggu', now()->format('Y-m'));
            $week = (int) $request->input(
                'minggu',
                (int) ceil(now()->day / 7)
            );

            $range = $this->getMonthlyWeekRange($month, $week);

            $startLabel = $range['start']->locale('id')->translatedFormat('d F Y');
            $endLabel = $range['end']->locale('id')->translatedFormat('d F Y');

            $periodLabel = 'Minggu ' . $range['week']
                . ' (' . $startLabel . ' sampai ' . $endLabel . ')';
        } elseif ($period === 'bulanan') {
            $month = $request->input('bulan', now()->format('Y-m'));

            $periodLabel = Carbon::createFromFormat('!Y-m', $month)
                ->locale('id')
                ->translatedFormat('F Y');
        } else {
            $year = (int) $request->input('tahun', now()->year);
            $periodLabel = (string) $year;
        }

        $rekapModul = $allActivities
            ->groupBy(fn ($item) => $item->modul ?: 'Lainnya')
            ->map(fn ($items, $module) => [
                'modul' => $module,
                'total' => $items->count(),
            ])
            ->values();

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'semuaAktivitas' => $allActivities,
            'totalAktivitas' => $totalAktivitas,
            'totalPengguna' => $totalPengguna,
            'rekapModul' => $rekapModul,
            'periode' => $period,
            'labelPeriode' => $periodLabel,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-palopo-greencare.pdf');
    }
}
