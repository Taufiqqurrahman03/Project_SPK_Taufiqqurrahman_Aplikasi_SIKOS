@extends('layouts.app')
@section('page_title', 'Data Kos')
@section('main_content')

<style>
  body { background: #f4f6fb; }

  .action-bar {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    padding: 1rem 1.4rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.75rem;
  }

  .btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 7px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease;
    text-decoration: none;
    letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.13); opacity: 0.93; text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-primary-m   { background: #4f8ef7; color: #fff; }
  .btn-success-m   { background: #34d399; color: #065f46; }
  .btn-info-m      { background: #38bdf8; color: #0c4a6e; }
  .btn-warning-m   { background: #fbbf24; color: #78350f; }
  .btn-danger-m    { background: #f87171; color: #7f1d1d; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
  .btn-outline-success-m {
    background: transparent;
    color: #059669;
    border: 1.5px solid #34d399;
  }
  .btn-outline-success-m:hover { background: #f0fdf4; }

  .filter-form {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  .filter-form .form-control-m {
    height: 36px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.82rem;
    padding: 0 12px;
    color: #334155;
    background: #f8fafc;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
    outline: none;
  }
  .filter-form .form-control-m:focus {
    border-color: #4f8ef7;
    box-shadow: 0 0 0 3px rgba(79,142,247,0.12);
    background: #fff;
  }

  .alert-filter {
    background: #eff6ff;
    border-left: 4px solid #4f8ef7;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-size: 0.83rem;
    color: #1e40af;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .alert-location {
    background: #f0fdf4;
    border-left: 4px solid #34d399;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-size: 0.83rem;
    color: #065f46;
    margin-bottom: 1rem;
    display: flex;
    align-items: flex-start;
    gap: 8px;
  }

  .main-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: box-shadow 0.3s ease;
  }
  .main-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }

  .kos-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 0.84rem;
  }
  .kos-table thead th {
    background: #f8fafc;
    color: #94a3b8;
    font-size: 0.70rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    padding: 0.65rem 0.9rem;
    border-bottom: 1.5px solid #e8edf5;
    white-space: nowrap;
  }
  .kos-table tbody tr { transition: background 0.2s ease; }
  .kos-table tbody tr:hover { background: #f4f8ff; }
  .kos-table tbody td {
    padding: 0.7rem 0.9rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    white-space: nowrap;
  }
  .kos-table tbody tr:last-child td { border-bottom: none; }

  .score-badge {
    display: inline-block;
    font-size: 0.73rem;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 20px;
    min-width: 38px;
    text-align: center;
  }
  .score-high { background: #f0fdf4; color: #15803d; }
  .score-mid  { background: #fefce8; color: #a16207; }
  .score-low  { background: #fef2f2; color: #b91c1c; }

  .price-tag {
    display: inline-block;
    background: #eef2ff;
    color: #4338ca;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 8px;
    white-space: nowrap;
  }

  /* ── Jenis Badge ── */
  .jenis-badge {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 20px;
    text-transform: capitalize;
  }
  .jenis-putra  { background: #eff6ff; color: #1d4ed8; }
  .jenis-putri  { background: #fdf2f8; color: #9d174d; }
  .jenis-campur { background: #f5f3ff; color: #6d28d9; }

  .dist-tag {
    display: inline-block;
    background: #f0fdf4;
    color: #15803d;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 8px;
  }

  .action-group { display: flex; gap: 5px; align-items: center; }

  .empty-state {
    padding: 3rem 1rem;
    text-align: center;
    color: #94a3b8;
    font-size: 0.9rem;
  }
  .empty-state i { font-size: 2.5rem; display: block; margin-bottom: 10px; color: #cbd5e1; }

  .modal-card {
    border-radius: 16px;
    overflow: hidden;
    border: none;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
  }
  .modal-card .modal-header {
    background: #fff;
    border-bottom: 1.5px solid #f1f5f9;
    padding: 1rem 1.4rem;
  }
  .modal-card .modal-header .modal-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
  }
  .modal-card .modal-body  { background: #fff; padding: 1.4rem; }
  .modal-card .modal-footer {
    background: #f8fafc;
    border-top: 1.5px solid #f1f5f9;
    padding: 0.8rem 1.4rem;
  }
  .form-label-m {
    font-size: 0.78rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 5px;
    display: block;
  }
  .form-control-upload {
    width: 100%;
    border: 1.5px dashed #cbd5e1;
    border-radius: 10px;
    padding: 0.6rem 0.9rem;
    font-size: 0.83rem;
    color: #475569;
    background: #f8fafc;
    transition: border-color 0.25s ease;
    outline: none;
  }
  .form-control-upload:focus { border-color: #4f8ef7; }
</style>

{{-- ── Action Bar ── --}}
<div class="action-bar">
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="{{ route('kos.create') }}" class="btn-modern btn-primary-m">
      <i class="fas fa-plus"></i> Tambah Kos
    </a>
    <button class="btn-modern btn-success-m" data-toggle="modal" data-target="#importModal">
      <i class="fas fa-upload"></i> Import Excel
    </button>
  </div>

  {{-- Filter Form --}}
  <form method="GET" action="{{ route('kos.index') }}" class="filter-form">

    {{-- Jenis Kos (BARU) --}}
    <select name="jenis_kos" class="form-control-m" style="min-width:130px;">
      <option value="">— Semua Jenis —</option>
      <option value="putra"  {{ request('jenis_kos') == 'putra'  ? 'selected' : '' }}>Putra</option>
      <option value="putri"  {{ request('jenis_kos') == 'putri'  ? 'selected' : '' }}>Putri</option>
      <option value="campur" {{ request('jenis_kos') == 'campur' ? 'selected' : '' }}>Campur</option>
    </select>

    {{-- Harga Range (BARU) --}}
    <select name="harga_range" class="form-control-m" style="min-width:155px;">
      <option value="">— Semua Harga —</option>
      <option value="murah"  {{ request('harga_range') == 'murah'  ? 'selected' : '' }}>Murah (&lt; 1,5jt)</option>
      <option value="sedang" {{ request('harga_range') == 'sedang' ? 'selected' : '' }}>Sedang (1,5jt–2,5jt)</option>
      <option value="mahal"  {{ request('harga_range') == 'mahal'  ? 'selected' : '' }}>Mahal (&gt; 2,5jt)</option>
    </select>

    {{-- Kampus --}}
    <select name="kampus_id" id="kampusSelect" class="form-control-m" style="min-width:160px;">
      <option value="">— Pilih Kampus —</option>
      @foreach($kampusList as $kampus)
        <option value="{{ $kampus->id }}" {{ request('kampus_id') == $kampus->id ? 'selected' : '' }}>
          {{ $kampus->nama }}
        </option>
      @endforeach
    </select>

    <button type="button" id="detectLocationBtn" class="btn-modern btn-info-m" title="Gunakan lokasi saya">
      <i class="fas fa-location-arrow"></i> Lokasi Saya
    </button>

    <input type="hidden" name="latitude"  id="latitudeInput"  value="{{ request('latitude') }}">
    <input type="hidden" name="longitude" id="longitudeInput" value="{{ request('longitude') }}">

    <input type="number" name="radius" class="form-control-m"
           placeholder="Radius (km)" value="{{ request('radius', 5) }}" style="width:110px;">

    <button type="submit" class="btn-modern btn-primary-m">
      <i class="fas fa-filter"></i> Filter
    </button>

    @if(request('kampus_id') || request('latitude') || request('jenis_kos') || request('harga_range'))
      <a href="{{ route('kos.index') }}" class="btn-modern btn-secondary-m">
        <i class="fas fa-times"></i> Reset
      </a>
    @endif
  </form>
</div>

{{-- ── Location / Filter Info ── --}}
<div id="locationInfo"></div>

@if(isset($centerLat) && isset($centerLng))
  <div class="alert-filter">
    <i class="fas fa-map-pin"></i>
    <span>
      Pusat:&nbsp;
      @if(request('kampus_id') && $selectedKampus)
        <strong>{{ $selectedKampus->nama }}</strong>
      @else
        <strong>Lokasi Anda</strong> ({{ request('latitude') }}, {{ request('longitude') }})
      @endif
      @if(request('radius') > 0)
        &nbsp;|&nbsp;Radius: <strong>{{ request('radius') }} km</strong>
      @endif
    </span>
  </div>
@endif

{{-- ── Main Table Card ── --}}
<div class="main-card">
  <div style="overflow-x:auto;">
    <table class="kos-table">
      <thead>
        <tr>
          <th style="width:42px;">No</th>
          <th>Nama Kos</th>
          <th>Jenis</th>
          <th>Alamat</th>
          <th>Harga</th>
          @if(isset($centerLat))<th>Jarak</th>@endif
          <th>Ukuran (m²)</th>
          <th>Fasilitas</th>
          <th>Keamanan</th>
          <th>WiFi</th>
          <th>Fleksibilitas</th>
          <th style="width:140px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @php $no = $kos->firstItem() ?? 1; @endphp
        @forelse($kos as $k)
        <tr>
          <td style="color:#94a3b8; font-weight:600;">{{ $no++ }}</td>
          <td style="font-weight:600; color:#1e293b;">{{ $k->nama }}</td>

          {{-- Jenis Badge --}}
          <td>
            @php $jenis = strtolower($k->jenis_kos ?? ''); @endphp
            <span class="jenis-badge
              {{ $jenis === 'putra'  ? 'jenis-putra'  : '' }}
              {{ $jenis === 'putri'  ? 'jenis-putri'  : '' }}
              {{ $jenis === 'campur' ? 'jenis-campur' : '' }}">
              {{ ucfirst($jenis ?: '—') }}
            </span>
          </td>

          <td style="color:#64748b; max-width:200px; white-space:normal; font-size:0.80rem;">{{ $k->alamat }}</td>
          <td><span class="price-tag">Rp {{ number_format($k->harga_sewa, 0, ',', '.') }}</span></td>

          @if(isset($centerLat))
            <td>
              @if($k->jarak ?? false)
                <span class="dist-tag">{{ $k->jarak }} km</span>
              @else
                <span style="color:#cbd5e1;">—</span>
              @endif
            </td>
          @endif

          <td style="text-align:center;">{{ $k->ukuran_kamar }}</td>

          <td style="text-align:center;">
            @php $s = $k->fasilitas_score; @endphp
            <span class="score-badge {{ $s>=7 ? 'score-high' : ($s>=4 ? 'score-mid' : 'score-low') }}">{{ $s }}/10</span>
          </td>
          <td style="text-align:center;">
            @php $s = $k->keamanan_score; @endphp
            <span class="score-badge {{ $s>=7 ? 'score-high' : ($s>=4 ? 'score-mid' : 'score-low') }}">{{ $s }}/10</span>
          </td>
          <td style="text-align:center;">
            @php $s = $k->wifi_score; @endphp
            <span class="score-badge {{ $s>=7 ? 'score-high' : ($s>=4 ? 'score-mid' : 'score-low') }}">{{ $s }}/10</span>
          </td>
          <td style="text-align:center;">
            @php $s = $k->fleksibilitas_score; @endphp
            <span class="score-badge {{ $s>=7 ? 'score-high' : ($s>=4 ? 'score-mid' : 'score-low') }}">{{ $s }}/10</span>
          </td>

          <td>
            <div class="action-group">
              <a href="{{ route('kos.show', $k->id) }}" class="btn-modern btn-info-m" style="padding:5px 10px; font-size:0.75rem;" title="Detail">
                <i class="fas fa-eye"></i>
              </a>
              <a href="{{ route('kos.edit', $k->id) }}" class="btn-modern btn-warning-m" style="padding:5px 10px; font-size:0.75rem;" title="Edit">
                <i class="fas fa-pen"></i>
              </a>
              <form action="{{ route('kos.destroy', $k->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="button"
                        class="btn-modern btn-danger-m"
                        style="padding:5px 10px; font-size:0.75rem;"
                        title="Hapus"
                        onclick="if(confirm('Yakin hapus kos ini?')) this.closest('form').submit()">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13">
            <div class="empty-state">
              <i class="fas fa-home"></i>
              Tidak ada data kos ditemukan.
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div style="padding: 0.9rem 1.2rem; border-top: 1.5px solid #f1f5f9;">
    {{ $kos->appends(request()->query())->links() }}
  </div>
</div>

{{-- Analyze Filtered Button --}}
@if(request('kampus_id') || request('latitude') || request('jenis_kos') || request('harga_range'))
  <a href="{{ route('analysis.index', request()->query()) }}" class="btn-modern btn-success-m mt-3" style="display:inline-flex;">
    <i class="fas fa-calculator"></i> Analisis Kos Terfilter
  </a>
@endif

{{-- ── Modal Import ── --}}
<div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content modal-card">
      <form action="{{ route('kos.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fas fa-file-excel me-2" style="color:#34d399;"></i>Import Data Kos dari Excel
          </h5>
          <button type="button" class="close" data-dismiss="modal"
                  style="background:none;border:none;font-size:1.2rem;color:#94a3b8;cursor:pointer;">&times;</button>
        </div>
        <div class="modal-body">
          <label class="form-label-m">File Excel (.xlsx, .xls)</label>
          <input type="file" name="file" class="form-control-upload" accept=".xlsx,.xls" required>
          <div style="margin-top:14px;">
            <a href="{{ route('kos.template') }}" class="btn-modern btn-outline-success-m" style="font-size:0.78rem;">
              <i class="fas fa-download"></i> Download Template Excel
            </a>
          </div>
        </div>
        <div class="modal-footer" style="justify-content:flex-end;">
          <button type="submit" class="btn-modern btn-primary-m">
            <i class="fas fa-upload"></i> Import Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@stop

@push('scripts')
<script>
$(document).ready(function () {

  $('#detectLocationBtn').on('click', function () {
    if (!navigator.geolocation) {
      alert('Geolocation tidak didukung oleh browser ini.');
      return;
    }
    var btn = $(this);
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mendeteksi...');

    navigator.geolocation.getCurrentPosition(
      function (pos) {
        var lat = pos.coords.latitude;
        var lng = pos.coords.longitude;
        $('#latitudeInput').val(lat);
        $('#longitudeInput').val(lng);
        $('#kampusSelect').val('');

        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
          .then(r => r.json())
          .then(data => {
            var addr = data.display_name || 'Alamat tidak ditemukan';
            $('#locationInfo').html(
              '<div class="alert-location">' +
              '<i class="fas fa-map-marker-alt" style="margin-top:2px;flex-shrink:0;"></i>' +
              '<div><strong>Lokasi Terdeteksi:</strong><br>' + addr + '</div>' +
              '</div>'
            );
          })
          .catch(() => {
            $('#locationInfo').html(
              '<div class="alert-filter"><i class="fas fa-check-circle"></i> Lokasi berhasil didapat, tapi alamat tidak dapat ditampilkan.</div>'
            );
          })
          .finally(() => {
            btn.prop('disabled', false).html('<i class="fas fa-location-arrow"></i> Lokasi Saya');
          });
      },
      function (err) {
        alert('Gagal mendapatkan lokasi: ' + err.message);
        btn.prop('disabled', false).html('<i class="fas fa-location-arrow"></i> Lokasi Saya');
      },
      { enableHighAccuracy: true, timeout: 10000 }
    );
  });

  $('#kampusSelect').on('change', function () {
    if ($(this).val() !== '') {
      $('#latitudeInput').val('');
      $('#longitudeInput').val('');
      $('#locationInfo').html('');
    }
  });

});
</script>
@endpush