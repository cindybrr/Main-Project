@extends('layouts.app')

@section('title', 'Detail Bukti Pembelian')
@section('page-title', 'Daftar Bukti Pembelian')

@section('styles')
<style>
    .breadcrumb {
        background-color: transparent; padding: 0; margin-bottom: 20px;
        display: flex; gap: 10px; align-items: center; font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; transition: color 0.2s; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    .detail-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 18px 24px;
        background-color: var(--bg-card);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-card-header h5 {
        margin: 0;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-card-body { padding: 24px; }

    .info-row {
        display: flex;
        padding: 13px 0;
        border-bottom: 1px solid var(--border-light);
        font-size: 14px;
    }
    .info-row:last-child { border-bottom: none; }

    .info-label {
        width: 190px;
        flex-shrink: 0;
        font-weight: 600;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-value { flex: 1; color: var(--text-primary); }

    .badge-status {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .badge-revision { background: var(--bg-card); color: var(--pink-600); }

    .preview-wrap {
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 24px;
        text-align: center;
    }

    .preview-wrap img {
        max-width: 100%;
        max-height: 600px;
        border-radius: var(--r-md);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .preview-wrap iframe {
        width: 100%;
        height: 680px;
        border: none;
        border-radius: var(--r-md);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .notes-box {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 14px 18px;
        border-radius: var(--r-md);
        margin-top: 16px;
    }
    .notes-box h6 {
        color: #92400e; font-weight: 700; margin-bottom: 6px;
        display: flex; align-items: center; gap: 8px; font-size: 13px;
    }
    .notes-box p { color: #78350f; margin: 0; font-size: 13px; white-space: pre-wrap; }

    .desc-box {
        background: var(--bg-page);
        border-left: 4px solid var(--pink-500);
        padding: 14px 18px;
        border-radius: var(--r-md);
        margin-top: 16px;
    }
    .desc-box h6 {
        color: var(--pink-600); font-weight: 700; margin-bottom: 6px;
        display: flex; align-items: center; gap: 8px; font-size: 13px;
    }
    .desc-box p { color: #6b21a8; margin: 0; font-size: 13px; white-space: pre-wrap; }

    .btn-action {
        padding: 10px 22px; border-radius: var(--r-md); font-size: 13px; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s; border: none; cursor: pointer;
    }
    .btn-back     { background: var(--border); color: var(--text-primary); }
    .btn-back:hover { background: var(--border); color: var(--text-primary); }
    .btn-download { background: #ff6fab; color: white; }
    .btn-download:hover { background: var(--pink-500); color: white; }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('staff.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('staff.evidence.index') }}">Daftar Bukti Pembelian</a></div>
    <div class="breadcrumb-item active">Detail Bukti</div>
</nav>

{{-- Page Title --}}
<div style="margin-bottom:24px;">
    <h3 style="font-size:24px; font-weight:800; color:#111827; margin-bottom:4px;">Detail Bukti Pembelian</h3>
    <p style="color:var(--text-secondary); margin:0; font-size:14px;">Informasi dan preview bukti yang telah Anda upload</p>
</div>

{{-- Info Card --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h5><i class="fas fa-file-invoice" style="color:var(--pink-500);"></i> Informasi Bukti</h5>
    </div>
    <div class="detail-card-body">

        <div class="info-row">
            <div class="info-label"><i class="fas fa-box"></i> Nama Aset</div>
            <div class="info-value"><strong>{{ $evidence->assetRequest->asset_name }}</strong></div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-barcode"></i> Kode Request</div>
            <div class="info-value">
                <span style="font-family:monospace; background:var(--bg-page); padding:3px 10px; border-radius:5px; font-size:13px;">
                    {{ $evidence->assetRequest->request_code }}
                </span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-file"></i> Nama File</div>
            <div class="info-value">{{ $evidence->file_name }}</div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-file-alt"></i> Tipe File</div>
            <div class="info-value">
                <span style="text-transform:uppercase; background:var(--pink-100); color:var(--pink-500); padding:3px 10px; border-radius:5px; font-weight:600; font-size:12px;">
                    {{ $evidence->file_type }}
                </span>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-hdd"></i> Ukuran File</div>
            <div class="info-value">{{ $evidence->formatted_file_size }}</div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-info-circle"></i> Status</div>
            <div class="info-value">
                @if($evidence->status === 'pending')
                    <span class="badge-status badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi Finance</span>
                @elseif($evidence->status === 'approved')
                    <span class="badge-status badge-approved"><i class="fas fa-check-circle"></i> Disetujui</span>
                @elseif($evidence->status === 'revision')
                    <span class="badge-status badge-revision"><i class="fas fa-edit"></i> Perlu Revisi</span>
                @else
                    <span class="badge-status badge-rejected"><i class="fas fa-times-circle"></i> Ditolak</span>
                @endif
            </div>
        </div>

        <div class="info-row">
            <div class="info-label"><i class="fas fa-calendar-plus"></i> Tanggal Upload</div>
            <div class="info-value">{{ $evidence->created_at->format('d F Y, H:i') }} WIB</div>
        </div>

        @if($evidence->purchase_date)
        <div class="info-row">
            <div class="info-label"><i class="fas fa-calendar-check"></i> Tanggal Beli</div>
            <div class="info-value">
                <strong>{{ $evidence->purchase_date->format('d F Y') }}</strong>
            </div>
        </div>
        @endif

        @if($evidence->actual_amount)
        <div class="info-row">
            <div class="info-label"><i class="fas fa-money-bill-wave"></i> Nominal Pembelian</div>
            <div class="info-value">
                <strong style="color:#059669; font-size:15px;">
                    Rp {{ number_format($evidence->actual_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>
        @endif

        @if($evidence->reviewed_by)
        <div class="info-row">
            <div class="info-label"><i class="fas fa-user-check"></i> Direview Oleh</div>
            <div class="info-value">
                {{ $evidence->reviewer->name ?? '-' }}
                @if($evidence->reviewed_at)
                    <br><small style="color:var(--text-secondary);">{{ $evidence->reviewed_at->format('d F Y, H:i') }} WIB</small>
                @endif
            </div>
        </div>
        @endif

        @if($evidence->description)
        <div class="desc-box">
            <h6><i class="fas fa-align-left"></i> Deskripsi</h6>
            <p>{{ $evidence->description }}</p>
        </div>
        @endif

        @if($evidence->review_notes)
        <div class="notes-box">
            <h6><i class="fas fa-comment-dots"></i> Catatan dari Finance</h6>
            <p>{{ $evidence->review_notes }}</p>
        </div>
        @endif

    </div>
</div>

{{-- Preview File --}}
<div class="detail-card">
    <div class="detail-card-header">
        <h5><i class="fas fa-eye" style="color:#10b981;"></i> Preview Bukti</h5>
    </div>
    <div class="detail-card-body">
        <div class="preview-wrap">
            @if(in_array($evidence->file_type, ['jpg', 'jpeg', 'png']))
                <img src="{{ asset('storage/' . $evidence->file_path) }}" alt="{{ $evidence->file_name }}">
            @elseif($evidence->file_type === 'pdf')
                <iframe src="{{ asset('storage/' . $evidence->file_path) }}"></iframe>
            @else
                <div style="padding:40px; color:var(--text-secondary);">
                    <i class="fas fa-file" style="font-size:48px; margin-bottom:16px; display:block;"></i>
                    <p>Preview tidak tersedia untuk tipe file ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Action Buttons --}}
<div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:4px;">
    <a href="{{ route('staff.evidence.index') }}" class="btn-action btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    @if($evidence->status === 'revision')
        <a href="{{ route('staff.evidence.reupload', $evidence->id) }}"
           class="btn-action"
           style="background:#fef9c3;color:#854d0e;border:1.5px solid #fde047;">
            <i class="fas fa-upload"></i> Upload Ulang
        </a>
    @else
        <a href="{{ route('staff.evidence.download', $evidence->id) }}" class="btn-action btn-download">
            <i class="fas fa-download"></i> Download File
        </a>
    @endif
</div>
</div>

@endsection
