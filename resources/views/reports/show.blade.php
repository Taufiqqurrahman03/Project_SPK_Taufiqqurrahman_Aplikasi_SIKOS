@extends('layouts.app')
@section('page_title', 'Detail Analisis')
@section('main_content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    :root {
        --pri:    #6C63FF;
        --pri-lt: #EEEDFE;
        --pri-dk: #5248d4;
        --acc:    #FF6584;
        --acc-lt: #FBEAF0;
        --suc:    #22C55E;
        --suc-lt: #DCFCE7;
        --dan:    #EF4444;
        --dan-lt: #FEE2E2;
        --warn:   #F59E0B;
        --warn-lt:#FEF3C7;
        --bdr:    #E2E8F0;
        --txt:    #1A1A2E;
        --muted:  #64748B;
        --hint:   #94A3B8;
        --bg:     #F8F9FF;
        --surf:   #FFFFFF;
        --r:      14px;
        --rs:     9px;
        --tr:     0.3s ease;
    }

    /* ── PAGE HEADER ── */
    .det-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .det-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .det-header .icon-pill {
        width: 44px; height: 44px;
        border-radius: 11px;
        background: var(--pri);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 18px; flex-shrink: 0;
    }
    .det-header h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.15rem; font-weight: 700;
        color: var(--txt); margin: 0; letter-spacing: -.3px;
    }
    .det-header p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; color: var(--muted); margin: 3px 0 0;
    }
    .det-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .act-btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 16px;
        border-radius: var(--rs);
        border: 1.5px solid;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 700;
        cursor: pointer; text-decoration: none;
        transition: background var(--tr), transform var(--tr), box-shadow var(--tr);
        white-space: nowrap;
    }
    .act-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.10);
        text-decoration: none;
    }
    .act-btn:active { transform: translateY(0); }
    .act-btn.pdf {
        background: var(--dan-lt); border-color: var(--dan); color: var(--dan);
    }
    .act-btn.pdf:hover   { background: var(--dan); color: #fff; }
    .act-btn.excel {
        background: var(--suc-lt); border-color: var(--suc); color: var(--suc);
    }
    .act-btn.excel:hover { background: var(--suc); color: #fff; }
    .act-btn.back {
        background: var(--surf); border-color: var(--bdr); color: var(--muted);
    }
    .act-btn.back:hover  { background: var(--bg); border-color: var(--hint); color: var(--txt); }

    /* ── META CARDS ── */
    .meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .meta-card {
        background: var(--surf);
        border: 1px solid var(--bdr);
        border-radius: var(--rs);
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: box-shadow var(--tr);
    }
    .meta-card:hover { box-shadow: 0 4px 16px rgba(108,99,255,.09); }
    .meta-card .mc-icon {
        width: 36px; height: 36px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }
    .mc-icon.purple { background: var(--pri-lt); color: var(--pri); }
    .mc-icon.green  { background: var(--suc-lt); color: var(--suc); }
    .mc-icon.amber  { background: var(--warn-lt); color: var(--warn); }
    .mc-icon.red    { background: var(--dan-lt); color: var(--dan); }
    .meta-card .mc-body {}
    .meta-card .mc-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .68rem; font-weight: 700;
        letter-spacing: .7px; text-transform: uppercase;
        color: var(--hint); margin: 0 0 2px;
    }
    .meta-card .mc-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .9rem; font-weight: 700;
        color: var(--txt); margin: 0;
    }

    /* ── MAIN CARD ── */
    .det-card {
        background: var(--surf);
        border-radius: var(--r);
        border: 1px solid var(--bdr);
        box-shadow: 0 2px 16px rgba(108,99,255,.07);
        overflow: hidden;
        transition: box-shadow var(--tr);
    }
    .det-card:hover { box-shadow: 0 6px 28px rgba(108,99,255,.11); }

    /* ── SECTION LABEL ── */
    .sec-label {
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .68rem; font-weight: 800;
        letter-spacing: 1.1px; text-transform: uppercase;
        color: var(--pri);
        padding: 20px 24px 0;
        margin-bottom: 16px;
    }
    .sec-label::after {
        content: ''; flex: 1; height: 1px; background: var(--pri-lt);
    }

    /* ── TABLE ── */
    .det-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .det-table thead tr {
        background: var(--bg);
        border-bottom: 2px solid var(--bdr);
    }
    .det-table thead th {
        padding: 12px 16px;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--muted);
        white-space: nowrap;
    }
    .det-table tbody tr {
        border-bottom: 1px solid var(--bdr);
        transition: background var(--tr);
    }
    .det-table tbody tr:last-child { border-bottom: none; }
    .det-table tbody tr:hover { background: #FAFBFF; }
    .det-table tbody td {
        padding: 13px 16px;
        font-size: .855rem;
        color: var(--txt);
        vertical-align: middle;
    }

    /* Rank badge */
    .rank-badge {
        display: inline-flex; align-items: center; justify-content: center;
        width: 28px; height: 28px;
        border-radius: 8px;
        font-size: .78rem; font-weight: 800;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .rank-1 { background: #FEF3C7; color: #92400E; }
    .rank-2 { background: #F1F5F9; color: #475569; }
    .rank-3 { background: #FEE2E2; color: #9A3412; }
    .rank-n { background: var(--bg); color: var(--hint); }

    /* Kos name */
    .cell-kos {
        display: flex; align-items: center; gap: 8px;
        font-weight: 600; color: var(--txt);
    }
    .kos-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: var(--pri); flex-shrink: 0;
    }
    .rank-1-row .kos-dot { background: var(--warn); }

    /* Score cells */
    .cell-score {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 600;
        color: var(--muted);
        letter-spacing: .3px;
    }

    /* WASPAS score */
    .waspas-pill {
        display: inline-flex; align-items: center;
        background: var(--pri-lt); color: var(--pri);
        font-size: .78rem; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .rank-1-row .waspas-pill {
        background: #FEF3C7; color: #92400E;
    }

    /* Percentage bar */
    .pct-wrap {
        display: flex; align-items: center; gap: 10px;
        min-width: 130px;
    }
    .pct-bar-bg {
        flex: 1; height: 6px; border-radius: 99px;
        background: var(--bdr); overflow: hidden;
    }
    .pct-bar-fill {
        height: 100%; border-radius: 99px;
        background: var(--pri);
        transition: width var(--tr);
    }
    .rank-1-row .pct-bar-fill { background: var(--warn); }
    .pct-num {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; font-weight: 700;
        color: var(--muted); min-width: 40px; text-align: right;
    }

    /* Top row highlight */
    .rank-1-row { background: #FFFBEB !important; }
    .rank-1-row:hover { background: #FFF8E1 !important; }

    /* ── DESKRIPSI ── */
    .deskripsi-box {
        margin: 0 24px 20px;
        padding: 12px 16px;
        background: var(--bg);
        border-radius: var(--rs);
        border-left: 3px solid var(--pri);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .84rem; color: var(--muted);
        line-height: 1.6;
    }
    .deskripsi-box strong {
        color: var(--pri); font-weight: 700;
        display: block; margin-bottom: 4px; font-size: .75rem;
        text-transform: uppercase; letter-spacing: .7px;
    }
</style>

{{-- Page Header --}}
<div class="det-header">
    <div class="det-header-left">
        <div class="icon-pill">
            <i class="fas fa-chart-line"></i>
        </div>
        <div>
            <h4>{{ $analysis->nama_analisis ?? 'Analisis #'.$analysis->id }}</h4>
            <p>Detail hasil perhitungan metode WASPAS</p>
        </div>
    </div>
    <div class="det-actions">
        <a href="{{ route('reports.export.pdf', $analysis->id) }}" class="act-btn pdf">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('reports.export.excel', $analysis->id) }}" class="act-btn excel">
            <i class="fas fa-file-excel"></i> Excel
        </a>
        <a href="{{ route('reports.index') }}" class="act-btn back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Meta Info Cards --}}
<div class="meta-grid">
    <div class="meta-card">
        <div class="mc-icon purple"><i class="fas fa-calendar-alt"></i></div>
        <div class="mc-body">
            <p class="mc-label">Tanggal</p>
            <p class="mc-value">{{ $analysis->created_at->format('d M Y') }}</p>
        </div>
    </div>
    <div class="meta-card">
        <div class="mc-icon green"><i class="fas fa-clock"></i></div>
        <div class="mc-body">
            <p class="mc-label">Waktu</p>
            <p class="mc-value">{{ $analysis->created_at->format('H:i') }} WIB</p>
        </div>
    </div>
    <div class="meta-card">
        <div class="mc-icon amber"><i class="fas fa-weight-hanging"></i></div>
        <div class="mc-body">
            <p class="mc-label">Total Bobot</p>
            <p class="mc-value">{{ $analysis->total_bobot }}%</p>
        </div>
    </div>
    <div class="meta-card">
        <div class="mc-icon purple"><i class="fas fa-list-ol"></i></div>
        <div class="mc-body">
            <p class="mc-label">Jumlah Kos</p>
            <p class="mc-value">{{ $analysis->details->count() }} Kos</p>
        </div>
    </div>
</div>

{{-- Deskripsi (opsional) --}}
@if($analysis->deskripsi)
<div class="deskripsi-box">
    <strong><i class="fas fa-info-circle" style="margin-right:5px"></i>Deskripsi</strong>
    {{ $analysis->deskripsi }}
</div>
@endif

{{-- Hasil Table Card --}}
<div class="det-card">
    <div class="sec-label">
        <i class="fas fa-trophy"></i>
        Hasil Perangkingan WASPAS
    </div>

    <div class="table-responsive" style="padding: 0 0 4px;">
        <table class="det-table">
            <thead>
                <tr>
                    <th style="width:7%">Rank</th>
                    <th style="width:24%">Nama Kos</th>
                    <th style="width:13%">Q1 (WSM)</th>
                    <th style="width:13%">Q2 (WPM)</th>
                    <th style="width:13%">WASPAS</th>
                    <th style="width:30%">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analysis->details as $d)
                <tr class="{{ $d->ranking == 1 ? 'rank-1-row' : '' }}">
                    <td>
                        @php
                            $rankClass = match((int)$d->ranking) {
                                1 => 'rank-1',
                                2 => 'rank-2',
                                3 => 'rank-3',
                                default => 'rank-n'
                            };
                        @endphp
                        <span class="rank-badge {{ $rankClass }}">
                            {{ $d->ranking == 1 ? '🥇' : '#'.$d->ranking }}
                        </span>
                    </td>

                    <td>
                        <div class="cell-kos">
                            <span class="kos-dot"></span>
                            {{ $d->kos->nama ?? '-' }}
                        </div>
                    </td>

                    <td class="cell-score">{{ number_format($d->q1_weighted_sum, 6) }}</td>
                    <td class="cell-score">{{ number_format($d->q2_weighted_product, 6) }}</td>

                    <td>
                        <span class="waspas-pill">
                            {{ number_format($d->waspas_score, 6) }}
                        </span>
                    </td>

                    <td>
                        <div class="pct-wrap">
                            <div class="pct-bar-bg">
                                <div class="pct-bar-fill" style="width: {{ $d->percentage }}%"></div>
                            </div>
                            <span class="pct-num">{{ $d->percentage }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@stop