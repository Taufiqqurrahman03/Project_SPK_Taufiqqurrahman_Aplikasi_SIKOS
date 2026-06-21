@extends('layouts.app')
@section('page_title', 'Perbandingan Head-to-Head')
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
        --bdr:    #E2E8F0;
        --txt:    #1A1A2E;
        --muted:  #64748B;
        --bg:     #F8F9FF;
        --surf:   #FFFFFF;
        --r:      14px;
        --rs:     9px;
        --tr:     0.3s ease;
    }

    /* ── PAGE HEADER ── */
    .cmp-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }
    .cmp-header .icon-pill {
        width: 44px; height: 44px;
        border-radius: 11px;
        background: var(--pri);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 19px; flex-shrink: 0;
    }
    .cmp-header h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.2rem; font-weight: 700;
        color: var(--txt); margin: 0; letter-spacing: -.3px;
    }
    .cmp-header p {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .8rem; color: var(--muted); margin: 3px 0 0;
    }

    /* ── CARD ── */
    .cmp-card {
        background: var(--surf);
        border-radius: var(--r);
        border: 1px solid var(--bdr);
        box-shadow: 0 2px 16px rgba(108,99,255,.07);
        overflow: hidden;
        transition: box-shadow var(--tr);
    }
    .cmp-card:hover {
        box-shadow: 0 6px 28px rgba(108,99,255,.12);
    }

    /* ── KOS SELECTOR ── */
    .kos-grid {
        display: grid;
        grid-template-columns: 1fr 56px 1fr;
        align-items: center;
        padding: 26px 28px;
        border-bottom: 1px solid var(--bdr);
        background: linear-gradient(to bottom, #FAFBFF, #fff);
    }
    .kos-slot { display: flex; flex-direction: column; gap: 9px; }
    .kos-slot-label {
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .82rem; font-weight: 700; color: var(--txt);
    }
    .kos-badge {
        width: 24px; height: 24px; border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 800; color: #fff; flex-shrink: 0;
    }
    .kos-badge.a { background: var(--pri); }
    .kos-badge.b { background: var(--acc); }

    .kos-select {
        width: 100%;
        padding: 10px 36px 10px 13px;
        border-radius: var(--rs);
        border: 1.5px solid var(--bdr);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .875rem; color: var(--txt);
        background: #fff
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='7' viewBox='0 0 11 7'%3E%3Cpath d='M1 1l4.5 4.5L10 1' stroke='%236C63FF' stroke-width='1.7' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")
            no-repeat right 12px center;
        -webkit-appearance: none; appearance: none;
        cursor: pointer;
        transition: border-color var(--tr), box-shadow var(--tr);
    }
    .kos-select:hover { border-color: var(--pri); }
    .kos-select:focus {
        outline: none;
        border-color: var(--pri);
        box-shadow: 0 0 0 3px rgba(108,99,255,.12);
    }

    .vs-circle {
        width: 42px; height: 42px; border-radius: 50%;
        background: var(--bg); border: 2px solid var(--bdr);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .7rem; font-weight: 800; color: var(--muted);
        letter-spacing: .5px; margin: 0 auto; margin-top: 26px;
    }

    /* ── BOBOT SECTION ── */
    .bobot-section { padding: 22px 28px 26px; }

    .sec-label {
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .67rem; font-weight: 800;
        letter-spacing: 1.1px; text-transform: uppercase;
        color: var(--pri); margin-bottom: 16px;
    }
    .sec-label::after {
        content: ''; flex: 1; height: 1px; background: var(--pri-lt);
    }

    .bobot-row {
        display: flex; align-items: center; gap: 18px;
        padding: 9px 10px;
        border-radius: var(--rs);
        transition: background var(--tr), padding-left var(--tr);
    }
    .bobot-row:not(:last-child) { border-bottom: 1px solid #F1F5F9; }
    .bobot-row:hover { background: var(--pri-lt); padding-left: 14px; }

    .bobot-label {
        flex: 0 0 200px;
        display: flex; align-items: center;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .855rem; font-weight: 600; color: var(--txt);
    }
    .type-pill {
        display: inline-flex; align-items: center;
        font-size: .64rem; font-weight: 700;
        padding: 2px 8px; border-radius: 20px;
        margin-left: 8px; text-transform: capitalize;
    }
    .benefit { background: #DCFCE7; color: #166534; }
    .cost    { background: #FEE2E2; color: #991B1B; }

    .slider-wrap {
        flex: 1; display: flex; align-items: center; gap: 12px;
    }

    input[type="range"].bslider {
        -webkit-appearance: none; appearance: none;
        width: 100%; height: 5px; border-radius: 99px;
        outline: none; cursor: pointer;
        background: linear-gradient(
            to right,
            var(--pri) 0%,
            var(--pri) var(--val, 50%),
            var(--bdr) var(--val, 50%),
            var(--bdr) 100%
        );
        transition: background var(--tr);
    }
    input[type="range"].bslider::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px; height: 18px; border-radius: 50%;
        background: var(--pri);
        border: 3px solid #fff;
        box-shadow: 0 2px 8px rgba(108,99,255,.30);
        cursor: pointer;
        transition: transform var(--tr), box-shadow var(--tr);
    }
    input[type="range"].bslider::-webkit-slider-thumb:hover {
        transform: scale(1.25);
        box-shadow: 0 4px 12px rgba(108,99,255,.42);
    }
    input[type="range"].bslider::-moz-range-thumb {
        width: 18px; height: 18px; border-radius: 50%;
        background: var(--pri); border: 3px solid #fff;
        box-shadow: 0 2px 8px rgba(108,99,255,.30); cursor: pointer;
    }

    .bobot-output {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .88rem; font-weight: 700;
        color: var(--pri); min-width: 30px; text-align: right;
    }

    /* ── TOTAL BAR ── */
    .total-bar {
        margin-top: 18px; padding: 12px 16px;
        border-radius: var(--rs);
        background: var(--pri-lt);
        display: flex; align-items: center; gap: 9px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .84rem; font-weight: 600; color: var(--txt);
        transition: background var(--tr);
    }
    .total-bar i { font-size: 15px; color: var(--pri); }
    .total-bar.ok  { background: var(--suc-lt); }
    .total-bar.bad { background: var(--acc-lt); }
    .total-num {
        font-size: 1rem; font-weight: 800; color: var(--pri);
        transition: color var(--tr);
    }
    .total-bar.ok  .total-num { color: var(--suc); }
    .total-bar.bad .total-num { color: var(--acc); }
    .warn-txt  { font-size: .76rem; font-weight: 500; color: var(--acc); }
    .ok-txt    { font-size: .76rem; font-weight: 600; color: var(--suc); }

    /* ── SUBMIT ── */
    .submit-row {
        padding: 0 28px 26px;
        display: flex; align-items: center; gap: 14px;
    }
    .btn-compare {
        display: inline-flex; align-items: center; gap: 9px;
        padding: 11px 26px; border-radius: var(--rs);
        border: none; background: var(--pri); color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .9rem; font-weight: 700; cursor: pointer;
        box-shadow: 0 4px 14px rgba(108,99,255,.28);
        transition: background var(--tr), transform var(--tr), box-shadow var(--tr);
    }
    .btn-compare:hover {
        background: var(--pri-dk);
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(108,99,255,.36);
    }
    .btn-compare:active { transform: translateY(0); }
    .submit-hint { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .78rem; color: var(--muted); }
</style>

<div class="cmp-header">
    <div class="icon-pill">
        <i class="fas fa-balance-scale"></i>
    </div>
    <div>
        <h4>Perbandingan Head-to-Head</h4>
        <p>Bandingkan dua kos dengan bobot kriteria yang bisa disesuaikan</p>
    </div>
</div>

<div class="cmp-card">
    <form action="{{ route('comparison.compare') }}" method="POST">
        @csrf

        {{-- Kos Selector --}}
        <div class="kos-grid">
            <div class="kos-slot">
                <div class="kos-slot-label">
                    <span class="kos-badge a">A</span>
                    Kos Pertama
                </div>
                <select name="kos_1_id" class="kos-select" required>
                    <option value="">— Pilih Kos A —</option>
                    @foreach($kos as $k)
                        <option value="{{ $k->id }}" {{ old('kos_1_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} &mdash; Rp{{ number_format($k->harga_sewa) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="vs-circle">VS</div>

            <div class="kos-slot">
                <div class="kos-slot-label">
                    <span class="kos-badge b">B</span>
                    Kos Kedua
                </div>
                <select name="kos_2_id" class="kos-select" required>
                    <option value="">— Pilih Kos B —</option>
                    @foreach($kos as $k)
                        <option value="{{ $k->id }}" {{ old('kos_2_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} &mdash; Rp{{ number_format($k->harga_sewa) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Bobot Kriteria --}}
        <div class="bobot-section">
            <div class="sec-label">
                <i class="fas fa-sliders-h"></i>
                Bobot Kriteria (%)
            </div>

            <div id="bobot-container">
                @foreach($kriteria as $k)
                <div class="bobot-row">
                    <div class="bobot-label">
                        {{ $k->nama }}
                        <span class="type-pill {{ strtolower($k->tipe) }}">{{ $k->tipe }}</span>
                    </div>
                    <div class="slider-wrap">
                        <input
                            type="range"
                            class="bslider"
                            name="bobot[{{ $k->id }}]"
                            min="0" max="100" step="1"
                            value="{{ old('bobot.'.$k->id, $k->bobot_default) }}"
                            style="--val: {{ old('bobot.'.$k->id, $k->bobot_default) }}%"
                            oninput="syncSlider(this)"
                        >
                        <output class="bobot-output">{{ old('bobot.'.$k->id, $k->bobot_default) }}</output>%
                    </div>
                </div>
                @endforeach
            </div>

            <div class="total-bar" id="total-bar">
                <i class="fas fa-info-circle"></i>
                Total Bobot:
                <span class="total-num" id="total-bobot">100</span>%
                <span id="bobot-warning"></span>
            </div>
        </div>

        <div class="submit-row">
            <button type="submit" class="btn-compare">
                <i class="fas fa-balance-scale"></i>
                Bandingkan Sekarang
            </button>
            <span class="submit-hint">Pastikan total bobot = 100%</span>
        </div>

    </form>
</div>

@push('scripts')
<script>
    function syncSlider(el) {
        var val = parseInt(el.value);
        el.style.setProperty('--val', val + '%');
        el.nextElementSibling.value = val;
        updateTotal();
    }

    function updateTotal() {
        var total = 0;
        document.querySelectorAll('.bslider').forEach(function(s) {
            total += parseInt(s.value);
        });

        var numEl  = document.getElementById('total-bobot');
        var barEl  = document.getElementById('total-bar');
        var warnEl = document.getElementById('bobot-warning');

        numEl.textContent = total;
        barEl.classList.remove('ok', 'bad');

        if (total === 100) {
            barEl.classList.add('ok');
            warnEl.className = 'ok-txt';
            warnEl.textContent = '✓ Sempurna!';
        } else {
            barEl.classList.add('bad');
            warnEl.className = 'warn-txt';
            warnEl.textContent = '(harus tepat 100%)';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.bslider').forEach(function(s) {
            s.style.setProperty('--val', parseInt(s.value) + '%');
        });
        updateTotal();
    });
</script>
@endpush
@stop