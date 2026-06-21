<?php

namespace App\Http\Controllers;

use App\Models\AnalysisHistory;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AnalysisExport;

class ReportsController extends Controller
{
    public function index()
    {
        $analyses = AnalysisHistory::with('bestKos')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        return view('reports.index', compact('analyses'));
    }

    public function show($id)
    {
        $analysis = AnalysisHistory::with('details.kos')->findOrFail($id);
        return view('reports.show', compact('analysis'));
    }

    public function exportPdf($id)
    {
        $analysis = AnalysisHistory::with('details.kos')->findOrFail($id);
        $pdf = PDF::loadView('exports.analysis-pdf', compact('analysis'));
        return $pdf->download('analisis-'.$analysis->id.'.pdf');
    }

    public function exportExcel($id)
    {
        return Excel::download(new AnalysisExport($id), 'analisis-'.$id.'.xlsx');
    }

    public function destroy($id)
    {
        $analysis = AnalysisHistory::findOrFail($id);
        $analysis->delete();
        return back()->with('success', 'Riwayat analisis dihapus.');
    }
}