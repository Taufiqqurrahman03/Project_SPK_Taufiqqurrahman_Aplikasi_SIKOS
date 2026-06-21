<?php

namespace App\Exports;

use App\Models\AnalysisDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AnalysisExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    protected $analysisId;

    public function __construct($analysisId)
    {
        $this->analysisId = $analysisId;
    }

    public function collection()
    {
        return AnalysisDetail::with('kos')
                ->where('analysis_id', $this->analysisId)
                ->orderBy('ranking')
                ->get();
    }

    public function headings(): array
    {
        return [
            'Rank',
            'Nama Kos',
            'Q1 (Weighted Sum)',
            'Q2 (Weighted Product)',
            'WASPAS Score',
            'Persentase',
        ];
    }

    public function map($detail): array
    {
        return [
            $detail->ranking,
            $detail->kos->nama ?? '-',
            $detail->q1_weighted_sum,
            $detail->q2_weighted_product,
            $detail->waspas_score,
            $detail->percentage,
        ];
    }

    public function title(): string
    {
        return 'Hasil Analisis';
    }
}