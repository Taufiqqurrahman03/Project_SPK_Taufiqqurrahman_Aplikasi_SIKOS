<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Services\WaspasCalculationService;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    public function index()
    {
        $kos = Kos::where('status', 'active')->orderBy('nama')->get();
        $kriteria = Kriteria::orderBy('urutan')->get();
        return view('comparison.index', compact('kos', 'kriteria'));
    }

    public function compare(Request $request, WaspasCalculationService $service)
    {
        $request->validate([
            'kos_1_id' => 'required|exists:kos,id|different:kos_2_id',
            'kos_2_id' => 'required|exists:kos,id',
            'bobot' => 'required|array',
            'bobot.*' => 'integer|min:0',
        ]);

        $total = array_sum($request->bobot);
        if ($total != 100) {
            return back()->withErrors(['bobot' => 'Total bobot harus 100%'])->withInput();
        }

        $kos1 = Kos::findOrFail($request->kos_1_id);
        $kos2 = Kos::findOrFail($request->kos_2_id);

        // Jalankan WASPAS hanya untuk 2 kos ini
        $data = $service->calculate([$kos1->id, $kos2->id], $request->bobot);

        $results = collect($data['results'])->keyBy('kos_id');
        $res1 = $results[$kos1->id];
        $res2 = $results[$kos2->id];

        // Tentukan pemenang
        $winner = $res1['waspas_score'] > $res2['waspas_score'] ? $kos1 : $kos2;
        $margin = abs($res1['waspas_score'] - $res2['waspas_score']);

        return view('comparison.result', compact(
            'kos1', 'kos2',
            'res1', 'res2',
            'data', 'winner', 'margin'
        ));
    }
}