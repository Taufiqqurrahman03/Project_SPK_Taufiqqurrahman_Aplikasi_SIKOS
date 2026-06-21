@extends('layouts.app')
@section('page_title', 'Laporan & History Analisis')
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
    .rpt-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }
    .rpt-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .rpt-header .icon-pill {
        width: 44px; height: 44px;
        border-radius: 11px;
        background: var(--pri);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 18px; flex-shrink: 0;
    }
    .rpt-header h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.15rem; font-weight: 700;
        color: var(--txt); margin: 0; letter-spacing: -.3px;
    }
    .rpt-header p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; color: var(--muted); margin: 3px 0 0;
    }
    .rpt-count-badge {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .75rem; font-weight: 700;
        background: var(--pri-lt); color: var(--pri);
        padding: 5px 14px; border-radius: 20px;
    }

    /* ── CARD ── */
    .rpt-card {
        background: var(--surf);
        border-radius: var(--r);
        border: 1px solid var(--bdr);
        box-shadow: 0 2px 16px rgba(108,99,255,.07);
        overflow: hidden;
        transition: box-shadow var(--tr);
    }
    .rpt-card:hover {
        box-shadow: 0 6px 28px rgba(108,99,255,.11);
    }

    /* ── TABLE ── */
    .rpt-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .rpt-table thead tr {
        background: var(--bg);
        border-bottom: 2px solid var(--bdr);
    }
    .rpt-table thead th {
        padding: 13px 16px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--muted);
        white-space: nowrap;
    }
    .rpt-table tbody tr {
        border-bottom: 1px solid var(--bdr);
        transition: background var(--tr);
    }
    .rpt-table tbody tr:last-child { border-bottom: none; }
    .rpt-table tbody tr:hover { background: #FAFBFF; }

    .rpt-table tbody td {
        padding: 13px 16px;
        font-size: .855rem;
        color: var(--txt);
        vertical-align: middle;
    }

    /* ID cell */
    .cell-id {
        font-weight: 700;
        color: var(--hint);
        font-size: .8rem;
    }

    /* Nama analisis */
    .cell-nama {
        font-weight: 600;
        color: var(--txt);
    }

    /* Tanggal */
    .cell-date {
        color: var(--muted);
        font-size: .82rem;
        white-space: nowrap;
    }
    .cell-date i {
        color: var(--hint);
        margin-right: 5px;
        font-size: .78rem;
    }

    /* Kos terbaik */
    .cell-kos {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .kos-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--pri);
        flex-shrink: 0;
    }

    /* Skor */
    .score-pill {
        display: inline-flex;
        align-items: center;
        background: var(--pri-lt);
        color: var(--pri);
        font-size: .78rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Aksi buttons */
    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px; height: 32px;
        border-radius: var(--rs);
        border: 1.5px solid;
        font-size: .8rem;
        cursor: pointer;
        text-decoration: none;
        transition: background var(--tr), transform var(--tr), box-shadow var(--tr);
        flex-shrink: 0;
    }
    .act-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,.12);
        text-decoration: none;
    }
    .act-btn:active { transform: translateY(0); }

    .act-btn.detail {
        background: var(--pri-lt);
        border-color: var(--pri);
        color: var(--pri);
    }
    .act-btn.detail:hover { background: var(--pri); color: #fff; }

    .act-btn.pdf {
        background: #FEE2E2;
        border-color: var(--dan);
        color: var(--dan);
    }
    .act-btn.pdf:hover { background: var(--dan); color: #fff; }

    .act-btn.excel {
        background: var(--suc-lt);
        border-color: var(--suc);
        color: var(--suc);
    }
    .act-btn.excel:hover { background: var(--suc); color: #fff; }

    .act-btn.hapus {
        background: #fff;
        border-color: var(--bdr);
        color: var(--hint);
    }
    .act-btn.hapus:hover {
        background: #FEE2E2;
        border-color: var(--dan);
        color: var(--dan);
    }

    /* ── EMPTY STATE ── */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }
    .empty-icon {
        width: 72px; height: 72px;
        border-radius: 18px;
        background: var(--bg);
        border: 2px dashed var(--bdr);
        display: flex; align-items: center; justify-content: center;
        font-size: 28px; color: var(--hint);
        margin: 0 auto 18px;
    }
    .empty-state h5 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .95rem; font-weight: 700;
        color: var(--txt); margin: 0 0 6px;
    }
    .empty-state p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; color: var(--muted); margin: 0 0 20px;
    }
    .btn-start {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 22px; border-radius: var(--rs);
        border: none; background: var(--pri); color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .88rem; font-weight: 700; cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(108,99,255,.28);
        transition: background var(--tr), transform var(--tr);
    }
    .btn-start:hover {
        background: var(--pri-dk);
        transform: translateY(-2px);
        color: #fff; text-decoration: none;
    }

    /* ── PAGINATION ── */
    .rpt-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--bdr);
        display: flex;
        justify-content: flex-end;
        background: var(--bg);
    }
    .rpt-footer .pagination {
        margin: 0;
    }
    .rpt-footer .page-link {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; font-weight: 600;
        color: var(--pri);
        border-color: var(--bdr);
        border-radius: var(--rs) !important;
        margin: 0 2px;
        transition: background var(--tr), color var(--tr);
    }
    .rpt-footer .page-item.active .page-link {
        background: var(--pri);
        border-color: var(--pri);
        color: #fff;
    }
    .rpt-footer .page-link:hover {
        background: var(--pri-lt);
        color: var(--pri);
        border-color: var(--pri);
    }
