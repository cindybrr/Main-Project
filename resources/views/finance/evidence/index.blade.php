@extends('layouts.app')

@section('title', 'Verifikasi Bukti Pembelian - Finance')
@section('page-title', 'Verifikasi Bukti Pembelian')

@section('styles')
<style>
    /* ── Stats ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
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
        text-decoration: none;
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

    /* ── Filter ── */
    .filter-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        padding: 18px 22px; box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }
    .filter-card form { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 5px; }
    .filter-group label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); }
    .filter-group input,
    .filter-group select {
        padding: 8px 12px; border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 14px; color: var(--text-primary); background: var(--bg-card); min-width: 150px;
    }
    .filter-group input:focus,
    .filter-group select:focus { outline: none; border-color: #ff6fab; background: var(--bg-card); }

    .btn-filter {
        padding: 8px 18px; background: var(--pink-600); color: white;
        border: none; border-radius: var(--r-md); font-size: 14px; font-weight: 500;
        cursor: pointer; transition: background 0.2s;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-filter:hover { background: var(--secondary-color); }

    .btn-reset {
        padding: 8px 18px; background: var(--bg-page); color: var(--text-secondary);
        border: none; border-radius: var(--r-md); font-size: 14px; font-weight: 500;
        cursor: pointer; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px; transition: background 0.2s;
    }
    .btn-reset:hover { background: var(--pink-200); color: var(--text-primary); }

    /* ── Section Card (sama dengan payment) ── */
    .section-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 28px;
    }
    .section-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .section-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }

    /* ── Table ── */
    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 11px 16px; background: var(--bg-card);
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-secondary); text-align: left;
        border-bottom: 1px solid var(--border);
    }
    tbody td {
        padding: 13px 16px; font-size: 14px; color: var(--text-primary);
        border-bottom: 1px solid var(--border-light); vertical-align: middle;
    }
    tbody tr:hover { background-color: #fafafa; }
    tbody tr:last-child td { border-bottom: none; }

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

    /* ── Staff info ── */
    .staff-info { display: flex; align-items: center; gap: 8px; }
    .staff-avatar {
        width: 30px; height: 30px; border-radius: 50%;
        background: var(--pink-600); color: white;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; flex-shrink: 0;
    }
    .staff-name { font-size: 13px; font-weight: 500; }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.3px; white-space: nowrap;
    }
    .badge-pending  { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .badge-revision { background: var(--bg-card); color: var(--pink-600); }

    /* ── Action buttons ── */
    .btn-review-now {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 13px; font-weight: 700; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
    }
    .btn-review-now:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245,158,11,0.4); color: white; }

    .btn-detail {
        padding: 6px 14px; background: var(--pink-600); color: white;
        border-radius: var(--r-sm); font-size: 12px; font-weight: 500;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
        transition: background 0.2s; white-space: nowrap;
    }
    .btn-detail:hover { background: var(--secondary-color); color: white; }

    .btn-review-action {
        padding: 6px 14px; background: #f59e0b; color: white;
        border-radius: var(--r-sm); font-size: 12px; font-weight: 500;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
        transition: background 0.2s; white-space: nowrap;
    }
    .btn-review-action:hover { background: #d97706; color: white; }

    /* ── Empty state ── */
    .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 48px; margin-bottom: 14px; display: block; }
    .empty-state p { font-size: 15px; }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 16px 22px; border-top: 1px solid var(--border-light);
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 8px;
    }
    .pagination-info { font-size: 13px; color: var(--text-muted); }
    .pagination-wrap nav { display: flex; }

    /* ── Alert ── */
    .alert-success {
        background: #d1fae5; border-left: 4px solid #10b981;
        border-radius: var(--r-md); padding: 14px 18px; margin-bottom: 20px;
        color: #065f46; font-weight: 600; display: flex; align-items: center; gap: 10px;
    }
</style>
@endsection

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif

