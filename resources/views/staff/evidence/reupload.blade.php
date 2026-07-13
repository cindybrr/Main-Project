@extends('layouts.app')

@section('title', 'Upload Ulang Bukti')
@section('page-title', 'Upload Ulang Bukti')

@section('styles')
<style>
    .breadcrumb {
        background: transparent; padding: 0; margin-bottom: 20px;
        display: flex; gap: 10px; align-items: center; font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    .page-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 1024px) { .page-grid { grid-template-columns: 1fr; } }

    .form-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 20px;
    }
    .form-card-header {
        padding: 15px 22px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: 10px;
    }
    .form-card-header h5 {
        margin: 0; font-weight: 700; font-size: 14.5px; color: var(--text-primary);
        display: flex; align-items: center; gap: 8px;
    }
    .form-card-body { padding: 22px; }
    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label { display: block; font-weight: 600; color: var(--text-primary); margin-bottom: 7px; font-size: 13.5px; }
    .req { color: #ef4444; }

    .upload-zone {
        border: 2px dashed var(--border); border-radius: var(--r-lg);
        padding: 38px 24px; text-align: center; cursor: pointer;
        transition: all .2s; background: #fafafa;
    }
    .upload-zone:hover, .upload-zone.dragover {
        border-color: var(--primary-color); background: var(--accent-50);
    }
    .upload-zone i { font-size: 38px; color: #d4d4d8; margin-bottom: 10px; display: block; }
    .upload-zone p { color: var(--text-muted); font-size: 14px; margin: 0; }
    .upload-zone strong { color: var(--primary-color); }
    .upload-zone small { display: block; margin-top: 5px; color: #a1a1aa; font-size: 12px; }
    #file-preview { display: none; margin-top: 12px; }

    .btn-submit {
        width: 100%; padding: 13px;
        background: var(--gradient-main);
        color: #fff; border: none; border-radius: var(--r-md);
        font-size: 14.5px; font-weight: 700; font-family: inherit;
        cursor: pointer; transition: opacity .2s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        box-shadow: 0 6px 18px rgba(236,72,153,.28);
    }
    .btn-submit:hover { opacity: .9; }
</style>
@endsection

@section('content')

<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('staff.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('staff.evidence.index') }}">Daftar Bukti</a></div>
    <div class="breadcrumb-item active">Upload Ulang</div>
</nav>

{{-- Revision warning banner --}}
<div style="background:#fef9c3;border:1px solid #fde047;border-left:4px solid #eab308;border-radius:12px;padding:14px 18px;display:flex;align-items:flex-start;gap:12px;margin-bottom:22px;">
    <i class="fas fa-exclamation-triangle" style="color:#ca8a04;margin-top:1px;flex-shrink:0;font-size:16px;"></i>
    <div>
        <div style="font-weight:700;color:#713f12;font-size:14px;margin-bottom:4px;">Bukti Perlu Direvisi</div>
        @if($evidence->review_notes)
            <div style="color:#92400e;font-size:13.5px;">{{ $evidence->review_notes }}</div>
        @else
            <div style="color:#92400e;font-size:13.5px;">Finance meminta agar bukti pembelian ini diperbaiki dan diupload ulang.</div>
        @endif
    </div>
</div>

<form action="{{ route('staff.evidence.reupload.store', $evidence->id) }}"
      method="POST" enctype="multipart/form-data" id="reuploadForm">
@csrf

<div class="page-grid">

    {{-- ── Kolom Kiri: File + Detail ── --}}
    <div>

        {{-- File upload --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5><i class="fas fa-cloud-upload-alt" style="color:var(--primary-color);"></i> File Bukti Baru</h5>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label">Pilih File <span class="req">*</span></label>
                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik atau seret file ke sini</p>
                        <strong>PNG, JPG, JPEG, PDF</strong>
                        <small>Maksimal 5 MB</small>
                    </div>
                    <div id="file-preview">
                        <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:9px;">
                            <i class="fas fa-file-circle-check" style="color:#16a34a;font-size:18px;"></i>
                            <div style="flex:1;min-width:0;">
                                <div id="file-name" style="font-weight:600;font-size:13.5px;color:#15803d;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></div>
                                <div id="file-size" style="font-size:12px;color:#22c55e;"></div>
                            </div>
                            <button type="button" onclick="clearFile()"
                                    style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:16px;flex-shrink:0;">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>
                    <input type="file" id="fileInput" name="file"
                           accept=".pdf,.jpg,.jpeg,.png"
                           style="display:none;" required
                           onchange="previewFile(this)">
                    @error('file')
                        <div class="invalid-feedback" style="display:block;margin-top:6px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Detail pembelian --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5><i class="fas fa-receipt" style="color:var(--primary-color);"></i> Detail Pembelian</h5>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Pembelian <span class="req">*</span></label>
                    <input type="date" name="purchase_date"
                           class="form-control @error('purchase_date') is-invalid @enderror"
                           value="{{ old('purchase_date', $evidence->purchase_date) }}"
                           max="{{ date('Y-m-d') }}" required>
                    @error('purchase_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nominal Pembelian Aktual (Rp) <span class="req">*</span></label>
                    <input type="number" name="actual_amount"
                           class="form-control @error('actual_amount') is-invalid @enderror"
                           value="{{ old('actual_amount', $evidence->actual_amount) }}"
                           placeholder="Contoh: 5000000" min="1" required>
                    @error('actual_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">
                        Keterangan
                        <span style="color:#9ca3af;font-weight:400;font-size:12px;">(opsional)</span>
                    </label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Tambahkan keterangan atau penjelasan revisi...">{{ old('description', $evidence->description) }}</textarea>
                </div>
            </div>
        </div>

    </div>{{-- /kolom kiri --}}

    {{-- ── Kolom Kanan: Info + Submit ── --}}
    <div>

        {{-- Info pengajuan --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5><i class="fas fa-info-circle" style="color:#3b82f6;"></i> Info Pengajuan</h5>
            </div>
            <div class="form-card-body">
                @php
                    $req = $evidence->assetRequest;
                @endphp
                <div style="display:flex;flex-direction:column;gap:12px;font-size:13.5px;">
                    <div>
                        <div style="color:var(--text-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Kode Request</div>
                        <div style="font-weight:700;font-family:monospace;font-size:13px;">{{ $req->request_code ?? '-' }}</div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Nama Aset</div>
                        <div style="font-weight:600;">{{ $req->asset_name ?? '-' }}</div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">File Sebelumnya</div>
                        <div style="font-size:12.5px;color:var(--text-secondary);word-break:break-all;">{{ $evidence->file_name }}</div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;">Status Saat Ini</div>
                        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 11px;background:#fef9c3;color:#854d0e;border-radius:99px;font-size:11.5px;font-weight:700;">
                            <i class="fas fa-rotate"></i> Perlu Revisi
                        </span>
                    </div>
                    @if($evidence->reviewed_at)
                    <div>
                        <div style="color:var(--text-muted);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Direview Pada</div>
                        <div style="font-size:12.5px;">{{ \Carbon\Carbon::parse($evidence->reviewed_at)->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Submit button --}}
        <div class="form-card">
            <div class="form-card-body">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-upload"></i> Upload Ulang Sekarang
                </button>
                <a href="{{ route('staff.evidence.show', $evidence->id) }}"
                   style="display:block;text-align:center;margin-top:10px;padding:9px;color:var(--text-muted);font-size:13px;text-decoration:none;border-radius:var(--r-md);border:1.5px solid var(--border);transition:all .18s;"
                   onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='transparent'">
                    <i class="fas fa-eye"></i> Lihat Detail Bukti
                </a>
                <a href="{{ route('staff.evidence.index') }}"
                   style="display:block;text-align:center;margin-top:8px;color:#9ca3af;font-size:12.5px;text-decoration:none;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

    </div>{{-- /kolom kanan --}}

</div>{{-- /page-grid --}}

</form>

@endsection

@section('scripts')
<script>
function previewFile(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        document.getElementById('file-name').textContent = file.name;
        document.getElementById('file-size').textContent = (file.size / 1024).toFixed(1) + ' KB';
        document.getElementById('uploadZone').style.display = 'none';
        document.getElementById('file-preview').style.display = 'block';
    }
}
function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('uploadZone').style.display = 'block';
    document.getElementById('file-preview').style.display = 'none';
}

// Drag & drop support
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', ()  => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dragover');
    const input = document.getElementById('fileInput');
    input.files = e.dataTransfer.files;
    previewFile(input);
});
</script>
@endsection