</style>

{{-- Page Header --}}
<div class="rpt-header">
    <div class="rpt-header-left">
        <div class="icon-pill">
            <i class="fas fa-chart-bar"></i>
        </div>
        <div>
            <h4>Laporan &amp; History Analisis</h4>
            <p>Riwayat seluruh analisis WASPAS yang telah dilakukan</p>
        </div>
    </div>
    @if($analyses->count())
    <div class="rpt-count-badge">
        <i class="fas fa-database" style="margin-right:5px;font-size:.7rem"></i>
        {{ $analyses->total() }} Analisis
    </div>
    @endif
</div>

{{-- Main Card --}}
<div class="rpt-card">

    @if($analyses->count())

    <div class="table-responsive">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th style="width:5%">#</th>
                    <th style="width:26%">Nama Analisis</th>
                    <th style="width:16%">Tanggal</th>
                    <th style="width:22%">Kos Terbaik</th>
                    <th style="width:10%">Skor</th>
                    <th style="width:21%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analyses as $a)
                <tr>
                    <td class="cell-id">#{{ $a->id }}</td>

                    <td class="cell-nama">
                        {{ $a->nama_analisis ?? 'Analisis #'.$a->id }}
                    </td>

                    <td class="cell-date">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $a->created_at->format('d/m/Y') }}
                        <span style="display:block;margin-top:2px;font-size:.75rem;color:var(--hint)">
                            {{ $a->created_at->format('H:i') }} WIB
                        </span>
                    </td>

                    <td>
                        <div class="cell-kos">
                            <span class="kos-dot"></span>
                            {{ $a->best_kos_name }}
                        </div>
                    </td>

                    <td>
                        <span class="score-pill">
                            {{ number_format($a->best_score, 4) }}
                        </span>
                    </td>

                    <td>
                        <div class="action-group">
                            <a href="{{ route('reports.show', $a->id) }}"
                               class="act-btn detail" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('reports.export.pdf', $a->id) }}"
                               class="act-btn pdf" title="Export PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            <a href="{{ route('reports.export.excel', $a->id) }}"
                               class="act-btn excel" title="Export Excel">
                                <i class="fas fa-file-excel"></i>
                            </a>
                            <form action="{{ route('reports.destroy', $a->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus analisis ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="act-btn hapus" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @else

    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-inbox"></i>
        </div>
        <h5>Belum Ada Riwayat Analisis</h5>
        <p>Mulai analisis WASPAS pertama Anda untuk melihat hasilnya di sini.</p>
        <a href="{{ route('analysis.index') }}" class="btn-start">
            <i class="fas fa-play"></i>
            Mulai Analisis Sekarang
        </a>
    </div>

    @endif

    @if($analyses->hasPages())
    <div class="rpt-footer">
        {{ $analyses->links() }}
    </div>
    @endif

</div>

@stop