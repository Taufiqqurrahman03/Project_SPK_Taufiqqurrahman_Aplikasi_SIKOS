@extends('layouts.app')
@section('page_title', 'Edit Kriteria')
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
    background: linear-gradient(135deg, #f59e0b, #d97706);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem;
    flex-shrink: 0;
  }
  .page-header h4 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
  }
  .page-header p {
    font-size: 0.78rem;
    color: #94a3b8;
    margin: 0;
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
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
  }

  /* ── Edit Badge ── */
  .edit-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fef9c3;
    color: #a16207;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    letter-spacing: 0.04em;
  }

  .form-body {
    padding: 1.4rem 1.3rem;
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
  }

  .form-group-modern {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .form-label-modern {
    font-size: 0.80rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }
  .form-label-modern .req {
    color: #ef4444;
    margin-left: 2px;
  }
  .form-label-modern .opt {
    font-size: 0.70rem;
    font-weight: 500;
    color: #94a3b8;
    text-transform: none;
    letter-spacing: 0;
    margin-left: 4px;
  }

  .input-modern {
    height: 40px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.88rem;
    color: #1e293b;
    padding: 0 14px;
    background: #f8fafc;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    width: 100%;
    box-sizing: border-box;
  }
  .input-modern:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.12);
    background: #fff;
  }
  .input-modern.is-invalid {
    border-color: #f87171;
    box-shadow: 0 0 0 3px rgba(248,113,113,0.12);
  }

  .textarea-modern {
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.88rem;
    color: #1e293b;
    padding: 10px 14px;
    background: #f8fafc;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    width: 100%;
    box-sizing: border-box;
    resize: vertical;
    min-height: 80px;
    font-family: inherit;
  }
  .textarea-modern:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.12);
    background: #fff;
  }

  /* ── Bobot suffix ── */
  .input-suffix-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .input-suffix-wrap .input-modern {
    padding-right: 36px;
  }
  .input-suffix {
    position: absolute;
    right: 14px;
    font-size: 0.82rem;
    color: #94a3b8;
    font-weight: 600;
    pointer-events: none;
  }

  /* ── Tipe Option Cards ── */
  .tipe-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }
  .tipe-option input[type="radio"] { display: none; }
  .tipe-option label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    background: #f8fafc;
    transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
  }
  .tipe-option input[type="radio"]:checked + label {
    border-color: #f59e0b;
    background: #fffbeb;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.10);
  }
  .tipe-option label:hover { border-color: #fcd34d; background: #fefce8; }
  .tipe-icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .tipe-icon.benefit { background: #f0fdf4; color: #15803d; }
  .tipe-icon.cost    { background: #fef2f2; color: #b91c1c; }
  .tipe-text-title {
    font-size: 0.84rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 2px;
  }
  .tipe-text-desc {
    font-size: 0.72rem;
    color: #94a3b8;
    margin: 0;
    line-height: 1.4;
  }

  /* ── Field Error ── */
  .field-error {
    font-size: 0.75rem;
    color: #dc2626;
    margin-top: 2px;
  }

  /* ── Divider ── */
  .form-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 0.2rem 0;
  }

  /* ── Info Note ── */
  .info-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-size: 0.78rem;
    color: #92400e;
  }

  /* ── Form Footer ── */
  .form-footer {
    padding: 1rem 1.3rem;
    background: #f8fafc;
    border-top: 1.5px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none;
    letter-spacing: 0.02em;
  }
  .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.13); text-decoration: none; }
  .btn-modern:active { transform: scale(0.97); }
  .btn-warning-m   { background: #f59e0b; color: #fff; }
  .btn-secondary-m { background: #e2e8f0; color: #475569; }
</style>

{{-- Validation Errors --}}
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="border-radius:12px; font-size:0.85rem;">
    <i class="fas fa-exclamation-circle me-2"></i>
    <strong>Terdapat kesalahan pada form:</strong>
    <ul class="mb-0 mt-1">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

{{-- Page Header --}}
<div class="page-header">
  <div class="page-icon"><i class="fas fa-edit"></i></div>
  <div>
    <h4>Edit Kriteria</h4>
    <p>Ubah data kriteria yang sudah ada dalam sistem.</p>
  </div>
</div>

{{-- Main Card --}}
<div class="main-card">

  <div class="card-top">
    <span class="card-top-title">Form Edit Kriteria</span>
    <span class="edit-badge">
      <i class="fas fa-pen" style="font-size:0.6rem;"></i>
      Mengedit: {{ $kriteria->nama }}
    </span>
  </div>

  <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-body">

      {{-- Info Note --}}
      <div class="info-note">
        <i class="fas fa-info-circle" style="margin-top:1px; flex-shrink:0;"></i>
        <span>Perubahan bobot di sini hanya mengubah nilai default. Bobot aktif dapat diatur ulang di halaman <strong>Pengaturan Bobot</strong>.</span>
      </div>

      {{-- Nama Kriteria --}}
      <div class="form-group-modern">
        <label class="form-label-modern">Nama Kriteria <span class="req">*</span></label>
        <input
          type="text"
          name="nama"
          class="input-modern {{ $errors->has('nama') ? 'is-invalid' : '' }}"
          value="{{ old('nama', $kriteria->nama) }}"
          placeholder="Contoh: Harga, Jarak, IPK..."
          required
        >
        @error('nama')
          <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
        @enderror
      </div>

      {{-- Tipe --}}
      <div class="form-group-modern">
        <label class="form-label-modern">Tipe <span class="req">*</span></label>
        <div class="tipe-options">
          <div class="tipe-option">
            <input type="radio" name="tipe" id="tipe_benefit" value="benefit"
              {{ old('tipe', $kriteria->tipe) == 'benefit' ? 'checked' : '' }}>
            <label for="tipe_benefit">
              <div class="tipe-icon benefit"><i class="fas fa-arrow-up"></i></div>
              <div>
                <p class="tipe-text-title">Benefit</p>
                <p class="tipe-text-desc">Semakin besar nilainya, semakin baik</p>
              </div>
            </label>
          </div>
          <div class="tipe-option">
            <input type="radio" name="tipe" id="tipe_cost" value="cost"
              {{ old('tipe', $kriteria->tipe) == 'cost' ? 'checked' : '' }}>
            <label for="tipe_cost">
              <div class="tipe-icon cost"><i class="fas fa-arrow-down"></i></div>
              <div>
                <p class="tipe-text-title">Cost</p>
                <p class="tipe-text-desc">Semakin kecil nilainya, semakin baik</p>
              </div>
            </label>
          </div>
        </div>
        @error('tipe')
          <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
        @enderror
      </div>

      <div class="form-divider"></div>

      {{-- Satuan & Bobot (2 kolom) --}}
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">

        <div class="form-group-modern">
          <label class="form-label-modern">Satuan <span class="opt">(opsional)</span></label>
          <input
            type="text"
            name="satuan"
            class="input-modern"
            value="{{ old('satuan', $kriteria->satuan) }}"
            placeholder="Contoh: km, Rp, poin..."
          >
        </div>

        <div class="form-group-modern">
          <label class="form-label-modern">Bobot Default <span class="req">*</span></label>
          <div class="input-suffix-wrap">
            <input
              type="number"
              name="bobot_default"
              class="input-modern {{ $errors->has('bobot_default') ? 'is-invalid' : '' }}"
              min="0" max="100"
              value="{{ old('bobot_default', $kriteria->bobot_default) }}"
              placeholder="0"
              required
            >
            <span class="input-suffix">%</span>
          </div>
          @error('bobot_default')
            <span class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
          @enderror
        </div>

      </div>

      {{-- Deskripsi --}}
      <div class="form-group-modern">
        <label class="form-label-modern">Deskripsi <span class="opt">(opsional)</span></label>
        <textarea
          name="deskripsi"
          class="textarea-modern"
          rows="2"
          placeholder="Tuliskan keterangan tambahan tentang kriteria ini..."
        >{{ old('deskripsi', $kriteria->deskripsi) }}</textarea>
      </div>

    </div>{{-- /form-body --}}

    <div class="form-footer">
      <button type="submit" class="btn-modern btn-warning-m">
        <i class="fas fa-save"></i> Simpan Perubahan
      </button>
      <a href="{{ route('kriteria.index') }}" class="btn-modern btn-secondary-m">
        <i class="fas fa-times"></i> Batal
      </a>
    </div>

  </form>
</div>

@stop