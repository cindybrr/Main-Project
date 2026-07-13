@extends('layouts.app')

@section('title', 'Upload Bukti Pembelian')
@section('page-title', 'Upload Bukti Pembelian')

@section('styles')
<style>
    /* ── Breadcrumb ── */
    .breadcrumb {
        background: transparent; padding: 0; margin-bottom: 20px;
        display: flex; gap: 10px; align-items: center; font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; transition: color 0.2s; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    /* ── Layout ── */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 1024px) { .form-grid { grid-template-columns: 1fr; } }

    /* ── Cards ── */
    .form-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 20px;
    }
    .form-card-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .form-card-header h5 {
        margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary);
        display: flex; align-items: center; gap: 8px;
    }
    .form-card-body { padding: 24px; }

    /* ── Form elements ── */
    .form-group { margin-bottom: 20px; }
    .form-group:last-child { margin-bottom: 0; }

    .form-label {
        display: block; font-weight: 600; color: var(--text-primary);
        margin-bottom: 7px; font-size: 14px;
    }
    .form-label .req { color: #ef4444; }
    .form-label .opt { color: var(--text-muted); font-weight: 400; font-size: 12px; }

    .form-select,
    .form-textarea {
        width: 100%; padding: 10px 14px;
        border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 14px; color: var(--text-primary); font-family: inherit;
        background: var(--bg-card); transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .form-select:focus,
    .form-textarea:focus {
        outline: none; border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200,0,94,0.08);
    }
    .form-textarea { resize: vertical; min-height: 100px; }

    /* ── File drop zone ── */
    .drop-zone {
        border: 2px dashed var(--pink-200); border-radius: var(--r-md);
        padding: 36px 20px; text-align: center;
        background: var(--bg-card); cursor: pointer;
        transition: all 0.2s;
    }
    .drop-zone:hover, .drop-zone.dragover {
        border-color: var(--primary-color);
        background: var(--bg-card);
    }
    .drop-zone i { font-size: 40px; color: var(--text-muted); margin-bottom: 12px; display: block; }
    .drop-zone p { margin: 0; color: var(--text-muted); font-size: 14px; }
    .drop-zone strong { color: var(--primary-color); }
    .drop-zone small { display: block; margin-top: 6px; color: var(--text-muted); font-size: 12px; }

    /* ── File selected state ── */
    .file-selected {
        display: none; align-items: center; gap: 14px;
        padding: 14px 16px; background: #f0fdf4;
        border: 2px solid #bbf7d0; border-radius: var(--r-md); margin-top: 12px;
    }
    .file-selected.show { display: flex; }
    .file-selected-icon { font-size: 32px; flex-shrink: 0; }
    .file-selected-icon.pdf { color: #dc2626; }
    .file-selected-icon.img { color: var(--text-secondary); }
    .file-selected-info { flex: 1; }
    .file-selected-name { font-weight: 600; color: var(--text-primary); font-size: 14px; margin-bottom: 2px; }
    .file-selected-size { font-size: 12px; color: var(--text-muted); }
    .btn-remove-file {
        background: none; border: none; color: var(--text-muted);
        cursor: pointer; font-size: 18px; padding: 4px;
        transition: color 0.2s;
    }
    .btn-remove-file:hover { color: #ef4444; }

    /* ── Asset info card (gradient) ── */
    .asset-info-card {
        background: var(--pink-600);
        border-radius: var(--r-md); padding: 20px; color: white; margin-top: 16px;
        display: none;
    }
    .asset-info-card.show { display: block; }
    .asset-info-card h6 {
        font-size: 13px; font-weight: 700; margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px; opacity: 0.9;
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    .asset-info-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
    }
    .asset-info-item {
        background: rgba(255,255,255,0.12); border-radius: var(--r-md); padding: 12px;
    }
    .asset-info-item label {
        font-size: 11px; opacity: 0.8; display: block;
        margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.4px;
    }
    .asset-info-item .val { font-size: 14px; font-weight: 700; }

    /* ── Preview panel (right column) ── */
    .preview-panel {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; position: sticky; top: 20px;
    }
    .preview-panel-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 8px;
    }
    .preview-panel-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }
    .preview-panel-body { padding: 0; }

    .preview-empty {
        padding: 60px 20px; text-align: center; color: var(--text-muted);
    }
    .preview-empty i { font-size: 52px; margin-bottom: 14px; display: block; }
    .preview-empty p { font-size: 14px; margin: 0; }

    .preview-image-wrap { text-align: center; padding: 16px; }
    .preview-image-wrap img {
        max-width: 100%; max-height: 520px;
        border-radius: var(--r-md); box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .preview-pdf-wrap iframe {
        width: 100%; height: 560px; border: none; display: block;
    }

    /* ── Buttons ── */
    .btn-submit {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 28px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white; border: none; border-radius: var(--r-md);
        font-size: 14px; font-weight: 700; cursor: pointer;
        transition: all 0.2s;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(200,0,94,0.35); }
    .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; box-shadow: none; }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 22px; background: var(--bg-card); color: var(--text-secondary);
        border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 14px; font-weight: 600; text-decoration: none;
        transition: all 0.2s;
    }
    .btn-cancel:hover { background: var(--bg-card); color: var(--text-primary); }

    /* ── Alert ── */
    .alert {
        padding: 13px 16px; border-radius: var(--r-md); margin-bottom: 18px;
        display: flex; align-items: flex-start; gap: 10px; font-size: 14px;
    }
    .alert i { font-size: 17px; margin-top: 1px; flex-shrink: 0; }
    .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
    .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
    .alert-info    { background: #fef3c7; color: #92400e; border-left: 4px solid #f59e0b; }

    /* ── Empty state ── */
    .empty-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        padding: 60px 30px; text-align: center;
    }
    .empty-card i { font-size: 60px; color: var(--pink-200); margin-bottom: 20px; display: block; }
    .empty-card h4 { font-size: 20px; color: var(--text-primary); margin-bottom: 8px; }
    .empty-card p  { color: var(--text-muted); margin-bottom: 24px; }

    /* ── Help card ── */
    .help-card {
        background: var(--bg-card); border-left: 4px solid #ff6fab;
        border-radius: var(--r-md); padding: 16px 20px; margin-top: 4px;
    }
    .help-card h6 {
        font-size: 13px; font-weight: 700; color: var(--text-secondary);
        margin-bottom: 10px; display: flex; align-items: center; gap: 7px;
    }
    .help-card ul { margin: 0; padding-left: 18px; }
    .help-card li { color: var(--text-secondary); font-size: 13px; margin-bottom: 5px; }
    .help-card li:last-child { margin-bottom: 0; }

    .char-counter { text-align: right; font-size: 12px; color: var(--text-muted); margin-top: 4px; }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('staff.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item active">Upload Bukti Pembelian</div>
</nav>

{{-- Page Header --}}
<div style="margin-bottom:24px;">
    <h3 style="font-weight:800; margin-bottom:4px; color:var(--text-primary);">Upload Bukti Pembelian</h3>
    <p style="color:var(--text-muted); margin:0; font-size:14px;">Upload bukti pembelian untuk aset yang sudah dicairkan dananya</p>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>
@endif
@if(session('error'))
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>
@endif
@if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:6px 0 0; padding-left:18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

@if($assetRequests->isEmpty())
    {{-- Empty State --}}
    <div class="empty-card">
        <i class="fas fa-inbox"></i>
        <h4>Tidak Ada Aset yang Perlu Diupload Bukti</h4>
        <p>Anda belum memiliki aset dengan status <strong>"Dana Dicairkan"</strong>, atau semua aset sudah memiliki bukti yang sedang direview / sudah disetujui.</p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('staff.dashboard') }}" class="btn-cancel">
                <i class="fas fa-home"></i> Kembali ke Dashboard
            </a>
            <a href="{{ route('staff.request.index') }}" class="btn-submit" style="text-decoration:none;">
                <i class="fas fa-list"></i> Lihat Semua Pengajuan
            </a>
        </div>
    </div>

