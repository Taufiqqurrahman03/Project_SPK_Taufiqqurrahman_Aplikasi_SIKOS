@extends('layouts.app')
@section('page_title', 'Hasil Analisis WASPAS')
@section('main_content')

<style>
  body { background: #f4f6fb; }

  /* ── Page Header ── */
  .page-header {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 1.25rem;
  }
  .page-icon {
    width: 42px; height: 42px; border-radius: 12px;
    background: linear-gradient(135deg, #fbbf24, #d97706);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem; flex-shrink: 0;
  }
  .page-header h4 { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0; }
  .page-header p  { font-size: 0.78rem; color: #94a3b8; margin: 0; }

  /* ── Stat Cards Row ── */
  .stat-card {
    border-radius: 16px;
    padding: 1.3rem 1.5rem 2.4rem;
    display: flex; align-items: flex-start; justify-content: space-between;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    overflow: hidden; position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-height: 110px;
  }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.13); }
  .stat-card .stat-info h3 {
    font-size: 1.9rem; font-weight: 800; margin: 0 0 2px;
    color: #fff; line-height: 1.1;
  }
  .stat-card .stat-info p {
    font-size: 0.75rem; font-weight: 600; margin: 0;
    color: rgba(255,255,255,0.80);
    text-transform: uppercase; letter-spacing: 0.06em;
  }
  .stat-card .stat-icon {
    font-size: 2.6rem; color: rgba(255,255,255,0.2);
    transition: transform 0.3s ease, color 0.3s ease;
  }
  .stat-card:hover .stat-icon { color: rgba(255,255,255,0.38); transform: scale(1.1) rotate(-5deg); }
  .stat-card.blue   { background: linear-gradient(135deg, #4f8ef7, #2563eb); }
  .stat-card.green  { background: linear-gradient(135deg, #34d399, #059669); }
  .stat-card.amber  { background: linear-gradient(135deg, #fbbf24, #d97706); }
  .stat-card.purple { background: linear-gradient(135deg, #a78bfa, #7c3aed); }
  .stat-card .stat-footer {
    position: absolute; bottom: 0; left: 0; right: 0;
    padding: 5px 1.3rem;
    font-size: 0.68rem; font-weight: 700;
    color: rgba(255,255,255,0.70);
    background: rgba(0,0,0,0.1);
    text-transform: uppercase; letter-spacing: 0.05em;
    display: flex; align-items: center; gap: 5px;
  }

  /* ── Section Cards ── */
  .section-card {
    background: #fff; border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden; margin-bottom: 1.25rem;
    transition: box-shadow 0.3s ease;
  }
  .section-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }
  .section-header {
    padding: 0.85rem 1.3rem;
    border-bottom: 1.5px solid #f1f5f9;
    display: flex; align-items: center; gap: 10px;
  }
  .section-title {
    font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0;
    display: flex; align-items: center; gap: 8px;
  }
  .s-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem; flex-shrink: 0;
  }
  .s-icon-amber  { background: #fef3c7; color: #d97706; }
  .s-icon-blue   { background: #dbeafe; color: #1d4ed8; }

  /* ── Ranking Table ── */
  .rank-table { width: 100%; border-collapse: separate; border-spacing: 0; }
  .rank-table thead th {
    background: #f8fafc;
    color: #94a3b8; font-size: 0.70rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    padding: 0.65rem 1.1rem;
    border-bottom: 1.5px solid #e8edf5;
    white-space: nowrap;
  }
  .rank-table tbody tr { transition: background 0.2s ease; }
  .rank-table tbody tr:hover { background: #f4f8ff; }
  .rank-table tbody tr.rank-first { background: #fffbeb; }
  .rank-table tbody tr.rank-first:hover { background: #fef3c7; }
  .rank-table tbody td {
    padding: 0.8rem 1.1rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    font-size: 0.86rem;
  }
  .rank-table tbody tr:last-child td { border-bottom: none; }

  /* Rank Medal */
  .rank-medal {
    display: inline-flex; align-items: center; justify-content: center;
    width: 32px; height: 32px; border-radius: 50%;
    font-size: 0.80rem; font-weight: 800;
  }
  .medal-1 { background: #fef3c7; color: #92400e; font-size: 1.1rem; }
  .medal-2 { background: #f1f5f9; color: #475569; font-size: 1.0rem; }
  .medal-3 { background: #fde8d8; color: #92400e; font-size: 1.0rem; }
  .medal-n { background: #f1f5f9; color: #94a3b8; font-size: 0.80rem; font-weight: 700; }

  /* Score & Percentage Pills */
  .score-pill {
    display: inline-block;
    background: #eef2ff; color: #4338ca;
    font-size: 0.78rem; font-weight: 700;
    padding: 3px 11px; border-radius: 20px;
    font-family: 'Courier New', monospace;
  }
  .pct-wrap { display: flex; align-items: center; gap: 8px; }
  .pct-bar-track {
    flex: 1; height: 6px; background: #f1f5f9;
    border-radius: 99px; overflow: hidden; min-width: 60px;
  }
  .pct-bar-fill { height: 100%; border-radius: 99px; }
  .pct-text {
    font-size: 0.78rem; font-weight: 700;
    min-width: 46px; text-align: right;
  }
  .fill-1 { background: linear-gradient(90deg, #fbbf24, #d97706); }
  .fill-2 { background: linear-gradient(90deg, #94a3b8, #64748b); }
  .fill-3 { background: linear-gradient(90deg, #f97316, #ea580c); }
  .fill-n { background: #4f8ef7; }

  /* Nama Kos */
  .kos-name { font-weight: 700; color: #1e293b; }
  .kos-name-first { font-weight: 800; color: #92400e; }

  /* ── Buttons ── */
  .btn-modern {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.82rem; font-weight: 600;
    padding: 9px 18px; border-radius: 11px;
    border: none; cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none; letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.13); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-info-m      { background: #38bdf8; color: #0c4a6e; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
</style>

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-trophy"></i></div>
  <div>
    <h4>Hasil Analisis WASPAS</h4>
    <p>Peringkat kos berdasarkan metode Weighted Aggregated Sum Product Assessment.</p>
  </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
  <div class="col-lg-3 col-sm-6">
    <div class="stat-card blue">
      <div class="stat-info">
        <h3>{{ count($results) }}</h3>
        <p>Total Alternatif</p>
      </div>
      <i class="fas fa-home stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-layer-group" style="font-size:0.65rem;"></i> Kos dianalisis</div>
    </div>
  </div>
  <div class="col-lg-3 col-sm-6">
    <div class="stat-card green">
      <div class="stat-info">
        <h3 style="font-size:{{ strlen($results[0]['nama'] ?? '-') > 12 ? '1.1rem' : '1.5rem' }}; padding-top:2px;">
          {{ $results[0]['nama'] ?? '-' }}
        </h3>
        <p>Rekomendasi Terbaik</p>
      </div>
      <i class="fas fa-trophy stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-medal" style="font-size:0.65rem;"></i> Peringkat #1</div>
    </div>
  </div>
  <div class="col-lg-3 col-sm-6">
    <div class="stat-card amber">
      <div class="stat-info">
        <h3>{{ number_format($results[0]['percentage'] ?? 0, 1) }}%</h3>
        <p>Skor Tertinggi</p>
      </div>
      <i class="fas fa-chart-line stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-arrow-up" style="font-size:0.65rem;"></i> Nilai WASPAS terbaik</div>
    </div>
  </div>
  <div class="col-lg-3 col-sm-6">
    <div class="stat-card purple">
      <div class="stat-info">
        <h3>{{ count($results) > 0 ? 'Selesai' : 'Gagal' }}</h3>
        <p>Status Analisis</p>
      </div>
      <i class="fas fa-check-circle stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-circle" style="font-size:0.45rem;"></i> {{ count($results) > 0 ? 'Berhasil dihitung' : 'Tidak ada data' }}</div>
    </div>
  </div>
</div>

{{-- Ranking Table --}}
<div class="section-card">
  <div class="section-header">
    <h5 class="section-title">
      <span class="s-icon s-icon-amber"><i class="fas fa-medal"></i></span>
      Peringkat Kos — Metode WASPAS
    </h5>
  </div>
  <div style="overflow-x:auto;">
    <table class="rank-table">
      <thead>
        <tr>
          <th style="width:70px;">Rank</th>
          <th>Nama Kos</th>
          <th>WASPAS Score</th>
          <th style="min-width:200px;">Persentase</th>
        </tr>
      </thead>
      <tbody>
        @foreach($results as $res)
        @php
          $r = $res['ranking'];
          $pct = $res['percentage'];
          $fillClass = $r == 1 ? 'fill-1' : ($r == 2 ? 'fill-2' : ($r == 3 ? 'fill-3' : 'fill-n'));
          $pctColor  = $r == 1 ? '#d97706' : ($r == 2 ? '#64748b' : ($r == 3 ? '#ea580c' : '#4f8ef7'));
        @endphp
        <tr class="{{ $r == 1 ? 'rank-first' : '' }}">
          <td>
            <span class="rank-medal {{ $r==1 ? 'medal-1' : ($r==2 ? 'medal-2' : ($r==3 ? 'medal-3' : 'medal-n')) }}">
              @if($r==1) 🥇
              @elseif($r==2) 🥈
              @elseif($r==3) 🥉
              @else {{ $r }}
              @endif
            </span>
          </td>
          <td>
            <span class="{{ $r == 1 ? 'kos-name-first' : 'kos-name' }}">
              {{ $res['nama'] }}
            </span>
          </td>
          <td>
            <span class="score-pill">{{ number_format($res['waspas_score'], 4) }}</span>
          </td>
          <td>
            <div class="pct-wrap">
              <div class="pct-bar-track">
                <div class="pct-bar-fill {{ $fillClass }}" style="width:{{ min($pct, 100) }}%;"></div>
              </div>
              <span class="pct-text" style="color:{{ $pctColor }};">
                {{ number_format($pct, 1) }}%
              </span>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- Bar Chart --}}
<div class="section-card">
  <div class="section-header">
    <h5 class="section-title">
      <span class="s-icon s-icon-blue"><i class="fas fa-chart-bar"></i></span>
      Grafik WASPAS Score
    </h5>
  </div>
  <div style="padding: 1.2rem 1.3rem;">
    <div style="position:relative; height:320px;">
      <canvas id="barChart"></canvas>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:1.2rem; padding-top:1rem; border-top:1.5px solid #f1f5f9;">
      @if(isset($analysisId))
        <a href="{{ route('analysis.detail', $analysisId) }}" class="btn-modern btn-info-m">
          <i class="fas fa-clipboard-list"></i> Lihat Perhitungan Detail
        </a>
      @endif
      <a href="{{ route('analysis.index') }}" class="btn-modern btn-secondary-m">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
  Chart.defaults.font.size   = 12;
  Chart.defaults.color       = '#94a3b8';

  var names  = {!! json_encode(array_column($results, 'nama')) !!};
  var scores = {!! json_encode(array_column($results, 'waspas_score')) !!};

  var palette = [
    '#fbbf24','#94a3b8','#f97316','#4f8ef7',
    '#a78bfa','#34d399','#f87171','#38bdf8'
  ];
  var colors = scores.map(function(_, i){ return palette[i % palette.length]; });

  new Chart(document.getElementById('barChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: names,
      datasets: [{
        label: 'WASPAS Score',
        data: scores,
        backgroundColor: colors.map(function(c){ return c + '28'; }),
        borderColor: colors,
        borderWidth: 2,
        borderRadius: 10,
        borderSkipped: false,
        hoverBackgroundColor: colors.map(function(c){ return c + '55'; }),
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 900, easing: 'easeOutQuart' },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1e293b',
          titleColor: '#fff',
          bodyColor: '#94a3b8',
          padding: 12,
          cornerRadius: 10,
          callbacks: {
            label: function(ctx) {
              return 'Skor: ' + (ctx.raw * 100).toFixed(2) + '%';
            }
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { maxRotation: 25 }
        },
        y: {
          beginAtZero: true,
          max: 1,
          grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
          ticks: {
            stepSize: 0.1,
            callback: function(v){ return (v * 100).toFixed(0) + '%'; }
          }
        }
      }
    }
  });
</script>
@endpush