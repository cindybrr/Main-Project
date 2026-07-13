@extends('layouts.app')

@section('title', 'Upload Bukti Pembelian')

@section('page-title', 'Upload Bukti Pembelian')

@section('styles')
<style>
    /* ─── Breadcrumb ─────────────────────────────────────── */
    .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; transition: color 0.2s ease; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    /* ─── Cards ───────────────────────────────────────────── */
    .detail-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 18px 25px;
        border-bottom: 1px solid var(--border);
        background-color: var(--bg-card);
    }
    .detail-card-header h5 {
        margin: 0;
        font-weight: 600;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
    }
    .detail-card-body { padding: 25px; }

    /* ─── Info Table ──────────────────────────────────────── */
    .info-table { width: 100%; border-collapse: collapse; }
    .info-table tr { border-bottom: 1px solid var(--border-light); }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th {
        padding: 12px 0;
        font-weight: 600;
        color: var(--text-secondary);
        width: 200px;
        vertical-align: top;
        font-size: 14px;
    }
    .info-table td {
        padding: 12px 0;
        color: var(--text-dark);
        font-size: 14px;
    }

    /* ─── Asset Info Banner ───────────────────────────────── */
    .asset-banner {
        background: var(--pink-600);
        border-radius: var(--r-lg);
        padding: 22px 25px;
        color: white;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }
    .asset-banner h5 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0.95;
    }
    .asset-banner-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
    }
    .asset-banner-item {
        background: rgba(255, 255, 255, 0.12);
        padding: 14px 16px;
        border-radius: var(--r-md);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .asset-banner-item label {
        font-size: 11px;
        opacity: 0.8;
        margin-bottom: 5px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    .asset-banner-item .value {
        font-size: 15px;
        font-weight: 700;
    }
    .asset-banner-item .value.green { color: #6ee7b7; }

    /* ─── Form Elements ───────────────────────────────────── */
    .form-group { margin-bottom: 22px; }
    .form-label {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-size: 14px;
    }
    .form-label .required { color: #ef4444; }
    .form-label .optional { color: var(--text-muted); font-weight: 400; font-size: 13px; }

    .form-control-custom {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background-color: var(--bg-card);
        font-family: inherit;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .form-control-custom:focus {
        outline: none;
        border-color: var(--text-secondary);
        box-shadow: 0 0 0 3px rgba(240, 25, 125, 0.1);
    }
    .form-control-custom.is-invalid {
        border-color: #ef4444;
    }
    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    /* ─── File Upload ─────────────────────────────────────── */
    .file-upload-wrapper {
        position: relative;
    }
    .file-upload-input {
        width: 100%;
        padding: 11px 14px;
        border: 2px dashed var(--pink-200);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background-color: var(--bg-card);
        cursor: pointer;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .file-upload-input:hover {
        border-color: var(--text-secondary);
        background-color: var(--bg-card);
    }
    .file-upload-input:focus {
        outline: none;
        border-color: var(--text-secondary);
        box-shadow: 0 0 0 3px rgba(240, 25, 125, 0.1);
    }
    .file-upload-input.is-invalid { border-color: #ef4444; }

    .file-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 7px;
        font-size: 13px;
        color: var(--text-muted);
    }
    .file-hint i { color: #10b981; }

    /* ─── Preview ─────────────────────────────────────────── */
    .preview-container {
        margin-top: 14px;
        padding: 18px;
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        display: none;
    }
    .preview-container.active { display: block; }
    .preview-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .image-preview {
        max-width: 100%;
        max-height: 380px;
        border-radius: var(--r-md);
        box-shadow: 0 2px 8px rgba(240,25,125,0.08);
        display: none;
    }
    .pdf-preview {
        display: none;
        align-items: center;
        gap: 14px;
        padding: 14px;
        background-color: var(--bg-card);
        border-radius: var(--r-md);
        border: 1px solid var(--border);
    }
    .pdf-preview i { font-size: 44px; color: #ef4444; }
    .pdf-info .filename { font-weight: 600; color: var(--text-primary); margin-bottom: 4px; font-size: 14px; }
    .pdf-info .filesize { font-size: 13px; color: var(--text-muted); }

    /* ─── Existing Evidence Alert ─────────────────────────── */
    .evidence-alert {
        background-color: var(--bg-card);
        border-left: 4px solid #ff6fab;
        border-radius: var(--r-md);
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .evidence-alert i { font-size: 20px; color: #ff6fab; margin-top: 2px; flex-shrink: 0; }
    .evidence-alert-body h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 6px;
    }
    .evidence-alert-body p { font-size: 13px; color: var(--text-secondary); margin: 0 0 4px 0; }
    .evidence-alert-body ul { margin: 6px 0; padding-left: 18px; }
    .evidence-alert-body li { font-size: 13px; color: var(--text-secondary); margin-bottom: 3px; }

    /* ─── Char Counter ────────────────────────────────────── */
    .char-counter {
        text-align: right;
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 5px;
    }

    /* ─── Action Buttons ──────────────────────────────────── */
    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 4px;
    }
    .btn-submit {
        padding: 11px 24px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(240, 25, 125, 0.4);
        color: white;
    }
    .btn-submit:disabled {
        background: var(--text-muted);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .btn-back {
        padding: 11px 24px;
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-back:hover {
        background: var(--bg-card);
        border-color: var(--border);
        color: var(--text-primary);
    }

    /* ─── Help Card ───────────────────────────────────────── */
    .help-card {
        background-color: var(--bg-card);
        border-left: 4px solid #ff6fab;
        border-radius: var(--r-md);
        padding: 18px 20px;
        margin-top: 4px;
    }
    .help-card h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .help-card ul {
        margin: 0;
        padding-left: 18px;
    }
    .help-card li {
        color: var(--text-secondary);
        font-size: 13px;
        margin-bottom: 5px;
    }
    .help-card li:last-child { margin-bottom: 0; }

    /* ─── Alert Messages ──────────────────────────────────── */
    .alert-msg {
        padding: 14px 18px;
        border-radius: var(--r-md);
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
    }
    .alert-msg i { font-size: 18px; margin-top: 1px; flex-shrink: 0; }
    .alert-msg.success { background-color: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
    .alert-msg.error   { background-color: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

    /* ─── Status Badge ────────────────────────────────────── */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-cyan    { background: #cffafe; color: #155e75; }

    /* ─── Responsive ──────────────────────────────────────── */
    @media (max-width: 768px) {
        .asset-banner-grid { grid-template-columns: 1fr 1fr; }
        .action-buttons { flex-direction: column; }
        .btn-submit, .btn-back { width: 100%; justify-content: center; }
    }
    @media (max-width: 480px) {
        .asset-banner-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- ── Breadcrumb ── --}}
<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('finance.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('finance.requests.index') }}">Review Pengajuan</a></div>
    <div class="breadcrumb-item active">Upload Bukti Pembelian</div>
</nav>

{{-- ── Page Header ── --}}
<div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:28px;">
    <div>
        <h3 style="font-weight:700; margin-bottom:5px; color:var(--text-primary);">Upload Bukti Pembelian</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Upload bukti pembelian untuk aset yang telah didanai</p>
    </div>
    <a href="{{ route('finance.requests.show', $assetRequest->id) }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

{{-- ── Alert Messages ── --}}
@if(session('success'))
    <div class="alert-msg success">
        <i class="fas fa-check-circle"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="alert-msg error">
        <i class="fas fa-exclamation-circle"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="alert-msg error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ── Asset Info Banner ── --}}
<div class="asset-banner">
    <h5><i class="fas fa-box"></i> Informasi Aset</h5>
    <div class="asset-banner-grid">
        <div class="asset-banner-item">
            <label>Nama Aset</label>
            <div class="value">{{ $assetRequest->asset_name }}</div>
        </div>
        <div class="asset-banner-item">
            <label>Kategori</label>
            <div class="value">{{ $assetRequest->category->name ?? $assetRequest->category }}</div>
        </div>
        <div class="asset-banner-item">
            <label>Budget Disetujui</label>
            <div class="value green">Rp {{ number_format($assetRequest->approved_budget ?? $assetRequest->estimated_budget ?? ($assetRequest->estimated_price * $assetRequest->quantity), 0, ',', '.') }}</div>
        </div>
        <div class="asset-banner-item">
            <label>Status</label>
            <div class="value">
                <span class="status-badge badge-cyan">
                    <i class="fas fa-money-bill-wave"></i>
                    {{ $assetRequest->getStatusLabel() }}
                </span>
            </div>
        </div>
        @if($assetRequest->description)
        <div class="asset-banner-item" style="grid-column: 1 / -1;">
            <label>Deskripsi</label>
            <div class="value" style="font-size:14px; font-weight:400; opacity:0.9;">{{ $assetRequest->description }}</div>
        </div>
        @endif
    </div>
</div>

{{-- ── Existing Evidence Notice ── --}}
@if($existingEvidence)
    <div class="evidence-alert">
        <i class="fas fa-info-circle"></i>
        <div class="evidence-alert-body">
            <h6>Bukti Sudah Pernah Diupload</h6>
            <p>Bukti pembelian sebelumnya:</p>
            <ul>
                <li>File: <strong>{{ $existingEvidence->file_name }}</strong></li>
                <li>Tanggal: <strong>{{ $existingEvidence->created_at->format('d M Y, H:i') }}</strong></li>
            </ul>
            <a href="{{ $existingEvidence->file_url }}" target="_blank"
               style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:#ff6fab;color:white;border-radius:6px;font-size:13px;font-weight:600;text-decoration:none;margin-top:4px;">
                <i class="fas fa-eye"></i> Lihat File
            </a>
            <p style="margin-top:10px; font-size:12px; opacity:0.8;">Upload file baru untuk mengganti bukti yang ada.</p>
        </div>
    </div>
@endif

{{-- ── Upload Form Card ── --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h5><i class="fas fa-cloud-upload-alt" style="color:var(--pink-500);"></i> Form Upload Bukti Pembelian</h5>
    </div>
    <div class="detail-card-body">
        <form action="{{ route('staff.staff.evidence.store', $assetRequest->id) }}" method="POST" enctype="multipart/form-data" id="evidenceForm">
            @csrf

            {{-- File Upload --}}
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-file-upload" style="color:var(--pink-500);"></i>
                    File Bukti Pembelian <span class="required">*</span>
                </label>
                <div class="file-upload-wrapper">
                    <input type="file"
                           class="file-upload-input @error('file') is-invalid @enderror"
                           id="file"
                           name="file"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>
                </div>
                <div class="file-hint">
                    <i class="fas fa-check-circle"></i>
                    <span>Format: <strong>PDF, JPG, JPEG, PNG</strong> &nbsp;|&nbsp; Maksimal: <strong>2MB</strong></span>
                </div>
                @error('file')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror

                {{-- Preview --}}
                <div id="previewContainer" class="preview-container">
                    <div class="preview-label">
                        <i class="fas fa-eye"></i> Preview File
                    </div>
                    <img id="imagePreview" class="image-preview" alt="Preview">
                    <div id="pdfPreview" class="pdf-preview">
                        <i class="fas fa-file-pdf"></i>
                        <div class="pdf-info">
                            <div class="filename" id="pdfFileName">-</div>
                            <div class="filesize" id="pdfFileSize">-</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label class="form-label" for="description">
                    <i class="fas fa-comment-alt" style="color:var(--text-muted);"></i>
                    Keterangan Tambahan <span class="optional">(Opsional)</span>
                </label>
                <textarea class="form-control-custom @error('description') is-invalid @enderror"
                          id="description"
                          name="description"
                          rows="4"
                          maxlength="1000"
                          placeholder="Tambahkan keterangan jika diperlukan, misalnya: nomor invoice, tanggal pembelian, catatan khusus, dll.">{{ old('description') }}</textarea>
                <div class="char-counter">
                    <span id="charCount">{{ strlen(old('description', '')) }}</span> / 1000 karakter
                </div>
                @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="action-buttons">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-upload"></i> Upload Bukti
                </button>
                <a href="{{ route('finance.requests.show', $assetRequest->id) }}" class="btn-back">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ── Help Card ── --}}
<div class="help-card">
    <h6><i class="fas fa-lightbulb"></i> Tips Upload Bukti</h6>
    <ul>
        <li>Pastikan file bukti pembelian jelas dan mudah dibaca</li>
        <li>Upload invoice, kuitansi, atau bukti transfer pembayaran</li>
        <li>Periksa kembali file sebelum mengupload</li>
        <li>Setelah upload berhasil, status permintaan akan berubah menjadi <strong>Completed</strong></li>
    </ul>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── File Preview ──────────────────────────────────────
    const fileInput       = document.getElementById('file');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview    = document.getElementById('imagePreview');
    const pdfPreview      = document.getElementById('pdfPreview');
    const pdfFileName     = document.getElementById('pdfFileName');
    const pdfFileSize     = document.getElementById('pdfFileSize');

    fileInput.addEventListener('change', function (e) {
        const file = e.target.files[0];

        if (!file) {
            previewContainer.classList.remove('active');
            return;
        }

        const fileSizeMB = file.size / 1024 / 1024;

        if (fileSizeMB > 2) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            fileInput.value = '';
            previewContainer.classList.remove('active');
            return;
        }

        previewContainer.classList.add('active');

        if (file.type.startsWith('image/')) {
            imagePreview.style.display = 'block';
            pdfPreview.style.display   = 'none';

            const reader = new FileReader();
            reader.onload = function (e) { imagePreview.src = e.target.result; };
            reader.readAsDataURL(file);

        } else if (file.type === 'application/pdf') {
            imagePreview.style.display = 'none';
            pdfPreview.style.display   = 'flex';
            pdfFileName.textContent    = file.name;
            pdfFileSize.textContent    = fileSizeMB.toFixed(2) + ' MB';
        }
    });

    // ── Character Counter ─────────────────────────────────
    const description = document.getElementById('description');
    const charCount   = document.getElementById('charCount');

    description.addEventListener('input', function () {
        charCount.textContent = this.value.length;
    });

    // ── Submit Loading State ──────────────────────────────
    const form      = document.getElementById('evidenceForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
    });
});
</script>
@endsection
