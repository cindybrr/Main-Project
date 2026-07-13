@extends('layouts.app')

@section('title', 'Edit Akun COA - Asset Management')
@section('page-title', 'Edit Akun COA')

@section('styles')
<style>
    .form-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        max-width: 700px;
    }

    .form-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-header i { color: var(--accent-orange); font-size: 18px; }

    .form-card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .form-body { padding: 24px; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-row.full { grid-template-columns: 1fr; }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
    }

    .form-group label .required { color: #ef4444; margin-left: 2px; }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background: var(--bg-card);
        transition: border-color 0.2s, background 0.2s;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #ff6fab;
        background: var(--bg-card);
    }

    .form-group textarea { resize: vertical; min-height: 80px; }

    .form-group .hint { font-size: 12px; color: var(--text-muted); }

    .form-group .is-invalid {
        border-color: #ef4444;
        background: #fff5f5;
    }

    .invalid-feedback { font-size: 12px; color: #ef4444; }

    .toggle-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .toggle-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--primary-color);
    }

    .toggle-group label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-primary);
        cursor: pointer;
        margin: 0;
    }

    .form-footer {
        padding: 18px 24px;
        border-top: 1px solid var(--border-light);
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .btn-save {
        padding: 10px 24px;
        background: var(--accent-orange);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-save:hover { background: #d97706; }

    .btn-cancel {
        padding: 10px 24px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s;
    }

    .btn-cancel:hover { background: var(--pink-200); color: var(--text-primary); }

    .meta-info {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
    }

    .meta-info span strong { color: var(--text-primary); }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const displayInput = document.getElementById('saldo_awal_display');
    const hiddenInput = document.getElementById('saldo_awal');

    if (displayInput) {
        // Format saat halaman dimuat
        formatNumber(displayInput);

        // Format saat user mengetik
        displayInput.addEventListener('input', function(e) {
            formatNumber(e.target);
        });

        // Format saat kehilangan fokus
        displayInput.addEventListener('blur', function(e) {
            formatNumber(e.target);
        });
    }

    function formatNumber(input) {
        // Ambil value dan hapus semua karakter non-digit
        let value = input.value.replace(/[^\d]/g, '');
        
        // Simpan nilai asli di hidden input
        hiddenInput.value = value;
        
        // Format dengan titik ribuan
        if (value === '' || value === '0') {
            input.value = '0';
        } else {
            // Hapus leading zeros
            value = value.replace(/^0+/, '');
            // Format dengan titik ribuan
            input.value = parseInt(value).toLocaleString('id-ID');
        }
    }
});
</script>
@endsection

@section('content')

<div class="form-card">
    <div class="form-card-header">
        <i class="fas fa-pencil-alt"></i>
        <h5>Edit Akun: {{ $coa->no_akun }} — {{ $coa->nama_akun }}</h5>
    </div>

    <form action="{{ route('finance.coa.update', $coa) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-body">

            <div class="meta-info">
                <span>Dibuat: <strong>{{ $coa->created_at->format('d/m/Y H:i') }}</strong></span>
                <span>Diperbarui: <strong>{{ $coa->updated_at->format('d/m/Y H:i') }}</strong></span>
            </div>

            <div class="form-row">
                {{-- No. Akun --}}
                <div class="form-group">
                    <label>No. Akun <span class="required">*</span></label>
                    <input type="text" name="no_akun" value="{{ old('no_akun', $coa->no_akun) }}"
                           placeholder="Contoh: 1-001"
                           class="{{ $errors->has('no_akun') ? 'is-invalid' : '' }}">
                    @error('no_akun')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Akun --}}
                <div class="form-group">
                    <label>Nama Akun <span class="required">*</span></label>
                    <input type="text" name="nama_akun" value="{{ old('nama_akun', $coa->nama_akun) }}"
                           placeholder="Contoh: Kas"
                           class="{{ $errors->has('nama_akun') ? 'is-invalid' : '' }}">
                    @error('nama_akun')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                {{-- Kelompok Akun --}}
                <div class="form-group">
                    <label>Kelompok Akun <span class="required">*</span></label>
                    <select name="jenis_akun" class="{{ $errors->has('jenis_akun') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenisList as $j)
                            <option value="{{ $j }}" {{ old('jenis_akun', $coa->jenis_akun) === $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_akun')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Jenis Akun --}}
                <div class="form-group">
                    <label>Jenis Akun <span class="required">*</span></label>
                    <input type="text" name="kelompok_akun" value="{{ old('kelompok_akun', $coa->kelompok_akun) }}"
                           placeholder="Contoh: Aset Lancar, Aset Tetap"
                           class="{{ $errors->has('kelompok_akun') ? 'is-invalid' : '' }}">
                    @error('kelompok_akun')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Saldo Awal --}}
            <div class="form-row">
                <div class="form-group">
                    <label>Saldo Awal</label>
                    <input type="text" name="saldo_awal_display" id="saldo_awal_display" value="{{ old('saldo_awal', $coa->saldo_awal) ? number_format(old('saldo_awal', $coa->saldo_awal), 0, ',', '.') : '0' }}"
                           placeholder="0"
                           class="{{ $errors->has('saldo_awal') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="saldo_awal" id="saldo_awal" value="{{ old('saldo_awal', $coa->saldo_awal) }}">
                    @error('saldo_awal')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <span class="hint">Nilai awal untuk akun ini (dalam rupiah)</span>
                </div>
            </div>

            {{-- Keterangan --}}
            <div class="form-row full">
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Deskripsi singkat akun ini (opsional)...">{{ old('keterangan', $coa->keterangan) }}</textarea>
                </div>
            </div>

            {{-- Status --}}
            <div class="toggle-group">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $coa->is_active) ? 'checked' : '' }}>
                <label for="is_active">Akun Aktif</label>
            </div>

        </div>

        <div class="form-footer">
            <a href="{{ route('finance.coa.index') }}" class="btn-cancel">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
