@extends('layouts.app')
@section('page_title', 'Edit Data Kos')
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

  /* ── Form Card ── */
  .form-card {
    background: #fff; border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden; margin-bottom: 1.25rem;
  }
  .form-section-header {
    padding: 0.8rem 1.4rem;
    border-bottom: 1.5px solid #f1f5f9;
    display: flex; align-items: center; gap: 8px;
  }
  .fs-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem; flex-shrink: 0;
  }
  .fsi-amber  { background: #fef3c7; color: #d97706; }
  .fsi-blue   { background: #dbeafe; color: #1d4ed8; }
  .fsi-purple { background: #ede9fe; color: #7c3aed; }
  .fsi-green  { background: #dcfce7; color: #15803d; }
  .form-section-title {
    font-size: 0.88rem; font-weight: 700; color: #1e293b; margin: 0;
  }
  .form-section-body { padding: 1.3rem 1.4rem; }

  /* ── Form Controls ── */
  .field-group { margin-bottom: 1.1rem; }
  .field-label {
    display: block;
    font-size: 0.73rem; font-weight: 700;
    color: #64748b; text-transform: uppercase;
    letter-spacing: 0.06em; margin-bottom: 6px;
  }
  .field-label .req { color: #f87171; margin-left: 2px; }

  .f-input, .f-select, .f-textarea {
    width: 100%; height: 38px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.85rem; color: #1e293b;
    padding: 0 12px;
    background: #f8fafc;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
  }
  .f-textarea {
    height: auto; padding: 10px 12px;
    resize: vertical; line-height: 1.6;
  }
  .f-input:focus, .f-select:focus, .f-textarea:focus {
    border-color: #fbbf24;
    box-shadow: 0 0 0 3px rgba(251,191,36,0.13);
    background: #fff;
  }
  .f-input[readonly] {
    background: #f1f5f9; color: #94a3b8; cursor: not-allowed;
  }
  .f-input[readonly]:focus {
    border-color: #e2e8f0; box-shadow: none;
  }
  .f-select { appearance: none; -webkit-appearance: none; cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2394a3b8' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center;
    padding-right: 34px;
  }

  /* ── Score Sliders ── */
  .score-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 1rem;
  }
  .score-item { }
  .score-val-display {
    display: flex; align-items: baseline; gap: 4px;
    margin-bottom: 6px;
  }
  .score-num {
    font-size: 1.6rem; font-weight: 800; line-height: 1;
    transition: color 0.25s ease;
  }
  .score-denom { font-size: 0.75rem; color: #94a3b8; font-weight: 600; }

  input[type="range"].score-slider {
    -webkit-appearance: none;
    width: 100%; height: 6px;
    border-radius: 99px;
    outline: none; cursor: pointer;
    transition: background 0.25s ease;
  }
  input[type="range"].score-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px; height: 18px; border-radius: 50%;
    border: 2.5px solid #fff;
    box-shadow: 0 1px 6px rgba(0,0,0,0.2);
    cursor: grab; transition: transform 0.2s ease;
  }
  input[type="range"].score-slider::-webkit-slider-thumb:active { transform: scale(1.2); cursor: grabbing; }
  input[type="range"].score-slider::-moz-range-thumb {
    width: 18px; height: 18px; border-radius: 50%;
    border: 2.5px solid #fff; cursor: grab;
  }

  /* ── Koordinat Input Group ── */
  .input-with-btn {
    display: flex; align-items: center; gap: 8px;
  }
  .input-with-btn .f-input { flex: 1; }

  /* ── Location Status ── */
  .location-status {
    font-size: 0.75rem; margin-top: 5px;
    min-height: 18px; transition: color 0.3s ease;
    display: flex; align-items: center; gap: 5px;
  }

  /* ── Image Preview ── */
  .img-preview-wrap {
    margin-top: 10px; display: inline-block;
  }
  .img-preview-wrap img {
    width: 160px; height: 110px;
    object-fit: cover;
    border-radius: 10px;
    border: 1.5px solid #e2e8f0;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .img-preview-wrap img:hover {
    transform: scale(1.04);
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
  }
  .img-label {
    font-size: 0.68rem; color: #94a3b8; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.05em;
    margin-top: 5px; display: block;
  }

  /* ── File Upload ── */
  .file-upload-wrap {
    border: 1.5px dashed #e2e8f0;
    border-radius: 10px;
    padding: 0.8rem 1rem;
    background: #f8fafc;
    cursor: pointer;
    transition: border-color 0.25s ease, background 0.25s ease;
  }
  .file-upload-wrap:hover { border-color: #fbbf24; background: #fffbeb; }
  .file-upload-wrap input[type="file"] {
    width: 100%; font-size: 0.82rem; color: #475569; cursor: pointer;
    background: transparent; border: none; outline: none;
  }

  /* ── Divider ── */
  .form-divider {
    border: none; border-top: 1.5px solid #f1f5f9;
    margin: 0.25rem 0 1.1rem;
  }

  /* ── Buttons ── */
  .btn-modern {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.84rem; font-weight: 700;
    padding: 10px 22px; border-radius: 11px;
    border: none; cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none; letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,0.14); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-amber       { background: linear-gradient(135deg, #fbbf24, #d97706); color: #fff; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
  .btn-info-sm {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.75rem; font-weight: 700;
    padding: 0 14px; height: 38px; border-radius: 10px;
    border: none; cursor: pointer; white-space: nowrap;
    background: linear-gradient(135deg, #38bdf8, #0284c7);
    color: #fff;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    flex-shrink: 0;
  }
  .btn-info-sm:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(2,132,199,0.3); }
</style>

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-edit"></i></div>
  <div>
    <h4>Edit Data Kos</h4>
    <p>Perbarui informasi dan kriteria untuk <strong>{{ $kos->nama }}</strong>.</p>
  </div>
</div>

<form action="{{ route('kos.update', $kos->id) }}" method="POST" enctype="multipart/form-data" id="editKosForm">
  @csrf
  @method('PUT')

  {{-- ── Section 1: Informasi Umum ── --}}
  <div class="form-card">
    <div class="form-section-header">
      <span class="fs-icon fsi-amber"><i class="fas fa-home"></i></span>
      <h5 class="form-section-title">Informasi Umum</h5>
    </div>
    <div class="form-section-body">

      <div class="row g-3">
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Nama Kos <span class="req">*</span></label>
            <input type="text" name="nama" class="f-input"
                   value="{{ old('nama', $kos->nama) }}" required
                   placeholder="Contoh: Kos Melati Indah">
          </div>
        </div>
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Kontak Pemilik</label>
            <input type="text" name="kontak_pemilik" class="f-input"
                   value="{{ old('kontak_pemilik', $kos->kontak_pemilik) }}"
                   placeholder="Nomor HP / WhatsApp">
          </div>
        </div>
      </div>

      <div class="field-group">
        <label class="field-label">Alamat Lengkap <span class="req">*</span></label>
        <textarea name="alamat" class="f-textarea" rows="3" required
                  placeholder="Masukkan alamat lengkap kos...">{{ old('alamat', $kos->alamat) }}</textarea>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Jenis Kos</label>
            <select name="jenis_kos" class="f-select">
              <option value="campur" {{ old('jenis_kos', $kos->jenis_kos) == 'campur' ? 'selected' : '' }}>Campur (Putra & Putri)</option>
              <option value="putra"  {{ old('jenis_kos', $kos->jenis_kos) == 'putra'  ? 'selected' : '' }}>Putra</option>
              <option value="putri"  {{ old('jenis_kos', $kos->jenis_kos) == 'putri'  ? 'selected' : '' }}>Putri</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Kampus Tujuan</label>
            <select name="kampus_tujuan" class="f-select">
              <option value="">— Pilih Kampus —</option>
              @foreach(\DB::table('kampus')->get() as $kampus)
                <option value="{{ $kampus->nama }}"
                  {{ old('kampus_tujuan', $kos->kampus_tujuan) == $kampus->nama ? 'selected' : '' }}>
                  {{ $kampus->nama }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- ── Section 2: Koordinat ── --}}
  <div class="form-card">
    <div class="form-section-header">
      <span class="fs-icon fsi-blue"><i class="fas fa-map-marker-alt"></i></span>
      <h5 class="form-section-title">Koordinat Lokasi</h5>
    </div>
    <div class="form-section-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Latitude</label>
            <div class="input-with-btn">
              <input type="text" name="latitude" id="latitude" class="f-input"
                     value="{{ old('latitude', $kos->latitude) }}" readonly
                     placeholder="Akan terisi otomatis">
              <button type="button" id="detectLocationBtn" class="btn-info-sm">
                <i class="fas fa-location-arrow"></i> Deteksi
              </button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="field-group">
            <label class="field-label">Longitude</label>
            <input type="text" name="longitude" id="longitude" class="f-input"
                   value="{{ old('longitude', $kos->longitude) }}" readonly
                   placeholder="Akan terisi otomatis">
          </div>
        </div>
      </div>
      <div class="location-status text-muted" id="locationStatus"></div>
    </div>
  </div>

  {{-- ── Section 3: Data Kriteria ── --}}
  <div class="form-card">
    <div class="form-section-header">
      <span class="fs-icon fsi-purple"><i class="fas fa-sliders-h"></i></span>
      <h5 class="form-section-title">Data Kriteria</h5>
    </div>
    <div class="form-section-body">

      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <div class="field-group">
            <label class="field-label">Harga Sewa / Bulan (Rp) <span class="req">*</span></label>
            <input type="number" name="harga_sewa" class="f-input"
                   value="{{ old('harga_sewa', $kos->harga_sewa) }}"
                   placeholder="Contoh: 1500000" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="field-group">
            <label class="field-label">Jarak ke Kampus (km) <span class="req">*</span></label>
            <input type="number" step="0.1" name="jarak_kampus" class="f-input"
                   value="{{ old('jarak_kampus', $kos->jarak_kampus) }}"
                   placeholder="Contoh: 1.5" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="field-group">
            <label class="field-label">Ukuran Kamar (m²) <span class="req">*</span></label>
            <input type="number" step="0.1" name="ukuran_kamar" class="f-input"
                   value="{{ old('ukuran_kamar', $kos->ukuran_kamar) }}"
                   placeholder="Contoh: 12" required>
          </div>
        </div>
      </div>

      <hr class="form-divider">

      {{-- Score Sliders --}}
      <div class="score-grid">

        @php
          $scores = [
            ['name' => 'fasilitas_score',    'label' => 'Fasilitas',    'color' => '#4f8ef7', 'bg' => 'rgba(79,142,247,0.15)'],
            ['name' => 'keamanan_score',     'label' => 'Keamanan',     'color' => '#34d399', 'bg' => 'rgba(52,211,153,0.15)'],
            ['name' => 'wifi_score',         'label' => 'WiFi',         'color' => '#a78bfa', 'bg' => 'rgba(167,139,250,0.15)'],
            ['name' => 'fleksibilitas_score','label' => 'Fleksibilitas','color' => '#fbbf24', 'bg' => 'rgba(251,191,36,0.15)'],
          ];
        @endphp

        @foreach($scores as $sc)
        @php $val = old($sc['name'], $kos->{$sc['name']}); @endphp
        <div class="score-item">
          <label class="field-label">{{ $sc['label'] }}</label>
          <div class="score-val-display">
            <span class="score-num" id="num-{{ $sc['name'] }}" style="color:{{ $sc['color'] }};">{{ $val }}</span>
            <span class="score-denom">/10</span>
          </div>
          <input type="range"
                 class="score-slider"
                 name="{{ $sc['name'] }}"
                 id="slider-{{ $sc['name'] }}"
                 min="1" max="10" step="1"
                 value="{{ $val }}"
                 data-color="{{ $sc['color'] }}"
                 data-bg="{{ $sc['bg'] }}"
                 data-field="{{ $sc['name'] }}"
                 style="
                   background: linear-gradient(to right, {{ $sc['color'] }} 0%, {{ $sc['color'] }} {{ ($val - 1) / 9 * 100 }}%, #e2e8f0 {{ ($val - 1) / 9 * 100 }}%, #e2e8f0 100%);
                 ">
        </div>
        @endforeach

      </div>
    </div>
  </div>

  {{-- ── Section 4: Deskripsi & Foto ── --}}
  <div class="form-card">
    <div class="form-section-header">
      <span class="fs-icon fsi-green"><i class="fas fa-image"></i></span>
      <h5 class="form-section-title">Deskripsi & Foto</h5>
    </div>
    <div class="form-section-body">

      <div class="field-group">
        <label class="field-label">Deskripsi</label>
        <textarea name="deskripsi" class="f-textarea" rows="3"
                  placeholder="Deskripsikan keunggulan kos ini...">{{ old('deskripsi', $kos->deskripsi) }}</textarea>
      </div>

      <div class="field-group">
        <label class="field-label">Foto Kos Baru <span style="color:#94a3b8; text-transform:none; font-weight:500;">(opsional)</span></label>
        <div class="file-upload-wrap">
          <input type="file" name="image_path" accept="image/*">
        </div>
        @if($kos->image_path)
          <div class="img-preview-wrap">
            <img src="{{ asset('storage/' . $kos->image_path) }}" alt="Foto {{ $kos->nama }}">
            <span class="img-label">Foto saat ini</span>
          </div>
        @endif
      </div>

    </div>
  </div>

  {{-- ── Form Actions ── --}}
  <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:1.5rem;">
    <button type="submit" class="btn-modern btn-amber">
      <i class="fas fa-save"></i> Simpan Perubahan
    </button>
    <a href="{{ route('kos.index') }}" class="btn-modern btn-secondary-m">
      <i class="fas fa-times"></i> Batal
    </a>
  </div>

</form>

@push('scripts')
<script>
$(function () {

  /* ── Score Sliders ── */
  function updateSlider(el) {
    var $el   = $(el);
    var val   = parseInt($el.val());
    var field = $el.data('field');
    var color = $el.data('color');
    var pct   = ((val - 1) / 9 * 100).toFixed(1);

    $('#num-' + field).text(val);
    $el.css('background',
      'linear-gradient(to right, ' + color + ' 0%, ' + color + ' ' + pct + '%, #e2e8f0 ' + pct + '%, #e2e8f0 100%)'
    );
    // Thumb color via pseudo — we update via CSS var workaround
    el.style.setProperty('--thumb-color', color);
  }

  $('.score-slider').each(function () { updateSlider(this); });
  $('.score-slider').on('input', function () { updateSlider(this); });

  /* ── Detect Location ── */
  $('#detectLocationBtn').on('click', function () {
    if (!navigator.geolocation) {
      $('#locationStatus').html('<i class="fas fa-times-circle" style="color:#f87171;"></i> Geolocation tidak didukung browser ini.').css('color','#f87171');
      return;
    }
    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mendeteksi...');
    $('#locationStatus').html('<i class="fas fa-circle-notch fa-spin" style="color:#38bdf8;"></i> Sedang mendeteksi lokasi...').css('color','#38bdf8');

    navigator.geolocation.getCurrentPosition(
      function (pos) {
        var lat = pos.coords.latitude.toFixed(7);
        var lng = pos.coords.longitude.toFixed(7);
        $('#latitude').val(lat);
        $('#longitude').val(lng);
        $('#locationStatus').html('<i class="fas fa-check-circle" style="color:#34d399;"></i> Lokasi berhasil dideteksi: ' + lat + ', ' + lng).css('color','#15803d');
        $btn.prop('disabled', false).html('<i class="fas fa-location-arrow"></i> Deteksi');
      },
      function (err) {
        $('#locationStatus').html('<i class="fas fa-exclamation-circle" style="color:#f87171;"></i> Gagal: ' + err.message).css('color','#dc2626');
        $btn.prop('disabled', false).html('<i class="fas fa-location-arrow"></i> Deteksi');
      },
      { enableHighAccuracy: true, timeout: 10000 }
    );
  });

});
</script>
@endpush

@stop