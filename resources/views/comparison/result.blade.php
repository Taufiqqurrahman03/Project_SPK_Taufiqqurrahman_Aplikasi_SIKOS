@extends('layouts.app')
@section('page_title', 'Hasil Perbandingan')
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
    background: linear-gradient(135deg, #38bdf8, #0284c7);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem; flex-shrink: 0;
  }
  .page-header h4 { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0; }
  .page-header p  { font-size: 0.78rem; color: #94a3b8; margin: 0; }

  /* ── VS Banner ── */
  .vs-banner {
    display: flex; align-items: center; justify-content: center;
    gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;
  }
  .vs-name {
    font-size: 1.0rem; font-weight: 800; color: #1e293b;
    padding: 6px 18px; border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border: 1.5px solid #e2e8f0;
    max-width: 220px; text-align: center; line-height: 1.3;
  }
  .vs-circle {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, #4f8ef7, #7c3aed);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 0.78rem; font-weight: 800;
    flex-shrink: 0; letter-spacing: 0.04em;
    box-shadow: 0 3px 10px rgba(79,142,247,0.3);
  }

  /* ── Comparison Cards ── */
  .compare-card {
    background: #fff; border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden; margin-bottom: 1.25rem;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
  }
  .compare-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.11); transform: translateY(-3px); }
  .compare-card .cc-header {
    padding: 1rem 1.3rem 0.85rem;
    display: flex; align-items: center; justify-content: space-between; gap: 8px;
  }
  .compare-card .cc-title {
    font-size: 0.95rem; font-weight: 800; color: #fff; margin: 0;
    line-height: 1.3;
  }
  .compare-card .cc-winner-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(255,255,255,0.25);
    color: #fff; font-size: 0.70rem; font-weight: 700;
    padding: 3px 10px; border-radius: 20px;
    letter-spacing: 0.04em; white-space: nowrap;
    border: 1px solid rgba(255,255,255,0.35);
  }
  .cc-blue   { background: linear-gradient(135deg, #4f8ef7, #2563eb); }
  .cc-amber  { background: linear-gradient(135deg, #fbbf24, #d97706); }

  .compare-card .cc-body { padding: 0.5rem 0 0.8rem; }

  /* ── Attribute Rows ── */
  .attr-row {
    display: flex; align-items: center;
    padding: 0.55rem 1.3rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.2s ease;
  }
  .attr-row:last-child { border-bottom: none; }
  .attr-row:hover { background: #f8fafc; }
  .attr-label {
    width: 110px; flex-shrink: 0;
    font-size: 0.72rem; font-weight: 700;
    color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em;
  }
  .attr-value {
    font-size: 0.88rem; font-weight: 700; color: #1e293b; flex: 1;
  }
  .attr-bar-wrap {
    flex: 1; height: 5px; background: #f1f5f9;
    border-radius: 99px; overflow: hidden; margin-left: 10px;
  }
  .attr-bar { height: 100%; border-radius: 99px; transition: width 0.4s ease; }
  .bar-blue  { background: linear-gradient(90deg, #4f8ef7, #2563eb); }
  .bar-amber { background: linear-gradient(90deg, #fbbf24, #d97706); }

  /* ── WASPAS Score Footer ── */
  .waspas-footer {
    margin: 0.5rem 1.3rem 0;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .wf-blue  { background: #eff6ff; }
  .wf-amber { background: #fffbeb; }
  .waspas-label { font-size: 0.70rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; }
  .waspas-score-blue  { font-size: 1.5rem; font-weight: 800; color: #2563eb; line-height: 1; }
  .waspas-score-amber { font-size: 1.5rem; font-weight: 800; color: #d97706; line-height: 1; }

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
    display: flex; align-items: center; gap: 8px;
  }
  .s-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem; flex-shrink: 0;
  }
  .s-icon-purple { background: #ede9fe; color: #7c3aed; }
  .s-icon-green  { background: #dcfce7; color: #15803d; }
  .section-title { font-size: 0.90rem; font-weight: 700; color: #1e293b; margin: 0; }

  /* ── Comparison Table ── */
  .cmp-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.83rem; }
  .cmp-table thead th {
    background: #f8fafc; color: #94a3b8;
    font-size: 0.68rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    padding: 0.6rem 1rem;
    border-bottom: 1.5px solid #e8edf5;
    white-space: nowrap;
  }
  .cmp-table tbody tr { transition: background 0.2s ease; }
  .cmp-table tbody tr:hover { background: #f4f8ff; }
  .cmp-table tbody td {
    padding: 0.7rem 1rem; color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }
  .cmp-table tbody tr:last-child td { border-bottom: none; }

  .win-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.72rem; font-weight: 700;
    padding: 3px 10px; border-radius: 20px;
  }
  .win-blue   { background: #eff6ff; color: #2563eb; }
  .win-amber  { background: #fffbeb; color: #d97706; }
  .win-tie    { background: #f1f5f9; color: #64748b; }

  .diff-pos { color: #15803d; font-weight: 700; }
  .diff-neg { color: #dc2626; font-weight: 700; }
  .diff-zero{ color: #94a3b8; font-weight: 600; }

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
  .btn-primary-m   { background: #4f8ef7; color: #fff; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
</style>

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-exchange-alt"></i></div>
  <div>
    <h4>Hasil Perbandingan Kos</h4>
    <p>Perbandingan head-to-head berdasarkan skor dan kriteria WASPAS.</p>
  </div>
</div>

{{-- VS Banner --}}
<div class="vs-banner">
  <div class="vs-name" style="color:#2563eb; border-color:#bfdbfe;">{{ $kos1->nama }}</div>
  <div class="vs-circle">VS</div>
  <div class="vs-name" style="color:#d97706; border-color:#fde68a;">{{ $kos2->nama }}</div>
</div>

{{-- Side-by-Side Comparison Cards --}}
@php
  $attrs = [
    ['label' => 'Harga',        'val1' => 'Rp '.number_format($kos1->harga_sewa), 'val2' => 'Rp '.number_format($kos2->harga_sewa), 'raw1' => $kos1->harga_sewa, 'raw2' => $kos2->harga_sewa, 'max' => max($kos1->harga_sewa, $kos2->harga_sewa)],
    ['label' => 'Jarak',        'val1' => $kos1->jarak_kampus.' km', 'val2' => $kos2->jarak_kampus.' km', 'raw1' => $kos1->jarak_kampus, 'raw2' => $kos2->jarak_kampus, 'max' => max($kos1->jarak_kampus, $kos2->jarak_kampus)],
    ['label' => 'Ukuran',       'val1' => $kos1->ukuran_kamar.' m²', 'val2' => $kos2->ukuran_kamar.' m²', 'raw1' => $kos1->ukuran_kamar, 'raw2' => $kos2->ukuran_kamar, 'max' => max($kos1->ukuran_kamar, $kos2->ukuran_kamar)],
    ['label' => 'Fasilitas',    'val1' => $kos1->fasilitas_score.'/10', 'val2' => $kos2->fasilitas_score.'/10', 'raw1' => $kos1->fasilitas_score, 'raw2' => $kos2->fasilitas_score, 'max' => 10],
    ['label' => 'Keamanan',     'val1' => $kos1->keamanan_score.'/10', 'val2' => $kos2->keamanan_score.'/10', 'raw1' => $kos1->keamanan_score, 'raw2' => $kos2->keamanan_score, 'max' => 10],
    ['label' => 'WiFi',         'val1' => $kos1->wifi_score.'/10', 'val2' => $kos2->wifi_score.'/10', 'raw1' => $kos1->wifi_score, 'raw2' => $kos2->wifi_score, 'max' => 10],
    ['label' => 'Fleksibilitas','val1' => $kos1->fleksibilitas_score.'/10', 'val2' => $kos2->fleksibilitas_score.'/10', 'raw1' => $kos1->fleksibilitas_score, 'raw2' => $kos2->fleksibilitas_score, 'max' => 10],
  ];
@endphp

<div class="row g-3 mb-3">
  {{-- Kos 1 --}}
  <div class="col-md-6">
    <div class="compare-card">
      <div class="cc-header cc-blue">
        <h5 class="cc-title">{{ $kos1->nama }}</h5>
        @if($winner->id == $kos1->id)
          <span class="cc-winner-badge">🏆 Pemenang</span>
        @endif
      </div>
      <div class="cc-body">
        @foreach($attrs as $attr)
        <div class="attr-row">
          <span class="attr-label">{{ $attr['label'] }}</span>
          <span class="attr-value">{{ $attr['val1'] }}</span>
          @if($attr['max'] > 0)
          <div class="attr-bar-wrap">
            <div class="attr-bar bar-blue" style="width:{{ min(($attr['raw1']/$attr['max'])*100, 100) }}%;"></div>
          </div>
          @endif
        </div>
        @endforeach
      </div>
      <div class="waspas-footer wf-blue">
        <span class="waspas-label">WASPAS Score</span>
        <span class="waspas-score-blue">{{ $res1['percentage'] }}%</span>
      </div>
    </div>
  </div>

  {{-- Kos 2 --}}
  <div class="col-md-6">
    <div class="compare-card">
      <div class="cc-header cc-amber">
        <h5 class="cc-title">{{ $kos2->nama }}</h5>
        @if($winner->id == $kos2->id)
          <span class="cc-winner-badge">🏆 Pemenang</span>
        @endif
      </div>
      <div class="cc-body">
        @foreach($attrs as $attr)
        <div class="attr-row">
          <span class="attr-label">{{ $attr['label'] }}</span>
          <span class="attr-value">{{ $attr['val2'] }}</span>
          @if($attr['max'] > 0)
          <div class="attr-bar-wrap">
            <div class="attr-bar bar-amber" style="width:{{ min(($attr['raw2']/$attr['max'])*100, 100) }}%;"></div>
          </div>
          @endif
        </div>
        @endforeach
      </div>
      <div class="waspas-footer wf-amber">
        <span class="waspas-label">WASPAS Score</span>
        <span class="waspas-score-amber">{{ $res2['percentage'] }}%</span>
      </div>
    </div>
  </div>
</div>

{{-- Radar Chart --}}
<div class="section-card">
  <div class="section-header">
    <span class="s-icon s-icon-purple"><i class="fas fa-spider"></i></span>
    <h5 class="section-title">Grafik Radar Perbandingan</h5>
  </div>
  <div style="padding: 1.2rem 1.3rem;">
    <div style="position:relative; max-width:540px; margin:0 auto; height:340px;">
      <canvas id="radarChart"></canvas>
    </div>
  </div>
</div>

{{-- Detail Comparison Table --}}
<div class="section-card">
  <div class="section-header">
    <span class="s-icon s-icon-green"><i class="fas fa-table"></i></span>
    <h5 class="section-title">Perbandingan Detail per Kriteria</h5>
  </div>
  <div style="overflow-x:auto;">
    <table class="cmp-table">
      <thead>
        <tr>
          <th>Kriteria</th>
          <th>Tipe</th>
          <th>{{ $kos1->nama }}</th>
          <th>{{ $kos2->nama }}</th>
          <th>Selisih</th>
          <th>Unggul</th>
        </tr>
      </thead>
      <tbody>
        @foreach($data['kriteria'] as $kriteria)
          @php
            $fieldMap = [
              'Harga Sewa'    => 'harga_sewa',
              'Jarak Kampus'  => 'jarak_kampus',
              'Ukuran Kamar'  => 'ukuran_kamar',
              'Fasilitas'     => 'fasilitas_score',
              'Keamanan'      => 'keamanan_score',
              'WiFi'          => 'wifi_score',
              'Fleksibilitas' => 'fleksibilitas_score',
            ];
            $field   = $fieldMap[$kriteria->nama] ?? 'fasilitas_score';
            $col     = $kos1->$field;
            $col2    = $kos2->$field;
            $selisih = $col - $col2;
            if ($kriteria->tipe == 'benefit') {
              $unggul = $selisih > 0 ? $kos1->nama : ($selisih < 0 ? $kos2->nama : 'Seri');
            } else {
              $unggul = $selisih < 0 ? $kos1->nama : ($selisih > 0 ? $kos2->nama : 'Seri');
            }
            $isKos1Win = $unggul === $kos1->nama;
            $isKos2Win = $unggul === $kos2->nama;
          @endphp
          <tr>
            <td style="font-weight:700; color:#1e293b;">{{ $kriteria->nama }}</td>
            <td>
              <span class="{{ $kriteria->tipe == 'benefit' ? 'win-blue' : 'win-amber' }} win-badge">
                {{ $kriteria->tipe == 'benefit' ? 'Benefit' : 'Cost' }}
              </span>
            </td>
            <td style="font-weight:{{ $isKos1Win ? '700' : '400' }}; color:{{ $isKos1Win ? '#2563eb' : '#334155' }};">
              {{ number_format($col, 0, ',', '.') !== $col ? $col : number_format($col) }}
            </td>
            <td style="font-weight:{{ $isKos2Win ? '700' : '400' }}; color:{{ $isKos2Win ? '#d97706' : '#334155' }};">
              {{ number_format($col2, 0, ',', '.') !== $col2 ? $col2 : number_format($col2) }}
            </td>
            <td>
              <span class="{{ $selisih > 0 ? 'diff-pos' : ($selisih < 0 ? 'diff-neg' : 'diff-zero') }}">
                {{ $selisih > 0 ? '+' : '' }}{{ $selisih }}
              </span>
            </td>
            <td>
              @if($unggul === 'Seri')
                <span class="win-badge win-tie">— Seri</span>
              @elseif($isKos1Win)
                <span class="win-badge win-blue">✓ {{ $kos1->nama }}</span>
              @else
                <span class="win-badge win-amber">✓ {{ $kos2->nama }}</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- Actions --}}
<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:1.5rem;">
  <a href="{{ route('comparison.index') }}" class="btn-modern btn-primary-m">
    <i class="fas fa-exchange-alt"></i> Bandingkan Lagi
  </a>
  <a href="{{ route('analysis.index') }}" class="btn-modern btn-secondary-m">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
  Chart.defaults.font.size   = 12;
  Chart.defaults.color       = '#94a3b8';

  new Chart(document.getElementById('radarChart').getContext('2d'), {
    type: 'radar',
    data: {
      labels: ['Fasilitas', 'Keamanan', 'WiFi', 'Fleksibilitas', 'Ukuran Kamar', 'Jarak'],
      datasets: [
        {
          label: '{{ addslashes($kos1->nama) }}',
          data: [
            {{ $kos1->fasilitas_score }}, {{ $kos1->keamanan_score }},
            {{ $kos1->wifi_score }}, {{ $kos1->fleksibilitas_score }},
            {{ $kos1->ukuran_kamar }}, {{ $kos1->jarak_kampus }}
          ],
          backgroundColor: 'rgba(79,142,247,0.15)',
          borderColor: '#4f8ef7',
          borderWidth: 2.5,
          pointBackgroundColor: '#4f8ef7',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7,
        },
        {
          label: '{{ addslashes($kos2->nama) }}',
          data: [
            {{ $kos2->fasilitas_score }}, {{ $kos2->keamanan_score }},
            {{ $kos2->wifi_score }}, {{ $kos2->fleksibilitas_score }},
            {{ $kos2->ukuran_kamar }}, {{ $kos2->jarak_kampus }}
          ],
          backgroundColor: 'rgba(251,191,36,0.15)',
          borderColor: '#fbbf24',
          borderWidth: 2.5,
          pointBackgroundColor: '#fbbf24',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 900, easing: 'easeOutQuart' },
      plugins: {
        legend: {
          position: 'bottom',
          labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10 }
        },
        tooltip: {
          backgroundColor: '#1e293b',
          titleColor: '#fff',
          bodyColor: '#94a3b8',
          padding: 12, cornerRadius: 10,
          callbacks: {
            label: function(ctx) { return ctx.dataset.label + ': ' + ctx.raw; }
          }
        }
      },
      scales: {
        r: {
          min: 0, max: 10,
          ticks: { stepSize: 2, backdropColor: 'transparent', color: '#cbd5e1' },
          grid: { color: 'rgba(0,0,0,0.06)' },
          angleLines: { color: 'rgba(0,0,0,0.06)' },
          pointLabels: { font: { size: 11, weight: '600' }, color: '#475569' }
        }
      }
    }
  });
</script>
@endpush

@stop