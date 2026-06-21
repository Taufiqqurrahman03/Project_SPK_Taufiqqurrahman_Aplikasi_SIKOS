@extends('layouts.app')
@section('page_title', 'Detail Data Kos')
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
        align-items: center;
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
        display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
    }
    .act-btn {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 16px; border-radius: var(--rs);
        border: 1.5px solid;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 700;
        cursor: pointer; text-decoration: none;
        transition: background var(--tr), color var(--tr), transform var(--tr), box-shadow var(--tr);
        white-space: nowrap;
    }
    .act-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,.10);
        text-decoration: none;
    }
    .act-btn:active { transform: translateY(0); }
    .act-btn.edit {
        background: var(--warn-lt); border-color: var(--warn); color: #92400E;
    }
    .act-btn.edit:hover { background: var(--warn); color: #fff; }
    .act-btn.back {
        background: var(--surf); border-color: var(--bdr); color: var(--muted);
    }
    .act-btn.back:hover {
        background: var(--bg); border-color: var(--hint); color: var(--txt);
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

    /* ── STAT CARDS ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0;
        border-bottom: 1px solid var(--bdr);
    }
    .stat-item {
        padding: 20px 22px;
        border-right: 1px solid var(--bdr);
        transition: background var(--tr);
    }
    .stat-item:last-child { border-right: none; }
    .stat-item:hover { background: var(--bg); }
    .stat-icon {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; margin-bottom: 10px; flex-shrink: 0;
    }
    .ic-purple { background: var(--pri-lt); color: var(--pri); }
    .ic-green  { background: var(--suc-lt); color: var(--suc); }
    .ic-amber  { background: var(--warn-lt); color: var(--warn); }
    .ic-pink   { background: var(--acc-lt); color: var(--acc); }
    .stat-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .67rem; font-weight: 700;
        letter-spacing: .7px; text-transform: uppercase;
        color: var(--hint); margin: 0 0 3px;
    }
    .stat-value {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .95rem; font-weight: 700;
        color: var(--txt); margin: 0;
    }

    /* ── SECTION LABEL ── */
    .sec-label {
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .68rem; font-weight: 800;
        letter-spacing: 1.1px; text-transform: uppercase;
        color: var(--pri);
        padding: 22px 24px 0;
        margin-bottom: 14px;
    }
    .sec-label::after {
        content: ''; flex: 1; height: 1px; background: var(--pri-lt);
    }

    /* ── DETAIL ROWS ── */
    .detail-rows { padding: 0 24px 8px; }
    .detail-row {
        display: flex;
        align-items: flex-start;
        gap: 0;
        padding: 12px 10px;
        border-radius: var(--rs);
        border-bottom: 1px solid #F1F5F9;
        transition: background var(--tr), padding-left var(--tr);
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-row:hover { background: var(--bg); padding-left: 14px; }

    .row-key {
        flex: 0 0 200px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; font-weight: 700;
        color: var(--muted);
        display: flex; align-items: center; gap: 8px;
        padding-top: 1px;
    }
    .row-key i {
        font-size: 13px; color: var(--hint);
        width: 16px; text-align: center; flex-shrink: 0;
    }
    .row-val {
        flex: 1;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .875rem; font-weight: 500;
        color: var(--txt);
        line-height: 1.6;
    }

    /* Score dots inline */
    .score-dots-inline {
        display: inline-flex; align-items: center; gap: 4px;
        margin-left: 10px; vertical-align: middle;
    }
    .sdot {
        width: 9px; height: 9px; border-radius: 50%;
        background: var(--bdr);
    }
    .sdot.on { background: var(--pri); }

    /* Timestamps */
    .ts-pill {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--bg); border: 1px solid var(--bdr);
        border-radius: 20px; padding: 3px 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .76rem; font-weight: 600; color: var(--muted);
    }
    .ts-pill i { font-size: .7rem; color: var(--hint); }

    /* ── FOOTER ── */
    .det-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--bdr);
        background: var(--bg);
        display: flex; align-items: center; gap: 10px;
        flex-wrap: wrap;
    }
</style>

{{-- Page Header --}}
<div class="det-header">
    <div class="det-header-left">
        <div class="icon-pill">
            <i class="fas fa-building"></i>
        </div>
        <div>
            <h4>{{ $kos->nama }}</h4>
            <p>Detail lengkap data kos</p>
        </div>
    </div>
    <div class="det-actions">
        <a href="{{ route('kos.edit', $kos->id) }}" class="act-btn edit">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('kos.index') }}" class="act-btn back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Main Card --}}
