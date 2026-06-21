@extends('layouts.app')
@section('page_title', 'Dashboard')
@section('main_content')

<style>
  body { background: #f4f6fb; }

  .stat-card {
    border-radius: 16px;
    padding: 1.4rem 1.6rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    overflow: hidden;
    position: relative;
    min-height: 110px;
  }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.13); text-decoration: none; }
  .stat-card .stat-info h3 { font-size: 2rem; font-weight: 700; margin: 0 0 2px; color: #fff; line-height: 1.1; }
  .stat-card .stat-info p { font-size: 0.82rem; font-weight: 500; margin: 0; color: rgba(255,255,255,0.82); text-transform: uppercase; letter-spacing: 0.06em; }
  .stat-card .stat-icon { font-size: 2.8rem; color: rgba(255,255,255,0.22); transition: color 0.3s ease, transform 0.3s ease; }
  .stat-card:hover .stat-icon { color: rgba(255,255,255,0.42); transform: scale(1.1) rotate(-5deg); }
  .stat-card.blue  { background: linear-gradient(135deg, #4f8ef7 0%, #2563eb 100%); }
  .stat-card.green { background: linear-gradient(135deg, #34d399 0%, #059669 100%); }
  .stat-card.amber { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
  .stat-card.red   { background: linear-gradient(135deg, #f87171 0%, #dc2626 100%); }
  .stat-card .stat-footer {
    position: absolute; bottom: 0; left: 0; right: 0;
    padding: 6px 1.4rem; font-size: 0.72rem; font-weight: 600;
    color: rgba(255,255,255,0.75); background: rgba(0,0,0,0.1);
    display: flex; align-items: center; gap: 6px;
    transition: background 0.3s ease; letter-spacing: 0.04em; text-transform: uppercase;
  }
  .stat-card:hover .stat-footer { background: rgba(0,0,0,0.18); color: #fff; }

  .chart-card {
    background: #fff; border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden; margin-bottom: 1.5rem;
    transition: box-shadow 0.3s ease;
  }
  .chart-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.11); }
  .chart-card .chart-header {
    padding: 1rem 1.4rem 0.6rem; border-bottom: 1.5px solid #f0f3fa;
    display: flex; align-items: flex-start; justify-content: space-between; gap: 10px;
  }
  .chart-card .chart-header h5 { font-size: 0.92rem; font-weight: 700; color: #1e293b; margin: 0; }
  .chart-card .chart-header .chart-badge {
    background: #eef2ff; color: #4f46e5;
    font-size: 0.7rem; font-weight: 700;
    padding: 3px 10px; border-radius: 20px; letter-spacing: 0.05em; white-space: nowrap;
  }
  .chart-card .chart-body { padding: 1.2rem 1.4rem 1rem; }

  .sort-btn {
    font-size: 0.68rem; font-weight: 700; padding: 4px 10px;
    border-radius: 8px; border: 1.5px solid #e2e8f0;
    background: #f8fafc; color: #475569; cursor: pointer;
    transition: all 0.2s ease;
  }
  .sort-btn:hover, .sort-btn.active { background: #eef2ff; border-color: #4f8ef7; color: #4f8ef7; }

  .mini-stat {
    background: #f8fafc; border-radius: 10px;
    padding: 7px 10px; text-align: center;
  }
  .mini-stat-label { font-size: 0.62rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
  .mini-stat-val   { font-size: 0.88rem; font-weight: 800; line-height: 1.3; }

  .donut-legend-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 7px 10px; border-radius: 10px; cursor: pointer;
    transition: opacity 0.2s ease, transform 0.2s ease;
  }
  .donut-legend-item:hover { transform: translateX(3px); }

  .radar-chip {
    border-radius: 9px; padding: 6px 8px; text-align: center; cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .radar-chip:hover { transform: translateY(-2px); box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
  .radar-chip-label { font-size: 0.60rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.75; }
  .radar-chip-val   { font-size: 1.05rem; font-weight: 800; line-height: 1.2; }

  .rank-table { width: 100%; border-collapse: separate; border-spacing: 0; }
  .rank-table thead th {
    font-size: 0.72rem; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.07em;
    padding: 0.5rem 1rem; background: #f8fafc; border-bottom: 1.5px solid #e8edf5;
  }
  .rank-table tbody tr { transition: background 0.2s ease; }
  .rank-table tbody tr:hover { background: #f4f7ff; }
  .rank-table tbody td {
    font-size: 0.88rem; color: #334155;
    padding: 0.7rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle;
  }
  .rank-table tbody tr:last-child td { border-bottom: none; }
  .score-pill { display: inline-block; background: #eef2ff; color: #4338ca; font-size: 0.78rem; font-weight: 700; padding: 2px 10px; border-radius: 20px; }
  .empty-state { padding: 2.5rem 1.4rem; text-align: center; color: #94a3b8; font-size: 0.88rem; }
  .empty-state a { color: #4f8ef7; text-decoration: none; font-weight: 600; }
</style>

{{-- Stat Cards Row --}}
<div class="row g-3 mb-4">
  <div class="col-lg-3 col-sm-6">
    <a href="{{ route('kos.index') }}" class="stat-card blue d-block">
      <div class="stat-info"><h3>{{ $totalKos }}</h3><p>Total Kos</p></div>
      <i class="fas fa-home stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-arrow-right" style="font-size:0.65rem;"></i> Lihat Semua</div>
    </a>
  </div>
  <div class="col-lg-3 col-sm-6">
    <a href="{{ route('kriteria.index') }}" class="stat-card green d-block">
      <div class="stat-info"><h3>{{ $totalKriteria }}</h3><p>Kriteria</p></div>
      <i class="fas fa-balance-scale stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-arrow-right" style="font-size:0.65rem;"></i> Atur Bobot</div>
    </a>
  </div>
  <div class="col-lg-3 col-sm-6">
    <a href="{{ route('reports.index') }}" class="stat-card amber d-block">
      <div class="stat-info"><h3>{{ $totalAnalisis }}</h3><p>Riwayat Analisis</p></div>
      <i class="fas fa-chart-line stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-arrow-right" style="font-size:0.65rem;"></i> Lihat Laporan</div>
    </a>
  </div>
  <div class="col-lg-3 col-sm-6">
    <a href="{{ route('analysis.index') }}" class="stat-card red d-block">
      <div class="stat-info">
        @if($topKos)
          <h3 style="font-size:1.15rem; padding-top:4px;">{{ $topKos->kos->nama ?? '-' }}</h3>
          <p>Rekomendasi Terbaik</p>
        @else
          <h3>-</h3><p>Belum Ada Analisis</p>
        @endif
      </div>
      <i class="fas fa-trophy stat-icon"></i>
      <div class="stat-footer"><i class="fas fa-arrow-right" style="font-size:0.65rem;"></i> Mulai Analisis</div>
    </a>
  </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-2">

  {{-- Bar Chart --}}
  <div class="col-md-8">
    <div class="chart-card">
      <div class="chart-header">
        <div>
          <h5><i class="fas fa-chart-bar me-2" style="color:#4f8ef7;"></i>Perbandingan Harga Sewa Kos</h5>
          <p style="font-size:0.70rem; color:#94a3b8; margin:3px 0 0; font-weight:500;">Klik bar untuk sorot · Urutkan dengan tombol</p>
        </div>
        <div style="display:flex; gap:5px; align-items:center; flex-wrap:wrap; flex-shrink:0;">
          <button class="sort-btn active" id="btn-orig" onclick="sortBar('orig',this)"><i class="fas fa-list"></i> Default</button>
          <button class="sort-btn" id="btn-asc"  onclick="sortBar('asc',this)"><i class="fas fa-sort-amount-up-alt"></i> Murah</button>
          <button class="sort-btn" id="btn-desc" onclick="sortBar('desc',this)"><i class="fas fa-sort-amount-down-alt"></i> Mahal</button>
          <span class="chart-badge">Bar Chart</span>
        </div>
      </div>
      <div class="chart-body">
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:14px;">
          <div class="mini-stat">
            <div class="mini-stat-label">Termurah</div>
            <div class="mini-stat-val" style="color:#15803d;" id="bar-min">—</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-label">Rata-rata</div>
            <div class="mini-stat-val" style="color:#4f8ef7;" id="bar-avg">—</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-label">Termahal</div>
            <div class="mini-stat-val" style="color:#dc2626;" id="bar-max">—</div>
          </div>
        </div>
        <div style="position:relative; height:260px;">
          <canvas id="barChart" role="img" aria-label="Bar chart perbandingan harga sewa kos"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- Donut Chart --}}
  <div class="col-md-4">
    <div class="chart-card">
      <div class="chart-header">
        <h5><i class="fas fa-chart-pie me-2" style="color:#34d399;"></i>Distribusi Harga</h5>
        <span class="chart-badge">Donut</span>
      </div>
      <div class="chart-body">
        <div style="position:relative; height:190px;">
          <canvas id="pieChart" role="img" aria-label="Distribusi harga kos murah sedang mahal"></canvas>
          <div id="donut-center" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;">
            <div style="font-size:1.5rem;font-weight:800;color:#1e293b;line-height:1;" id="donut-num">{{ $murah+$sedang+$mahal }}</div>
            <div style="font-size:0.60rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Total Kos</div>
          </div>
        </div>
        <div style="display:flex; flex-direction:column; gap:7px; margin-top:14px;">
          <div class="donut-legend-item" style="background:#f0fdf4;" onclick="highlightDonut(0)">
            <div style="display:flex;align-items:center;gap:7px;">
              <span style="width:10px;height:10px;border-radius:3px;background:#34d399;flex-shrink:0;"></span>
              <span style="font-size:0.76rem;font-weight:600;color:#065f46;">Murah &lt;1,5jt</span>
            </div>
            <span style="font-size:0.80rem;font-weight:800;color:#15803d;">{{ $murah }} kos</span>
          </div>
          <div class="donut-legend-item" style="background:#fefce8;" onclick="highlightDonut(1)">
            <div style="display:flex;align-items:center;gap:7px;">
              <span style="width:10px;height:10px;border-radius:3px;background:#fbbf24;flex-shrink:0;"></span>
              <span style="font-size:0.76rem;font-weight:600;color:#78350f;">Sedang 1,5–2,5jt</span>
            </div>
            <span style="font-size:0.80rem;font-weight:800;color:#d97706;">{{ $sedang }} kos</span>
          </div>
          <div class="donut-legend-item" style="background:#fef2f2;" onclick="highlightDonut(2)">
            <div style="display:flex;align-items:center;gap:7px;">
              <span style="width:10px;height:10px;border-radius:3px;background:#f87171;flex-shrink:0;"></span>
              <span style="font-size:0.76rem;font-weight:600;color:#7f1d1d;">Mahal &gt;2,5jt</span>
            </div>
            <span style="font-size:0.80rem;font-weight:800;color:#dc2626;">{{ $mahal }} kos</span>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="row g-3">

  {{-- Radar Chart --}}
  <div class="col-md-6">
    <div class="chart-card">
      <div class="chart-header">
        <div>
          <h5><i class="fas fa-spider me-2" style="color:#a78bfa;"></i>Profil Rata-Rata Kos</h5>
          <p style="font-size:0.70rem; color:#94a3b8; margin:3px 0 0; font-weight:500;">Klik chip untuk sorot titik kriteria</p>
        </div>
        <span class="chart-badge">Radar</span>
      </div>
      <div class="chart-body">
        @php
          $radarItems = [
            ['label'=>'Fasilitas',  'val'=>$avgFasilitas,      'color'=>'#4f8ef7','bg'=>'#eff6ff','tc'=>'#1d4ed8'],
            ['label'=>'Keamanan',   'val'=>$avgKeamanan,       'color'=>'#34d399','bg'=>'#f0fdf4','tc'=>'#15803d'],
            ['label'=>'WiFi',       'val'=>$avgWifi,           'color'=>'#a78bfa','bg'=>'#f5f3ff','tc'=>'#6d28d9'],
            ['label'=>'Fleksibl.',  'val'=>$avgFleksibilitas,  'color'=>'#fbbf24','bg'=>'#fefce8','tc'=>'#92400e'],
            ['label'=>'Ukuran',     'val'=>$avgUkuran,         'color'=>'#f97316','bg'=>'#fff7ed','tc'=>'#9a3412'],
            ['label'=>'Jarak',      'val'=>$avgJarak,          'color'=>'#94a3b8','bg'=>'#f8fafc','tc'=>'#475569'],
          ];
        @endphp
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:14px;">
          @foreach($radarItems as $i => $rd)
          <div class="radar-chip" style="background:{{ $rd['bg'] }};" onclick="highlightRadar({{ $i }})">
            <div class="radar-chip-label" style="color:{{ $rd['tc'] }};">{{ $rd['label'] }}</div>
            <div class="radar-chip-val"   style="color:{{ $rd['color'] }};">{{ number_format($rd['val'],1) }}</div>
          </div>
          @endforeach
        </div>
        <div style="position:relative; height:240px;">
          <canvas id="radarChart" role="img" aria-label="Radar chart profil rata-rata skor kriteria kos"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- Ranking --}}
  <div class="col-md-6">
    <div class="chart-card">
      <div class="chart-header" style="justify-content:space-between;">
        <h5><i class="fas fa-medal me-2" style="color:#fbbf24;"></i>Peringkat Analisis Terakhir</h5>
        @if($latestAnalysis)
          <span class="chart-badge">{{ $latestAnalysis->nama_analisis ?? 'Analisis '.$latestAnalysis->id }}</span>
        @endif
      </div>

      @if($ranking->count())
        {{-- Podium top-3 --}}
        <div style="display:flex;align-items:flex-end;justify-content:center;gap:10px;padding:1rem 1.2rem 0.4rem;background:linear-gradient(180deg,#fafbff,#fff);">
          @foreach([2,1,3] as $pos)
            @php
              $item = $ranking->firstWhere('ranking', $pos);
              $heights = [1=>'74px',2=>'54px',3=>'40px'];
              $cols    = [1=>['#fbbf24','#fffbeb','#78350f'],2=>['#94a3b8','#f8fafc','#334155'],3=>['#f97316','#fff7ed','#7c2d12']];
              $emojis  = [1=>'🥇',2=>'🥈',3=>'🥉'];
            @endphp
            @if($item)
            @php $c = $cols[$pos]; @endphp
            <div style="flex:1;max-width:110px;display:flex;flex-direction:column;align-items:center;gap:4px;">
              <div style="font-size:{{ $pos==1?'1.4rem':'1.1rem' }};">{{ $emojis[$pos] }}</div>
              <div style="font-size:0.67rem;font-weight:700;color:#334155;text-align:center;line-height:1.2;word-break:break-word;">{{ $item->kos->nama ?? '-' }}</div>
              <div style="font-size:0.70rem;font-weight:800;color:{{ $c[2] }};background:{{ $c[1] }};padding:2px 9px;border-radius:20px;">{{ $item->percentage }}%</div>
              <div style="width:100%;height:{{ $heights[$pos] }};background:{{ $c[0] }};border-radius:8px 8px 0 0;opacity:0.80;transition:opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.80'"></div>
            </div>
            @endif
          @endforeach
        </div>

        {{-- Rest of ranking --}}
        <table class="rank-table">
          <thead>
            <tr>
              <th style="width:60px;">Rank</th>
              <th>Nama Kos</th>
              <th>Skor</th>
              <th>Persentase</th>
            </tr>
          </thead>
          <tbody>
            @foreach($ranking as $item)
            <tr>
              <td style="font-size:1.05rem;padding-left:1.2rem;">
                @if($item->ranking == 1) 🥇
                @elseif($item->ranking == 2) 🥈
                @elseif($item->ranking == 3) 🥉
                @else <span style="font-weight:700;color:#94a3b8;">{{ $item->ranking }}</span>
                @endif
              </td>
              <td style="font-weight:600;color:#1e293b;">{{ $item->kos->nama ?? '-' }}</td>
              <td><span class="score-pill">{{ number_format($item->waspas_score, 4) }}</span></td>
              <td>
                <div style="display:flex;align-items:center;gap:7px;">
                  <div style="flex:1;height:5px;background:#f1f5f9;border-radius:99px;overflow:hidden;">
                    <div style="height:100%;width:{{ min($item->percentage,100) }}%;background:#4f8ef7;border-radius:99px;transition:width 0.6s ease;"></div>
                  </div>
                  <span style="font-size:0.74rem;font-weight:700;color:#4f8ef7;min-width:38px;">{{ $item->percentage }}%</span>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>

      @else
        <div class="empty-state">
          <i class="fas fa-chart-line" style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:10px;"></i>
          Belum ada analisis. <a href="{{ route('analysis.index') }}">Lakukan analisis sekarang</a>.
        </div>
      @endif
    </div>
  </div>

</div>

@stop

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  Chart.defaults.font.family = "'Inter','Segoe UI',sans-serif";
  Chart.defaults.font.size   = 12;
  Chart.defaults.color       = '#94a3b8';

  var origLabels = {!! json_encode($barLabels) !!};
  var origPrices = {!! json_encode($barPrices) !!};
  var highlighted = null;

  function fmtRp(v) {
    return v >= 1000000 ? 'Rp '+(v/1000000).toFixed(1)+'jt' : 'Rp '+Math.round(v).toLocaleString('id-ID');
  }

  function barColors(prices, hi) {
    var mn = Math.min.apply(null,prices), mx = Math.max.apply(null,prices);
    return prices.map(function(p,i){
      if (hi !== null && hi !== undefined && i !== hi) return 'rgba(79,142,247,0.07)';
      if (p === mn) return 'rgba(52,211,153,0.80)';
      if (p === mx) return 'rgba(248,113,113,0.80)';
      return 'rgba(79,142,247,0.60)';
    });
  }

  function barBorders(prices) {
    var mn = Math.min.apply(null,prices), mx = Math.max.apply(null,prices);
    return prices.map(function(p){ return p===mn?'#34d399':p===mx?'#f87171':'#4f8ef7'; });
  }

  function updateStats(prices) {
    var mn = Math.min.apply(null,prices), mx = Math.max.apply(null,prices);
    var avg = prices.reduce(function(a,b){return a+b;},0)/prices.length;
    document.getElementById('bar-min').textContent = fmtRp(mn);
    document.getElementById('bar-avg').textContent = fmtRp(avg);
    document.getElementById('bar-max').textContent = fmtRp(mx);
  }

  // ── Bar Chart ──
  var barChart = new Chart(document.getElementById('barChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: origLabels.slice(),
      datasets: [{
        label: 'Harga Sewa (Rp)',
        data: origPrices.slice(),
        backgroundColor: barColors(origPrices, null),
        borderColor: barBorders(origPrices),
        borderWidth: 2,
        borderRadius: 8,
        borderSkipped: false,
        hoverBorderWidth: 2.5,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 700, easing: 'easeOutQuart' },
      onClick: function(evt, els) {
        var prices = barChart.data.datasets[0].data;
        if (els.length) {
          highlighted = (highlighted === els[0].index) ? null : els[0].index;
        } else {
          highlighted = null;
        }
        barChart.data.datasets[0].backgroundColor = barColors(prices, highlighted);
        barChart.update('none');
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1e293b', titleColor: '#fff', bodyColor: '#94a3b8',
          padding: 12, cornerRadius: 10,
          callbacks: { label: function(ctx){ return 'Rp '+Math.round(ctx.raw).toLocaleString('id-ID'); } }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { maxRotation: 30, font: { size: 11 } } },
        y: {
          beginAtZero: true,
          grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
          ticks: { callback: function(v){ return fmtRp(v); } }
        }
      }
    }
  });

  updateStats(origPrices);

  window.sortBar = function(dir, btn) {
    document.querySelectorAll('.sort-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    highlighted = null;
    var labels = origLabels.slice(), prices = origPrices.slice();
    if (dir !== 'orig') {
      var pairs = labels.map(function(l,i){ return [l,prices[i]]; });
      pairs.sort(function(a,b){ return dir==='asc'?a[1]-b[1]:b[1]-a[1]; });
      labels = pairs.map(function(p){ return p[0]; });
      prices = pairs.map(function(p){ return p[1]; });
    }
    barChart.data.labels = labels;
    barChart.data.datasets[0].data = prices;
    barChart.data.datasets[0].backgroundColor = barColors(prices, null);
    barChart.data.datasets[0].borderColor = barBorders(prices);
    barChart.update();
    updateStats(prices);
  };

  // ── Donut Chart ──
  var total = {{ $murah+$sedang+$mahal }};
  var donutData = [{{ $murah }},{{ $sedang }},{{ $mahal }}];
  var donutColors = ['#34d399','#fbbf24','#f87171'];
  var donutLabels = ['Murah','Sedang','Mahal'];
  var donutTextColors = ['#15803d','#d97706','#dc2626'];

  var pieChart = new Chart(document.getElementById('pieChart').getContext('2d'), {
    type: 'doughnut',
    data: {
      labels: ['Murah (<1,5jt)','Sedang (1,5–2,5jt)','Mahal (>2,5jt)'],
      datasets: [{
        data: donutData,
        backgroundColor: donutColors,
        borderColor: '#fff',
        borderWidth: 3,
        hoverOffset: 12,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '68%',
      animation: { duration: 800, easing: 'easeOutQuart' },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1e293b', titleColor: '#fff', bodyColor: '#94a3b8',
          padding: 12, cornerRadius: 10,
          callbacks: {
            label: function(ctx){
              var pct = total > 0 ? ((ctx.raw/total)*100).toFixed(1) : 0;
              return ctx.raw+' kos ('+pct+'%)';
            }
          }
        }
      },
      onHover: function(evt, els) {
        var el = document.getElementById('donut-center');
        if (els.length) {
          var i = els[0].index;
          el.innerHTML = '<div style="font-size:1.4rem;font-weight:800;color:'+donutTextColors[i]+';line-height:1;">'+donutData[i]+'</div>'+
            '<div style="font-size:0.60rem;font-weight:700;color:'+donutTextColors[i]+';opacity:0.7;text-transform:uppercase;letter-spacing:0.06em;">'+donutLabels[i]+'</div>';
        } else {
          el.innerHTML = '<div style="font-size:1.5rem;font-weight:800;color:#1e293b;line-height:1;">'+total+'</div>'+
            '<div style="font-size:0.60rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Total Kos</div>';
        }
      }
    }
  });

  window.highlightDonut = function(idx) {
    var meta = pieChart.getDatasetMeta(0);
    meta.data.forEach(function(arc, i){
      arc.options.offset = (i === idx) ? 14 : 0;
    });
    pieChart.update();
    var el = document.getElementById('donut-center');
    el.innerHTML = '<div style="font-size:1.4rem;font-weight:800;color:'+donutTextColors[idx]+';line-height:1;">'+donutData[idx]+'</div>'+
      '<div style="font-size:0.60rem;font-weight:700;color:'+donutTextColors[idx]+';opacity:0.7;text-transform:uppercase;letter-spacing:0.06em;">'+donutLabels[idx]+'</div>';
  };

  // ── Radar Chart ──
  var radarPtColors = ['#4f8ef7','#34d399','#a78bfa','#fbbf24','#f97316','#94a3b8'];
  var radarPtSizes  = [6,6,6,6,6,6];

  var radarChart = new Chart(document.getElementById('radarChart').getContext('2d'), {
    type: 'radar',
    data: {
      labels: ['Fasilitas','Keamanan','WiFi','Fleksibilitas','Ukuran Kamar','Jarak'],
      datasets: [{
        label: 'Rata-rata Skor',
        data: [{{ $avgFasilitas }},{{ $avgKeamanan }},{{ $avgWifi }},{{ $avgFleksibilitas }},{{ $avgUkuran }},{{ $avgJarak }}],
        backgroundColor: 'rgba(167,139,250,0.15)',
        borderColor: '#a78bfa',
        borderWidth: 2.5,
        pointBackgroundColor: radarPtColors,
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: radarPtSizes.slice(),
        pointHoverRadius: 9,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 800, easing: 'easeOutQuart' },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1e293b', titleColor: '#fff', bodyColor: '#94a3b8',
          padding: 12, cornerRadius: 10,
          callbacks: { label: function(ctx){ return ctx.label+': '+Number(ctx.raw).toFixed(1)+' / 10'; } }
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

  window.highlightRadar = function(idx) {
    var sizes = [4,4,4,4,4,4];
    sizes[idx] = 10;
    radarChart.data.datasets[0].pointRadius = sizes;
    radarChart.data.datasets[0].pointBorderWidth = sizes.map(function(s){ return s===10?3:2; });
    radarChart.update('none');
    setTimeout(function(){
      radarChart.data.datasets[0].pointRadius = [6,6,6,6,6,6];
      radarChart.data.datasets[0].pointBorderWidth = [2,2,2,2,2,2];
      radarChart.update('none');
    }, 1200);
  };
</script>
@endpush