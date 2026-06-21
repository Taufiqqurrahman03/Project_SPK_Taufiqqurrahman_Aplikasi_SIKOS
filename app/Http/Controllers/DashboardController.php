<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\AnalysisHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data Umum
        $totalKos = Kos::count();
        $totalKriteria = Kriteria::count();
        $totalAnalisis = AnalysisHistory::count();

        // Analisis Terakhir
        $latestAnalysis = AnalysisHistory::with('details.kos')->latest()->first();
        $topKos = null;
        $ranking = collect();
        if ($latestAnalysis) {
            $topKos = $latestAnalysis->details()->orderBy('ranking')->first();
            $ranking = $latestAnalysis->details()->orderBy('ranking')->take(5)->get();
        }

        // Data untuk Grafik Batang: Harga Sewa per Kos
        $kosList = Kos::select('nama', 'harga_sewa')->orderBy('harga_sewa')->get();
        $barLabels = $kosList->pluck('nama');
        $barPrices = $kosList->pluck('harga_sewa');

        // Data Radar: Rata-rata skor kriteria semua kos
        $avgFasilitas = round(Kos::avg('fasilitas_score'), 2);
        $avgKeamanan = round(Kos::avg('keamanan_score'), 2);
        $avgWifi = round(Kos::avg('wifi_score'), 2);
        $avgFleksibilitas = round(Kos::avg('fleksibilitas_score'), 2);
        $avgUkuran = round(Kos::avg('ukuran_kamar'), 2);
        $avgJarak = round(Kos::avg('jarak_kampus'), 2);

        $murah = Kos::where('harga_sewa', '<', 1500000)->count();
        $sedang = Kos::whereBetween('harga_sewa', [1500000, 2500000])->count();
        $mahal = Kos::where('harga_sewa', '>', 2500000)->count();   

        return view('dashboard', compact(
            'totalKos', 'totalKriteria', 'totalAnalisis',
            'latestAnalysis', 'topKos', 'ranking',
            'barLabels', 'barPrices',
            'avgFasilitas', 'avgKeamanan', 'avgWifi', 'avgFleksibilitas', 'avgUkuran', 'avgJarak',
            'murah', 'sedang', 'mahal'
        ));
    }
}