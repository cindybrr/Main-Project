@extends('layouts.app')

@section('title', 'Approval Pengajuan Aset - Manager')
@section('page-title', 'Approval Pengajuan Aset')

@section('styles')
<style>
    /* ─── Stats Grid ─────────────────────────────────────── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.12); }
    .stat-card.warning { border-left-color: #f59e0b; }
    .stat-card.success { border-left-color: #10b981; }
    .stat-card.danger  { border-left-color: #ef4444; }
    .stat-card.primary { border-left-color: var(--text-secondary); }

    .stat-label {
        font-size: 11px; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-muted);
        font-weight: 600; margin-bottom: 6px;
    }
    .stat-value { font-size: 30px; font-weight: 800; line-height: 1; }
    .stat-card.warning .stat-value { color: #f59e0b; }
    .stat-card.success .stat-value { color: #10b981; }
    .stat-card.danger  .stat-value { color: #ef4444; }
    .stat-card.primary .stat-value { color: var(--text-secondary); }

    .stat-icon {
        width: 48px; height: 48px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; flex-shrink: 0;
    }
    .stat-card.warning .stat-icon { background: rgba(245,158,11,0.1);  color: #f59e0b; }
    .stat-card.success .stat-icon { background: rgba(16,185,129,0.1);  color: #10b981; }
    .stat-card.danger  .stat-icon { background: rgba(239,68,68,0.1);   color: #ef4444; }
    .stat-card.primary .stat-icon { background: rgba(240,25,125,0.1);  color: var(--text-secondary); }

    /* ─── Filter Card ────────────────────────────────────── */
    .filter-card {
        background: var(--bg-card); border-radius: var(--r-md);
        padding: 18px 20px; box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .filter-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 140px; }
    .filter-group label {
        font-size: 11px; font-weight: 600; color: var(--text-muted);
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    .filter-input {
        padding: 9px 12px; border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 13px; color: var(--text-primary); background: var(--bg-card); width: 100%;
        transition: border-color 0.2s;
    }
    .filter-input:focus { outline: none; border-color: var(--primary-color); }
    .btn-filter {
        padding: 9px 20px; background: var(--pink-600); color: white;
        border: none; border-radius: var(--r-md); font-size: 13px; font-weight: 600;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        transition: background 0.2s; white-space: nowrap;
    }
    .btn-filter:hover { background: var(--secondary-color); }
    .btn-reset {
        padding: 9px 16px; background: var(--bg-card); color: var(--text-muted);
        border: 1px solid var(--border); border-radius: var(--r-md); font-size: 13px;
        font-weight: 600; cursor: pointer; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
        transition: all 0.2s; white-space: nowrap;
    }
    .btn-reset:hover { background: var(--bg-card); color: var(--text-primary); }

    /* ─── Section Header ─────────────────────────────────── */
    .section-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 16px; flex-wrap: wrap; gap: 10px;
    }
    .section-header h2 { font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .view-toggle { display: flex; gap: 6px; }
    .view-btn {
        padding: 7px 14px; border: 1px solid var(--border); background: var(--bg-card);
        border-radius: 7px; cursor: pointer; font-size: 12px; font-weight: 600;
        color: var(--text-muted); transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .view-btn.active { background: var(--pink-600); color: white; border-color: var(--primary-color); }
    .view-btn:hover:not(.active) { background: var(--bg-card); border-color: var(--text-muted); }

    /* ─── Grid View ──────────────────────────────────────── */
    .assets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }
    .assets-grid.hidden { display: none; }

    .asset-card {
        background: var(--bg-card); border-radius: var(--r-lg); padding: 20px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        display: flex; flex-direction: column;
    }
    .asset-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-color: var(--border);
    }

    .ac-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
    .ac-code { font-size: 11px; color: var(--text-muted); font-family: 'Courier New', monospace; font-weight: 600; }
    .ac-name { font-size: 15px; font-weight: 700; color: var(--text-primary); margin-bottom: 6px; line-height: 1.3; }
    .ac-desc { font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px; }

    .ac-meta {
        display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        background: var(--bg-card); border-radius: var(--r-md); padding: 12px; margin-bottom: 14px;
    }
    .meta-label { font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px; }
    .meta-value { font-size: 13px; font-weight: 600; color: var(--text-primary); }

    .ac-footer {
        display: flex; justify-content: space-between; align-items: center;
        padding-top: 14px; border-top: 1px solid var(--border-light); margin-top: auto;
    }
    .staff-info .staff-name  { font-size: 12px; font-weight: 700; color: var(--text-primary); }
    .staff-info .staff-email { font-size: 10px; color: var(--text-muted); }

    /* ─── Status Badges ──────────────────────────────────── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 600; white-space: nowrap;
    }
    .sb-pending  { background: #fef3c7; color: #92400e; }
    .sb-approved { background: #d1fae5; color: #065f46; }
    .sb-rejected { background: #fee2e2; color: #991b1b; }
    .sb-review   { background: var(--bg-page); color: var(--text-secondary); }
    .sb-revision { background: var(--bg-card); color: var(--pink-600); }
    .sb-other    { background: var(--bg-card); color: var(--text-secondary); }

    /* Priority */
    .prio-high   { color: #dc2626; font-weight: 700; font-size: 12px; }
    .prio-medium { color: #d97706; font-weight: 700; font-size: 12px; }
    .prio-low    { color: #059669; font-weight: 700; font-size: 12px; }

    /* ─── Table View ─────────────────────────────────────── */
    .table-wrap {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm); overflow: hidden;
    }
    .table-wrap.hidden { display: none; }

    .req-table { width: 100%; border-collapse: collapse; }
    .req-table thead { background-color: var(--bg-card); }
    .req-table th {
        padding: 12px 16px; text-align: left;
        font-weight: 600; font-size: 12px;
        text-transform: uppercase; letter-spacing: 0.5px;
        color: var(--text-muted); border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .req-table tbody tr { border-bottom: 1px solid var(--border-light); transition: background 0.15s; }
    .req-table tbody tr:last-child { border-bottom: none; }
    .req-table tbody tr:hover { background-color: #fafafa; }
    .req-table td { padding: 14px 16px; font-size: 14px; color: var(--text-primary); vertical-align: middle; }

    /* ─── Action btn ─────────────────────────────────────── */
    .btn-tbl {
        padding: 6px 12px; border-radius: var(--r-sm); font-size: 12px; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.2s; border: 1px solid; cursor: pointer; background: transparent;
    }
    .btn-tbl-view { color: var(--primary-color); border-color: var(--primary-color); }
    .btn-tbl-view:hover { background: var(--pink-600); color: white; }

    /* ─── Empty State ────────────────────────────────────── */
    .empty-state {
        text-align: center; padding: 60px 20px;
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
    }
    .empty-state i { font-size: 56px; color: var(--pink-200); margin-bottom: 16px; display: block; }
    .empty-state h3 { font-size: 18px; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; }
    .empty-state p  { color: var(--text-muted); font-size: 14px; }

    /* ─── Pagination ─────────────────────────────────────── */
    .pagination-wrap {
        padding: 16px 20px; background: var(--bg-card);
        border-radius: var(--r-lg); margin-top: 14px;
        box-shadow: var(--shadow-sm);
    }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .filter-row { flex-direction: column; }
        .assets-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- ── Stats Cards ── --}}
<div class="stats-grid">
    <div class="stat-card warning">
        <div>
            <div class="stat-label">Menunggu Review</div>
            <div class="stat-value">{{ $pendingCount ?? 0 }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat-card success">
        <div>
            <div class="stat-label">Disetujui</div>
            <div class="stat-value">{{ $approvedCount ?? 0 }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card danger">
        <div>
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $rejectedCount ?? 0 }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
    </div>
    <div class="stat-card primary">
        <div>
            <div class="stat-label">Total Pengajuan</div>
            <div class="stat-value">{{ $totalCount ?? 0 }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
    </div>
</div>

{{-- ── Filter ── --}}
<div class="filter-card">
    <form method="GET" action="{{ route('manager.approvals.index') }}">
        <div class="filter-row">
            <div class="filter-group" style="flex:2; min-width:180px;">
                <label>Cari Nama Aset</label>
                <input type="text" name="search" class="filter-input"
                       placeholder="Ketik nama aset..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" class="filter-input">
                    <option value="">Semua Status</option>
                    <option value="manager_review" {{ request('status') == 'manager_review' ? 'selected' : '' }}>Menunggu Review</option>
                    <option value="approved"       {{ request('status') == 'approved'       ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected"       {{ request('status') == 'rejected'       ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Prioritas</label>
                <select name="priority" class="filter-input">
                    <option value="">Semua Prioritas</option>
                    <option value="high"   {{ request('priority') == 'high'   ? 'selected' : '' }}>Tinggi</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="low"    {{ request('priority') == 'low'    ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>
            <div style="display:flex; gap:8px; align-items:flex-end;">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i> Filter
                </button>
                @if(request()->hasAny(['status','priority','search']))
                <a href="{{ route('manager.approvals.index') }}" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- ── Section Header ── --}}
<div class="section-header">
    <h2>Daftar Pengajuan Aset</h2>
    <div class="view-toggle">
        <button class="view-btn active" id="gridBtn" onclick="toggleView('grid')">
            <i class="fas fa-th"></i> Grid
        </button>
        <button class="view-btn" id="tableBtn" onclick="toggleView('table')">
            <i class="fas fa-list"></i> Tabel
        </button>
    </div>
</div>

@if(isset($requests) && $requests->count() > 0)

{{-- ══ GRID VIEW ══ --}}
<div class="assets-grid" id="gridView">
    @foreach($requests as $req)
    @php
        $sbClass = match($req->status) {
            'manager_review'    => 'sb-pending',
            'approved'          => 'sb-approved',
            'rejected'          => 'sb-rejected',
            'finance_review'    => 'sb-review',
            'revision_required' => 'sb-revision',
            default             => 'sb-other',
        };
        $sbLabel = match($req->status) {
            'manager_review'    => 'Menunggu Review',
            'approved'          => 'Disetujui',
            'rejected'          => 'Ditolak',
            'finance_review'    => 'Review Finance',
            'revision_required' => 'Perlu Revisi',
            default             => ucfirst($req->status),
        };
        $sbIcon = match($req->status) {
            'manager_review'    => 'fa-clock',
            'approved'          => 'fa-check-circle',
            'rejected'          => 'fa-times-circle',
            'finance_review'    => 'fa-calculator',
            'revision_required' => 'fa-edit',
            default             => 'fa-circle',
        };
    @endphp
    <div class="asset-card">
        <div class="ac-top">
            <div>
                <div class="ac-code">#{{ $req->id }} &bull; {{ $req->request_code }}</div>
                <div style="margin-top:6px;">
                    <span class="status-badge {{ $sbClass }}">
                        <i class="fas {{ $sbIcon }}" style="font-size:9px;"></i>
                        {{ $sbLabel }}
                    </span>
                </div>
            </div>
            @if($req->priority)
            <span class="prio-{{ $req->priority }}">
                <i class="fas fa-flag"></i>
            </span>
            @endif
        </div>

        <div class="ac-name">{{ $req->asset_name }}</div>
        <div class="ac-desc">{{ Str::limit($req->purpose ?? $req->description ?? 'Tidak ada deskripsi', 80) }}</div>

        <div class="ac-meta">
            <div>
                <div class="meta-label">Kategori</div>
                <div class="meta-value">{{ $req->category->name ?? 'Umum' }}</div>
            </div>
            <div>
                <div class="meta-label">Total Nilai</div>
                <div class="meta-value" style="color:var(--primary-color);">
                    Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                </div>
            </div>
            <div>
                <div class="meta-label">Prioritas</div>
                <div class="meta-value prio-{{ $req->priority ?? 'medium' }}">
                    {{ ucfirst($req->priority ?? 'Medium') }}
                </div>
            </div>
            <div>
                <div class="meta-label">Tanggal Ajuan</div>
                <div class="meta-value">{{ $req->created_at?->format('d M Y') ?? '—' }}</div>
            </div>
        </div>

        <div class="ac-footer">
            <div class="staff-info">
                <div class="staff-name">{{ $req->staff->name ?? 'N/A' }}</div>
                <div class="staff-email">{{ $req->staff->email ?? '' }}</div>
            </div>
            <a href="{{ route('manager.approvals.show', $req->id) }}" class="btn-tbl btn-tbl-view">
                <i class="fas fa-eye"></i> Detail
            </a>
        </div>
    </div>
    @endforeach
</div>

{{-- ══ TABLE VIEW ══ --}}
<div class="table-wrap hidden" id="tableView">
    <table class="req-table">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama Aset</th>
                <th>Staff Pengaju</th>
                <th>Kategori</th>
                <th>Total Nilai</th>
                <th>Prioritas</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th style="text-align:center; width:90px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $i => $req)
            @php
                $sbClass = match($req->status) {
                    'manager_review'    => 'sb-pending',
                    'approved'          => 'sb-approved',
                    'rejected'          => 'sb-rejected',
                    'finance_review'    => 'sb-review',
                    'revision_required' => 'sb-revision',
                    default             => 'sb-other',
                };
                $sbLabel = match($req->status) {
                    'manager_review'    => 'Menunggu Review',
                    'approved'          => 'Disetujui',
                    'rejected'          => 'Ditolak',
                    'finance_review'    => 'Review Finance',
                    'revision_required' => 'Perlu Revisi',
                    default             => ucfirst($req->status),
                };
            @endphp
            <tr>
                <td style="color:var(--text-muted); font-size:12px; font-weight:600;">
                    {{ $requests->firstItem() + $i }}
                </td>
                <td>
                    <div style="font-weight:600; color:var(--text-primary);">{{ $req->asset_name }}</div>
                    <div style="font-size:11px; color:var(--text-muted); font-family:'Courier New',monospace; margin-top:2px;">
                        {{ $req->request_code }}
                    </div>
                </td>
                <td>
                    <div style="font-weight:600; color:var(--text-primary);">{{ $req->staff->name ?? 'N/A' }}</div>
                    <div style="font-size:12px; color:var(--text-muted);">{{ $req->staff->email ?? '' }}</div>
                </td>
                <td>
                    <span style="display:inline-block; padding:3px 10px; background:var(--bg-card); color:var(--pink-500); border:1px solid var(--pink-200); border-radius:20px; font-size:11px; font-weight:700;">
                        {{ $req->category->name ?? 'Umum' }}
                    </span>
                </td>
                <td>
                    <div style="font-weight:700; color:var(--primary-color);">
                        Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                    </div>
                    <div style="font-size:11px; color:var(--text-muted); margin-top:1px;">{{ $req->quantity }} unit</div>
                </td>
                <td>
                    <span class="prio-{{ $req->priority ?? 'medium' }}">
                        <i class="fas fa-flag"></i> {{ ucfirst($req->priority ?? 'Medium') }}
                    </span>
                </td>
                <td>
                    <div style="font-size:13px; font-weight:600; color:var(--text-primary);">
                        {{ $req->created_at?->format('d M Y') ?? '—' }}
                    </div>
                    <div style="font-size:11px; color:var(--text-muted); margin-top:1px;">
                        {{ $req->created_at?->diffForHumans() ?? '' }}
                    </div>
                </td>
                <td>
                    <span class="status-badge {{ $sbClass }}">{{ $sbLabel }}</span>
                </td>
                <td style="text-align:center;">
                    <a href="{{ route('manager.approvals.show', $req->id) }}" class="btn-tbl btn-tbl-view">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Pagination ── --}}
@if($requests->hasPages())
<div class="pagination-wrap">
    {{ $requests->links() }}
</div>
@endif

@else
<div class="empty-state">
    <i class="fas fa-inbox"></i>
    <h3>Tidak Ada Pengajuan</h3>
    <p>Belum ada pengajuan aset yang perlu di-review saat ini.</p>
</div>
@endif

@endsection

@section('scripts')
<script>
function toggleView(view) {
    const gridView  = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');
    const gridBtn   = document.getElementById('gridBtn');
    const tableBtn  = document.getElementById('tableBtn');

    if (view === 'grid') {
        gridView.classList.remove('hidden');
        tableView.classList.add('hidden');
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
    } else {
        gridView.classList.add('hidden');
        tableView.classList.remove('hidden');
        gridBtn.classList.remove('active');
        tableBtn.classList.add('active');
    }
}
</script>
@endsection
