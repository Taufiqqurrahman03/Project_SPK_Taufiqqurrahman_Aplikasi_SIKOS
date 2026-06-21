@extends('layouts.app')
@section('page_title', 'Analisis WASPAS')
@section('main_content')

<style>
  body { background: #f4f6fb; }

  /* ── Page Header ── */
  .page-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.25rem;
  }
  .page-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #a78bfa, #7c3aed);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem; flex-shrink: 0;
  }
  .page-header h4 { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0; }
  .page-header p  { font-size: 0.78rem; color: #94a3b8; margin: 0; }

  /* ── Alert Strip ── */
  .alert-filter {
    display: flex; align-items: center; gap: 8px;
    background: #eff6ff;
    border-left: 4px solid #4f8ef7;
    border-radius: 10px;
    padding: 0.65rem 1rem;
    font-size: 0.82rem;
    color: #1e40af;
    margin-bottom: 1.25rem;
  }
  .alert-warning-strip {
    display: flex; align-items: center; gap: 8px;
    background: #fefce8;
    border-left: 4px solid #fbbf24;
    border-radius: 10px;
    padding: 0.65rem 1rem;
    font-size: 0.82rem;
    color: #92400e;
    margin-bottom: 1.25rem;
  }
  .alert-warning-strip a { color: #d97706; font-weight: 600; }

  /* ── Section Cards ── */
  .section-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    overflow: hidden;
    margin-bottom: 1.25rem;
    transition: box-shadow 0.3s ease;
  }
  .section-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }
  .section-header {
    padding: 0.85rem 1.3rem;
    border-bottom: 1.5px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between;
  }
  .section-title {
    font-size: 0.88rem; font-weight: 700; color: #1e293b;
    display: flex; align-items: center; gap: 8px; margin: 0;
  }
  .section-title .s-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem; flex-shrink: 0;
  }
  .s-icon-purple { background: #ede9fe; color: #7c3aed; }
  .s-icon-blue   { background: #dbeafe; color: #1d4ed8; }
  .section-body { padding: 1.2rem 1.3rem; }

  /* ── Kos Checkbox Grid ── */
  .kos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 10px;
  }
  .kos-item {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    cursor: pointer;
    transition: border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
    display: flex; align-items: flex-start; gap: 10px;
    background: #fafbfc;
  }
  .kos-item:hover { border-color: #a78bfa; background: #faf5ff; }
  .kos-item.selected {
    border-color: #7c3aed;
    background: #f5f3ff;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.08);
  }
  .kos-item input[type="checkbox"] { display: none; }
  .kos-check-dot {
    width: 18px; height: 18px; border-radius: 5px;
    border: 1.5px solid #cbd5e1;
    flex-shrink: 0; margin-top: 1px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem; color: transparent;
    transition: all 0.2s ease;
    background: #fff;
  }
  .kos-item.selected .kos-check-dot {
    background: #7c3aed; border-color: #7c3aed; color: #fff;
  }
  .kos-name {
    font-size: 0.83rem; font-weight: 700; color: #1e293b;
    line-height: 1.3; margin-bottom: 3px;
  }
  .kos-price {
    display: inline-block;
    background: #eef2ff; color: #4338ca;
    font-size: 0.70rem; font-weight: 700;
    padding: 1px 8px; border-radius: 6px;
  }
  .kos-dist {
    display: inline-block;
    background: #f0fdf4; color: #15803d;
    font-size: 0.68rem; font-weight: 600;
    padding: 1px 8px; border-radius: 6px;
    margin-left: 4px;
  }
  .select-counter {
    font-size: 0.75rem; font-weight: 600;
    color: #7c3aed;
    background: #ede9fe;
    padding: 3px 10px; border-radius: 20px;
  }
  .select-counter.warn { color: #b91c1c; background: #fef2f2; }

  /* ── Bobot Sliders ── */
  .bobot-row {
    display: grid;
    grid-template-columns: 200px 1fr 56px 28px;
    align-items: center;
    gap: 12px;
    padding: 0.7rem 0;
    border-bottom: 1px solid #f1f5f9;
  }
  .bobot-row:last-child { border-bottom: none; }
  .bobot-label {
    font-size: 0.83rem; font-weight: 600; color: #334155;
  }
  .bobot-type {
    font-size: 0.65rem; font-weight: 700;
    padding: 1px 7px; border-radius: 20px;
    text-transform: uppercase; letter-spacing: 0.04em;
    margin-left: 6px;
  }
  .type-b { background: #f0fdf4; color: #15803d; }
  .type-c { background: #fef2f2; color: #b91c1c; }

  /* Range Slider */
  input[type="range"].bobot-slider {
    -webkit-appearance: none;
    width: 100%; height: 6px;
    border-radius: 99px;
    background: #e2e8f0;
    outline: none;
    cursor: pointer;
    transition: background 0.2s ease;
  }
  input[type="range"].bobot-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #7c3aed;
    border: 2px solid #fff;
    box-shadow: 0 1px 6px rgba(124,58,237,0.35);
    transition: transform 0.2s ease;
    cursor: grab;
  }
  input[type="range"].bobot-slider::-webkit-slider-thumb:active { transform: scale(1.2); cursor: grabbing; }
  input[type="range"].bobot-slider::-moz-range-thumb {
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #7c3aed;
    border: 2px solid #fff;
    cursor: grab;
  }
  .bobot-val {
    width: 50px; height: 34px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    text-align: center;
    font-size: 0.85rem; font-weight: 700; color: #1e293b;
    background: #f8fafc;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
    -moz-appearance: textfield;
  }
  .bobot-val::-webkit-outer-spin-button,
  .bobot-val::-webkit-inner-spin-button { -webkit-appearance: none; }
  .bobot-val:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,0.1); }
  .bobot-pct { font-size: 0.78rem; color: #94a3b8; font-weight: 600; }

  /* ── Total Bobot Bar ── */
  .total-bar-wrap {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1.5px solid #f1f5f9;
  }
  .total-bar-track {
    height: 8px; background: #f1f5f9;
    border-radius: 99px; overflow: hidden;
    margin: 8px 0 6px;
  }
  .total-bar-fill {
    height: 100%; border-radius: 99px;
    transition: width 0.35s ease, background 0.35s ease;
  }
  .total-meta {
    display: flex; align-items: center; justify-content: space-between;
  }
  .total-label { font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; }
  .total-number { font-size: 1.4rem; font-weight: 800; line-height: 1; transition: color 0.3s ease; }
  .total-number.ok    { color: #15803d; }
  .total-number.error { color: #dc2626; }
  .total-pill {
    font-size: 0.72rem; font-weight: 700;
    padding: 3px 11px; border-radius: 20px;
    transition: all 0.3s ease;
  }
  .total-pill.ok    { background: #f0fdf4; color: #15803d; }
  .total-pill.error { background: #fef2f2; color: #dc2626; }

  /* ── Buttons ── */
  .btn-modern {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 0.85rem; font-weight: 700;
    padding: 10px 22px; border-radius: 12px;
    border: none; cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none; letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 5px 16px rgba(0,0,0,0.14); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-purple  { background: linear-gradient(135deg, #a78bfa, #7c3aed); color: #fff; }
  .btn-purple:disabled { opacity: 0.45; pointer-events: none; }
</style>

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-calculator"></i></div>
  <div>
    <h4>Analisis WASPAS</h4>
    <p>Pilih kos dan atur bobot kriteria untuk menghitung peringkat terbaik.</p>
  </div>
</div>

{{-- Filter Alert --}}
@if(request('kampus_id') || request('latitude'))
  <div class="alert-filter">
    <i class="fas fa-filter"></i>
    <span>
      Menampilkan kos di sekitar&nbsp;
      @if(request('kampus_id') && $selectedKampus)
        <strong>{{ $selectedKampus->nama }}</strong>
      @else
        <strong>Lokasi Anda</strong>
      @endif
      @if(request('radius') > 0)
        dalam radius <strong>{{ request('radius') }} km</strong>
      @endif
    </span>
  </div>
@endif

<form action="{{ route('analysis.calculate') }}" method="POST" id="analysisForm">
  @csrf

  {{-- ── Section 1: Pilih Kos ── --}}
  <div class="section-card">
    <div class="section-header">
      <h5 class="section-title">
        <span class="s-icon s-icon-purple"><i class="fas fa-home"></i></span>
        Pilih Kos
      </h5>
      <span class="select-counter" id="selectCounter">0 dipilih</span>
    </div>
    <div class="section-body">
      @if($kos->count() > 0)
        <div class="kos-grid" id="kosGrid">
          @foreach($kos as $k)
          <label class="kos-item" for="kos{{ $k->id }}" id="label-kos{{ $k->id }}">
            <input class="kos-checkbox" type="checkbox" name="kos_ids[]"
                   value="{{ $k->id }}" id="kos{{ $k->id }}">
            <span class="kos-check-dot"><i class="fas fa-check"></i></span>
            <div>
              <div class="kos-name">{{ $k->nama }}</div>
              <span class="kos-price">Rp {{ number_format($k->harga_sewa) }}</span>
              @if(isset($k->jarak))
                <span class="kos-dist"><i class="fas fa-map-marker-alt" style="font-size:0.55rem;"></i> {{ $k->jarak }} km</span>
              @endif
            </div>
          </label>
          @endforeach
        </div>
        <p style="font-size:0.75rem; color:#94a3b8; margin-top:10px; margin-bottom:0;">
          <i class="fas fa-info-circle"></i> Pilih minimal 2 kos untuk melakukan analisis.
        </p>
      @else
        <div class="alert-warning-strip">
          <i class="fas fa-exclamation-triangle"></i>
          <span>Tidak ada kos yang sesuai filter. <a href="{{ route('analysis.index') }}">Tampilkan semua kos</a>.</span>
        </div>
      @endif
    </div>
  </div>

  {{-- ── Section 2: Bobot Kriteria ── --}}
  <div class="section-card">
    <div class="section-header">
      <h5 class="section-title">
        <span class="s-icon s-icon-blue"><i class="fas fa-balance-scale"></i></span>
        Bobot Kriteria
      </h5>
    </div>
    <div class="section-body">
      <div id="bobot-container">
        @foreach($kriteria as $k)
        <div class="bobot-row">
          <div class="bobot-label">
            {{ $k->nama }}
            <span class="bobot-type {{ $k->tipe == 'benefit' ? 'type-b' : 'type-c' }}">
              {{ $k->tipe == 'benefit' ? 'Benefit' : 'Cost' }}
            </span>
          </div>
          <input type="range"
                 class="bobot-slider"
                 name="bobot[{{ $k->id }}]"
                 min="0" max="100"
                 value="{{ $k->bobot_default }}"
                 data-id="{{ $k->id }}">
          <input type="number"
                 class="bobot-val"
                 id="val-{{ $k->id }}"
                 min="0" max="100"
                 value="{{ $k->bobot_default }}">
          <span class="bobot-pct">%</span>
        </div>
        @endforeach
      </div>

      {{-- Total Bar --}}
      <div class="total-bar-wrap">
        <div class="total-meta">
          <span class="total-label">Total Bobot</span>
          <div style="display:flex; align-items:baseline; gap:6px;">
            <span class="total-number ok" id="total-bobot">100</span>
            <span style="font-size:0.9rem; color:#94a3b8; font-weight:600;">%</span>
            <span class="total-pill ok" id="total-pill">✓ Tepat</span>
          </div>
        </div>
        <div class="total-bar-track">
          <div class="total-bar-fill" id="total-bar" style="width:100%; background:#34d399;"></div>
        </div>
      </div>
    </div>
  </div>

  {{-- Submit --}}
  @if($kos->count() >= 2)
  <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
    <button type="submit" class="btn-modern btn-purple" id="submitBtn">
      <i class="fas fa-calculator"></i> Hitung WASPAS
    </button>
    <span id="submit-warning" style="font-size:0.78rem; color:#dc2626; display:none;">
      <i class="fas fa-exclamation-circle"></i> <span id="submit-warning-text"></span>
    </span>
  </div>
  @endif

</form>

@push('scripts')
<script>
$(function () {

  /* ── Kos checkbox toggle ── */
  function updateCounter() {
    var count = $('.kos-checkbox:checked').length;
    var $c = $('#selectCounter');
    $c.text(count + ' dipilih');
    if (count < 2) {
      $c.removeClass('ok').addClass('warn');
    } else {
      $c.removeClass('warn').addClass('ok');
    }
  }

  $(document).on('change', '.kos-checkbox', function () {
    var $label = $(this).closest('.kos-item');
    if ($(this).is(':checked')) {
      $label.addClass('selected');
    } else {
      $label.removeClass('selected');
    }
    updateCounter();
  });

  // Clicking the label card
  $('.kos-item').on('click', function () {
    var $cb = $(this).find('.kos-checkbox');
    $cb.prop('checked', !$cb.prop('checked')).trigger('change');
  });

  updateCounter();

  /* ── Bobot slider ↔ number input sync ── */
  function updateTotal() {
    var total = 0;
    $('.bobot-slider').each(function () {
      total += parseInt($(this).val()) || 0;
    });

    var $num  = $('#total-bobot');
    var $pill = $('#total-pill');
    var $bar  = $('#total-bar');

    $num.text(total);
    var pct = Math.min(total, 100);
    $bar.css('width', pct + '%');

    if (total === 100) {
      $num.removeClass('error').addClass('ok');
      $pill.removeClass('error').addClass('ok').text('✓ Tepat');
      $bar.css('background', '#34d399');
    } else {
      $num.removeClass('ok').addClass('error');
      var diff = total < 100 ? '+' + (100 - total) + '% kurang' : '-' + (total - 100) + '% lebih';
      $pill.removeClass('ok').addClass('error').text('✗ ' + diff);
      $bar.css('background', total > 100 ? '#f87171' : '#fbbf24');
    }
  }

  // Slider → number box
  $('.bobot-slider').on('input', function () {
    var id = $(this).data('id');
    $('#val-' + id).val($(this).val());
    updateTotal();
  });

  // Number box → slider
  $(document).on('input', '.bobot-val', function () {
    var id = $(this).attr('id').replace('val-', '');
    var v = Math.min(100, Math.max(0, parseInt($(this).val()) || 0));
    $(this).val(v);
    $('[data-id="' + id + '"]').val(v);
    updateTotal();
  });

  updateTotal();

  /* ── Form submit validation ── */
  $('#analysisForm').on('submit', function (e) {
    var total  = 0;
    $('.bobot-slider').each(function () { total += parseInt($(this).val()) || 0; });
    var checked = $('.kos-checkbox:checked').length;
    var msgs = [];

    if (checked < 2) msgs.push('Pilih minimal 2 kos.');
    if (total !== 100) msgs.push('Total bobot harus 100% (sekarang ' + total + '%).');

    if (msgs.length) {
      e.preventDefault();
      $('#submit-warning-text').text(msgs.join(' '));
      $('#submit-warning').show();
    } else {
      $('#submit-warning').hide();
    }
  });

});
</script>
@endpush

@stop