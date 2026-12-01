<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSiswa = Siswa::count();
        $totalJenisObat = Obat::count();
        $totalStokObat = (int) Obat::sum('stok');
        $obatMenipisCount = Obat::where('stok', '<=', 10)->count();

        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $kunjunganBulanIni = Kunjungan::whereYear('tanggal_kunjungan', now()->year)
            ->whereMonth('tanggal_kunjungan', now()->month)
            ->count();
        $sedangIstirahatCount = Kunjungan::where('status', 'Istirahat di UKS')
            ->whereDate('tanggal_kunjungan', today())
            ->count();

        // Grafik kunjungan 7 hari terakhir
        $startDate = now()->subDays(6)->startOfDay();
        $visitsLast7Days = Kunjungan::where('tanggal_kunjungan', '>=', $startDate)->get();
        $groupedByDate = $visitsLast7Days->groupBy(
            fn (Kunjungan $k) => $k->tanggal_kunjungan->format('Y-m-d')
        );

        $chartLabels = [];
        $chartCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->translatedFormat('d M');
            $chartCounts[] = $groupedByDate->get($key)?->count() ?? 0;
        }

        // Top 5 obat paling sering diberikan
        $topObats = Obat::withCount('kunjungans')
            ->orderByDesc('kunjungans_count')
            ->take(5)
            ->get();

        $topObatLabels = $topObats->pluck('nama_obat')->values();
        $topObatCounts = $topObats->pluck('kunjungans_count')->values();

        // Distribusi status kunjungan
        $statusCounts = collect(Kunjungan::STATUS_LIST)->mapWithKeys(function (string $status) {
            return [$status => Kunjungan::where('status', $status)->count()];
        });

        $recentKunjungans = Kunjungan::with(['siswa', 'obat', 'petugas'])
            ->latest('tanggal_kunjungan')
            ->take(6)
            ->get();

        $lowStockObats = Obat::where('stok', '<=', 10)
            ->orderBy('stok')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalJenisObat',
            'totalStokObat',
            'obatMenipisCount',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'sedangIstirahatCount',
            'chartLabels',
            'chartCounts',
            'topObatLabels',
            'topObatCounts',
            'statusCounts',
            'recentKunjungans',
            'lowStockObats'
        ));
    }
}