@else

    <form action="{{ route('staff.evidence.store') }}" method="POST" enctype="multipart/form-data" id="evidenceForm">
        @csrf

        <div class="form-grid">

            {{-- ══ LEFT: Form ══ --}}
            <div>

                {{-- Info alert --}}
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        Terdapat <strong>{{ $assetRequests->count() }}</strong> aset dengan status
                        <strong>"Dana Dicairkan"</strong> yang menunggu bukti pembelian.
                    </div>
                </div>

                {{-- Pilih Aset --}}
                <div class="form-card">
                    <div class="form-card-header">
                        <h5><i class="fas fa-box" style="color:var(--info-color);"></i> Pilih Aset</h5>
                    </div>
                    <div class="form-card-body">
                        <div class="form-group">
                            <label class="form-label">
                                Aset yang Sudah Dicairkan <span class="req">*</span>
                            </label>
                            <select name="asset_request_id" id="asset_request_id" class="form-select" required>
                                <option value="">-- Pilih Aset --</option>
                                @foreach($assetRequests as $req)
                                    <option value="{{ $req->id }}"
                                            data-name="{{ $req->asset_name }}"
                                            data-category="{{ $req->category->name ?? 'N/A' }}"
                                            data-quantity="{{ $req->quantity }}"
                                            data-price="{{ number_format($req->estimated_price, 0, ',', '.') }}"
                                            data-total="{{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}"
                                            data-disbursed="{{ $req->fundDisbursement ? number_format($req->fundDisbursement->amount, 0, ',', '.') : '-' }}"
                                            data-date="{{ $req->fundDisbursement ? $req->fundDisbursement->disbursement_date->format('d M Y') : '-' }}"
                                            {{ (old('asset_request_id') == $req->id || request('asset') == $req->id) ? 'selected' : '' }}>
                                        {{ $req->asset_name }} — Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Asset detail --}}
                        <div class="asset-info-card" id="assetDetail">
                            <h6><i class="fas fa-info-circle"></i> Detail Aset Terpilih</h6>
                            <div class="asset-info-grid">
                                <div class="asset-info-item">
                                    <label>Nama Aset</label>
                                    <div class="val" id="detailName">-</div>
                                </div>
                                <div class="asset-info-item">
                                    <label>Kategori</label>
                                    <div class="val" id="detailCategory">-</div>
                                </div>
                                <div class="asset-info-item">
                                    <label>Jumlah</label>
                                    <div class="val" id="detailQuantity">-</div>
                                </div>
                                <div class="asset-info-item">
                                    <label>Total Nilai</label>
                                    <div class="val" id="detailTotal">-</div>
                                </div>
                                <div class="asset-info-item">
                                    <label>Dana Dicairkan</label>
                                    <div class="val" id="detailDisbursed" style="color:#6ee7b7;">-</div>
                                </div>
                                <div class="asset-info-item">
                                    <label>Tanggal Pencairan</label>
                                    <div class="val" id="detailDate">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Upload File --}}
                <div class="form-card">
                    <div class="form-card-header">
                        <h5><i class="fas fa-cloud-upload-alt" style="color:#10b981;"></i> File Bukti</h5>
                    </div>
                    <div class="form-card-body">
                        <div class="form-group">
                            <label class="form-label">
                                Upload File Bukti Pembelian <span class="req">*</span>
                            </label>

                            {{-- Drop zone --}}
                            <div class="drop-zone" id="dropZone" onclick="document.getElementById('file').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Klik atau <strong>drag & drop</strong> file ke sini</p>
                                <small>Format: JPG, JPEG, PNG, PDF &nbsp;|&nbsp; Maksimal 5 MB</small>
                            </div>
                            <input type="file" id="file" name="file"
                                   accept=".jpg,.jpeg,.png,.pdf" required
                                   style="display:none;">

                            {{-- File selected info --}}
                            <div class="file-selected" id="fileSelected">
                                <i class="fas fa-file file-selected-icon" id="fileIcon"></i>
                                <div class="file-selected-info">
                                    <div class="file-selected-name" id="fileName">-</div>
                                    <div class="file-selected-size" id="fileSize">-</div>
                                </div>
                                <button type="button" class="btn-remove-file" id="removeFile" title="Hapus file">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tanggal Beli & Nominal --}}
                <div class="form-card">
                    <div class="form-card-header">
                        <h5><i class="fas fa-receipt" style="color:#f59e0b;"></i> Detail Pembelian</h5>
                    </div>
                    <div class="form-card-body">
                        <div class="form-group">
                            <label class="form-label">
                                Tanggal Pembelian <span class="req">*</span>
                            </label>
                            <input type="date"
                                   name="purchase_date"
                                   id="purchase_date"
                                   class="form-select"
                                   value="{{ old('purchase_date') }}"
                                   max="{{ date('Y-m-d') }}"
                                   required>
                            <small style="color:var(--text-muted); font-size:12px; margin-top:5px; display:block;">
                                Sesuai tanggal yang tertera di bukti pembelian / invoice
                            </small>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">
                                Nominal Pembelian (Rp) <span class="req">*</span>
                            </label>
                            <div style="position:relative;">
                                <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-weight:600; font-size:14px; pointer-events:none;">Rp</span>
                                <input type="text"
                                       id="actual_amount_display"
                                       class="form-select"
                                       style="padding-left:40px;"
                                       value="{{ old('actual_amount') ? number_format(old('actual_amount'), 0, ',', '.') : '' }}"
                                       placeholder="0"
                                       inputmode="numeric"
                                       autocomplete="off"
                                       required>
                                <input type="hidden"
                                       name="actual_amount"
                                       id="actual_amount"
                                       value="{{ old('actual_amount') }}">
                            </div>
                            </div>
                            <div style="margin-top:6px; font-size:13px; color:var(--text-muted);" id="nominalFormatted"></div>
                            <small style="color:var(--text-muted); font-size:12px; margin-top:3px; display:block;">
                                Nominal aktual sesuai bukti pembelian. Akan digunakan sebagai nominal jurnal.
                            </small>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="form-card">
                    <div class="form-card-header">
                        <h5><i class="fas fa-comment-alt" style="color:var(--pink-500);"></i> Keterangan</h5>
                    </div>
                    <div class="form-card-body">
                        <div class="form-group">
                            <label class="form-label">
                                Deskripsi / Keterangan <span class="opt">(Opsional)</span>
                            </label>
                            <textarea name="description" id="description" class="form-textarea"
                                      rows="5" maxlength="1000"
                                      placeholder="Contoh: Invoice dari vendor, kuitansi pembayaran, atau foto aset yang sudah diterima...">{{ old('description') }}</textarea>
                            <div class="char-counter"><span id="charCount">0</span> / 1000 karakter</div>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-upload"></i> Upload Bukti
                    </button>
                    <a href="{{ route('staff.evidence.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>

                {{-- Help card --}}
                <div class="help-card">
                    <h6><i class="fas fa-lightbulb"></i> Tips Upload Bukti</h6>
                    <ul>
                        <li>Pastikan file bukti pembelian jelas dan mudah dibaca</li>
                        <li>Upload invoice, kuitansi, atau bukti transfer pembayaran</li>
                        <li>Periksa kembali file sebelum mengupload</li>
                        <li>Setelah upload berhasil, bukti akan direview oleh Finance</li>
                    </ul>
                </div>

            </div>

            {{-- ══ RIGHT: Preview ══ --}}
            <div>
                <div class="preview-panel">
                    <div class="preview-panel-header">
                        <i class="fas fa-eye" style="color:#10b981;"></i>
                        <h5>Preview File</h5>
                    </div>
                    <div class="preview-panel-body">
                        <div class="preview-empty" id="previewEmpty">
                            <i class="fas fa-file-image"></i>
                            <p>Preview akan muncul setelah<br>Anda memilih file</p>
                        </div>
                        <div class="preview-image-wrap" id="previewImageWrap" style="display:none;">
                            <img id="imagePreview" src="" alt="Preview">
                        </div>
                        <div class="preview-pdf-wrap" id="previewPdfWrap" style="display:none;">
                            <iframe id="pdfPreview" src=""></iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Asset select → detail card ── */
    const assetSelect = document.getElementById('asset_request_id');
    const assetDetail = document.getElementById('assetDetail');

    function updateAssetDetail() {
        const opt = assetSelect.options[assetSelect.selectedIndex];
        if (assetSelect.value) {
            document.getElementById('detailName').textContent      = opt.dataset.name;
            document.getElementById('detailCategory').textContent  = opt.dataset.category;
            document.getElementById('detailQuantity').textContent  = opt.dataset.quantity + ' unit';
            document.getElementById('detailTotal').textContent     = 'Rp ' + opt.dataset.total;
            document.getElementById('detailDisbursed').textContent = 'Rp ' + opt.dataset.disbursed;
            document.getElementById('detailDate').textContent      = opt.dataset.date;
            assetDetail.classList.add('show');
        } else {
            assetDetail.classList.remove('show');
        }
    }

    assetSelect.addEventListener('change', updateAssetDetail);
    if (assetSelect.value) updateAssetDetail();

    /* ── File input & drop zone ── */
    const fileInput      = document.getElementById('file');
    const dropZone       = document.getElementById('dropZone');
    const fileSelected   = document.getElementById('fileSelected');
    const fileIcon       = document.getElementById('fileIcon');
    const fileName       = document.getElementById('fileName');
    const fileSize       = document.getElementById('fileSize');
    const removeFileBtn  = document.getElementById('removeFile');

    const previewEmpty     = document.getElementById('previewEmpty');
    const previewImageWrap = document.getElementById('previewImageWrap');
    const previewPdfWrap   = document.getElementById('previewPdfWrap');
    const imagePreview     = document.getElementById('imagePreview');
    const pdfPreview       = document.getElementById('pdfPreview');

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1024 / 1024).toFixed(2) + ' MB';
    }

    function handleFile(file) {
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan JPG, JPEG, PNG, atau PDF.');
            fileInput.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 5 MB.');
            fileInput.value = '';
            return;
        }

        // Show file info
        const isPdf = file.type === 'application/pdf';
        fileIcon.className = 'fas file-selected-icon ' + (isPdf ? 'fa-file-pdf pdf' : 'fa-image img');
        fileName.textContent = file.name;
        fileSize.textContent = formatSize(file.size);
        fileSelected.classList.add('show');
        dropZone.style.display = 'none';

        // Preview
        previewEmpty.style.display = 'none';
        if (isPdf) {
            previewImageWrap.style.display = 'none';
            previewPdfWrap.style.display   = 'block';
            const url = URL.createObjectURL(file);
            pdfPreview.src = url;
        } else {
            previewPdfWrap.style.display   = 'none';
            previewImageWrap.style.display = 'block';
            const reader = new FileReader();
            reader.onload = e => { imagePreview.src = e.target.result; };
            reader.readAsDataURL(file);
        }
    }

    fileInput.addEventListener('change', () => handleFile(fileInput.files[0]));

    removeFileBtn.addEventListener('click', () => {
        fileInput.value = '';
        fileSelected.classList.remove('show');
        dropZone.style.display = 'block';
        previewEmpty.style.display = 'block';
        previewImageWrap.style.display = 'none';
        previewPdfWrap.style.display   = 'none';
        imagePreview.src = '';
        pdfPreview.src   = '';
    });

    // Drag & drop
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            handleFile(file);
        }
    });

    /* ── Nominal formatter ── */
    const actualAmountDisplay = document.getElementById('actual_amount_display');
    const actualAmountHidden  = document.getElementById('actual_amount');
    const nominalFormatted    = document.getElementById('nominalFormatted');

    function formatRibuan(val) {
        return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    if (actualAmountDisplay) {
        actualAmountDisplay.addEventListener('input', function () {
            // Ambil hanya angka
            const raw = this.value.replace(/\./g, '').replace(/\D/g, '');
            const num = parseInt(raw, 10);

            // Format tampilan dengan titik ribuan
            if (raw.length > 0) {
                this.value = formatRibuan(raw);
            }

            // Simpan nilai mentah ke hidden input
            actualAmountHidden.value = raw || '';

            // Update teks preview di bawah
            if (num > 0) {
                nominalFormatted.textContent = 'Rp ' + num.toLocaleString('id-ID');
                nominalFormatted.style.color = '#059669';
                nominalFormatted.style.fontWeight = '600';
            } else {
                nominalFormatted.textContent = '';
            }
        });

        // Trigger on load jika ada old value
        if (actualAmountDisplay.value) {
            actualAmountDisplay.dispatchEvent(new Event('input'));
        }
    }

    /* ── Char counter ── */
    const desc      = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    desc.addEventListener('input', () => { charCount.textContent = desc.value.length; });
    charCount.textContent = desc.value.length;

    /* ── Submit loading state ── */
    const form      = document.getElementById('evidenceForm');
    const submitBtn = document.getElementById('submitBtn');
    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
    });
});
</script>
@endsection
