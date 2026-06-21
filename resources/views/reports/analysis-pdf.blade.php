<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Analisis</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Analisis WASPAS</h2>
        <p>{{ $analysis->nama_analisis ?? 'Analisis #'.$analysis->id }} - {{ $analysis->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <p><strong>Total Bobot:</strong> {{ $analysis->total_bobot }}%</p>
    @if($analysis->deskripsi)
    <p><strong>Deskripsi:</strong> {{ $analysis->deskripsi }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Nama Kos</th>
                <th>Q1</th>
                <th>Q2</th>
                <th>WASPAS</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($analysis->details as $d)
            <tr>
                <td>{{ $d->ranking }}</td>
                <td>{{ $d->kos->nama ?? '-' }}</td>
                <td>{{ number_format($d->q1_weighted_sum, 6) }}</td>
                <td>{{ number_format($d->q2_weighted_product, 6) }}</td>
                <td>{{ number_format($d->waspas_score, 6) }}</td>
                <td>{{ $d->percentage }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="text-align:center; margin-top:30px;">- Dicetak oleh {{ auth()->user()->name }} -</p>
</body>
</html>