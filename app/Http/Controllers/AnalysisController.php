<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\AnalysisHistory;
use App\Models\AnalysisDetail;
use App\Services\WaspasCalculationService;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function index(Request $request)
    {
        $kriteria = Kriteria::orderBy('urutan')->get();
        $selectedKampus = null;
        $centerLat = null;
        $centerLng = null;

        $query = Kos::where('status', 'active');

        // ✅ Filter jenis kos
        if ($request->filled('jenis_kos') && in_array($request->jenis_kos, ['putra', 'putri', 'campur'])) {
            $query->where('jenis_kos', $request->jenis_kos);
        }

        // ✅ Filter harga
        if ($request->filled('harga_range')) {
            switch ($request->harga_range) {
                case 'murah':
                    $query->where('harga_sewa', '<', 1500000);
                    break;
                case 'sedang':
                    $query->whereBetween('harga_sewa', [1500000, 2500000]);
                    break;
                case 'mahal':
                    $query->where('harga_sewa', '>', 2500000);
                    break;
            }
        }

        // ✅ Filter lokasi (kampus atau GPS)
        if ($request->filled('kampus_id')) {
            $selectedKampus = \DB::table('kampus')->find($request->kampus_id);
            if ($selectedKampus) {
                $centerLat = $selectedKampus->latitude;
                $centerLng = $selectedKampus->longitude;
            }
        } elseif ($request->filled('latitude') && $request->filled('longitude')) {
            $centerLat = $request->latitude;
            $centerLng = $request->longitude;
        }

        $kos = $query->get();

        // Hitung jarak jika ada titik pusat
        if ($centerLat && $centerLng) {
            $radius = $request->input('radius', 0);
            $kos = $kos->map(function ($item) use ($centerLat, $centerLng) {
                $jarak = $this->hitungJarak(
                    $centerLat, $centerLng,
                    $item->latitude, $item->longitude
                );
                $item->jarak = round($jarak, 2);
                return $item;
            });

            if ($radius > 0) {
                $kos = $kos->filter(fn($k) => $k->jarak <= $radius);
            }

            $kos = $kos->sortBy('jarak')->values();
        }

        return view('analysis.index', compact(
            'kos', 'kriteria', 'selectedKampus',
            'centerLat', 'centerLng', 'request'
        ));
    }

    public function calculate(Request $request, WaspasCalculationService $service)
    {
        $request->validate([
            'kos_ids' => 'required|array|min:2',
            'kos_ids.*' => 'exists:kos,id',
            'bobot' => 'required|array',
            'bobot.*' => 'integer|min:0',
        ]);

        $total = array_sum($request->bobot);
        if ($total != 100) {
            return back()->withErrors(['bobot' => 'Total bobot harus 100%'])->withInput();
        }

        try {
            $data = $service->calculate($request->kos_ids, $request->bobot);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        // Simpan riwayat analisis
        $analysis = AnalysisHistory::create([
            'user_id' => auth()->id(),
            'nama_analisis' => $request->nama_analisis ?? 'Analisis ' . now()->format('d/m/Y H:i'),
            'deskripsi' => $request->deskripsi ?? null,
            'total_bobot' => $total,
            'best_kos_id' => $data['results'][0]['kos_id'],
            'best_kos_name' => $data['results'][0]['nama'],
            'best_score' => $data['results'][0]['waspas_score'],
        ]);

        // Simpan bobot per kriteria
        foreach ($request->bobot as $kriteriaId => $bobot) {
            \App\Models\KriteriaWeight::create([
                'analysis_id' => $analysis->id,
                'kriteria_id' => $kriteriaId,
                'bobot' => $bobot,
            ]);
        }

        // Simpan detail per kos
        foreach ($data['results'] as $res) {
            AnalysisDetail::create([
                'analysis_id' => $analysis->id,
                'kos_id' => $res['kos_id'],
                'q1_weighted_sum' => $res['q1'],
                'q2_weighted_product' => $res['q2'],
                'waspas_score' => $res['waspas_score'],
                'ranking' => $res['ranking'],
                'percentage' => $res['percentage'],
                'normalized_value_1' => $res['normalized'][1] ?? null,
                'normalized_value_2' => $res['normalized'][2] ?? null,
                'normalized_value_3' => $res['normalized'][3] ?? null,
                'normalized_value_4' => $res['normalized'][4] ?? null,
                'normalized_value_5' => $res['normalized'][5] ?? null,
                'normalized_value_6' => $res['normalized'][6] ?? null,
                'normalized_value_7' => $res['normalized'][7] ?? null,
            ]);
        }

        return view('analysis.result', [
            'results' => $data['results'],
            'kriteria' => $data['kriteria'],
            'weights' => $data['weights'],
            'analysisId' => $analysis->id,
        ]);
    }

    public function detail($id)
    {
        $analysis = AnalysisHistory::with(['details.kos', 'weights.kriteria'])->findOrFail($id);
        $kriteria = Kriteria::orderBy('urutan')->get();

        $kosIds = $analysis->details->pluck('kos_id');
        $kosData = Kos::whereIn('id', $kosIds)->get()->keyBy('id');

        $matrix = [];
        foreach ($analysis->details as $detail) {
            $kos = $detail->kos;
            $matrix[$detail->kos_id] = [
                'nama' => $kos->nama,
                'harga_sewa' => $kos->harga_sewa,
                'jarak_kampus' => $kos->jarak_kampus,
                'ukuran_kamar' => $kos->ukuran_kamar,
                'fasilitas_score' => $kos->fasilitas_score,
                'keamanan_score' => $kos->keamanan_score,
                'wifi_score' => $kos->wifi_score,
                'fleksibilitas_score' => $kos->fleksibilitas_score,
            ];
        }

        $bobotKriteria = $analysis->weights->pluck('bobot', 'kriteria_id');
        $totalBobot = $bobotKriteria->sum();
        $normalizedBobot = $bobotKriteria->map(fn($b) => $b / $totalBobot);

        return view('analysis.detail', compact('analysis', 'kriteria', 'matrix', 'bobotKriteria', 'normalizedBobot'));
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2)**2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2)**2;
        return $r * 2 * atan2(sqrt($a), sqrt(1-$a));
    }
}