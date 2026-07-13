@extends('layouts.app')

@section('title', 'Ganti Bukti Pembelian - Asset Management')
@section('page-title', 'Ganti Bukti Pembelian')

@section('styles')
<style>
    .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 25px;
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title h3 {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .btn-back {
        padding: 10px 20px;
        background-color: var(--bg-card);
        color: var(--text-secondary);
        border: 2px solid var(--border-color);
        border-radius: var(--r-md);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background-color: var(--bg-page);
        border-color: var(--text-secondary);
    }

    .warning-banner {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-left: 4px solid var(--warning-color);
        padding: 20px 25px;
        border-radius: var(--r-lg);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .warning-icon {
        font-size: 36px;
        color: var(--warning-color);
    }

    .warning-content h4 {
        margin: 0 0 5px 0;
        color: #92400e;
        font-size: 18px;
        font-weight: 600;
    }

    .warning-content p {
        margin: 0;
        color: #78350f;
        font-size: 14px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .current-evidence {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 25px;
        box-shadow: var(--shadow-sm);
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--accent-orange);
    }

    .current-preview {
        border: 2px solid var(--border-color);
        border-radius: var(--r-lg);
        overflow: hidden;
        background-color: var(--bg-page);
        margin-bottom: 15px;
    }

    .preview-image {
        width: 100%;
        height: auto;
        display: block;
    }

    .preview-pdf {
        width: 100%;
        height: 400px;
        border: none;
    }

    .file-info-box {
        background-color: var(--bg-page);
        padding: 15px;
        border-radius: var(--r-md);
    }

    .file-info-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .file-info-item:last-child {
        border-bottom: none;
    }

    .file-info-label {
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .file-info-value {
        color: var(--text-dark);
        font-size: 13px;
    }

    .new-evidence {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 25px;
        box-shadow: var(--shadow-sm);
    }

    .upload-area {
        border: 2px dashed var(--border-color);
        border-radius: var(--r-lg);
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background-color: var(--bg-page);
        margin-bottom: 20px;
    }

    .upload-area:hover {
        border-color: var(--warning-color);
        background-color: rgba(245, 158, 11, 0.05);
    }

    .upload-area.active {
        border-color: var(--accent-orange);
        background-color: rgba(245, 158, 11, 0.1);
    }

    .upload-icon {
        font-size: 64px;
        color: var(--warning-color);
        margin-bottom: 15px;
        opacity: 0.7;
    }

    .upload-text h4 {
        color: var(--text-dark);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .upload-text p {
        color: var(--text-secondary);
        font-size: 14px;
        margin-bottom: 15px;
    }

    .file-info {
        background-color: var(--bg-page);
        padding: 15px;
        border-radius: var(--r-md);
        margin-bottom: 20px;
        display: none;
    }

    .file-info.show {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .file-icon {
        font-size: 40px;
        color: var(--success-color);
    }

    .file-details h5 {
        margin: 0 0 5px 0;
        color: var(--text-dark);
        font-size: 16px;
        font-weight: 600;
    }

    .file-size {
        color: var(--text-secondary);
        font-size: 13px;
    }

    .btn-remove-file {
        margin-left: auto;
        padding: 8px 16px;
        background-color: var(--danger-color);
        color: white;
        border: none;
        border-radius: var(--r-sm);
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
    }

    .btn-remove-file:hover {
        background-color: #dc2626;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 14px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: var(--r-md);
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--warning-color);
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.15);
    }

    .form-text {
        color: var(--text-secondary);
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .info-box {
        background-color: var(--bg-page);
        border-left: 4px solid var(--info-color);
        border-radius: var(--r-md);
        padding: 15px 20px;
        margin-bottom: 25px;
    }

    .info-box ul {
        margin: 10px 0 0 0;
        padding-left: 20px;
        color: var(--text-primary);
        font-size: 13px;
    }

    .info-box li {
        margin-bottom: 5px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        color: white;
        padding: 14px 30px;
        border: none;
        border-radius: var(--r-md);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-cancel {
        background-color: var(--bg-card);
        color: var(--text-secondary);
        padding: 14px 30px;
        border: 2px solid var(--border-color);
        border-radius: var(--r-md);
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: var(--bg-page);
        border-color: var(--text-secondary);
        color: var(--text-secondary);
    }

    @media (max-width: 992px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-back {
            justify-content: center;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('staff.dashboard') }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('staff.evidence.index') }}">Kelola Bukti</a>
        </li>
        <li class="breadcrumb-item active">Ganti Bukti</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div class="page-title">
        <h3><i class="fas fa-edit"></i> Ganti Bukti Pembelian</h3>
        <span style="color: var(--primary-color); font-family: "Courier New', monospace; font-weight: 600;">
            {{ $request->request_code }}
        </span>
    </div>
    <a href="{{ route('staff.evidence.show', $request->id) }}" class="btn-back">
        <i class="fas fa-arrow-left"></i>
        <span>Kembali</span>
    </a>
</div>

<!-- Warning Banner -->
<div class="warning-banner">
    <div class="warning-icon">
        <i class="fas fa-exclamation-triangle"></i>
    </div>
    <div class="warning-content">
        <h4>Perhatian!</h4>
        <p>Mengganti bukti akan menghapus file lama dan memerlukan verifikasi ulang dari Finance.</p>
    </div>
</div>

<form action="{{ route('staff.evidence.update', $request->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
    @csrf
    @method('PUT')

    <div class="content-grid">
        <!-- Current Evidence -->
        <div class="current-evidence">
            <div class="section-title">
                <i class="fas fa-file-alt"></i>
                <span>Bukti Saat Ini</span>
            </div>

            <div class="current-preview">
                @php
                    $extension = pathinfo($request->evidence_file, PATHINFO_EXTENSION);
                    $filePath = Storage::url($request->evidence_file);
                @endphp

                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                    <img src="{{ $filePath }}" alt="Current Evidence" class="preview-image">
                @elseif(strtolower($extension) === 'pdf')
                    <iframe src="{{ $filePath }}" class="preview-pdf"></iframe>
                @else
                    <div style="padding: 40px; text-align: center;">
                        <i class="fas fa-file-alt" style="font-size: 60px; color: #dc3545; margin-bottom: 15px;"></i>
                        <p>File tidak dapat dipreview</p>
                    </div>
                @endif
            </div>

            <div class="file-info-box">
                <div class="file-info-item">
                    <span class="file-info-label">Nama File</span>
                    <span class="file-info-value">{{ basename($request->evidence_file) }}</span>
                </div>
                <div class="file-info-item">
                    <span class="file-info-label">Diupload</span>
                    <span class="file-info-value">{{ $request->evidence_uploaded_at->format('d M Y, H:i') }} WIB</span>
                </div>
                @if($request->evidence_notes)
                <div class="file-info-item">
                    <span class="file-info-label">Catatan</span>
                    <span class="file-info-value">{{ $request->evidence_notes }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- New Evidence Form -->
        <div class="new-evidence">
            <div class="section-title">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Upload Bukti Baru</span>
            </div>

            <div class="info-box">
                <strong style="color: var(--primary-color); font-size: 14px;">
                    <i class="fas fa-info-circle"></i> Panduan Upload
                </strong>
                <ul>
                    <li>Format: JPG, JPEG, PNG, atau PDF</li>
                    <li>Ukuran maksimal: 5 MB</li>
                    <li>Pastikan gambar jelas dan terbaca</li>
                    <li>File lama akan dihapus otomatis</li>
                </ul>
            </div>

            <!-- Upload Area -->
            <div class="upload-area" id="uploadArea">
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <div class="upload-text">
                    <h4>Upload Bukti Baru</h4>
                    <p>Klik atau drag file ke area ini</p>
                    <label for="evidence" class="btn-submit" style="cursor: pointer; display: inline-flex;">
                        <i class="fas fa-folder-open"></i>
                        <span>Pilih File</span>
                    </label>
                </div>
                <input type="file" 
                       id="evidence" 
                       name="evidence" 
                       accept=".jpg,.jpeg,.png,.pdf"
                       style="display: none;">
            </div>

            @error('evidence')
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    {{ $message }}
                </div>
            @enderror

            <!-- File Info (Hidden by default) -->
            <div class="file-info" id="fileInfo">
                <div class="file-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="file-details">
                    <h5 id="fileName">-</h5>
                    <span class="file-size" id="fileSize">-</span>
                </div>
                <button type="button" class="btn-remove-file" id="removeFile">
                    <i class="fas fa-times"></i> Hapus
                </button>
            </div>

            <!-- Notes -->
            <div style="margin-bottom: 20px;">
                <label for="notes" class="form-label">
                    Catatan (Opsional)
                </label>
                <textarea class="form-control" 
                          id="notes" 
                          name="notes" 
                          rows="4"
                          placeholder="Tambahkan catatan baru untuk bukti ini (opsional)">{{ old('notes', $request->evidence_notes) }}</textarea>
                <small class="form-text">Kosongkan jika tidak ada perubahan catatan</small>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <button type="submit" class="btn-submit" id="submitBtn">
            <i class="fas fa-save"></i>
            <span>Simpan Perubahan</span>
        </button>
        <a href="{{ route('staff.evidence.show', $request->id) }}" class="btn-cancel">
            <i class="fas fa-times"></i>
            <span>Batal</span>
        </a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('evidence');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFileBtn = document.getElementById('removeFile');
    const submitBtn = document.getElementById('submitBtn');

    // Click to upload
    uploadArea.addEventListener('click', (e) => {
        if (e.target !== fileInput && !e.target.closest('.btn-submit')) {
            fileInput.click();
        }
    });

    // Drag & Drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('active');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('active');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('active');
        
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFileSelect();
        }
    });

    // File input change
    fileInput.addEventListener('change', handleFileSelect);

    function handleFileSelect() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung! Gunakan JPG, JPEG, PNG, atau PDF.');
                fileInput.value = '';
                return;
            }
            
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 5 MB.');
                fileInput.value = '';
                return;
            }
            
            // Show file info
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            fileInfo.classList.add('show');
            uploadArea.style.display = 'none';
        }
    }

    // Remove file
    removeFileBtn.addEventListener('click', () => {
        fileInput.value = '';
        fileInfo.classList.remove('show');
        uploadArea.style.display = 'block';
    });

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // Form submit
    document.getElementById('editForm').addEventListener('submit', function(e) {
        // Cek apakah ada file baru atau catatan yang diubah
        const hasNewFile = fileInput.files.length > 0;
        const hasNotes = document.getElementById('notes').value.trim() !== '';
        
        if (!hasNewFile && !hasNotes) {
            e.preventDefault();
            alert('Tidak ada perubahan yang dilakukan.');
            return false;
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
    });
</script>
@endsection