@extends('layouts.app')
@section('page_title', 'Pengaturan Kriteria & Bobot')
@section('main_content')

<style>
  body { background: #f4f6fb; }

  .page-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.25rem;
  }
  .page-header .page-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #4f8ef7, #2563eb);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem;
    flex-shrink: 0;
  }
  .page-header h4 {
    font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0;
  }
  .page-header p {
    font-size: 0.78rem; color: #94a3b8; margin: 0;
  }

  .main-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: box-shadow 0.3s ease;
  }
  .main-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }

  .card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.3rem;
    border-bottom: 1.5px solid #f1f5f9;
  }
  .card-top-title {
    font-size: 0.88rem; font-weight: 700; color: #1e293b; margin: 0;
  }

  /* ── Table ── */
  .kriteria-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
  }
  .kriteria-table thead th {
    background: #f8fafc;
    color: #94a3b8;
    font-size: 0.70rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    padding: 0.7rem 1.1rem;
    border-bottom: 1.5px solid #e8edf5;
    white-space: nowrap;
  }
  .kriteria-table tbody tr { transition: background 0.2s ease; }
  .kriteria-table tbody tr:hover { background: #f4f8ff; }
  .kriteria-table tbody td {
    padding: 0.85rem 1.1rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    font-size: 0.86rem;
  }
  .kriteria-table tbody tr:last-child td { border-bottom: none; }

  .row-number {
    font-size: 0.78rem; font-weight: 700;
    color: #cbd5e1; text-align: center;
  }
  .kriteria-name { font-weight: 700; color: #1e293b; font-size: 0.88rem; }

  .type-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.72rem; font-weight: 700;
    padding: 3px 11px; border-radius: 20px;
    letter-spacing: 0.04em; text-transform: uppercase;
  }
  .type-benefit { background: #f0fdf4; color: #15803d; }
  .type-cost    { background: #fef2f2; color: #b91c1c; }

  .satuan-badge {
    display: inline-block;
    background: #f1f5f9; color: #475569;
    font-size: 0.73rem; font-weight: 600;
    padding: 2px 10px; border-radius: 8px;
    font-family: 'Courier New', monospace;
  }

  /* ── Slider Bobot ── */
  .bobot-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .bobot-slider {
    flex: 1;
    -webkit-appearance: none;
    appearance: none;
    height: 6px;
    border-radius: 99px;
    background: #e2e8f0;
    outline: none;
    cursor: pointer;
    transition: background 0.2s;
    min-width: 80px;
  }
  .bobot-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #4f8ef7;
    border: 2px solid #fff;
    box-shadow: 0 1px 6px rgba(79,142,247,0.35);
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }
  .bobot-slider::-webkit-slider-thumb:hover {
    transform: scale(1.2);
    box-shadow: 0 2px 10px rgba(79,142,247,0.45);
  }
  .bobot-slider::-moz-range-thumb {
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #4f8ef7;
    border: 2px solid #fff;
    box-shadow: 0 1px 6px rgba(79,142,247,0.35);
    cursor: pointer;
  }

  /* ── Bobot Value Badge ── */
  .bobot-val {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 52px;
    height: 28px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 0.80rem;
    font-weight: 700;
    border-radius: 8px;
    padding: 0 8px;
    transition: background 0.2s, color 0.2s;
    white-space: nowrap;
  }

  /* ── Mini bar under slider ── */
  .bobot-bar-wrap {
    display: none; /* slider sudah jadi bar sendiri */
  }

  /* ── Action Buttons ── */
  .action-wrap { display: flex; align-items: center; gap: 6px; }
  .btn-action {
    display: inline-flex; align-items: center; justify-content: center;
    width: 32px; height: 32px;
    border-radius: 8px; border: none;
    cursor: pointer; font-size: 0.78rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    text-decoration: none;
  }
  .btn-action:hover { transform: translateY(-1px); box-shadow: 0 3px 10px rgba(0,0,0,0.12); text-decoration: none; }
  .btn-action:active { transform: scale(0.96); }
  .btn-edit   { background: #fef9c3; color: #a16207; }
  .btn-delete { background: #fef2f2; color: #b91c1c; }

  /* ── Total Row ── */
  .total-row td {
    background: #f8fafc !important;
    border-top: 1.5px solid #e8edf5 !important;
    border-bottom: none !important;
    padding: 0.9rem 1.1rem !important;
  }
  .total-label {
    font-size: 0.82rem; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.06em; text-align: right;
  }
  .total-display { display: inline-flex; align-items: center; gap: 8px; }
  .total-number {
    font-size: 1.5rem; font-weight: 800; line-height: 1;
    transition: color 0.3s ease;
  }
  .total-number.ok    { color: #15803d; }
  .total-number.error { color: #dc2626; }
  .total-hint {
    font-size: 0.73rem; font-weight: 600;
    padding: 3px 10px; border-radius: 20px;
    transition: all 0.3s ease;
  }
  .total-hint.ok    { background: #f0fdf4; color: #15803d; }
  .total-hint.error { background: #fef2f2; color: #dc2626; }

  /* ── Form Footer ── */
  .form-footer {
    padding: 1rem 1.3rem;
    background: #f8fafc;
    border-top: 1.5px solid #f1f5f9;
    display: flex; align-items: center; gap: 10px;
  }

  .btn-modern {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 0.82rem; font-weight: 600;
    padding: 8px 18px; border-radius: 10px; border: none;
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none; letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.13); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-primary-m   { background: #4f8ef7; color: #fff; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
  .btn-success-m   { background: #22c55e; color: #fff; }

  .info-note {
    display: flex; align-items: flex-start; gap: 8px;
    background: #eff6ff; border-left: 4px solid #4f8ef7;
    border-radius: 10px; padding: 0.6rem 1rem;
    font-size: 0.78rem; color: #1e40af;
    margin: 0 1.1rem 1rem;
  }
</style>

{{-- Alerts --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="border-radius:12px; font-size:0.85rem;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius:12px; font-size:0.85rem;">
    <ul class="mb-0">
      @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-balance-scale"></i></div>
  <div>
    <h4>Pengaturan Kriteria & Bobot</h4>
    <p>Geser slider untuk mengatur bobot setiap kriteria. Total bobot harus tepat 100%.</p>
  </div>
</div>

{{-- Main Card --}}
<div class="main-card">

  <div class="card-top">
    <span class="card-top-title">Daftar Kriteria</span>
    <a href="{{ route('kriteria.create') }}" class="btn-modern btn-success-m">
      <i class="fas fa-plus"></i> Tambah Kriteria
    </a>
  </div>

  <form action="{{ route('kriteria.update-bobot') }}" method="POST" id="bobotForm">
    @csrf

    <table class="kriteria-table">
      <thead>
        <tr>
          <th style="width:40px; text-align:center;">No</th>
          <th>Kriteria</th>
          <th>Tipe</th>
          <th>Satuan</th>
          <th style="min-width:280px;">Bobot</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kriteria as $k)
        <tr>
          <td class="row-number">{{ $loop->iteration }}</td>
          <td><span class="kriteria-name">{{ $k->nama }}</span></td>
          <td>
            @if($k->tipe == 'benefit')
              <span class="type-badge type-benefit">
                <i class="fas fa-arrow-up" style="font-size:0.6rem;"></i> Benefit
              </span>
            @else
              <span class="type-badge type-cost">
                <i class="fas fa-arrow-down" style="font-size:0.6rem;"></i> Cost
              </span>
            @endif
          </td>
          <td><span class="satuan-badge">{{ $k->satuan }}</span></td>
          <td>
            <div class="bobot-wrap">
              <input
                type="range"
                name="bobot[{{ $k->id }}]"
                class="bobot-slider"
                min="0" max="100"
                value="{{ old('bobot.'.$k->id, $k->bobot_default) }}"
                data-id="{{ $k->id }}"
              >
              <span class="bobot-val" id="val-{{ $k->id }}">
                {{ old('bobot.'.$k->id, $k->bobot_default) }}%
              </span>
            </div>
          </td>
          <td>
            <div class="action-wrap" style="justify-content:center;">
              <a href="{{ route('kriteria.edit', $k->id) }}" class="btn-action btn-edit" title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete" title="Hapus">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr class="total-row">
          <td colspan="4" class="total-label">Total Bobot</td>
          <td>
            <div class="total-display">
              <span class="total-number ok" id="total-bobot">100</span>
              <span style="font-size:1rem; color:#94a3b8; font-weight:600;">%</span>
              <span class="total-hint ok" id="total-hint">✓ Tepat</span>
            </div>
          </td>
          <td></td>
        </tr>
      </tfoot>
    </table>

    <div class="info-note">
      <i class="fas fa-info-circle" style="margin-top:1px; flex-shrink:0;"></i>
      <span>Geser slider untuk mengatur bobot. Bobot menentukan tingkat kepentingan setiap kriteria dalam perhitungan WASPAS. Pastikan total = <strong>100%</strong> sebelum menyimpan.</span>
    </div>

    <div class="form-footer">
      <button type="submit" class="btn-modern btn-primary-m" id="saveBtn">
        <i class="fas fa-save"></i> Simpan Bobot
      </button>
      <a href="{{ route('kriteria.index') }}" class="btn-modern btn-secondary-m">
        <i class="fas fa-undo"></i> Reset
      </a>
      <span id="save-warning" style="font-size:0.78rem; color:#dc2626; display:none;">
        <i class="fas fa-exclamation-circle"></i> Total bobot harus 100% sebelum menyimpan.
      </span>
    </div>

  </form>
</div>

@push('scripts')
<script>
$(function () {

  function updateSliderTrack($slider) {
    var val = parseInt($slider.val());
    var pct = val + '%';
    $slider.css('background',
      'linear-gradient(90deg, #4f8ef7 ' + pct + ', #e2e8f0 ' + pct + ')'
    );
  }

  function hitungTotal() {
    var total = 0;
    $('.bobot-slider').each(function () {
      var val = parseInt($(this).val()) || 0;
      var id  = $(this).data('id');
      total  += val;

      // Update label badge
      $('#val-' + id).text(val + '%');

      // Warna badge sesuai nilai
      if (val === 0) {
        $('#val-' + id).css({ background: '#f1f5f9', color: '#94a3b8' });
      } else {
        $('#val-' + id).css({ background: '#eff6ff', color: '#2563eb' });
      }

      // Update track fill
      updateSliderTrack($(this));
    });

    var $num  = $('#total-bobot');
    var $hint = $('#total-hint');
    var $warn = $('#save-warning');

    $num.text(total);

    if (total === 100) {
      $num.removeClass('error').addClass('ok');
      $hint.removeClass('error').addClass('ok').text('✓ Tepat');
      $warn.hide();
    } else {
      $num.removeClass('ok').addClass('error');
      var diff = total < 100
        ? '+' + (100 - total) + '% lagi'
        : '-' + (total - 100) + '% lebih';
      $hint.removeClass('ok').addClass('error').text('✗ ' + diff);
      $warn.show();
    }
  }

  // Init track fill on load
  $('.bobot-slider').each(function () { updateSliderTrack($(this)); });

  $('.bobot-slider').on('input', hitungTotal);
  hitungTotal();

  $('#bobotForm').on('submit', function (e) {
    var total = 0;
    $('.bobot-slider').each(function () { total += parseInt($(this).val()) || 0; });
    if (total !== 100) {
      e.preventDefault();
      $('#save-warning').show();
      $('html, body').animate({ scrollTop: $('.total-row').offset().top - 100 }, 300);
    }
  });

});
</script>
@endpush

@stop