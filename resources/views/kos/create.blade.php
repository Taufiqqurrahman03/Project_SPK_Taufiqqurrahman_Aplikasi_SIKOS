@extends('layouts.app')
@section('page_title', 'Tambah Kos Baru')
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

    .frm-header {
        display: flex; align-items: center; gap: 14px; margin-bottom: 22px;
    }
    .frm-header .icon-pill {
        width: 44px; height: 44px; border-radius: 11px;
        background: var(--pri);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 18px; flex-shrink: 0;
    }
    .frm-header h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.15rem; font-weight: 700;
        color: var(--txt); margin: 0; letter-spacing: -.3px;
    }
    .frm-header p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; color: var(--muted); margin: 3px 0 0;
    }

    .frm-card {
        background: var(--surf); border-radius: var(--r);
        border: 1px solid var(--bdr);
        box-shadow: 0 2px 16px rgba(108,99,255,.07);
        overflow: hidden; transition: box-shadow var(--tr);
    }
    .frm-card:hover { box-shadow: 0 6px 28px rgba(108,99,255,.11); }

    .frm-section {
        padding: 24px 28px; border-bottom: 1px solid var(--bdr);
    }
    .frm-section:last-of-type { border-bottom: none; }

    .sec-label {
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .68rem; font-weight: 800;
        letter-spacing: 1.1px; text-transform: uppercase;
        color: var(--pri); margin-bottom: 18px;
    }
    .sec-label::after { content: ''; flex: 1; height: 1px; background: var(--pri-lt); }
    .sec-label i { font-size: 13px; }

    .sec-hint {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .78rem; color: var(--muted);
        margin: -10px 0 16px; padding: 9px 14px;
        background: var(--bg); border-radius: var(--rs);
        border-left: 3px solid var(--pri-lt);
    }

    .frm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .frm-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
    .frm-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; }
    @media(max-width: 768px) {
        .frm-grid-2, .frm-grid-3, .frm-grid-4 { grid-template-columns: 1fr; }
    }

    .frm-group { display: flex; flex-direction: column; gap: 6px; }
    .frm-group.full { grid-column: 1 / -1; }

    .frm-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; font-weight: 700; color: var(--txt);
        display: flex; align-items: center; gap: 5px;
    }
    .frm-label .req { color: var(--dan); font-size: .75rem; line-height: 1; }
    .frm-label .opt { font-size: .68rem; font-weight: 500; color: var(--hint); margin-left: 2px; }

    .frm-input, .frm-select, .frm-textarea {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .875rem; color: var(--txt);
        background: #fff; border: 1.5px solid var(--bdr);
        border-radius: var(--rs); padding: 10px 13px;
        width: 100%;
        transition: border-color var(--tr), box-shadow var(--tr);
        outline: none;
    }
    .frm-input::placeholder, .frm-textarea::placeholder { color: var(--hint); }
    .frm-input:hover, .frm-select:hover, .frm-textarea:hover { border-color: var(--pri); }
    .frm-input:focus, .frm-select:focus, .frm-textarea:focus {
        border-color: var(--pri);
        box-shadow: 0 0 0 3px rgba(108,99,255,.12);
    }
    .frm-select {
        -webkit-appearance: none; appearance: none; padding-right: 36px;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='7' viewBox='0 0 11 7'%3E%3Cpath d='M1 1l4.5 4.5L10 1' stroke='%236C63FF' stroke-width='1.7' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 12px center;
        cursor: pointer;
    }
    .frm-textarea { resize: vertical; min-height: 80px; }
    .frm-hint { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .72rem; color: var(--hint); margin: 0; }

    /* ── GPS ── */
    .gps-row { display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; align-items: end; }
    @media(max-width:768px){ .gps-row { grid-template-columns: 1fr; } }
    .btn-gps {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 16px; border-radius: var(--rs);
        border: 1.5px solid var(--pri); background: var(--pri-lt); color: var(--pri);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 700; cursor: pointer; white-space: nowrap;
        transition: background var(--tr), color var(--tr), transform var(--tr);
    }
    .btn-gps:hover { background: var(--pri); color: #fff; transform: translateY(-1px); }
    #locationStatus { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .78rem; margin-top: 6px; min-height: 18px; }
    .loc-ok  { color: var(--suc); font-weight: 600; }
    .loc-err { color: var(--dan); font-weight: 600; }

    /* ── FILE UPLOAD ── */
    .file-upload-label {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; border-radius: var(--rs);
        border: 1.5px dashed var(--bdr); background: var(--bg);
        cursor: pointer; transition: border-color var(--tr), background var(--tr);
    }
    .file-upload-label:hover { border-color: var(--pri); background: var(--pri-lt); }
    .file-upload-label .fu-icon {
        width: 36px; height: 36px; border-radius: 9px;
        background: var(--pri-lt);
        display: flex; align-items: center; justify-content: center;
        color: var(--pri); font-size: 15px; flex-shrink: 0;
    }
    .file-upload-label .fu-text p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 600; color: var(--txt); margin: 0;
    }
    .file-upload-label .fu-text span {
        font-family: 'Plus Jakarta Sans', sans-serif; font-size: .72rem; color: var(--hint);
    }
    #fileInput { display: none; }
    #fileName { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .75rem; color: var(--suc); font-weight: 600; margin-top: 5px; }

    /* ── SUB-KRITERIA CHECKBOX BLOCK ── */
    .sub-block {
        background: var(--bg);
        border: 1.5px solid var(--bdr);
        border-radius: var(--r);
        padding: 16px 20px;
        transition: border-color var(--tr);
    }
    .sub-block:focus-within { border-color: var(--pri); }

    .sub-block-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 14px;
    }
    .sub-block-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 700; color: var(--txt);
        display: flex; align-items: center; gap: 7px;
    }
    .sub-block-title i { color: var(--pri); font-size: 13px; }

    /* ── Progress bar ── */
    .sub-progress-wrap {
        display: flex; align-items: center; gap: 10px;
    }
    .sub-progress-bar {
        flex: 1; height: 7px; background: var(--bdr);
        border-radius: 99px; overflow: hidden; min-width: 80px;
    }
    .sub-progress-fill {
        height: 100%; border-radius: 99px;
        background: linear-gradient(90deg, var(--pri), var(--pri-dk));
        transition: width .35s ease;
        width: 0%;
    }
    .sub-score-badge {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .78rem; font-weight: 800;
        min-width: 52px; text-align: right;
        color: var(--pri);
        transition: color .3s;
    }
    .sub-score-badge.full { color: var(--suc); }

    /* ── Checkbox list ── */
    .sub-check-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 8px;
    }
    .sub-check-item {
        display: flex; align-items: flex-start; gap: 9px;
        padding: 9px 12px;
        border-radius: var(--rs);
        border: 1.5px solid var(--bdr);
        background: var(--surf);
        cursor: pointer;
        transition: border-color var(--tr), background var(--tr), box-shadow var(--tr);
        user-select: none;
    }
    .sub-check-item:hover { border-color: var(--pri); background: var(--pri-lt); }
    .sub-check-item.checked {
        border-color: var(--pri);
        background: var(--pri-lt);
        box-shadow: 0 0 0 2px rgba(108,99,255,.10);
    }
    .sub-check-item input[type="checkbox"] { display: none; }
    .sub-check-box {
        width: 18px; height: 18px; border-radius: 5px;
        border: 1.5px solid var(--bdr); background: var(--surf);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: 1px;
        transition: background var(--tr), border-color var(--tr);
    }
    .sub-check-item.checked .sub-check-box {
        background: var(--pri); border-color: var(--pri);
    }
    .sub-check-box i { color: #fff; font-size: 9px; display: none; }
    .sub-check-item.checked .sub-check-box i { display: block; }
    .sub-check-text { flex: 1; }
    .sub-check-name {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .80rem; font-weight: 600; color: var(--txt);
        line-height: 1.3;
    }
    .sub-check-poin {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .68rem; font-weight: 700;
        color: var(--pri); margin-top: 1px;
    }

    /* ── SUBMIT ── */
    .frm-submit {
        padding: 20px 28px 24px;
        display: flex; align-items: center; gap: 12px;
        border-top: 1px solid var(--bdr); background: var(--bg);
    }
    .btn-submit {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 26px; border-radius: var(--rs);
        border: none; background: var(--pri); color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .9rem; font-weight: 700; cursor: pointer;
        box-shadow: 0 4px 14px rgba(108,99,255,.28);
        transition: background var(--tr), transform var(--tr), box-shadow var(--tr);
    }
    .btn-submit:hover {
        background: var(--pri-dk); transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(108,99,255,.36);
    }
    .btn-submit:active { transform: translateY(0); }
    .btn-cancel {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 11px 20px; border-radius: var(--rs);
        border: 1.5px solid var(--bdr); background: var(--surf); color: var(--muted);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .88rem; font-weight: 600; text-decoration: none; cursor: pointer;
        transition: border-color var(--tr), color var(--tr), background var(--tr);
    }
    .btn-cancel:hover {
        border-color: var(--hint); color: var(--txt);
        background: var(--bg); text-decoration: none;
    }
</style>

{{-- Page Header --}}
<div class="frm-header">
    <div class="icon-pill"><i class="fas fa-plus-circle"></i></div>
    <div>
        <h4>Tambah Kos Baru</h4>
        <p>Lengkapi informasi dan data kriteria untuk kos yang akan ditambahkan</p>
    </div>
</div>

{{-- Form Card --}}
<div class="frm-card">
    <form action="{{ route('kos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- SECTION 1 : Informasi Umum --}}
        <div class="frm-section">
            <div class="sec-label"><i class="fas fa-info-circle"></i> Informasi Umum</div>

            <div class="frm-grid-2" style="margin-bottom:16px">
                <div class="frm-group">
                    <label class="frm-label">Nama Kos <span class="req">*</span></label>
                    <input type="text" name="nama" class="frm-input" placeholder="Contoh: Kos Melati" required>
                </div>
                <div class="frm-group">
                    <label class="frm-label">Kontak Pemilik <span class="opt">(opsional)</span></label>
                    <input type="text" name="kontak_pemilik" class="frm-input" placeholder="0812-xxxx-xxxx">
                </div>
            </div>

            <div class="frm-group" style="margin-bottom:16px">
                <label class="frm-label">Alamat Lengkap <span class="req">*</span></label>
                <textarea name="alamat" class="frm-textarea" rows="3"
                          placeholder="Jl. Margonda Raya No. 123, Depok" required></textarea>
            </div>

            <div class="frm-grid-2">
                <div class="frm-group">
                    <label class="frm-label">Jenis Kos</label>
                    <select name="jenis_kos" class="frm-select">
                        <option value="campur">Campur (Putra &amp; Putri)</option>
                        <option value="putra">Putra</option>
                        <option value="putri">Putri</option>
                    </select>
                </div>
                <div class="frm-group">
                    <label class="frm-label">Kampus Tujuan <span class="opt">(opsional)</span></label>
                    <select name="kampus_tujuan" class="frm-select">
                        <option value="">— Pilih Kampus —</option>
                        @foreach(\DB::table('kampus')->get() as $kampus)
                            <option value="{{ $kampus->nama }}">{{ $kampus->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- SECTION 2 : Koordinat / GPS --}}
        <div class="frm-section">
            <div class="sec-label"><i class="fas fa-map-marker-alt"></i> Koordinat Lokasi</div>

            <div class="gps-row">
                <div class="frm-group">
                    <label class="frm-label">Latitude <span class="opt">(opsional)</span></label>
                    <input type="text" name="latitude" id="latitude" class="frm-input" placeholder="-6.394567">
                </div>
                <div class="frm-group">
                    <label class="frm-label">Longitude <span class="opt">(opsional)</span></label>
                    <input type="text" name="longitude" id="longitude" class="frm-input" placeholder="106.823456">
                </div>
                <div class="frm-group">
                    <label class="frm-label">&nbsp;</label>
                    <button type="button" id="detectLocationBtn" class="btn-gps">
                        <i class="fas fa-location-arrow"></i> Gunakan GPS
                    </button>
                </div>
            </div>
            <div id="locationStatus"></div>
        </div>

        {{-- SECTION 3 : Data Numerik --}}
        <div class="frm-section">
            <div class="sec-label"><i class="fas fa-calculator"></i> Data Numerik</div>

            <div class="frm-grid-3">
                <div class="frm-group">
                    <label class="frm-label">Harga Sewa / Bulan (Rp) <span class="req">*</span></label>
                    <input type="number" name="harga_sewa" class="frm-input" placeholder="500000" required>
                </div>
                <div class="frm-group">
                    <label class="frm-label">Jarak ke Kampus (km) <span class="req">*</span></label>
                    <input type="number" step="0.1" name="jarak_kampus" class="frm-input" placeholder="1.5" required>
                    <p class="frm-hint">Sesuaikan jika kampus berubah.</p>
                </div>
                <div class="frm-group">
                    <label class="frm-label">Ukuran Kamar (m²) <span class="req">*</span></label>
                    <input type="number" step="0.1" name="ukuran_kamar" class="frm-input" placeholder="12" required>
                </div>
            </div>
        </div>

        {{-- SECTION 4 : Sub-Kriteria --}}
        <div class="frm-section">
            <div class="sec-label"><i class="fas fa-sliders-h"></i> Data Kriteria WASPAS</div>
            <div class="sec-hint">
                <i class="fas fa-info-circle" style="margin-right:5px;color:var(--pri)"></i>
                Centang sub-kriteria yang tersedia di kos ini. Skor dihitung otomatis berdasarkan poin yang dipilih (maks. 10).
            </div>

            <div class="frm-grid-2">

                {{-- ── FASILITAS ── --}}
                <div class="frm-group">
                    <div class="sub-block">
                        <div class="sub-block-header">
                            <span class="sub-block-title">
                                <i class="fas fa-couch"></i> Fasilitas
                            </span>
                            <div class="sub-progress-wrap">
                                <div class="sub-progress-bar">
                                    <div class="sub-progress-fill" id="bar-fasilitas"></div>
                                </div>
                                <span class="sub-score-badge" id="badge-fasilitas">0 / 10</span>
                            </div>
                        </div>
                        <div class="sub-check-list" id="list-fasilitas">
                            @foreach(\App\Models\SubKriteria::where('kriteria_nama', 'Fasilitas')->get() as $sub)
                            <label class="sub-check-item">
                                <input type="checkbox" name="sub_kriteria[]"
                                       value="{{ $sub->id }}"
                                       data-poin="{{ $sub->poin }}"
                                       data-group="fasilitas">
                                <span class="sub-check-box"><i class="fas fa-check"></i></span>
                                <span class="sub-check-text">
                                    <span class="sub-check-name">{{ $sub->nama }}</span>
                                    <span class="sub-check-poin">+{{ $sub->poin }} poin</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                        <input type="hidden" name="fasilitas_score" id="fasilitas_score" value="0">
                    </div>
                </div>

                {{-- ── KEAMANAN ── --}}
                <div class="frm-group">
                    <div class="sub-block">
                        <div class="sub-block-header">
                            <span class="sub-block-title">
                                <i class="fas fa-shield-alt"></i> Keamanan
                            </span>
                            <div class="sub-progress-wrap">
                                <div class="sub-progress-bar">
                                    <div class="sub-progress-fill" id="bar-keamanan"></div>
                                </div>
                                <span class="sub-score-badge" id="badge-keamanan">0 / 10</span>
                            </div>
                        </div>
                        <div class="sub-check-list" id="list-keamanan">
                            @foreach(\App\Models\SubKriteria::where('kriteria_nama', 'Keamanan')->get() as $sub)
                            <label class="sub-check-item">
                                <input type="checkbox" name="sub_kriteria[]"
                                       value="{{ $sub->id }}"
                                       data-poin="{{ $sub->poin }}"
                                       data-group="keamanan">
                                <span class="sub-check-box"><i class="fas fa-check"></i></span>
                                <span class="sub-check-text">
                                    <span class="sub-check-name">{{ $sub->nama }}</span>
                                    <span class="sub-check-poin">+{{ $sub->poin }} poin</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                        <input type="hidden" name="keamanan_score" id="keamanan_score" value="0">
                    </div>
                </div>

                {{-- ── WIFI ── --}}
                <div class="frm-group">
                    <div class="sub-block">
                        <div class="sub-block-header">
                            <span class="sub-block-title">
                                <i class="fas fa-wifi"></i> WiFi
                            </span>
                            <div class="sub-progress-wrap">
                                <div class="sub-progress-bar">
                                    <div class="sub-progress-fill" id="bar-wifi"></div>
                                </div>
                                <span class="sub-score-badge" id="badge-wifi">0 / 10</span>
                            </div>
                        </div>
                        <div class="sub-check-list" id="list-wifi">
                            @foreach(\App\Models\SubKriteria::where('kriteria_nama', 'WiFi')->get() as $sub)
                            <label class="sub-check-item">
                                <input type="checkbox" name="sub_kriteria[]"
                                       value="{{ $sub->id }}"
                                       data-poin="{{ $sub->poin }}"
                                       data-group="wifi">
                                <span class="sub-check-box"><i class="fas fa-check"></i></span>
                                <span class="sub-check-text">
                                    <span class="sub-check-name">{{ $sub->nama }}</span>
                                    <span class="sub-check-poin">+{{ $sub->poin }} poin</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                        <input type="hidden" name="wifi_score" id="wifi_score" value="0">
                    </div>
                </div>

                {{-- ── FLEKSIBILITAS ── --}}
                <div class="frm-group">
                    <div class="sub-block">
                        <div class="sub-block-header">
                            <span class="sub-block-title">
                                <i class="fas fa-door-open"></i> Fleksibilitas
                            </span>
                            <div class="sub-progress-wrap">
                                <div class="sub-progress-bar">
                                    <div class="sub-progress-fill" id="bar-fleksibilitas"></div>
                                </div>
                                <span class="sub-score-badge" id="badge-fleksibilitas">0 / 10</span>
                            </div>
                        </div>
                        <div class="sub-check-list" id="list-fleksibilitas">
                            @foreach(\App\Models\SubKriteria::where('kriteria_nama', 'Fleksibilitas')->get() as $sub)
                            <label class="sub-check-item">
                                <input type="checkbox" name="sub_kriteria[]"
                                       value="{{ $sub->id }}"
                                       data-poin="{{ $sub->poin }}"
                                       data-group="fleksibilitas">
                                <span class="sub-check-box"><i class="fas fa-check"></i></span>
                                <span class="sub-check-text">
                                    <span class="sub-check-name">{{ $sub->nama }}</span>
                                    <span class="sub-check-poin">+{{ $sub->poin }} poin</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                        <input type="hidden" name="fleksibilitas_score" id="fleksibilitas_score" value="0">
                    </div>
                </div>

            </div>{{-- /frm-grid-2 --}}
        </div>

        {{-- SECTION 5 : Deskripsi & Foto --}}
        <div class="frm-section">
            <div class="sec-label"><i class="fas fa-image"></i> Deskripsi &amp; Foto</div>

            <div class="frm-group" style="margin-bottom:16px">
                <label class="frm-label">Deskripsi <span class="opt">(opsional)</span></label>
                <textarea name="deskripsi" class="frm-textarea" rows="2"
                          placeholder="Dekat kampus, lingkungan nyaman..."></textarea>
            </div>

            <div class="frm-group">
                <label class="frm-label">Foto Kos <span class="opt">(opsional)</span></label>
                <label class="file-upload-label" for="fileInput">
                    <div class="fu-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                    <div class="fu-text">
                        <p id="fileLabel">Klik untuk unggah foto</p>
                        <span>JPG, PNG, WEBP — Maks. 2MB</span>
                    </div>
                </label>
                <input type="file" name="image_path" id="fileInput"
                       accept="image/jpeg,image/png,image/webp">
                <div id="fileName"></div>
            </div>
        </div>

        {{-- SUBMIT --}}
        <div class="frm-submit">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Simpan Kos
            </button>
            <a href="{{ route('kos.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>

    </form>
</div>

@push('scripts')
<script>
$(function () {

    /* ── Checkbox sub-kriteria ── */
    var groups = ['fasilitas', 'keamanan', 'wifi', 'fleksibilitas'];

    function hitungGroup(group) {
        var total = 0;
        $('[data-group="' + group + '"]:checked').each(function () {
            total += parseFloat($(this).data('poin')) || 0;
        });
        total = Math.min(total, 10);

        var pct = (total / 10 * 100).toFixed(1);
        $('#' + group + '_score').val(total.toFixed(1));
        $('#bar-' + group).css('width', pct + '%');

        var $badge = $('#badge-' + group);
        $badge.text(total.toFixed(1) + ' / 10');
        if (total >= 10) {
            $badge.addClass('full');
        } else {
            $badge.removeClass('full');
        }
    }

    // Toggle visual class + trigger hitung
    $(document).on('change', 'input[type="checkbox"][data-group]', function () {
        var $label = $(this).closest('.sub-check-item');
        if ($(this).is(':checked')) {
            $label.addClass('checked');
        } else {
            $label.removeClass('checked');
        }
        hitungGroup($(this).data('group'));
    });

    // Init semua group
    groups.forEach(function (g) { hitungGroup(g); });

    /* ── GPS Detect ── */
    document.getElementById('detectLocationBtn').addEventListener('click', function () {
        var btn = this;
        if (!navigator.geolocation) {
            document.getElementById('locationStatus').innerHTML =
                '<span class="loc-err"><i class="fas fa-times-circle"></i> Geolocation tidak didukung browser Anda.</span>';
            return;
        }
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendeteksi...';
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                document.getElementById('latitude').value  = pos.coords.latitude;
                document.getElementById('longitude').value = pos.coords.longitude;
                document.getElementById('locationStatus').innerHTML =
                    '<span class="loc-ok"><i class="fas fa-check-circle"></i> Lokasi berhasil didapatkan.</span>';
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-arrow"></i> Gunakan GPS';
            },
            function (err) {
                var msg = 'Gagal mendapatkan lokasi. ';
                if (err.code === err.PERMISSION_DENIED)    msg += 'Izin lokasi ditolak.';
                if (err.code === err.POSITION_UNAVAILABLE) msg += 'Lokasi tidak tersedia.';
                if (err.code === err.TIMEOUT)              msg += 'Waktu permintaan habis.';
                document.getElementById('locationStatus').innerHTML =
                    '<span class="loc-err"><i class="fas fa-times-circle"></i> ' + msg + '</span>';
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-arrow"></i> Gunakan GPS';
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    });

    /* ── File Upload Label ── */
    document.getElementById('fileInput').addEventListener('change', function () {
        var name = this.files[0] ? this.files[0].name : '';
        document.getElementById('fileLabel').textContent = name ? 'Foto dipilih' : 'Klik untuk unggah foto';
        document.getElementById('fileName').textContent  = name ? '✓ ' + name : '';
    });

});
</script>
@endpush

@stop