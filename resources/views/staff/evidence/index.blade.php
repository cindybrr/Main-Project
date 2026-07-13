@extends('layouts.app')

@section('title', 'Daftar Bukti Pembelian')
@section('page-title', 'Daftar Bukti Pembelian')

@section('styles')
<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .btn-new-upload {
        background: linear-gradient(135deg, var(--accent-orange) 0%, #d97706 100%);
        color: white;
        padding: 14px 28px;
        border-radius: var(--r-md);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
    }

    .btn-new-upload:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
        color: white;
    }

    /* ── Stats ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 16px;
        border-left: 4px solid;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.11); }

    .stat-card.all      { border-left-color: var(--text-muted); }
    .stat-card.review   { border-left-color: #f59e0b; }
    .stat-card.approved { border-left-color: #10b981; }
    .stat-card.rejected { border-left-color: #ef4444; }

    .stat-icon {
        width: 48px; height: 48px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .stat-card.all      .stat-icon { background: var(--bg-card); color: var(--text-muted); }
    .stat-card.review   .stat-icon { background: #fef3c7; color: #d97706; }
    .stat-card.approved .stat-icon { background: #d1fae5; color: #059669; }
    .stat-card.rejected .stat-icon { background: #fee2e2; color: #dc2626; }

    .stat-info { flex: 1; }
    .stat-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 4px; }
    .stat-value { font-size: 28px; font-weight: 700; color: var(--text-primary); line-height: 1; }

    /* ── Table ── */
    .table-responsive {
        overflow-x: auto;
        border-radius: var(--r-md);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background-color: var(--bg-card);
    }

    .data-table thead {
        background: var(--bg-page);
        color: var(--text-secondary);
    }

    .data-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        vertical-align: middle;
    }

    .data-table tbody tr { transition: background-color 0.2s ease; }
    .data-table tbody tr:hover { background-color: #fafafa; }
    .data-table tbody tr:last-child td { border-bottom: none; }

    /* ── File icon ── */
    .file-icon {
        width: 36px; height: 36px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; flex-shrink: 0;
    }
    .file-icon.pdf   { background: #fee2e2; color: #dc2626; }
    .file-icon.image { background: var(--bg-page); color: var(--text-secondary); }

    /* ── Request code ── */
    .req-code {
        font-family: monospace; font-size: 11px; font-weight: 700;
        color: var(--primary-color); background: var(--bg-page);
        padding: 3px 8px; border-radius: 5px; white-space: nowrap;
    }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
        text-transform: uppercase; white-space: nowrap;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .badge-revision { background: var(--bg-card); color: var(--pink-600); }

    /* ── Action buttons ── */
    .btn-action {
        padding: 6px 12px;
        border: none; border-radius: var(--r-sm);
        cursor: pointer; font-size: 12px;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.2s ease; white-space: nowrap;
    }

    .btn-detail {
        background-color: var(--info-color);
        color: white;
    }
    .btn-detail:hover { background-color: var(--text-secondary); color: white; }

    .btn-download {
        background-color: var(--bg-page);
        color: var(--text-secondary);
    }
    .btn-download:hover { background-color: var(--pink-200); color: var(--text-primary); }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 64px; margin-bottom: 20px; opacity: 0.3; }
    .empty-state h4 { margin-bottom: 10px; color: var(--text-dark); }

    /* ── Alert ── */
    .alert-success-bar {
        background: #d1fae5; border-left: 4px solid #10b981;
        border-radius: var(--r-md); padding: 13px 16px; margin-bottom: 18px;
        color: #065f46; font-weight: 600;
        display: flex; align-items: center; gap: 10px;
    }

    /* ── Info card ── */
    .info-card {
        background: var(--bg-card); border-left: 4px solid #ff6fab;
        border-radius: var(--r-md); padding: 16px 20px; margin-top: 20px;
    }
    .info-card h6 {
        font-size: 13px; font-weight: 700; color: var(--text-secondary);
        margin-bottom: 10px; display: flex; align-items: center; gap: 7px;
    }
    .info-card ul { margin: 0; padding-left: 18px; }
    .info-card li { color: var(--text-secondary); font-size: 13px; margin-bottom: 5px; }
    .info-card li:last-child { margin-bottom: 0; }

    @media (max-width: 768px) {
        .header-actions { flex-direction: column; align-items: stretch; }
        .btn-new-upload { justify-content: center; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .data-table th, .data-table td { padding: 10px 8px; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="alert-success-bar">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

{{-- Header --}}
<div class="header-actions">
    <div>
        <h4 style="margin:0; color:var(--text-dark);">
            <i class="fas fa-receipt"></i> Daftar Bukti Pembelian
        </h4>
        <p style="margin:5px 0 0; color:var(--text-secondary); font-size:14px;">
            Status bukti pembelian yang telah Anda upload
        </p>
    </div>
    <a href="{{ route('staff.evidence.create') }}" class="btn-new-upload">
        <i class="fas fa-upload"></i>
        <span>Upload Bukti Baru</span>
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card all">
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Bukti</div>
            <div class="stat-value">{{ $evidences->total() }}</div>
        </div>
    </div>
    <div class="stat-card review">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <div class="stat-label">Menunggu Verifikasi</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
    </div>
    <div class="stat-card approved">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Disetujui</div>
            <div class="stat-value">{{ $approvedCount }}</div>
        </div>
    </div>
    <div class="stat-card rejected">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $rejectedCount }}</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">
        @if($evidences->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:46px;">No</th>
                        <th style="width:46px;">File</th>
                        <th>Nama Aset</th>
                        <th>Nama File</th>
                        <th style="width:90px;">Ukuran</th>
                        <th style="width:130px;">Status</th>
                        <th style="width:150px;">Tanggal Upload</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($evidences as $index => $evidence)
                    <tr>
                        {{-- No --}}
                        <td>{{ $evidences->firstItem() + $index }}</td>

                        {{-- File Icon --}}
                        <td>
                            <div class="file-icon {{ in_array($evidence->file_type, ['jpg','jpeg','png']) ? 'image' : 'pdf' }}">
                                <i class="fas fa-{{ in_array($evidence->file_type, ['jpg','jpeg','png']) ? 'image' : 'file-pdf' }}"></i>
                            </div>
                        </td>

                        {{-- Asset Name --}}
                        <td>
                            <strong style="color:var(--text-dark); display:block;">{{ $evidence->assetRequest->asset_name }}</strong>
                            <span class="req-code">{{ $evidence->assetRequest->request_code }}</span>
                        </td>

                        {{-- File Name --}}
                        <td>
                            <span style="color:var(--text-primary); font-weight:500; display:block;">{{ $evidence->file_name }}</span>
                            <small style="color:var(--text-muted); text-transform:uppercase; font-weight:600;">{{ $evidence->file_type }}</small>
                        </td>

                        {{-- File Size --}}
                        <td>
                            <span style="color:var(--text-muted); font-size:13px;">{{ $evidence->formatted_file_size }}</span>
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($evidence->status === 'pending')
                                <span class="status-badge badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Verifikasi</span>
                            @elseif($evidence->status === 'approved')
                                <span class="status-badge badge-approved"><i class="fas fa-check-circle"></i> Disetujui</span>
                            @elseif($evidence->status === 'revision')
                                <span class="status-badge badge-revision"><i class="fas fa-edit"></i> Perlu Revisi</span>
                            @else
                                <span class="status-badge badge-rejected"><i class="fas fa-times-circle"></i> Ditolak</span>
                            @endif
                            @if($evidence->reviewed_at)
                                <div style="font-size:11px; color:var(--text-muted); margin-top:3px;">
                                    {{ $evidence->reviewed_at->format('d/m/Y') }}
                                </div>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td>
                            {{ $evidence->created_at->format('d/m/Y') }}<br>
                            <small style="color:var(--text-secondary);">{{ $evidence->created_at->format('H:i') }}</small>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a href="{{ route('staff.evidence.show', $evidence->id) }}" class="btn-action btn-detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                @if($evidence->status === 'revision')
                                    {{-- Status revisi: tampilkan Upload Ulang, sembunyikan Unduh --}}
                                    <a href="{{ route('staff.evidence.reupload', $evidence->id) }}"
                                       class="btn-action"
                                       style="background:#fef9c3;color:#854d0e;border:1px solid #fde047;">
                                        <i class="fas fa-upload"></i> Upload Ulang
                                    </a>
                                @else
                                    {{-- Status lain: tampilkan Unduh seperti biasa --}}
                                    <a href="{{ route('staff.evidence.download', $evidence->id) }}" class="btn-action btn-download">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="padding:20px;">
            {{ $evidences->links() }}
        </div>

        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h4>Belum Ada Bukti Pembelian</h4>
            <p>Anda belum mengupload bukti pembelian apapun.</p>
            <a href="{{ route('staff.evidence.create') }}" class="btn-new-upload" style="margin-top:20px;">
                <i class="fas fa-upload"></i>
                <span>Upload Bukti Sekarang</span>
            </a>
        </div>
        @endif
    </div>
</div>

{{-- Info Card --}}
<div class="info-card">
    <h6><i class="fas fa-info-circle"></i> Informasi</h6>
    <ul>
        <li>Bukti pembelian dapat diupload setelah dana dicairkan oleh Finance</li>
        <li>Status <strong>Menunggu Verifikasi</strong> berarti bukti sedang diverifikasi oleh tim Finance</li>
        <li>Status <strong>Disetujui</strong> berarti bukti telah diverifikasi dan diterima oleh Finance</li>
        <li>Status <strong>Perlu Revisi</strong> atau <strong>Ditolak</strong> berarti Anda perlu upload ulang</li>
        <li>Klik <strong>Detail</strong> untuk melihat catatan review dari Finance</li>
    </ul>
</div>

@endsection
