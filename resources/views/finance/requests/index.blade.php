@extends('layouts.app')

@section('title', 'Review Pengajuan Aset - Finance')
@section('page-title', 'Review Pengajuan Aset')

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

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.11);
    }

    .stat-card.all      { border-left-color: var(--text-muted); }
    .stat-card.review   { border-left-color: #f59e0b; }
    .stat-card.approved { border-left-color: #10b981; }
    .stat-card.rejected { border-left-color: #ef4444; }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--r-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-card.all      .stat-icon { background: var(--bg-card); color: var(--text-muted); }
    .stat-card.review   .stat-icon { background: #fef3c7; color: #d97706; }
    .stat-card.approved .stat-icon { background: #d1fae5; color: #059669; }
    .stat-card.rejected .stat-icon { background: #fee2e2; color: #dc2626; }

    .stat-info { flex: 1; }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
    }

    /* ── Filter ── */
    .filter-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 18px 22px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }

    .filter-card form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-group label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
    }

    .filter-group input,
    .filter-group select {
        padding: 8px 12px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background: var(--bg-card);
        min-width: 150px;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #ff6fab;
        background: var(--bg-card);
    }

    .btn-filter {
        padding: 8px 18px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-filter:hover { background: var(--secondary-color); }

    .btn-reset {
        padding: 8px 18px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.2s;
    }

    .btn-reset:hover { background: var(--pink-200); color: var(--text-primary); }

    /* ── Table ── */
    .table-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .table-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .table-header h5 {
        font-size: 15px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .record-count {
        font-size: 13px;
        color: var(--text-muted);
    }

    table { width: 100%; border-collapse: collapse; }

    thead th {
        background: var(--bg-card);
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        text-align: left;
        border-bottom: 1px solid var(--border-light);
        white-space: nowrap;
    }

    tbody td {
        padding: 14px 16px;
        font-size: 14px;
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-light);
        vertical-align: middle;
    }

    tbody tr:hover { background-color: #fafafa; }
    tbody tr:last-child td { border-bottom: none; }

    /* ── Request code ── */
    .req-code {
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        color: var(--primary-color);
        background: var(--bg-page);
        padding: 3px 8px;
        border-radius: 5px;
        white-space: nowrap;
    }

    /* ── Asset name ── */
    .asset-name {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 2px;
    }

    .asset-meta {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* ── Staff ── */
    .staff-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .staff-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--pink-600);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .staff-name { font-size: 13px; font-weight: 500; }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .status-submitted      { background: var(--bg-card); color: var(--text-secondary); }
    .status-finance_review { background: #fef3c7; color: #92400e; }
    .status-manager_review { background: var(--bg-page); color: var(--pink-600); }
    .status-approved       { background: #d1fae5; color: #065f46; }
    .status-rejected       { background: #fee2e2; color: #991b1b; }
    .status-disbursed      { background: #cffafe; color: #155e75; }
    .status-asset_created  { background: #dcfce7; color: #14532d; }

    /* ── Priority ── */
    .priority-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }

    .priority-low      { background: var(--bg-card); color: var(--text-muted); }
    .priority-medium   { background: #fef3c7; color: #92400e; }
    .priority-high     { background: #fee2e2; color: #991b1b; }
    .priority-critical { background: #7f1d1d; color: white; }

    /* ── Timeline dot ── */
    .timeline-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 4px;
    }

    /* ── Action ── */
    .btn-detail {
        padding: 6px 14px;
        background: var(--pink-600);
        color: white;
        border-radius: var(--r-sm);
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 0.2s;
        white-space: nowrap;
    }

    .btn-detail:hover { background: var(--secondary-color); color: white; }

    .btn-review-action {
        padding: 6px 14px;
        background: #f59e0b;
        color: white;
        border-radius: var(--r-sm);
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 0.2s;
        white-space: nowrap;
    }

    .btn-review-action:hover { background: #d97706; color: white; }

    /* ── Empty ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .empty-state i { font-size: 52px; margin-bottom: 16px; display: block; }
    .empty-state p { font-size: 15px; }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 16px 22px;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pagination-info { font-size: 13px; color: var(--text-muted); }

    .pagination-wrap nav { display: flex; }

    /* ── Section Card (sama dengan payment) ── */
    .section-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 28px;
    }
    .section-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }

    .btn-review-now {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 13px; font-weight: 700; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
    }
    .btn-review-now:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245,158,11,0.4); color: white; }
</style>
@endsection

@section('content')

{{-- Stats Cards (klik untuk filter) --}}
<div class="stats-grid">
    <a href="{{ route('finance.requests.index') }}" class="stat-card all">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Pengajuan</div>
            <div class="stat-value">{{ $totalCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.requests.index', ['status' => 'finance_review']) }}" class="stat-card review">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <div class="stat-label">Perlu Direview</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.requests.index', ['status' => 'approved']) }}" class="stat-card approved">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Completed</div>
            <div class="stat-value">{{ $approvedCount }}</div>
        </div>
    </a>
    <a href="{{ route('finance.requests.index', ['status' => 'rejected']) }}" class="stat-card rejected">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $rejectedCount }}</div>
        </div>
    </a>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('finance.requests.index') }}">
        <div class="filter-group">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Kode / nama aset...">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="submitted"      {{ request('status') === 'submitted'      ? 'selected' : '' }}>Baru Diajukan</option>
                <option value="finance_review" {{ request('status') === 'finance_review' ? 'selected' : '' }}>Review Finance</option>
                <option value="manager_review" {{ request('status') === 'manager_review' ? 'selected' : '' }}>Review Manager</option>
                <option value="approved"       {{ request('status') === 'approved'       ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected"       {{ request('status') === 'rejected'       ? 'selected' : '' }}>Ditolak</option>
                <option value="disbursed"      {{ request('status') === 'disbursed'      ? 'selected' : '' }}>Dana Dicairkan</option>
                <option value="asset_created"  {{ request('status') === 'asset_created'  ? 'selected' : '' }}>Bukti Diupload</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Kategori</label>
            <select name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Prioritas</label>
            <select name="priority">
                <option value="">Semua Prioritas</option>
                <option value="low"      {{ request('priority') === 'low'      ? 'selected' : '' }}>Low</option>
                <option value="medium"   {{ request('priority') === 'medium'   ? 'selected' : '' }}>Medium</option>
                <option value="high"     {{ request('priority') === 'high'     ? 'selected' : '' }}>High</option>
                <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i> Cari
        </button>
        <a href="{{ route('finance.requests.index') }}" class="btn-reset">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

{{-- ══ Menunggu Review ══ --}}
<div class="section-card">
    <div class="section-header">
        <i class="fas fa-clock" style="color:#f59e0b; font-size:18px;"></i>
        <h5>Menunggu Review — Pengajuan Aset</h5>
        @if($pendingRequests->count() > 0)
            <span style="margin-left:auto; background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">
                {{ $pendingRequests->count() }} item
            </span>
        @endif
    </div>

    @if($pendingRequests->isEmpty())
        <div class="empty-state">
            <i class="fas fa-check-double" style="color:#10b981;"></i>
            <p style="font-size:15px; font-weight:600; color:var(--text-primary);">Semua pengajuan sudah direview</p>
            <p>Tidak ada pengajuan yang menunggu review Finance saat ini.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Aset</th>
                        <th>Staff Pengaju</th>
                        <th>Kategori</th>
                        <th>Estimasi Harga</th>
                        <th>Prioritas</th>
                        <th>Tanggal Pengajuan</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingRequests as $req)
                    <tr>
                        <td>
                            <span class="req-code">{{ $req->request_code }}</span>
                        </td>
                        <td>
                            <div class="asset-name">{{ $req->asset_name }}</div>
                            <div class="asset-meta">Qty: {{ $req->quantity }}
                                @if($req->needed_date) &bull; Butuh: {{ $req->needed_date->format('d/m/Y') }} @endif
                            </div>
                        </td>
                        <td>
                            <div class="staff-info">
                                <div class="staff-avatar">{{ strtoupper(substr($req->staff->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="staff-name">{{ $req->staff->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">{{ $req->staff->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-size:13px;color:var(--text-secondary);">{{ $req->category->name ?? '-' }}</span>
                        </td>
                        <td>
                            <strong style="color:var(--primary-color);">
                                Rp {{ number_format($req->estimated_price, 0, ',', '.') }}
                            </strong>
                            @if($req->quantity > 1)
                                <div style="font-size:11px;color:var(--text-muted);">
                                    Total: Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @php
                                $priorityLabel = ['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'][$req->priority ?? 'medium'] ?? '-';
                            @endphp
                            <span class="priority-badge priority-{{ $req->priority ?? 'medium' }}">{{ $priorityLabel }}</span>
                        </td>
                        <td style="white-space:nowrap;">
                            <div style="font-size:13px;">{{ $req->created_at->format('d M Y') }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $req->created_at->diffForHumans() }}</div>
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('finance.requests.show', $req->id) }}" class="btn-review-now">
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

{{-- Tabel Riwayat --}}
<div class="table-card">
    <div class="table-header">
        <h5>
            <i class="fas fa-history" style="color:var(--primary-color);"></i>
            Riwayat Pengajuan Aset
        </h5>
        <span class="record-count">{{ $requests->total() }} pengajuan ditemukan</span>
    </div>

    @if($requests->isEmpty())
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Tidak ada pengajuan yang cocok dengan filter.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Aset</th>
                        <th>Pengaju</th>
                        <th>Kategori</th>
                        <th>Estimasi Harga</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Tanggal Pengajuan</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        {{-- Kode --}}
                        <td>
                            <span class="req-code">{{ $req->request_code }}</span>
                        </td>

                        {{-- Aset --}}
                        <td>
                            <div class="asset-name">{{ $req->asset_name }}</div>
                            <div class="asset-meta">
                                Qty: {{ $req->quantity }}
                                @if($req->needed_date)
                                    &bull; Butuh: {{ $req->needed_date->format('d/m/Y') }}
                                @endif
                            </div>
                        </td>

                        {{-- Pengaju --}}
                        <td>
                            <div class="staff-info">
                                <div class="staff-avatar">
                                    {{ strtoupper(substr($req->staff->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="staff-name">{{ $req->staff->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">{{ $req->staff->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Kategori --}}
                        <td>
                            <span style="font-size:13px;color:var(--text-secondary);">
                                {{ $req->category->name ?? '-' }}
                            </span>
                        </td>

                        {{-- Harga --}}
                        <td>
                            <strong style="color:var(--primary-color);">
                                Rp {{ number_format($req->estimated_price, 0, ',', '.') }}
                            </strong>
                            @if($req->quantity > 1)
                                <div style="font-size:11px;color:var(--text-muted);">
                                    Total: Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>

                        {{-- Prioritas --}}
                        <td>
                            @php
                                $priorityLabel = [
                                    'low'      => 'Low',
                                    'medium'   => 'Medium',
                                    'high'     => 'High',
                                    'critical' => 'Critical',
                                ][$req->priority ?? 'medium'] ?? ucfirst($req->priority ?? '-');
                            @endphp
                            <span class="priority-badge priority-{{ $req->priority ?? 'medium' }}">
                                {{ $priorityLabel }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td>
                            @php
                                $statusMap = [
                                    'submitted'      => ['label' => 'Baru Diajukan',    'icon' => 'fa-paper-plane'],
                                    'finance_review' => ['label' => 'Review Finance',   'icon' => 'fa-search'],
                                    'manager_review' => ['label' => 'Review Manager',   'icon' => 'fa-user-tie'],
                                    'approved'       => ['label' => 'Disetujui',        'icon' => 'fa-check-circle'],
                                    'rejected'       => ['label' => 'Ditolak',          'icon' => 'fa-times-circle'],
                                    'disbursed'      => ['label' => 'Dana Dicairkan',   'icon' => 'fa-money-bill-wave'],
                                    'asset_created'  => ['label' => 'Bukti Diupload',    'icon' => 'fa-hourglass-half'],
                                ];
                                $s = $statusMap[$req->status] ?? ['label' => ucfirst($req->status), 'icon' => 'fa-circle'];
                            @endphp
                            <span class="status-badge status-{{ $req->status }}">
                                <i class="fas {{ $s['icon'] }}"></i>
                                {{ $s['label'] }}
                            </span>

                            {{-- Tanggal milestone --}}
                            @if($req->status === 'approved' && $req->manager_approved_at)
                                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">
                                    {{ $req->manager_approved_at->format('d/m/Y') }}
                                </div>
                            @elseif($req->status === 'rejected' && $req->rejected_at)
                                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">
                                    {{ $req->rejected_at->format('d/m/Y') }}
                                </div>
                            @endif
                        </td>

                        {{-- Tanggal Pengajuan --}}
                        <td style="white-space:nowrap;">
                            <div style="font-size:13px;">{{ $req->created_at->format('d M Y') }}</div>
                            <div style="font-size:11px;color:var(--text-muted);">{{ $req->created_at->diffForHumans() }}</div>
                        </td>

                        {{-- Aksi --}}
                        <td style="text-align:center;">
                            @if($req->status === 'finance_review')
                                <a href="{{ route('finance.requests.show', $req->id) }}" class="btn-review-action">
                                    <i class="fas fa-clipboard-check"></i> Review
                                </a>
                            @else
                                <a href="{{ route('finance.requests.show', $req->id) }}" class="btn-detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Menampilkan {{ $requests->firstItem() }}–{{ $requests->lastItem() }}
                dari {{ $requests->total() }} pengajuan
            </span>
            {{ $requests->links() }}
        </div>
        @endif
    @endif
</div>

@endsection
