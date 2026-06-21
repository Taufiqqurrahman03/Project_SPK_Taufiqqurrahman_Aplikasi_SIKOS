<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\MapController; // Jika ada

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Template download untuk import kos (CSV)
    Route::get('kos/template', function () {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_kos.csv"',
        ];
        $columns = [
            'nama_kos', 'harga_sewa', 'jarak_kampus', 'ukuran_kamar',
            'fasilitas', 'keamanan', 'wifi', 'fleksibilitas',
            'alamat', 'kontak_pemilik', 'latitude', 'longitude',
            'jenis_kos', 'kampus_tujuan'
        ];
        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    })->name('kos.template');

    // Kos Resource
    Route::resource('kos', KosController::class, ['parameters' => ['kos' => 'kos']]);
    Route::post('kos/import', [KosController::class, 'import'])->name('kos.import');

    // Kriteria: route khusus HARUS di atas resource
    Route::post('/kriteria/update-bobot', [KriteriaController::class, 'updateBobot'])->name('kriteria.update-bobot');
    Route::resource('kriteria', KriteriaController::class, [
        'parameters' => ['kriteria' => 'kriteria']
    ])->except(['show']);

    // Analisis
    Route::get('/analysis', [AnalysisController::class, 'index'])->name('analysis.index');
    Route::post('/analysis/calculate', [AnalysisController::class, 'calculate'])->name('analysis.calculate');
    Route::get('/analysis/{id}/detail', [AnalysisController::class, 'detail'])->name('analysis.detail');

    // Comparison
    Route::get('/comparison', [ComparisonController::class, 'index'])->name('comparison.index');
    Route::post('/comparison/compare', [ComparisonController::class, 'compare'])->name('comparison.compare');

    // Reports
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/{id}', [ReportsController::class, 'show'])->name('reports.show');
    Route::get('/reports/{id}/pdf', [ReportsController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/{id}/excel', [ReportsController::class, 'exportExcel'])->name('reports.export.excel');
    Route::delete('/reports/{id}', [ReportsController::class, 'destroy'])->name('reports.destroy');

    // Map (opsional, jika Anda sudah menambahkan MapController)
    // Route::get('/map', [MapController::class, 'index'])->name('map.index');
    // Route::post('/map/search', [MapController::class, 'search'])->name('map.search');
});

require __DIR__.'/auth.php';