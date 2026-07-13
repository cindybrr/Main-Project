@extends('layouts.app')

@section('title', 'Detail Bukti Pembelian')
@section('page-title', 'Detail Bukti Pembelian')

@section('styles')
<style>
    .breadcrumb {
        background-color: transparent; padding: 0; margin-bottom: 20px;
        display: flex; gap: 10px; align-items: center; font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    /* ── Layout ── */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 900px) { .detail-grid { grid-template-columns: 1fr; } }

    /* ── Cards ── */
    .detail-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 18px; overflow: hidden;
    }
    .detail-card-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .detail-card-header h5 {
        margin: 0; font-weight: 600; color: var(--text-primary); font-size: 15px;
        display: flex; align-items: center; gap: 8px;
    }
    .detail-card-body { padding: 22px; }

    /* ── Info rows ── */
    .info-row {
        display: flex; padding: 11px 0;
        border-bottom: 1px solid var(--border-light); gap: 16px; font-size: 13px;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        width: 160px; flex-shrink: 0; font-weight: 600;
        color: var(--text-muted); font-size: 12px; text-transform: uppercase;
        letter-spacing: .4px; padding-top: 1px;
    }
    .info-value { color: var(--text-primary); flex: 1; line-height: 1.5; }

    /* ── Status badges ── */
    .badge-status {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .badge-revision { background: var(--bg-card); color: var(--pink-600); }

    .request-code {
        font-family: 'Courier New', monospace; font-size: 11px;
        background: var(--bg-card); color: var(--text-secondary);
        padding: 2px 8px; border-radius: 4px; font-weight: 600;
    }

    /* ── Preview ── */
    .preview-wrap {
        background: var(--bg-card); border-radius: var(--r-md);
        border: 1px solid var(--border); overflow: hidden; text-align: center;
    }
    .preview-wrap img { max-width: 100%; max-height: 520px; display: block; margin: 0 auto; }
    .preview-wrap iframe { width: 100%; height: 580px; border: none; display: block; }

    /* ── Action card (right column) ── */
    .action-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 18px;
    }
    .action-card-header {
        padding: 14px 20px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); font-size: 13px; font-weight: 600;
        color: var(--text-primary); display: flex; align-items: center; gap: 8px;
    }
    .action-card-body { padding: 18px 20px; }

    /* ── Buttons ── */
    .btn-act {
        width: 100%; padding: 11px 16px; border-radius: var(--r-md);
        font-size: 13px; font-weight: 600; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 7px;
        text-decoration: none; transition: all .18s; border: none; margin-bottom: 8px;
    }
    .btn-act:last-child { margin-bottom: 0; }
    .btn-approve { background: #10b981; color: white; }
    .btn-approve:hover { background: #059669; color: white; transform: translateY(-1px); }
    .btn-revise  { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .btn-revise:hover  { background: #fde68a; }
    .btn-reject  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .btn-reject:hover  { background: #fecaca; }
    .btn-download { background: var(--bg-card); color: var(--primary-color); border: 1.5px solid var(--primary-color); }
    .btn-download:hover { background: var(--pink-600); color: white; }
    .btn-back { background: var(--bg-card); color: var(--text-secondary); border: 1.5px solid var(--pink-100); }
    .btn-back:hover { background: var(--bg-card); color: var(--text-primary); }

    /* ── Review panel ── */
    .review-panel {
        display: none; margin-top: 14px;
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: var(--r-md); padding: 16px;
    }
    .review-panel.active { display: block; }
    .review-panel-title {
        font-size: 13px; font-weight: 700; margin-bottom: 10px;
        display: flex; align-items: center; gap: 6px;
    }
    .review-panel-title.approve { color: #065f46; }
    .review-panel-title.reject  { color: #991b1b; }
    .review-panel-title.revise  { color: #92400e; }
    .review-textarea {
        width: 100%; padding: 10px 12px; border: 1px solid var(--border);
        border-radius: 7px; font-size: 13px; font-family: inherit;
        resize: vertical; background: var(--bg-card); color: var(--text-primary);
        transition: border-color .15s; box-sizing: border-box;
    }
    .review-textarea:focus { outline: none; border-color: var(--text-muted); }
    .review-panel-actions {
        display: flex; gap: 8px; margin-top: 10px; justify-content: flex-end;
    }
    .btn-confirm {
        padding: 8px 18px; border-radius: 7px; font-size: 13px;
        font-weight: 600; border: none; cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px; transition: all .15s;
    }
    .btn-confirm.approve { background: #10b981; color: white; }
    .btn-confirm.approve:hover { background: #059669; }
    .btn-confirm.reject  { background: #dc2626; color: white; }
    .btn-confirm.reject:hover  { background: #b91c1c; }
    .btn-confirm.revise  { background: #d97706; color: white; }
    .btn-confirm.revise:hover  { background: #b45309; }
    .btn-cancel-panel {
        padding: 8px 14px; border-radius: 7px; font-size: 13px;
        font-weight: 500; background: var(--bg-card); color: var(--text-muted);
        border: 1px solid var(--border); cursor: pointer; transition: all .15s;
    }
    .btn-cancel-panel:hover { background: var(--bg-card); }

    /* ── Journal preview ── */
    .journal-preview {
        background: #f0fdf4; border: 1px solid #bbf7d0;
        border-radius: var(--r-md); padding: 14px 16px; margin-bottom: 14px;
    }
    .journal-preview-title {
        font-size: 11px; font-weight: 700; color: #065f46;
        text-transform: uppercase; letter-spacing: .5px; margin-bottom: 10px;
        display: flex; align-items: center; gap: 6px;
    }
    .journal-table { width: 100%; font-size: 12px; border-collapse: collapse; }
    .journal-table th {
        background: #dcfce7; padding: 6px 10px; text-align: left;
        font-weight: 700; color: #14532d; border-bottom: 1px solid #bbf7d0;
    }
    .journal-table th:last-child, .journal-table td:last-child { text-align: right; }
    .journal-table td { padding: 7px 10px; color: var(--text-primary); border-bottom: 1px solid #f0fdf4; }
    .journal-table tr:last-child td { border-bottom: none; }

    /* ── Alert ── */
    .alert-msg {
        padding: 13px 16px; border-radius: var(--r-md); margin-bottom: 18px;
        display: flex; align-items: center; gap: 10px; font-size: 14px;
    }
    .alert-msg.success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
    .alert-msg.error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

    /* ── Confirmation Modal ── */
    .confirm-overlay {
        display: none; position: fixed;
        inset: 0; background: rgba(0,0,0,0.55);
        z-index: 9999; align-items: center; justify-content: center;
        padding: 16px; box-sizing: border-box;
    }
    .confirm-overlay.active { display: flex; }

    .confirm-modal {
        background: var(--bg-card); border-radius: 16px;
        width: 100%; max-width: 460px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        overflow: hidden;
        animation: modalIn .2s ease;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.95) translateY(-10px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .confirm-modal-header {
        background: linear-gradient(135deg, #059669, #10b981);
        padding: 22px 24px; color: white;
        display: flex; align-items: center; gap: 14px;
    }
    .confirm-modal-header .icon-wrap {
        width: 44px; height: 44px; border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .confirm-modal-header h5 { margin: 0; font-size: 16px; font-weight: 700; }
    .confirm-modal-header p  { margin: 4px 0 0; font-size: 12px; opacity: 0.85; }

    .confirm-modal-body { padding: 22px 24px; }

    .confirm-summary {
        background: #f0fdf4; border: 1px solid #bbf7d0;
        border-radius: var(--r-md); padding: 14px 16px; margin-bottom: 16px;
    }
    .confirm-summary-row {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 13px; padding: 5px 0;
        border-bottom: 1px solid #dcfce7;
    }
    .confirm-summary-row:last-child { border-bottom: none; }
    .confirm-summary-row .cs-key { color: var(--text-muted); font-weight: 500; }
    .confirm-summary-row .cs-val { font-weight: 700; color: var(--text-primary); }

    .confirm-warning {
        background: #fef9c3; border-left: 3px solid #f59e0b;
        border-radius: 7px; padding: 10px 14px;
        font-size: 12px; color: #78350f;
        display: flex; align-items: flex-start; gap: 8px; margin-bottom: 18px;
    }
    .confirm-warning i { margin-top: 1px; flex-shrink: 0; }

    .confirm-modal-footer {
        padding: 16px 24px; border-top: 1px solid var(--border-light);
        display: flex; gap: 10px; justify-content: flex-end;
    }

    .btn-confirm-cancel {
        padding: 10px 20px; background: var(--bg-card); color: var(--text-secondary);
        border: 1.5px solid var(--pink-100); border-radius: var(--r-md);
        font-size: 13px; font-weight: 600; cursor: pointer;
        transition: all .15s;
    }
    .btn-confirm-cancel:hover { background: var(--bg-card); color: var(--text-primary); }

    .btn-confirm-proceed {
        padding: 10px 22px;
        background: linear-gradient(135deg, #059669, #10b981);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 13px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; gap: 7px;
        transition: all .15s;
    }
    .btn-confirm-proceed:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,0.4); }
    .reviewed-banner {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: var(--r-md); padding: 20px; text-align: center;
    }
    .reviewed-banner i { font-size: 32px; margin-bottom: 10px; display: block; }
    .reviewed-banner.approved i { color: #10b981; }
    .reviewed-banner.rejected i { color: #ef4444; }
    .reviewed-banner h6 { font-size: 14px; font-weight: 700; margin-bottom: 4px; color: var(--text-primary); }
    .reviewed-banner p  { font-size: 12px; color: var(--text-muted); margin: 0; }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<nav class="breadcrumb">
    @if(auth()->user()->role === 'staff')
        <div class="breadcrumb-item"><a href="{{ route('staff.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('staff.evidence.index') }}">Bukti Pembelian</a></div>
    @else
        <div class="breadcrumb-item"><a href="{{ route('finance.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('finance.evidence.index') }}">Review Bukti</a></div>
    @endif
    <div class="breadcrumb-item active">Detail</div>
</nav>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert-msg success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-msg error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

{{-- Page header --}}
<div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px;">
    <div>
        <h3 style="font-weight:700;margin-bottom:4px;color:var(--text-primary);">Detail Bukti Pembelian</h3>
        <p style="color:var(--text-muted);margin:0;font-size:14px;">{{ $evidence->assetRequest->request_code }}</p>
    </div>
</div>

<div class="detail-grid">

{{-- ══ LEFT COLUMN ══ --}}
<div>

    {{-- Info Card --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="fas fa-file-invoice" style="color:var(--info-color);"></i> Informasi Bukti</h5>
        </div>
        <div class="detail-card-body">
            <div class="info-row">
                <span class="info-label">Nama Aset</span>
                <span class="info-value"><strong>{{ $evidence->assetRequest->asset_name }}</strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kode Request</span>
                <span class="info-value"><span class="request-code">{{ $evidence->assetRequest->request_code }}</span></span>
            </div>
            <div class="info-row">
                <span class="info-label">Diupload Oleh</span>
                <span class="info-value">{{ $evidence->staff->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Upload</span>
                <span class="info-value">{{ $evidence->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            @if($evidence->purchase_date)
            <div class="info-row">
                <span class="info-label">Tanggal Beli</span>
                <span class="info-value">
                    <strong>{{ $evidence->purchase_date->format('d M Y') }}</strong>
                    <span style="font-size:11px;color:var(--text-muted);margin-left:6px;">— digunakan sebagai tanggal jurnal</span>
                </span>
            </div>
            @endif
            @if($evidence->actual_amount)
            <div class="info-row">
                <span class="info-label">Nominal Pembelian</span>
                <span class="info-value">
                    <strong style="color:#059669;font-size:15px;">Rp {{ number_format($evidence->actual_amount, 0, ',', '.') }}</strong>
                    <span style="font-size:11px;color:var(--text-muted);margin-left:6px;">— digunakan sebagai nominal jurnal</span>
                </span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">Nama File</span>
                <span class="info-value">{{ $evidence->file_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipe & Ukuran</span>
                <span class="info-value">
                    <span style="background:var(--pink-100);color:var(--pink-500);padding:2px 8px;border-radius:4px;font-size:11px;font-weight:700;text-transform:uppercase;">{{ $evidence->file_type }}</span>
                    <span style="color:var(--text-muted);font-size:13px;margin-left:8px;">{{ $evidence->formatted_file_size }}</span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    @if($evidence->status === 'pending')
                        <span class="badge-status badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi</span>
                    @elseif($evidence->status === 'approved')
                        <span class="badge-status badge-approved"><i class="fas fa-check-circle"></i> Disetujui</span>
                    @elseif($evidence->status === 'revision')
                        <span class="badge-status badge-revision"><i class="fas fa-edit"></i> Perlu Revisi</span>
                    @else
                        <span class="badge-status badge-rejected"><i class="fas fa-times-circle"></i> Ditolak</span>
                    @endif
                    @if($evidence->reviewed_by && $evidence->reviewer)
                        <span style="font-size:12px;color:var(--text-muted);margin-left:8px;">
                            oleh {{ $evidence->reviewer->name }}
                            @if($evidence->reviewed_at) · {{ $evidence->reviewed_at->format('d M Y') }} @endif
                        </span>
                    @endif
                </span>
            </div>
            @if($evidence->description)
            <div class="info-row">
                <span class="info-label">Deskripsi</span>
                <span class="info-value" style="white-space:pre-wrap;">{{ $evidence->description }}</span>
            </div>
            @endif
            @if($evidence->review_notes)
            <div class="info-row">
                <span class="info-label">Catatan Review</span>
                <span class="info-value" style="white-space:pre-wrap;color:#92400e;">{{ $evidence->review_notes }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- File Preview --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="fas fa-eye" style="color:var(--info-color);"></i> Preview File</h5>
        </div>
        <div class="detail-card-body" style="padding:0;">
            <div class="preview-wrap">
                @if(in_array($evidence->file_type, ['jpg','jpeg','png']))
                    <img src="{{ asset('storage/' . $evidence->file_path) }}" alt="{{ $evidence->file_name }}">
                @elseif($evidence->file_type === 'pdf')
                    <iframe src="{{ asset('storage/' . $evidence->file_path) }}"></iframe>
                @else
                    <div style="padding:40px 20px;color:var(--text-muted);text-align:center;">
                        <i class="fas fa-file" style="font-size:40px;margin-bottom:10px;display:block;"></i>
                        <p style="margin:0;font-size:13px;">Preview tidak tersedia untuk tipe file ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ══ RIGHT COLUMN ══ --}}
<div>

    {{-- Download & Back --}}
    <div class="action-card">
        <div class="action-card-header">
            <i class="fas fa-tools" style="color:var(--primary-color);"></i> Aksi
        </div>
        <div class="action-card-body">
            <a href="{{ auth()->user()->role === 'staff' ? route('staff.evidence.index') : route('finance.evidence.index') }}" class="btn-act btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
            <a href="{{ route('finance.evidence.download', $evidence->id) }}" class="btn-act btn-download">
                <i class="fas fa-download"></i> Unduh File
            </a>
        </div>
    </div>

    {{-- Review Panel (Finance only, pending only) --}}
    @if(auth()->user()->role !== 'staff' && $evidence->status === 'pending')
    <div class="action-card">
        <div class="action-card-header">
            <i class="fas fa-clipboard-check" style="color:#10b981;"></i> Review Bukti
        </div>
        <div class="action-card-body">
            <button type="button" class="btn-act btn-approve" onclick="openApproveConfirm()">
                <i class="fas fa-check"></i> Setujui & Catat Jurnal
            </button>
            <button type="button" class="btn-act btn-revise" onclick="togglePanel('revise')">
                <i class="fas fa-edit"></i> Minta Revisi
            </button>
            <button type="button" class="btn-act btn-reject" onclick="togglePanel('reject')">
                <i class="fas fa-times"></i> Tolak
            </button>

            {{-- Approve Panel --}}
            <div class="review-panel" id="approvePanel">
                <div class="review-panel-title approve">
                    <i class="fas fa-check-circle"></i> Konfirmasi Persetujuan
                </div>
                @php
                    $assetReq     = $evidence->assetRequest;
                    $disbursement = $assetReq->fundDisbursement ?? null;
                    $nominal      = $evidence->actual_amount
                        ? (float) $evidence->actual_amount
                        : ($disbursement ? $disbursement->amount : ($assetReq->estimated_price * $assetReq->quantity));
                    $tanggalJurnal = $evidence->purchase_date
                        ? $evidence->purchase_date->format('d M Y')
                        : now()->format('d M Y');
                    $catName      = strtolower($assetReq->category->name ?? '');
                    $isCloud      = str_contains($catName, 'cloud');
                    $akunDebit    = $isCloud ? 'Beban Sewa (5-103)' : 'Aset Tetap (1-301)';
                    $akunKredit   = 'Uang Muka Pembelian Aset (1-201)';
                    $noRef = 'JU-EVD-' . str_pad($evidence->id, 5, '0', STR_PAD_LEFT);
                @endphp
                <div class="journal-preview">
                    <div class="journal-preview-title">
                        <i class="fas fa-book"></i> Jurnal Otomatis — {{ $noRef }}
                        <span style="font-weight:400;color:var(--text-muted);font-size:11px;margin-left:4px;">Tanggal: {{ $tanggalJurnal }}</span>
                    </div>
                    <table class="journal-table">
                        <thead>
                            <tr>
                                <th>Akun</th>
                                <th>Debit</th>
                                <th>Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $akunDebit }}</td>
                                <td style="text-align:right;font-weight:700;color:#059669;">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                                <td style="text-align:right;color:var(--text-muted);">—</td>
                            </tr>
                            <tr>
                                <td>{{ $akunKredit }}</td>
                                <td style="text-align:right;color:var(--text-muted);">—</td>
                                <td style="text-align:right;font-weight:700;color:#dc2626;">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="font-size:11px;color:var(--text-muted);margin-top:8px;">
                        <i class="fas fa-info-circle"></i>
                        @if($isCloud)
                            Cloud Server dicatat sebagai beban sewa, bukan aset tetap.
                        @else
                            PC / Laptop / Server on Premise dicatat sebagai aset tetap.
                        @endif
                    </div>
                </div>
                <form action="{{ route('finance.evidence.approve', $evidence->id) }}" method="POST">
                    @csrf
                    <textarea class="review-textarea" name="review_notes" rows="2" placeholder="Catatan (opsional)..."></textarea>
                    <p style="font-size:12px;color:var(--text-muted);margin:8px 0 0;">
                        Status pengajuan → <strong>Selesai (Completed)</strong>. Dokumen terkunci.
                    </p>
                    <div class="review-panel-actions">
                        <button type="button" class="btn-cancel-panel" onclick="closePanel()">Batal</button>
                        <button type="submit" class="btn-confirm approve">
                            <i class="fas fa-check"></i> Setujui & Catat Jurnal
                        </button>
                    </div>
                </form>
            </div>

            {{-- Revise Panel --}}
            <div class="review-panel" id="revisePanel">
                <div class="review-panel-title revise">
                    <i class="fas fa-edit"></i> Minta Revisi Bukti
                </div>
                <form action="{{ route('finance.evidence.revise', $evidence->id) }}" method="POST">
                    @csrf
                    <textarea class="review-textarea" name="review_notes" rows="3"
                              placeholder="Jelaskan apa yang perlu diperbaiki..." required></textarea>
                    <p style="font-size:12px;color:var(--text-muted);margin:8px 0 0;">
                        Staff akan diminta upload ulang. Status kembali ke <strong>Funded</strong>.
                    </p>
                    <div class="review-panel-actions">
                        <button type="button" class="btn-cancel-panel" onclick="closePanel()">Batal</button>
                        <button type="submit" class="btn-confirm revise">
                            <i class="fas fa-paper-plane"></i> Kirim Permintaan Revisi
                        </button>
                    </div>
                </form>
            </div>

            {{-- Reject Panel --}}
            <div class="review-panel" id="rejectPanel">
                <div class="review-panel-title reject">
                    <i class="fas fa-times-circle"></i> Konfirmasi Penolakan
                </div>
                <form action="{{ route('finance.evidence.reject', $evidence->id) }}" method="POST">
                    @csrf
                    <textarea class="review-textarea" name="review_notes" rows="3"
                              placeholder="Alasan penolakan (wajib)..." required></textarea>
                    <p style="font-size:12px;color:var(--text-muted);margin:8px 0 0;">
                        Staff dapat upload ulang setelah ditolak.
                    </p>
                    <div class="review-panel-actions">
                        <button type="button" class="btn-cancel-panel" onclick="closePanel()">Batal</button>
                        <button type="submit" class="btn-confirm reject">
                            <i class="fas fa-times"></i> Konfirmasi Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Already reviewed --}}
    @elseif(auth()->user()->role !== 'staff' && $evidence->status !== 'pending')
    <div class="action-card">
        <div class="action-card-header">
            <i class="fas fa-clipboard-check" style="color:var(--text-muted);"></i> Status Review
        </div>
        <div class="action-card-body">
            <div class="reviewed-banner {{ $evidence->status === 'approved' ? 'approved' : 'rejected' }}">
                <i class="fas fa-{{ $evidence->status === 'approved' ? 'check-circle' : ($evidence->status === 'revision' ? 'edit' : 'times-circle') }}"></i>
                <h6>
                    @if($evidence->status === 'approved') Bukti Disetujui
                    @elseif($evidence->status === 'revision') Perlu Revisi
                    @else Bukti Ditolak
                    @endif
                </h6>
                <p>
                    @if($evidence->reviewer) Oleh {{ $evidence->reviewer->name }} @endif
                    @if($evidence->reviewed_at) · {{ $evidence->reviewed_at->format('d M Y, H:i') }} WIB @endif
                </p>
                @if($evidence->review_notes)
                <div style="margin-top:10px;background:white;border-radius:7px;padding:10px 12px;text-align:left;font-size:12px;color:var(--text-secondary);border:1px solid var(--border);">
                    {{ $evidence->review_notes }}
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

</div>
</div>

{{-- ══ Confirmation Modal: Setujui & Catat Jurnal ══ --}}
<div class="confirm-overlay" id="approveConfirmOverlay">
    <div class="confirm-modal">
        <div class="confirm-modal-header">
            <div class="icon-wrap"><i class="fas fa-check-double"></i></div>
            <div>
                <h5>Konfirmasi Persetujuan</h5>
                <p>Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>
        <div class="confirm-modal-body">
            @php
                $assetReq2     = $evidence->assetRequest;
                $disbursement2 = $assetReq2->fundDisbursement ?? null;
                $nominal2      = $evidence->actual_amount
                    ? (float) $evidence->actual_amount
                    : ($disbursement2 ? $disbursement2->amount : ($assetReq2->estimated_price * $assetReq2->quantity));
                $tanggalJurnal2 = $evidence->purchase_date
                    ? $evidence->purchase_date->format('d M Y')
                    : now()->format('d M Y');
                $catName2      = strtolower($assetReq2->category->name ?? '');
                $isCloud2      = str_contains($catName2, 'cloud');
                $akunDebit2    = $isCloud2 ? 'Beban Sewa (5-103)' : 'Aset Tetap (1-301)';
                $akunKredit2   = 'Uang Muka Pembelian Aset (1-201)';
                $noRef2 = 'JU-EVD-' . str_pad($evidence->id, 5, '0', STR_PAD_LEFT);
            @endphp

            <p style="font-size:14px; color:var(--text-primary); margin-bottom:16px;">
                Apakah Anda yakin ingin menyetujui bukti pembelian ini dan mencatat jurnal otomatis?
            </p>

            <div class="confirm-summary">
                <div class="confirm-summary-row">
                    <span class="cs-key">Nama Aset</span>
                    <span class="cs-val">{{ $assetReq2->asset_name }}</span>
                </div>
                <div class="confirm-summary-row">
                    <span class="cs-key">Kode Request</span>
                    <span class="cs-val" style="font-family:monospace;">{{ $assetReq2->request_code }}</span>
                </div>
                <div class="confirm-summary-row">
                    <span class="cs-key">Nominal Jurnal</span>
                    <span class="cs-val" style="color:#059669;">Rp {{ number_format($nominal2, 0, ',', '.') }}</span>
                </div>
                <div class="confirm-summary-row">
                    <span class="cs-key">No. Referensi</span>
                    <span class="cs-val" style="font-family:monospace; color:var(--pink-500);">{{ $noRef2 }}</span>
                </div>
                <div class="confirm-summary-row">
                    <span class="cs-key">Jurnal</span>
                    <span class="cs-val" style="font-size:12px;">{{ $akunDebit2 }} / {{ $akunKredit2 }}</span>
                </div>
            </div>

            <div class="confirm-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Setelah disetujui, status pengajuan akan berubah menjadi <strong>Selesai (Completed)</strong> dan dokumen akan terkunci. Jurnal otomatis akan dicatat ke Buku Besar.</span>
            </div>
        </div>
        <div class="confirm-modal-footer">
            <button type="button" class="btn-confirm-cancel" onclick="closeApproveConfirm()">
                <i class="fas fa-times"></i> Batal
            </button>
            <button type="button" class="btn-confirm-proceed" onclick="proceedApprove()">
                <i class="fas fa-check-double"></i> Ya, Setujui & Catat Jurnal
            </button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function togglePanel(type) {
    const panels = {
        approve: document.getElementById('approvePanel'),
        revise:  document.getElementById('revisePanel'),
        reject:  document.getElementById('rejectPanel'),
    };
    const target = panels[type];
    if (!target) return;
    const isOpen = target.classList.contains('active');
    closePanel();
    if (!isOpen) target.classList.add('active');
}
function closePanel() {
    ['approvePanel','revisePanel','rejectPanel'].forEach(id => {
        document.getElementById(id)?.classList.remove('active');
    });
}

/* ── Approve confirmation modal ── */
function openApproveConfirm() {
    document.getElementById('approveConfirmOverlay').classList.add('active');
}
function closeApproveConfirm() {
    document.getElementById('approveConfirmOverlay').classList.remove('active');
}
function proceedApprove() {
    closeApproveConfirm();
    // Buka approve panel setelah konfirmasi
    closePanel();
    document.getElementById('approvePanel').classList.add('active');
    // Scroll ke panel
    document.getElementById('approvePanel').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Tutup modal saat klik overlay
document.getElementById('approveConfirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeApproveConfirm();
});

// Tutup modal dengan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeApproveConfirm();
});
</script>
@endsection
