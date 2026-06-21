<?php

namespace App\Services;

use App\Models\Kos;
use App\Models\Kriteria;

class WaspasCalculationService
{
    /**
     * @param array $kosIds
     * @param array $weights [kriteria_id => bobot_persen]
     * @return array
     */
    public function calculate(array $kosIds, array $weights)
    {
        $kriteria = Kriteria::whereIn('id', array_keys($weights))->orderBy('urutan')->get();
        $kos = Kos::whereIn('id', $kosIds)->where('status', 'active')->get();

        if ($kos->count() < 2 || $kriteria->count() < 2) {
            throw new \Exception("Minimal 2 kos dan 2 kriteria diperlukan.");
        }

        // Normalisasi bobot agar sum = 1
        $total = array_sum($weights);
        $normalizedWeights = [];
        foreach ($weights as $kId => $bobot) {
            $normalizedWeights[$kId] = $bobot / $total;
        }

        // Mapping kolom database ke kriteria
        $kriteriaColumns = [
            'Harga Sewa' => 'harga_sewa',
            'Jarak Kampus' => 'jarak_kampus',
            'Ukuran Kamar' => 'ukuran_kamar',
            'Fasilitas' => 'fasilitas_score',
            'Keamanan' => 'keamanan_score',
            'WiFi' => 'wifi_score',
            'Fleksibilitas' => 'fleksibilitas_score',
        ];

        $raw = [];
        foreach ($kriteria as $k) {
            $col = $kriteriaColumns[$k->nama] ?? 'harga_sewa';
            $raw[$k->id] = $kos->pluck($col, 'id')->toArray();
        }

        // Normalisasi matriks
        $normalized = [];
        foreach ($kos as $k) {
            foreach ($kriteria as $kr) {
                $value = $raw[$kr->id][$k->id];
                $min = min($raw[$kr->id]);
                $max = max($raw[$kr->id]);
                if ($kr->tipe == 'benefit') {
                    $normalized[$k->id][$kr->id] = ($max - $min) != 0 ? ($value - $min) / ($max - $min) : 0;
                } else {
                    $normalized[$k->id][$kr->id] = ($max - $min) != 0 ? ($max - $value) / ($max - $min) : 0;
                }
            }
        }

        // Q1 (Weighted Sum)
        $q1 = [];
        foreach ($kos as $k) {
            $sum = 0;
            foreach ($kriteria as $kr) {
                $sum += $normalizedWeights[$kr->id] * $normalized[$k->id][$kr->id];
            }
            $q1[$k->id] = $sum;
        }

        // Q2 (Weighted Product)
        $q2 = [];
        foreach ($kos as $k) {
            $logSum = 0;
            foreach ($kriteria as $kr) {
                $r = $normalized[$k->id][$kr->id];
                $logSum += $normalizedWeights[$kr->id] * log(max($r, 0.0001));
            }
            $q2[$k->id] = exp($logSum);
        }

        // WASPAS Score
        $scores = [];
        foreach ($kos as $k) {
            $scores[$k->id] = 0.5 * $q1[$k->id] + 0.5 * $q2[$k->id];
        }

        arsort($scores);

        $results = [];
        $rank = 1;
        foreach ($scores as $kosId => $score) {
            $kosObj = $kos->find($kosId);
            $results[] = [
                'kos_id' => $kosId,
                'nama' => $kosObj->nama,
                'q1' => round($q1[$kosId], 6),
                'q2' => round($q2[$kosId], 6),
                'waspas_score' => round($score, 6),
                'percentage' => round($score * 100, 2),
                'ranking' => $rank++,
                'normalized' => $normalized[$kosObj->id] ?? [],
            ];
        }

        return [
            'results' => $results,
            'kriteria' => $kriteria,
            'weights' => $normalizedWeights,
        ];
    }
}