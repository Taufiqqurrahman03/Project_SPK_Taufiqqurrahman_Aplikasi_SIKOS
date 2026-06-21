@extends('layouts.app')
@section('page_title', 'Detail Perhitungan WASPAS')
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

  /* ── Meta Bar ── */
  .meta-bar {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    margin-bottom: 1.25rem;
  }
  .meta-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 5px 12px;
    font-size: 0.78rem; font-weight: 600; color: #475569;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
  }
  .meta-chip i { color: #94a3b8; font-size: 0.72rem; }

  /* ── Step Card ── */
  .step-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden;
    margin-bottom: 1.25rem;
    transition: box-shadow 0.3s ease;
  }
  .step-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }

  .step-header {
    padding: 0.85rem 1.3rem;
    border-bottom: 1.5px solid #f1f5f9;
    display: flex; align-items: center; gap: 10px;
  }
  .step-badge {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 800; flex-shrink: 0;
  }
  .step-title {
    font-size: 0.90rem; font-weight: 700; color: #1e293b; margin: 0; flex: 1;
  }
  .step-formula {
    font-size: 0.73rem; font-weight: 600;
    background: #f1f5f9; color: #64748b;
    padding: 3px 10px; border-radius: 20px;
    font-family: 'Courier New', monospace;
    white-space: nowrap;
  }
  .step-body { padding: 1.1rem 1.3rem; overflow-x: auto; }

  /* Step color variants */
  .step-1 .step-badge { background: #dbeafe; color: #1d4ed8; }
  .step-2 .step-badge { background: #ede9fe; color: #6d28d9; }
  .step-3 .step-badge { background: #fef3c7; color: #92400e; }
  .step-4 .step-badge { background: #dcfce7; color: #15803d; }
  .step-5 .step-badge { background: #fde8d8; color: #c2410c; }
  .step-6 .step-badge { background: #fce7f3; color: #be185d; }
  .step-7 .step-badge { background: #f1f5f9; color: #475569; }

  /* ── Tables ── */
  .calc-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.82rem;
  }
  .calc-table thead th {
    background: #f8fafc;
    color: #94a3b8; font-size: 0.68rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    padding: 0.6rem 0.9rem;
    border-bottom: 1.5px solid #e8edf5;
    white-space: nowrap;
  }
  .calc-table tbody tr { transition: background 0.2s ease; }
  .calc-table tbody tr:hover { background: #f4f8ff; }
  .calc-table tbody td {
    padding: 0.65rem 0.9rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    white-space: nowrap;
  }
  .calc-table tbody tr:last-child td { border-bottom: none; }

  /* Min/Max row */
  .row-minmax { background: #f8fafc !important; }
  .row-minmax:hover { background: #f1f5f9 !important; }
  .row-minmax td { color: #64748b !important; font-size: 0.78rem; border-bottom: 1px solid #eef2f8 !important; }
  .row-minmax td:first-child { font-weight: 800; color: #475569 !important; }

  /* Rank Row */
  .row-rank-1 { background: #fffbeb !important; }
  .row-rank-1:hover { background: #fef3c7 !important; }

  /* Badges */
  .type-benefit { background: #f0fdf4; color: #15803d; font-size: 0.68rem; font-weight: 700; padding: 2px 9px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.04em; }
  .type-cost    { background: #fef2f2; color: #b91c1c; font-size: 0.68rem; font-weight: 700; padding: 2px 9px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.04em; }

  .score-pill {
    display: inline-block;
    background: #eef2ff; color: #4338ca;
    font-size: 0.75rem; font-weight: 700;
    padding: 2px 10px; border-radius: 20px;
    font-family: 'Courier New', monospace;
  }
  .pct-wrap { display: flex; align-items: center; gap: 8px; }
  .pct-bar-track { flex: 1; height: 5px; background: #f1f5f9; border-radius: 99px; overflow: hidden; min-width: 50px; }
  .pct-bar-fill  { height: 100%; border-radius: 99px; background: #4f8ef7; }
  .pct-fill-1    { background: linear-gradient(90deg, #fbbf24, #d97706); }

  .rank-medal {
    display: inline-flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; border-radius: 50%;
    font-size: 0.75rem; font-weight: 800;
  }
  .medal-1 { background: #fef3c7; font-size: 1.1rem; }
  .medal-2 { background: #f1f5f9; font-size: 1.0rem; }
  .medal-3 { background: #fde8d8; font-size: 1.0rem; }
  .medal-n { background: #f1f5f9; color: #94a3b8; }

  .kos-name-first { font-weight: 800; color: #92400e; }
  .kos-name       { font-weight: 600; color: #1e293b; }

  /* Bobot pill */
  .bobot-pill {
    display: inline-block;
    background: #dbeafe; color: #1d4ed8;
    font-size: 0.73rem; font-weight: 700;
    padding: 2px 9px; border-radius: 20px;
  }
  .bobot-normal {
    font-family: 'Courier New', monospace;
    font-size: 0.78rem; color: #64748b;
  }

  /* ── Buttons ── */
  .btn-modern {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.82rem; font-weight: 600;
    padding: 8px 18px; border-radius: 11px;
    border: none; cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none; letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.13); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
  .btn-info-m      { background: #38bdf8; color: #0c4a6e; }

  /* ── Step Progress Tracker ── */
  .steps-nav {
    display: flex; align-items: center; gap: 0;
    margin-bottom: 1.5rem;
    background: #fff;
    border-radius: 16px;
    padding: 0.85rem 1.3rem;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow-x: auto;
  }
  .step-dot {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    flex-shrink: 0;
  }
  .step-dot-circle {
    width: 30px; height: 30px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.70rem; font-weight: 800;
    transition: all 0.3s ease;
  }
  .step-dot-label {
    font-size: 0.60rem; font-weight: 600; color: #94a3b8;
    text-align: center; white-space: nowrap; max-width: 60px;
  }
  .step-line { flex: 1; height: 2px; background: #e2e8f0; min-width: 20px; margin-bottom: 18px; }

  .sdc-1 { background: #dbeafe; color: #1d4ed8; }
  .sdc-2 { background: #ede9fe; color: #6d28d9; }
  .sdc-3 { background: #fef3c7; color: #92400e; }
  .sdc-4 { background: #dcfce7; color: #15803d; }
  .sdc-5 { background: #fde8d8; color: #c2410c; }
  .sdc-6 { background: #fce7f3; color: #be185d; }
  .sdc-7 { background: #f1f5f9; color: #475569; }
</style>

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-clipboard-list"></i></div>
  <div>
    <h4>{{ $analysis->nama_analisis ?? 'Analisis #'.$analysis->id }}</h4>
    <p>Detail langkah perhitungan metode WASPAS.</p>
  </div>
</div>

{{-- Meta Bar --}}
<div class="meta-bar">
  <span class="meta-chip">
    <i class="fas fa-calendar-alt"></i>
    {{ $analysis->created_at->format('d M Y, H:i') }}
  </span>
  <span class="meta-chip">
    <i class="fas fa-home"></i>
    {{ count($matrix) }} Alternatif Kos
  </span>
  <span class="meta-chip">
    <i class="fas fa-balance-scale"></i>
    {{ count($kriteria) }} Kriteria
  </span>
  <a href="{{ route('analysis.index') }}" class="btn-modern btn-secondary-m" style="margin-left:auto;">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

{{-- Step Progress Tracker --}}
<div class="steps-nav">
  @php
    $steps = ['Kriteria','Matriks','Normalisasi','SAW (Q₁)','WP (Q₂)','WASPAS','Ranking'];
    $colors = ['sdc-1','sdc-2','sdc-3','sdc-4','sdc-5','sdc-6','sdc-7'];
  @endphp
  @foreach($steps as $i => $label)
    <div class="step-dot">
      <div class="step-dot-circle {{ $colors[$i] }}">{{ $i+1 }}</div>
      <span class="step-dot-label">{{ $label }}</span>
    </div>
    @if(!$loop->last)
      <div class="step-line"></div>
    @endif
  @endforeach
</div>

{{-- ── Step 1: Kriteria dan Bobot ── --}}
<div class="step-card step-1">
  <div class="step-header">
    <span class="step-badge">1</span>
    <h5 class="step-title">Kriteria dan Bobot</h5>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr>
          <th>Kriteria</th>
          <th>Tipe</th>
          <th>Bobot (%)</th>
          <th>Bobot Normal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kriteria as $k)
        @php $bobot = $bobotKriteria[$k->id] ?? 0; @endphp
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $k->nama }}</td>
          <td>
            <span class="{{ $k->tipe == 'benefit' ? 'type-benefit' : 'type-cost' }}">
              {{ $k->tipe == 'benefit' ? 'Benefit' : 'Cost' }}
            </span>
          </td>
          <td><span class="bobot-pill">{{ $bobot }}%</span></td>
          <td><span class="bobot-normal">{{ number_format($bobot / 100, 4) }}</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 2: Matriks Keputusan ── --}}
<div class="step-card step-2">
  <div class="step-header">
    <span class="step-badge">2</span>
    <h5 class="step-title">Matriks Keputusan (Data Asli)</h5>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr>
          <th>Kos</th>
          <th>Harga (Rp)</th>
          <th>Jarak (km)</th>
          <th>Ukuran (m²)</th>
          <th>Fasilitas</th>
          <th>Keamanan</th>
          <th>WiFi</th>
          <th>Fleksibilitas</th>
        </tr>
      </thead>
      <tbody>
        @foreach($matrix as $id => $data)
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $data['nama'] }}</td>
          <td>{{ number_format($data['harga_sewa']) }}</td>
          <td>{{ $data['jarak_kampus'] }}</td>
          <td>{{ $data['ukuran_kamar'] }}</td>
          <td>{{ $data['fasilitas_score'] }}</td>
          <td>{{ $data['keamanan_score'] }}</td>
          <td>{{ $data['wifi_score'] }}</td>
          <td>{{ $data['fleksibilitas_score'] }}</td>
        </tr>
        @endforeach
        <tr class="row-minmax">
          <td>Min</td>
          <td>{{ number_format(min(array_column($matrix, 'harga_sewa'))) }}</td>
          <td>{{ min(array_column($matrix, 'jarak_kampus')) }}</td>
          <td>{{ min(array_column($matrix, 'ukuran_kamar')) }}</td>
          <td>{{ min(array_column($matrix, 'fasilitas_score')) }}</td>
          <td>{{ min(array_column($matrix, 'keamanan_score')) }}</td>
          <td>{{ min(array_column($matrix, 'wifi_score')) }}</td>
          <td>{{ min(array_column($matrix, 'fleksibilitas_score')) }}</td>
        </tr>
        <tr class="row-minmax">
          <td>Max</td>
          <td>{{ number_format(max(array_column($matrix, 'harga_sewa'))) }}</td>
          <td>{{ max(array_column($matrix, 'jarak_kampus')) }}</td>
          <td>{{ max(array_column($matrix, 'ukuran_kamar')) }}</td>
          <td>{{ max(array_column($matrix, 'fasilitas_score')) }}</td>
          <td>{{ max(array_column($matrix, 'keamanan_score')) }}</td>
          <td>{{ max(array_column($matrix, 'wifi_score')) }}</td>
          <td>{{ max(array_column($matrix, 'fleksibilitas_score')) }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 3: Normalisasi ── --}}
<div class="step-card step-3">
  <div class="step-header">
    <span class="step-badge">3</span>
    <h5 class="step-title">Normalisasi</h5>
    <span class="step-formula">Benefit: (x−min)/(max−min) &nbsp;|&nbsp; Cost: (max−x)/(max−min)</span>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr>
          <th>Kos</th>
          @foreach($kriteria as $k)
          <th>{{ $k->nama }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($analysis->details as $detail)
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $detail->kos->nama ?? '-' }}</td>
          @for($i = 1; $i <= 7; $i++)
          @php $field = 'normalized_value_'.$i; @endphp
          <td><span class="bobot-normal">{{ number_format($detail->$field, 6) }}</span></td>
          @endfor
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 4: SAW ── --}}
<div class="step-card step-4">
  <div class="step-header">
    <span class="step-badge">4</span>
    <h5 class="step-title">Nilai SAW (Q₁)</h5>
    <span class="step-formula">Q₁ = Σ(w_j × r_ij)</span>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr><th>Kos</th><th>Q₁ Score</th></tr>
      </thead>
      <tbody>
        @foreach($analysis->details as $detail)
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $detail->kos->nama ?? '-' }}</td>
          <td><span class="score-pill">{{ number_format($detail->q1_weighted_sum, 6) }}</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 5: WP ── --}}
<div class="step-card step-5">
  <div class="step-header">
    <span class="step-badge">5</span>
    <h5 class="step-title">Nilai WP (Q₂)</h5>
    <span class="step-formula">Q₂ = Π(r_ij ^ w_j)</span>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr><th>Kos</th><th>Q₂ Score</th></tr>
      </thead>
      <tbody>
        @foreach($analysis->details as $detail)
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $detail->kos->nama ?? '-' }}</td>
          <td><span class="score-pill">{{ number_format($detail->q2_weighted_product, 6) }}</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 6: WASPAS ── --}}
<div class="step-card step-6">
  <div class="step-header">
    <span class="step-badge">6</span>
    <h5 class="step-title">Nilai Akhir WASPAS</h5>
    <span class="step-formula">WASPAS = 0.5 × Q₁ + 0.5 × Q₂</span>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr><th>Kos</th><th>WASPAS Score</th></tr>
      </thead>
      <tbody>
        @foreach($analysis->details as $detail)
        <tr>
          <td style="font-weight:600; color:#1e293b;">{{ $detail->kos->nama ?? '-' }}</td>
          <td><span class="score-pill">{{ number_format($detail->waspas_score, 6) }}</span></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ── Step 7: Ranking ── --}}
<div class="step-card step-7">
  <div class="step-header">
    <span class="step-badge">7</span>
    <h5 class="step-title">Ranking Akhir</h5>
  </div>
  <div class="step-body">
    <table class="calc-table">
      <thead>
        <tr>
          <th style="width:70px;">Rank</th>
          <th>Nama Kos</th>
          <th>WASPAS Score</th>
          <th style="min-width:180px;">Persentase</th>
        </tr>
      </thead>
      <tbody>
        @foreach($analysis->details()->orderBy('ranking')->get() as $detail)
        @php $r = $detail->ranking; $pct = $detail->percentage; @endphp
        <tr class="{{ $r == 1 ? 'row-rank-1' : '' }}">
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
              {{ $detail->kos->nama ?? '-' }}
            </span>
          </td>
          <td><span class="score-pill">{{ number_format($detail->waspas_score, 6) }}</span></td>
          <td>
            <div class="pct-wrap">
              <div class="pct-bar-track">
                <div class="pct-bar-fill {{ $r == 1 ? 'pct-fill-1' : '' }}" style="width:{{ min($pct, 100) }}%;"></div>
              </div>
              <span style="font-size:0.78rem; font-weight:700; color:{{ $r==1 ? '#d97706' : '#4f8ef7' }}; min-width:46px; text-align:right;">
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

{{-- Bottom Actions --}}
<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:1.5rem;">
  <a href="{{ route('analysis.index') }}" class="btn-modern btn-secondary-m">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
  </a>
</div>

@stop