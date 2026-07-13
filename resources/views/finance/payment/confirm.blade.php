@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran Aset')
@section('page-title', 'Konfirmasi Pembayaran Aset')

@section('styles')
<style>
    .confirm-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; }

    .card { background: var(--bg-card); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 20px; }
    .card-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .card-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }
    .card-body { padding: 22px; }

    .info-row { display: flex; padding: 10px 0; border-bottom: 1px solid var(--border-light); font-size: 14px; }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { font-weight: 600; color: var(--text-muted); width: 180px; flex-shrink: 0; }
    .info-row .val { color: var(--text-primary); flex: 1; }

    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-weight: 600; margin-bottom: 7px; color: var(--text-primary); font-size: 14px; }
    .form-label .req { color: #ef4444; }
    .form-hint { font-size: 12px; color: var(--text-muted); margin-bottom: 7px; }
    .form-control, .form-select {
        width: 100%; padding: 10px 14px;
        border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 14px; font-family: inherit;
        transition: border-color 0.2s; box-sizing: border-box;
    }
    .form-control:focus, .form-select:focus {
        outline: none; border-color: var(--text-secondary);
        box-shadow: 0 0 0 3px rgba(240,25,125,0.1);
    }
    textarea.form-control { resize: vertical; min-height: 80px; }

    .coa-section {
        background: #f0f9ff; border: 1px solid #bae6fd;
        border-radius: var(--r-md); padding: 18px; margin-bottom: 18px;
    }
    .coa-section h6 { font-weight: 700; color: #0369a1; margin: 0 0 14px; font-size: 13px; display: flex; align-items: center; gap: 8px; }
    .coa-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .journal-preview {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: var(--r-md); padding: 16px; margin-top: 16px;
    }
    .journal-preview h6 { font-weight: 700; color: var(--text-primary); margin: 0 0 12px; font-size: 13px; }
    .jp-row { display: flex; justify-content: space-between; padding: 7px 0; font-size: 13px; border-bottom: 1px solid var(--border-light); }
    .jp-row:last-child { border-bottom: none; }
    .jp-debit  { color: var(--text-secondary); font-weight: 700; }
    .jp-kredit { color: #065f46; font-weight: 700; padding-left: 20px; }

    .btn-submit {
        width: 100%; padding: 14px;
        background: linear-gradient(135deg,#10b981,#059669);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 15px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.2s;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(16,185,129,0.4); }

    .btn-back {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border: 2px solid var(--text-muted); color: var(--text-muted);
        border-radius: var(--r-md); text-decoration: none; font-weight: 600;
        font-size: 14px; transition: all 0.2s;
    }
    .btn-back:hover { background: var(--text-muted); color: white; }

    .warning-box {
        background: #fef3c7; border-left: 4px solid #f59e0b;
        border-radius: var(--r-md); padding: 14px 16px; margin-bottom: 18px;
        font-size: 13px; color: #92400e;
    }

    .total-highlight {
        background: linear-gradient(135deg,#059669,#10b981);
        color: white; border-radius: var(--r-md); padding: 16px 20px;
        text-align: center; margin-bottom: 18px;
    }
    .total-highlight .th-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: 0.85; margin-bottom: 6px; }
    .total-highlight .th-value { font-size: 28px; font-weight: 900; }

    @media (max-width: 900px) { .confirm-grid { grid-template-columns: 1fr; } .coa-row { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')

<!-- Header -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h3 style="font-weight:800; margin:0 0 4px;">Konfirmasi Pembayaran Aset</h3>
        <p style="color:var(--text-muted); margin:0; font-family:monospace;">{{ $assetRequest->request_code }}</p>
    </div>
    <a href="{{ route('finance.payment.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="confirm-grid">

    <!-- Kiri: Detail Pengajuan -->
    <div>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-box" style="color:#10b981;"></i>
                <h5>Detail Pengajuan</h5>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="lbl">Nama Aset</span>
                    <span class="val"><strong>{{ $assetRequest->asset_name }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Kategori</span>
                    <span class="val">{{ $assetRequest->category->name ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Jumlah</span>
                    <span class="val">{{ $assetRequest->quantity }} unit</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Harga per Unit</span>
                    <span class="val">Rp {{ number_format($assetRequest->estimated_price, 0, ',', '.') }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Total Nilai</span>
                    <span class="val"><strong style="color:#059669; font-size:16px;">Rp {{ number_format($assetRequest->estimated_price * $assetRequest->quantity, 0, ',', '.') }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Staff Pengaju</span>
                    <span class="val">{{ $assetRequest->staff->name }}</span>
                </div>
                <div class="info-row">
                    <span class="lbl">Tujuan</span>
                    <span class="val">{{ $assetRequest->purpose }}</span>
                </div>
                @if($assetRequest->managerApproval)
                <div class="info-row">
                    <span class="lbl">Disetujui Manager</span>
                    <span class="val">{{ $assetRequest->managerApproval->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Rekening dari Staff (jika ada) --}}
        @if($assetRequest->preferred_payment_method)
        <div class="card" style="border-left:4px solid #10b981;">
            <div class="card-header" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);">
                <i class="fas fa-university" style="color:#059669;"></i>
                <h5 style="color:#065f46;">Rencana Pembayaran dari Staff</h5>
                <span style="margin-left:auto;background:#d1fae5;color:#065f46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;">
                    Diisi Staff
                </span>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="lbl">Metode</span>
                    <span class="val">
                        <strong>
                            @if($assetRequest->preferred_payment_method === 'transfer') Transfer Bank
                            @elseif($assetRequest->preferred_payment_method === 'cash') Tunai
                            @else {{ ucfirst($assetRequest->preferred_payment_method) }}
                            @endif
                        </strong>
                    </span>
                </div>
                @if($assetRequest->preferred_payment_method === 'transfer')
                <div class="info-row">
                    <span class="lbl">Nama Bank</span>
                    <span class="val"><strong>{{ $assetRequest->bank_name }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="lbl">No. Rekening</span>
                    <span class="val" style="font-family:monospace;font-size:15px;font-weight:700;color:var(--pink-500);">
                        {{ $assetRequest->bank_account_number }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="lbl">Atas Nama</span>
                    <span class="val"><strong>{{ $assetRequest->bank_account_name }}</strong></span>
                </div>
                @endif
                <div style="background:#fef9c3;border-radius:8px;padding:10px 14px;margin-top:10px;font-size:12px;color:#92400e;display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-exclamation-triangle"></i>
                    Finance dapat mengubah metode pembayaran di bawah jika diperlukan.
                </div>
            </div>
        </div>
        @endif

        <!-- Preview Jurnal Otomatis -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-book" style="color:var(--pink-500);"></i>
                <h5>Preview Jurnal Otomatis</h5>
            </div>
            <div class="card-body">
                <p style="font-size:13px; color:var(--text-muted); margin:0 0 14px;">Setelah pembayaran dikonfirmasi, entri berikut akan otomatis dicatat:</p>
                <div class="journal-preview">
                    <h6><i class="fas fa-receipt"></i> Jurnal Umum — Pembayaran Aset</h6>
                    <div class="jp-row">
                        <span class="jp-debit" id="prev_debit_akun">— (pilih akun debit)</span>
                        <span class="jp-debit" id="prev_debit_val">Rp {{ number_format($assetRequest->estimated_price * $assetRequest->quantity, 0, ',', '.') }}</span>
                    </div>
                    <div class="jp-row">
                        <span class="jp-kredit" id="prev_kredit_akun">— (pilih akun kredit)</span>
                        <span class="jp-kredit" id="prev_kredit_val">Rp {{ number_format($assetRequest->estimated_price * $assetRequest->quantity, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div style="background:#f0fdf4; border-radius:8px; padding:12px 14px; font-size:12px; color:#065f46; margin-top:12px;">
                    <i class="fas fa-info-circle"></i>
                    Jurnal ini akan langsung tersinkronisasi ke <strong>Jurnal Umum</strong> dan <strong>Buku Besar</strong> sesuai COA yang dipilih.
                </div>
            </div>
        </div>
    </div>

    <!-- Kanan: Form Pembayaran -->
    <div>
        <div class="total-highlight">
            <div class="th-label">Total Pembayaran</div>
            <div class="th-value">Rp {{ number_format($assetRequest->estimated_price * $assetRequest->quantity, 0, ',', '.') }}</div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-money-check-alt" style="color:#10b981;"></i>
                <h5>Form Pembayaran</h5>
            </div>
            <div class="card-body">

                <div class="warning-box">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian!</strong> Setelah dikonfirmasi, status berubah menjadi "Dicairkan" dan jurnal otomatis dibuat.
                </div>

                <form action="{{ route('finance.payment.disburse.process', $assetRequest->id) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Jumlah Dibayar <span class="req">*</span></label>
                        <input type="number" name="amount" class="form-control"
                               value="{{ old('amount', $assetRequest->estimated_price * $assetRequest->quantity) }}"
                               min="1" step="1" required>
                        @error('amount')<div style="color:#ef4444;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Pembayaran <span class="req">*</span></label>
                        <input type="date" name="disbursement_date" class="form-control"
                               value="{{ old('disbursement_date', date('Y-m-d')) }}" required>
                        @error('disbursement_date')<div style="color:#ef4444;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Metode Pembayaran <span class="req">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">— Pilih Metode —</option>
                            <option value="transfer" {{ (old('payment_method', $assetRequest->preferred_payment_method) == 'transfer') ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cash"     {{ (old('payment_method', $assetRequest->preferred_payment_method) == 'cash')     ? 'selected' : '' }}>Tunai</option>
                        </select>
                        @if($assetRequest->preferred_payment_method)
                        <div style="font-size:11px;color:#059669;margin-top:4px;display:flex;align-items:center;gap:5px;">
                            <i class="fas fa-check-circle"></i>
                            Pre-filled dari pilihan Staff. Ubah jika diperlukan.
                        </div>
                        @endif
                        @error('payment_method')<div style="color:#ef4444;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>

                    <!-- COA Selection -->
                    <div class="coa-section" id="coaSection">
                        <h6><i class="fas fa-book-open"></i> Akun COA untuk Jurnal</h6>

                        {{-- ── Checkbox Otomatis ── --}}
                        <label id="autoJournalLabel" style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;background:linear-gradient(135deg,#fff0f6,var(--pink-100));border:2px solid var(--pink-300);border-radius:10px;cursor:pointer;margin-bottom:14px;transition:all 0.2s;">
                            <input type="checkbox" name="auto_journal" id="autoJournalCheck" value="1"
                                   {{ old('auto_journal') ? 'checked' : '' }}
                                   style="width:18px;height:18px;margin-top:2px;accent-color:var(--pink-500);flex-shrink:0;cursor:pointer;">
                            <div>
                                <div style="font-weight:700;color:var(--pink-500);font-size:14px;margin-bottom:3px;">
                                    <i class="fas fa-magic" style="margin-right:5px;"></i>
                                    Buat Jurnal Uang Muka Otomatis
                                </div>
                                <div style="font-size:12px;color:#ff6fab;line-height:1.5;">
                                    Sistem akan otomatis menetapkan:<br>
                                    <strong>Debit:</strong> Uang Muka Pembelian Aset &nbsp;|&nbsp;
                                    <strong>Kredit:</strong> Kas
                                </div>
                            </div>
                        </label>

                        {{-- Preview akun otomatis (muncul saat checkbox aktif) --}}
                        <div id="autoJournalPreview" style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;margin-bottom:14px;">
                            <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
                                <i class="fas fa-lock"></i> Akun Terkunci (Otomatis)
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div style="background:white;border-radius:6px;padding:10px 12px;border:1px solid #d1fae5;">
                                    <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Debit</div>
                                    <div style="font-size:13px;font-weight:700;color:var(--pink-500);">1-201 — Uang Muka Pembelian Aset</div>
                                </div>
                                <div style="background:white;border-radius:6px;padding:10px 12px;border:1px solid #d1fae5;">
                                    <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Kredit</div>
                                    <div style="font-size:13px;font-weight:700;color:#065f46;">1-101 — Kas</div>
                                </div>
                            </div>
                        </div>

                        {{-- Error COA --}}
                        @error('coa')
                            <div style="background:#fee2e2;border-left:3px solid #ef4444;border-radius:6px;padding:10px 14px;margin-bottom:12px;font-size:13px;color:#991b1b;display:flex;align-items:center;gap:8px;">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror

                        {{-- Dropdown manual (disabled saat auto aktif) --}}
                        <div id="manualCoaSection">
                            <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                                <i class="fas fa-hand-pointer"></i>
                                <span>Atau pilih akun secara manual:</span>
                            </div>
                            <div class="coa-row">
                                <div class="form-group" style="margin:0;">
                                    <label class="form-label">Akun Debit</label>
                                    <div class="form-hint">Biasanya: Aset Tetap / Uang Muka</div>
                                    <select name="coa_debit_id" id="coaDebitSelect" class="form-select" onchange="updatePreview()">
                                        <option value="">— Pilih Akun —</option>
                                        @foreach($coaAll as $coa)
                                            <option value="{{ $coa->id }}"
                                                data-nama="{{ $coa->no_akun }} — {{ $coa->nama_akun }}"
                                                {{ old('coa_debit_id') == $coa->id ? 'selected' : '' }}>
                                                {{ $coa->no_akun }} — {{ $coa->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group" style="margin:0;">
                                    <label class="form-label">Akun Kredit</label>
                                    <div class="form-hint">Biasanya: Kas</div>
                                    <select name="coa_kredit_id" id="coaKreditSelect" class="form-select" onchange="updatePreview()">
                                        <option value="">— Pilih Akun —</option>
                                        @foreach($coaAll as $coa)
                                            <option value="{{ $coa->id }}"
                                                data-nama="{{ $coa->no_akun }} — {{ $coa->nama_akun }}"
                                                {{ old('coa_kredit_id') == $coa->id ? 'selected' : '' }}>
                                                {{ $coa->no_akun }} — {{ $coa->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn-submit"
                            onclick="return validateAndConfirm()">
                        <i class="fas fa-check-circle"></i>
                        Konfirmasi Pembayaran & Catat Jurnal
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
// ── Preview jurnal (kiri) ─────────────────────────────────
function updatePreview() {
    var isAuto = document.getElementById('autoJournalCheck').checked;

    if (isAuto) {
        document.getElementById('prev_debit_akun').textContent  = '1-201 — Uang Muka Pembelian Aset';
        document.getElementById('prev_kredit_akun').textContent = '1-101 — Kas';
        return;
    }

    var debitSel  = document.getElementById('coaDebitSelect');
    var kreditSel = document.getElementById('coaKreditSelect');
    var debitOpt  = debitSel  ? debitSel.options[debitSel.selectedIndex]   : null;
    var kreditOpt = kreditSel ? kreditSel.options[kreditSel.selectedIndex] : null;

    document.getElementById('prev_debit_akun').textContent  = (debitOpt  && debitOpt.value)  ? debitOpt.getAttribute('data-nama')  : '— (pilih akun debit)';
    document.getElementById('prev_kredit_akun').textContent = (kreditOpt && kreditOpt.value) ? kreditOpt.getAttribute('data-nama') : '— (pilih akun kredit)';
}

// ── Toggle mode otomatis / manual ────────────────────────
function toggleAutoJournal() {
    var isAuto       = document.getElementById('autoJournalCheck').checked;
    var manualSec    = document.getElementById('manualCoaSection');
    var autoPrev     = document.getElementById('autoJournalPreview');
    var debitSel     = document.getElementById('coaDebitSelect');
    var kreditSel    = document.getElementById('coaKreditSelect');
    var autoLabel    = document.getElementById('autoJournalLabel');

    if (isAuto) {
        // Tampilkan preview otomatis, sembunyikan & disable dropdown manual
        autoPrev.style.display  = 'block';
        manualSec.style.opacity = '0.4';
        manualSec.style.pointerEvents = 'none';
        if (debitSel)  { debitSel.disabled  = true; debitSel.removeAttribute('required'); }
        if (kreditSel) { kreditSel.disabled = true; kreditSel.removeAttribute('required'); }
        autoLabel.style.borderColor = '#f0197d';
        autoLabel.style.background  = 'linear-gradient(135deg,#ffe0ee,#ffb3d1)';
    } else {
        // Sembunyikan preview otomatis, aktifkan dropdown manual
        autoPrev.style.display  = 'none';
        manualSec.style.opacity = '1';
        manualSec.style.pointerEvents = 'auto';
        if (debitSel)  { debitSel.disabled  = false; }
        if (kreditSel) { kreditSel.disabled = false; }
        autoLabel.style.borderColor = '#ff80b3';
        autoLabel.style.background  = 'linear-gradient(135deg,#fff0f6,#ffe0ee)';
    }

    updatePreview();
}

// ── Validasi sebelum submit ───────────────────────────────
function validateAndConfirm() {
    var isAuto    = document.getElementById('autoJournalCheck').checked;
    var debitSel  = document.getElementById('coaDebitSelect');
    var kreditSel = document.getElementById('coaKreditSelect');

    if (!isAuto) {
        if (!debitSel.value || !kreditSel.value) {
            // Tampilkan error inline
            var errEl = document.getElementById('coaValidationError');
            if (!errEl) {
                errEl = document.createElement('div');
                errEl.id = 'coaValidationError';
                errEl.style.cssText = 'background:#fee2e2;border-left:3px solid #ef4444;border-radius:6px;padding:10px 14px;margin-bottom:12px;font-size:13px;color:#991b1b;display:flex;align-items:center;gap:8px;';
                errEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> Silakan pilih akun manual atau centang opsi otomatis.';
                document.getElementById('manualCoaSection').before(errEl);
            }
            errEl.style.display = 'flex';
            document.getElementById('coaSection').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }
    }

    return confirm('Konfirmasi pembayaran ini? Jurnal akan otomatis dibuat.');
}

// ── Init ─────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var check = document.getElementById('autoJournalCheck');
    check.addEventListener('change', toggleAutoJournal);

    // Jalankan saat load (untuk handle old() value)
    toggleAutoJournal();
    updatePreview();
});
</script>
@endsection