{{-- Stats Cards --}}
<div class="stats-grid">
    <a href="{{ route('finance.evidence.index') }}" class="stat-card all">
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Bukti</div>
            <div class="stat-value">{{ $pendingCount + $approvedCount + $rejectedCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.evidence.index', ['status' => 'pending']) }}" class="stat-card review">
        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <div class="stat-label">Perlu Diverifikasi</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.evidence.index', ['status' => 'approved']) }}" class="stat-card approved">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Disetujui</div>
            <div class="stat-value">{{ $approvedCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.evidence.index', ['status' => 'rejected']) }}" class="stat-card rejected">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $rejectedCount }}</div>
        </div>
    </a>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('finance.evidence.index') }}">
        <div class="filter-group">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama aset / kode...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i> Cari
        </button>
        <a href="{{ route('finance.evidence.index') }}" class="btn-reset">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

{{-- ══ Menunggu Review ══ --}}
<div class="section-card">
    <div class="section-header">
        <i class="fas fa-hourglass-half" style="color:#f59e0b; font-size:18px;"></i>
        <h5>Menunggu Verifikasi — Bukti Pembelian</h5>
        @if($pendingEvidences->count() > 0)
            <span style="margin-left:auto; background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                {{ $pendingEvidences->count() }} item
            </span>
        @endif
    </div>

    @if($pendingEvidences->isEmpty())
        <div class="empty-state">
            <i class="fas fa-check-double" style="color:#10b981;"></i>
            <p style="font-size:15px; font-weight:600; color:var(--text-primary);">Semua bukti sudah direview</p>
            <p>Tidak ada bukti pembelian yang menunggu verifikasi saat ini.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width:46px;">File</th>
                        <th>Nama Aset</th>
                        <th>Staff Pengaju</th>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Tanggal Upload</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingEvidences as $ev)
                    <tr>
                        <td>
                            <div class="file-icon {{ in_array($ev->file_type, ['jpg','jpeg','png']) ? 'image' : 'pdf' }}">
                                <i class="fas fa-{{ in_array($ev->file_type, ['jpg','jpeg','png']) ? 'image' : 'file-pdf' }}"></i>
                            </div>
                        </td>
                        <td>
                            <strong style="color:var(--text-primary);">{{ $ev->assetRequest->asset_name }}</strong>
                            <div style="margin-top:3px;">
                                <span class="req-code">{{ $ev->assetRequest->request_code }}</span>
                                @if($ev->assetRequest->category)
                                    <span style="font-size:11px; color:var(--text-muted); margin-left:4px;">· {{ $ev->assetRequest->category->name }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="staff-info">
                                <div class="staff-avatar">{{ strtoupper(substr($ev->staff->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="staff-name">{{ $ev->staff->name ?? '-' }}</div>
                                    <div style="font-size:11px; color:var(--text-muted);">{{ $ev->staff->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color:var(--text-primary); font-weight:500; display:block;">{{ $ev->file_name }}</span>
                            <span style="font-size:11px; color:var(--text-muted); text-transform:uppercase; font-weight:600;">{{ $ev->file_type }}</span>
                        </td>
                        <td>
                            <span style="color:var(--text-muted); font-size:13px;">{{ $ev->formatted_file_size }}</span>
                        </td>
                        <td>
                            <div style="font-size:13px;">{{ $ev->created_at->format('d M Y') }}</div>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $ev->created_at->diffForHumans() }}</div>
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('finance.evidence.show', $ev->id) }}" class="btn-review-now">
                                <i class="fas fa-clipboard-check"></i> Review Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- ══ Riwayat Bukti Pembelian ══ --}}
<div class="section-card">
    <div class="section-header">
        <i class="fas fa-history" style="color:#ff6fab; font-size:18px;"></i>
        <h5>Riwayat Bukti Pembelian</h5>
        @if($evidences->total() > 0)
            <span style="margin-left:auto; font-size:13px; color:var(--text-muted);">{{ $evidences->total() }} bukti ditemukan</span>
        @endif
    </div>

    @if($evidences->isEmpty())
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Tidak ada bukti yang cocok dengan filter.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width:46px;">File</th>
                        <th>Nama Aset</th>
                        <th>Staff</th>
                        <th>Nama File</th>
                        <th style="width:90px;">Ukuran</th>
                        <th style="width:130px;">Status</th>
                        <th style="width:140px;">Tanggal Upload</th>
                        <th style="text-align:center; width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($evidences as $evidence)
                    <tr>
                        <td>
                            <div class="file-icon {{ in_array($evidence->file_type, ['jpg','jpeg','png']) ? 'image' : 'pdf' }}">
                                <i class="fas fa-{{ in_array($evidence->file_type, ['jpg','jpeg','png']) ? 'image' : 'file-pdf' }}"></i>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:600; color:var(--text-primary); margin-bottom:2px;">{{ $evidence->assetRequest->asset_name }}</div>
                            <span class="req-code">{{ $evidence->assetRequest->request_code }}</span>
                        </td>
                        <td>
                            <div class="staff-info">
                                <div class="staff-avatar">{{ strtoupper(substr($evidence->staff->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="staff-name">{{ $evidence->staff->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">{{ $evidence->staff->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color:var(--text-primary); font-weight:500; display:block;">{{ $evidence->file_name }}</span>
                            <span style="font-size:11px; color:var(--text-muted); text-transform:uppercase; font-weight:600;">{{ $evidence->file_type }}</span>
                        </td>
                        <td>
                            <span style="color:var(--text-muted); font-size:13px;">{{ $evidence->formatted_file_size }}</span>
                        </td>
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
                                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">{{ $evidence->reviewed_at->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            <div style="font-size:13px;">{{ $evidence->created_at->format('d M Y') }}</div>
                            <div style="font-size:11px;color:var(--text-muted);">{{ $evidence->created_at->diffForHumans() }}</div>
                        </td>
                        <td style="text-align:center;">
                            @if($evidence->status === 'pending')
                                <a href="{{ route('finance.evidence.show', $evidence->id) }}" class="btn-review-action">
                                    <i class="fas fa-clipboard-check"></i> Review
                                </a>
                            @else
                                <a href="{{ route('finance.evidence.show', $evidence->id) }}" class="btn-detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($evidences->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Menampilkan {{ $evidences->firstItem() }}–{{ $evidences->lastItem() }}
                dari {{ $evidences->total() }} bukti
            </span>
            {{ $evidences->links() }}
        </div>
        @endif
    @endif
</div>

@endsection