<div class="det-card">

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-item">
            <div class="stat-icon ic-purple"><i class="fas fa-money-bill-wave"></i></div>
            <p class="stat-label">Harga Sewa</p>
            <p class="stat-value">Rp {{ number_format($kos->harga_sewa, 0, ',', '.') }}</p>
        </div>
        <div class="stat-item">
            <div class="stat-icon ic-green"><i class="fas fa-route"></i></div>
            <p class="stat-label">Jarak Kampus</p>
            <p class="stat-value">{{ $kos->jarak_kampus }} km</p>
        </div>
        <div class="stat-item">
            <div class="stat-icon ic-amber"><i class="fas fa-vector-square"></i></div>
            <p class="stat-label">Ukuran Kamar</p>
            <p class="stat-value">{{ $kos->ukuran_kamar }} m²</p>
        </div>
        @if(isset($kos->fasilitas_score))
        <div class="stat-item">
            <div class="stat-icon ic-pink"><i class="fas fa-star"></i></div>
            <p class="stat-label">Fasilitas</p>
            <p class="stat-value">{{ $kos->fasilitas_score }} <span style="font-size:.75rem;color:var(--hint);font-weight:500">/ 10</span></p>
        </div>
        @endif
    </div>

    {{-- Info Umum --}}
    <div class="sec-label">
        <i class="fas fa-info-circle"></i>
        Informasi Umum
    </div>
    <div class="detail-rows">
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-home"></i> Nama Kos</div>
            <div class="row-val">{{ $kos->nama }}</div>
        </div>
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-map-marker-alt"></i> Alamat</div>
            <div class="row-val">{{ $kos->alamat }}</div>
        </div>
        @if(isset($kos->jenis_kos) && $kos->jenis_kos)
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-venus-mars"></i> Jenis Kos</div>
            <div class="row-val">
                @php
                    $jenisLabel = ['putra'=>'Putra','putri'=>'Putri','campur'=>'Campur (Putra & Putri)'];
                    $jenisColor = ['putra'=>'var(--pri)','putri'=>'var(--acc)','campur'=>'var(--suc)'];
                @endphp
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--pri-lt);color:var(--pri);font-size:.78rem;font-weight:700;padding:3px 10px;border-radius:20px">
                    {{ $jenisLabel[$kos->jenis_kos] ?? $kos->jenis_kos }}
                </span>
            </div>
        </div>
        @endif
        @if(isset($kos->kampus_tujuan) && $kos->kampus_tujuan)
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-university"></i> Kampus Tujuan</div>
            <div class="row-val">{{ $kos->kampus_tujuan }}</div>
        </div>
        @endif
        @if(isset($kos->kontak_pemilik) && $kos->kontak_pemilik)
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-phone"></i> Kontak Pemilik</div>
            <div class="row-val">{{ $kos->kontak_pemilik }}</div>
        </div>
        @endif
        @if(isset($kos->fasilitas) && $kos->fasilitas)
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-concierge-bell"></i> Fasilitas</div>
            <div class="row-val">{{ $kos->fasilitas }}</div>
        </div>
        @endif
        @if(isset($kos->keterangan) && $kos->keterangan)
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-sticky-note"></i> Keterangan</div>
            <div class="row-val">{{ $kos->keterangan }}</div>
        </div>
        @endif
    </div>

    {{-- Skor Kriteria --}}
    @if(isset($kos->fasilitas_score) || isset($kos->keamanan_score) || isset($kos->wifi_score) || isset($kos->fleksibilitas_score))
    <div class="sec-label">
        <i class="fas fa-sliders-h"></i>
        Skor Kriteria WASPAS
    </div>
    <div class="detail-rows">
        @foreach([
            ['label'=>'Fasilitas',     'icon'=>'fas fa-concierge-bell', 'key'=>'fasilitas_score'],
            ['label'=>'Keamanan',      'icon'=>'fas fa-shield-alt',     'key'=>'keamanan_score'],
            ['label'=>'WiFi',          'icon'=>'fas fa-wifi',           'key'=>'wifi_score'],
            ['label'=>'Fleksibilitas', 'icon'=>'fas fa-door-open',      'key'=>'fleksibilitas_score'],
        ] as $s)
        @if(isset($kos->{$s['key']}))
        <div class="detail-row">
            <div class="row-key">
                <i class="{{ $s['icon'] }}"></i> {{ $s['label'] }}
            </div>
            <div class="row-val" style="display:flex;align-items:center;gap:0">
                <strong style="font-size:.9rem;color:var(--pri);min-width:22px">{{ $kos->{$s['key']} }}</strong>
                <span style="font-size:.75rem;color:var(--hint);margin-right:10px">/ 10</span>
                <span class="score-dots-inline">
                    @for($i = 1; $i <= 10; $i++)
                        <span class="sdot {{ $i <= $kos->{$s['key']} ? 'on' : '' }}"></span>
                    @endfor
                </span>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @endif

    {{-- Koordinat --}}
    @if(isset($kos->latitude) && $kos->latitude)
    <div class="sec-label">
        <i class="fas fa-map-marker-alt"></i>
        Koordinat Lokasi
    </div>
    <div class="detail-rows">
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-crosshairs"></i> Latitude</div>
            <div class="row-val">{{ $kos->latitude }}</div>
        </div>
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-crosshairs"></i> Longitude</div>
            <div class="row-val">{{ $kos->longitude }}</div>
        </div>
    </div>
    @endif

    {{-- Timestamps --}}
    <div class="sec-label">
        <i class="fas fa-clock"></i>
        Riwayat Waktu
    </div>
    <div class="detail-rows" style="margin-bottom:8px">
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-calendar-plus"></i> Dibuat Pada</div>
            <div class="row-val">
                <span class="ts-pill">
                    <i class="fas fa-calendar-alt"></i>
                    {{ $kos->created_at->format('d M Y, H:i') }} WIB
                </span>
            </div>
        </div>
        <div class="detail-row">
            <div class="row-key"><i class="fas fa-calendar-check"></i> Terakhir Diubah</div>
            <div class="row-val">
                <span class="ts-pill">
                    <i class="fas fa-clock"></i>
                    {{ $kos->updated_at->format('d M Y, H:i') }} WIB
                </span>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="det-footer">
        <a href="{{ route('kos.edit', $kos->id) }}" class="act-btn edit">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('kos.index') }}" class="act-btn back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

</div>

@stop