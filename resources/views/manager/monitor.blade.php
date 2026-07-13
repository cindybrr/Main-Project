@extends('layouts.app')

@section('title', 'Monitor Pengajuan Tim')
@section('page-title', 'Monitor Pengajuan Tim')

@section('styles')
<style>
    /* ─── Stats Grid ─────────────────────────────────────── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 768px)  { .stats-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 480px)  { .stats-grid { grid-template-columns: 1fr; } }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 14px 16px;
        border-left: 4px solid transparent;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }
        padding: 20px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.12); }
    .stat-card.primary { border-left-color: var(--text-secondary); }
    .stat-card.warning { border-left-color: #f59e0b; }
    .stat-card.info    { border-left-color: #ff6fab; }
    .stat-card.success { border-left-color: #10b981; }
    .stat-card.danger  { border-left-color: #ef4444; }
    .stat-card.orange  { border-left-color: #d97706; }

    .stat-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 30px;
        font-weight: 800;
        line-height: 1;
    }
    .stat-card.primary .stat-value { color: var(--text-secondary); }
    .stat-card.warning .stat-value { color: #f59e0b; }
    .stat-card.info    .stat-value { color: #ff6fab; }
    .stat-card.success .stat-value { color: #10b981; }
    .stat-card.danger  .stat-value { color: #ef4444; }
    .stat-card.orange  .stat-value { color: #d97706; }

    .stat-icon {
        width: 48px; height: 48px;
        border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 22px; flex-shrink: 0;
    }
    .stat-card.primary .stat-icon { background: rgba(240,25,125,0.1);  color: var(--text-secondary); }
    .stat-card.warning .stat-icon { background: rgba(245,158,11,0.1);  color: #f59e0b; }
    .stat-card.info    .stat-icon { background: rgba(240,25,125,0.1);  color: #ff6fab; }
    .stat-card.success .stat-icon { background: rgba(16,185,129,0.1);  color: #10b981; }
    .stat-card.danger  .stat-icon { background: rgba(239,68,68,0.1);   color: #ef4444; }
    .stat-card.orange  .stat-icon { background: rgba(217,119,6,0.1);   color: #d97706; }

    /* ─── Filter Card ────────────────────────────────────── */
    .filter-card {
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .filter-row {
        display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;
    }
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

    /* ─── Main Card ──────────────────────────────────────── */
    .main-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .main-card-header {
        padding: 18px 24px;
        background-color: var(--bg-card);
        border-bottom: 1px solid var(--border);
        display: flex; justify-content: space-between; align-items: center;
    }
    .main-card-header h5 {
        margin: 0; font-weight: 600; color: var(--text-primary); font-size: 15px;
        display: flex; align-items: center; gap: 10px;
    }

    /* ─── Table ──────────────────────────────────────────── */
    .monitor-table { width: 100%; border-collapse: collapse; }
    .monitor-table thead { background-color: var(--bg-card); }
    .monitor-table th {
        padding: 12px 16px; text-align: left;
        font-weight: 700; font-size: 12px;
        text-transform: uppercase; letter-spacing: 0.5px;
        color: var(--text-muted); border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .monitor-table th.tc { text-align: center; }
    .monitor-table td {
        padding: 14px 16px; border-bottom: 1px solid var(--border-light);
        vertical-align: middle; font-size: 14px; color: var(--text-primary);
    }
    .monitor-table td.tc { text-align: center; }
    .monitor-table tbody tr { transition: background-color 0.15s; }
    .monitor-table tbody tr:hover { background-color: #fafafa; }
    .monitor-table tbody tr:last-child td { border-bottom: none; }

    /* ─── Cell Styles ────────────────────────────────────── */
    .staff-name  { font-weight: 600; color: var(--text-primary); }
    .staff-email { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
    .asset-name  { font-weight: 600; color: var(--text-primary); }
    .asset-sub   { font-size: 11px; color: var(--text-muted); margin-top: 3px; }
    .cat-badge {
        display: inline-block; padding: 2px 8px;
        background: var(--bg-card); color: var(--text-secondary);
        border: 1px solid var(--border); border-radius: 20px;
        font-size: 10px; font-weight: 700; text-transform: uppercase;
    }
    .request-code {
        font-family: 'Courier New', monospace;
        font-size: 11px; background: var(--bg-card);
        color: var(--text-secondary); padding: 2px 7px;
        border-radius: 4px; font-weight: 600;
    }

    /* ─── ROI / PBP ──────────────────────────────────────── */
    .roi-val  { font-size: 15px; font-weight: 700; }
    .roi-pos  { color: #059669; }
    .roi-warn { color: #d97706; }
    .roi-neg  { color: #dc2626; }
    .roi-none { color: var(--pink-200); font-style: italic; font-size: 12px; }
    .roi-sub  { font-size: 11px; color: var(--text-muted); margin-top: 3px; }
    .pbp-val  { font-size: 13px; font-weight: 600; color: var(--text-secondary); }
    .pbp-sub  { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

    /* ─── Status Badge ───────────────────────────────────── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 11px; border-radius: 20px;
        font-size: 11px; font-weight: 600; white-space: nowrap;
    }
    .sb-submitted  { background: var(--bg-card); color: var(--text-secondary); }
    .sb-finance    { background: #fef3c7; color: #92400e; }
    .sb-manager    { background: var(--bg-page); color: var(--text-secondary); }
    .sb-approved   { background: #d1fae5; color: #065f46; }
    .sb-rejected   { background: #fee2e2; color: #991b1b; }
    .sb-revision   { background: var(--bg-card); color: var(--pink-600); }
    .sb-disbursed  { background: #cffafe; color: #155e75; }
    .sb-completed  { background: var(--bg-page); color: var(--pink-600); }

    /* ─── Progress Bar ───────────────────────────────────── */
    .prog-wrap { display: flex; align-items: center; gap: 7px; margin-top: 6px; }
    .prog-bg   { flex: 1; height: 4px; background: var(--bg-card); border-radius: 2px; overflow: hidden; min-width: 50px; }
    .prog-fill { height: 100%; border-radius: 2px; }
    .prog-pct  { font-size: 10px; color: var(--text-muted); flex-shrink: 0; }

    /* ─── Action btn ─────────────────────────────────────── */
    .btn-tbl {
        padding: 6px 12px; border-radius: var(--r-sm); font-size: 12px; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.2s; border: 1px solid; cursor: pointer; background: transparent;
    }
    .btn-tbl-view { color: var(--pink-600); border-color: var(--pink-600); }
    .btn-tbl-view:hover { background: var(--pink-600); color: white; }

    /* ─── Empty State ────────────────────────────────────── */
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state i { font-size: 56px; color: var(--pink-200); margin-bottom: 16px; display: block; }
    .empty-state h5 { color: var(--text-muted); font-weight: 600; margin-bottom: 8px; }
    .empty-state p  { color: var(--text-muted); font-size: 14px; }

    /* ─── Alert ──────────────────────────────────────────── */
    .alert-msg { padding: 13px 16px; border-radius: var(--r-md); margin-bottom: 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; }
    .alert-msg.success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
    .alert-msg.error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

    @media (max-width: 768px) {
        .filter-row { flex-direction: column; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- ── Alerts ── --}}
@if(session('success'))
    <div class="alert-msg success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-msg error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

{{-- ── Page Header ── --}}
<div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:24px;">
    <div>
        <h3 style="font-weight:700; margin-bottom:5px; color:var(--text-primary);">Monitor Pengajuan Tim</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Pantau status progres seluruh pengajuan aset dari semua staff</p>
    </div>
    <a href="{{ route('manager.approvals.index') }}"
       style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:white;color:var(--text-secondary);border:1px solid var(--border);border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.2s;"
       onmouseover="this.style.background='#fff8fb'" onmouseout="this.style.background='white'">
        <i class="fas fa-arrow-left"></i> Approval Pengajuan
    </a>
</div>

{{-- ── Stats Cards ── --}}
<div class="stats-grid">
    <div class="stat-card primary">
        <div>
            <div class="stat-label">Total Pengajuan</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
    </div>
    <div class="stat-card warning">
        <div>
            <div class="stat-label">Di Finance</div>
            <div class="stat-value">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-calculator"></i></div>
    </div>
    <div class="stat-card info">
        <div>
            <div class="stat-label">Menunggu Saya</div>
            <div class="stat-value">{{ $stats['manager_review'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
    </div>
    <div class="stat-card success">
        <div>
            <div class="stat-label">Disetujui</div>
            <div class="stat-value">{{ $stats['approved'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card danger">
        <div>
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">{{ $stats['rejected'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
    </div>
    <div class="stat-card orange">
        <div>
            <div class="stat-label">Revisi</div>
            <div class="stat-value">{{ $stats['revision'] }}</div>
        </div>
        <div class="stat-icon"><i class="fas fa-edit"></i></div>
    </div>
</div>

{{-- ── Filter ── --}}
<div class="filter-card">
    <form method="GET" action="{{ route('manager.monitor') }}">
        <div class="filter-row">
            <div class="filter-group" style="flex:2; min-width:180px;">
                <label>Cari Nama Aset</label>
                <input type="text" name="search" class="filter-input"
                       placeholder="Ketik nama aset..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label>Staff</label>
                <select name="staff_id" class="filter-input">
                    <option value="">Semua Staff</option>
                    @foreach($staffList as $staff)
                        <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                            {{ $staff->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Kategori</label>
                <select name="category_id" class="filter-input">
                    <option value="">Semua Kategori</option>
                    @foreach($categoryList as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" class="filter-input">
                    <option value="">Semua Status</option>
                    <option value="submitted"         {{ request('status') === 'submitted'         ? 'selected' : '' }}>Baru Diajukan</option>
                    <option value="finance_review"    {{ request('status') === 'finance_review'    ? 'selected' : '' }}>Review Finance</option>
                    <option value="manager_review"    {{ request('status') === 'manager_review'    ? 'selected' : '' }}>Review Manager</option>
                    <option value="approved"          {{ request('status') === 'approved'          ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected"          {{ request('status') === 'rejected'          ? 'selected' : '' }}>Ditolak</option>
                    <option value="revision_required" {{ request('status') === 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="disbursed"         {{ request('status') === 'disbursed'         ? 'selected' : '' }}>Dana Dicairkan</option>
                    <option value="completed"         {{ request('status') === 'completed'         ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div style="display:flex; gap:8px; align-items:flex-end;">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i> Filter
                </button>
                @if(request()->hasAny(['search','staff_id','category_id','status']))
                <a href="{{ route('manager.monitor') }}" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- ── Main Table ── --}}
<div class="main-card">
    <div class="main-card-header">
        <h5>
            <i class="fas fa-table" style="color:var(--primary-color);"></i>
            Ringkasan Pengajuan Aset
        </h5>
        <span style="font-size:13px; color:var(--text-muted);">{{ $requests->total() }} pengajuan</span>
    </div>

    @if($requests->count() > 0)
    <div style="overflow-x:auto;">
        <table class="monitor-table">
            <thead>
                <tr>
                    <th style="width:40px;" class="tc">No</th>
                    <th>Nama Staff</th>
                    <th>Nama Perangkat / Aset</th>
                    <th class="tc" style="width: 140px;">Estimasi ROI</th>
                    <th class="tc">Payback Period</th>
                    <th class="tc">BCR</th>
                    <th class="tc">Status Progres</th>
                    <th class="tc" style="width:90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $i => $req)
                @php
                    $report   = $req->investmentReport;
                    $analysis = $req->investmentAnalysis;
                    $cbaMon   = $req->cost_breakdown ?? [];
                    $capexMon = $req->estimated_price * $req->quantity;

                    // Recalculate dengan rumus benar
                    $cbMon = $req->cost_breakdown ?? [];
                    $totalCostMon = $cbMon['total_investasi'] ?? $cbMon['total_biaya'] ?? 0;
                    if (!$totalCostMon) {
                        $isCloud = str_contains(strtolower($req->category->name ?? ''), 'cloud');
                        if ($isCloud) {
                            $cbaCloudCostComponents = ((float)($cbMon['biaya_langganan_bulanan'] ?? 0) * 12)
                                + (float)($cbMon['biaya_setup_cloud'] ?? 0)
                                + (float)($cbMon['biaya_support_tahunan'] ?? 0);
                            $totalCostMon = $cbaCloudCostComponents * (int)($req->economic_life ?? 1);
                        } else {
                            $totalCostMon = (float)($cbMon['biaya_pengiriman'] ?? 0)
                                + (float)($cbMon['biaya_setup'] ?? 0)
                                + (float)($cbMon['biaya_upgrade_awal'] ?? 0);
                        }
                        $totalCostMon += $capexMon;
                    }

                    if ($report) {
                        // Recalculate dengan rumus benar (jangan pakai DB lama langsung)
                        $annualMon = (float) $report->annual_cashflow;
                        $lifeMon   = (int) $report->economic_life;
                        // Koreksi data lama: tersimpan sebagai bulanan?
                        if ($lifeMon > 0 && $capexMon > 0 && ($annualMon * $lifeMon) < ($capexMon * 0.05)
                            && (($annualMon * 12) * $lifeMon) >= ($capexMon * 0.05)) {
                            $annualMon = $annualMon * 12;
                        }
                        $totalBenMon = $annualMon * $lifeMon;
                        $roiTahunan = ($capexMon > 0 && $lifeMon > 0) ? ((($totalBenMon - $capexMon) / $lifeMon) / $capexMon) * 100 : 0;
                        $roiTotal = ($capexMon > 0) ? (($totalBenMon - $capexMon) / $capexMon) * 100 : 0;
                        $pbp = $annualMon > 0 ? $capexMon / $annualMon : 0;
                        $hasData = true;
                    } elseif ($analysis) {
                        $lifeMon   = (int) $analysis->economic_life;
                        $totalBenMon = (float) $analysis->annual_net_profit * $lifeMon;
                        $roiTahunan = ($capexMon > 0 && $lifeMon > 0) ? ((($totalBenMon - $capexMon) / $lifeMon) / $capexMon) * 100 : (float) $analysis->roi_percentage;
                        $roiTotal = ($capexMon > 0) ? (($totalBenMon - $capexMon) / $capexMon) * 100 : 0;
                        $pbp = (float) $analysis->payback_period;
                        $hasData = true;
                    } else {
                        $roiTahunan = $roiTotal = $pbp = null;
                        $hasData = false;
                    }

                    $pbpStr = null;
                    if ($pbp !== null && $pbp > 0) {
                        $pbpY = (int) floor($pbp);
                        $pbpM = (int) round(($pbp - $pbpY) * 12);
                        if ($pbpM >= 12) { $pbpY++; $pbpM = 0; }
                        $pbpStr = trim(($pbpY > 0 ? $pbpY . ' Thn' : '') . ($pbpM > 0 ? ' ' . $pbpM . ' Bln' : ''));
                        if (!$pbpStr) $pbpStr = '< 1 Thn';
                    }

                    $bcr = null;
                    if ($hasData && isset($totalBenMon) && $capexMon > 0) {
                        $bcr = $totalBenMon / $capexMon;
                    } elseif ($hasData && $analysis && isset($analysis->bcr)) {
                        $bcr = (float) $analysis->bcr;
                    }

                    $statusMap = [
                        'submitted'         => ['label' => 'Baru Diajukan',    'cls' => 'sb-submitted', 'icon' => 'fa-paper-plane',     'pct' => 10],
                        'finance_review'    => ['label' => 'Review Finance',   'cls' => 'sb-finance',   'icon' => 'fa-calculator',      'pct' => 35],
                        'manager_review'    => ['label' => 'Review Manager',   'cls' => 'sb-manager',   'icon' => 'fa-user-tie',        'pct' => 65],
                        'revision_required' => ['label' => 'Perlu Revisi',     'cls' => 'sb-revision',  'icon' => 'fa-edit',            'pct' => 40],
                        'approved'          => ['label' => 'Disetujui',        'cls' => 'sb-approved',  'icon' => 'fa-check-circle',    'pct' => 80],
                        'rejected'          => ['label' => 'Ditolak',          'cls' => 'sb-rejected',  'icon' => 'fa-times-circle',    'pct' => 100],
                        'disbursed'         => ['label' => 'Dana Dicairkan',   'cls' => 'sb-disbursed', 'icon' => 'fa-money-bill-wave', 'pct' => 90],
                        'funded'            => ['label' => 'Terdanai',         'cls' => 'sb-disbursed', 'icon' => 'fa-wallet',          'pct' => 92],
                        'asset_created'     => ['label' => 'Menunggu Verifikasi', 'cls' => 'sb-disbursed', 'icon' => 'fa-hourglass-half',  'pct' => 96],
                        'completed'         => ['label' => 'Selesai',          'cls' => 'sb-completed', 'icon' => 'fa-flag-checkered',  'pct' => 100],
                    ];
                    $s = $statusMap[$req->status] ?? ['label' => ucfirst($req->status), 'cls' => 'sb-submitted', 'icon' => 'fa-circle', 'pct' => 0];

                    $barColor = match(true) {
                        $req->status === 'rejected'          => '#ef4444',
                        $req->status === 'revision_required' => '#d97706',
                        in_array($req->status, ['completed','asset_created']) => '#10b981',
                        $s['pct'] >= 80 => '#10b981',
                        $s['pct'] >= 50 => '#ff6fab',
                        default         => '#f59e0b',
                    };
                @endphp
                <tr>
                    {{-- No ── --}}
                    <td class="tc" style="color:var(--text-muted); font-size:12px; font-weight:600;">
                        {{ $requests->firstItem() + $i }}
                    </td>

                    {{-- Nama Staff ── --}}
                    <td>
                        <div class="staff-name">{{ $req->staff->name ?? '—' }}</div>
                        <div class="staff-email">{{ $req->staff->email ?? '' }}</div>
                    </td>

                    {{-- Nama Perangkat ── --}}
                    <td>
                        <div class="asset-name">{{ $req->asset_name }}</div>
                        <div style="display:flex; gap:6px; align-items:center; margin-top:4px; flex-wrap:wrap;">
                            <span class="request-code">{{ $req->request_code }}</span>
                            @if($req->category)
                                <span class="cat-badge">{{ $req->category->name }}</span>
                            @endif
                        </div>
                        <div class="asset-sub">
                            {{ $req->quantity }} unit &bull; Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}
                        </div>
                    </td>

                    {{-- Estimasi ROI ── --}}
                    <td class="tc" style="vertical-align: middle;">
                        @if($hasData)
                            @php
                                $roiTotalClass = $roiTotal >= 10 ? 'roi-pos' : ($roiTotal >= 0 ? 'roi-warn' : 'roi-neg');
                                $roiTahunanClass = $roiTahunan >= 10 ? 'roi-pos' : ($roiTahunan >= 0 ? 'roi-warn' : 'roi-neg');
                            @endphp
                            <div style="margin-bottom: 4px;">
                                <span class="roi-val {{ $roiTotalClass }}" style="font-size: 13.5px;">{{ number_format($roiTotal, 2) }}%</span>
                                <span style="font-size: 9px; color: var(--text-muted); display: block;">Masa Pakai</span>
                            </div>
                            <div>
                                <span class="roi-val {{ $roiTahunanClass }}" style="font-size: 12px; font-weight: 600;">{{ number_format($roiTahunan, 2) }}%</span>
                                <span style="font-size: 9px; color: var(--text-muted); display: block;">Tahunan</span>
                            </div>
                        @else
                            <span class="roi-none">Belum dihitung</span>
                        @endif
                    </td>

                    {{-- Payback Period ── --}}
                    <td class="tc">
                        @if($hasData && $pbpStr)
                            <div class="pbp-val">{{ $pbpStr }}</div>
                            <div class="pbp-sub">{{ number_format($pbp, 2) }} tahun</div>
                        @else
                            <span class="roi-none">—</span>
                        @endif
                    </td>

                    {{-- BCR ── --}}
                    <td class="tc">
                        @if($bcr !== null)
                            @php
                                $bcrColor  = $bcr >= 1 ? '#059669' : '#dc2626';
                                $bcrBg     = $bcr >= 1 ? '#ecfdf5' : '#fff1f2';
                                $bcrBorder = $bcr >= 1 ? '#a7f3d0' : '#fecaca';
                                $bcrLabel  = $bcr >= 1 ? 'Layak' : 'Tidak Layak';
                            @endphp
                            <div style="display:inline-flex;flex-direction:column;align-items:center;gap:3px;">
                                <span style="font-size:15px;font-weight:800;color:{{ $bcrColor }};">
                                    {{ number_format($bcr, 2) }}
                                </span>
                                <span style="display:inline-flex;padding:2px 8px;border-radius:99px;font-size:10px;font-weight:700;background:{{ $bcrBg }};color:{{ $bcrColor }};border:1px solid {{ $bcrBorder }};">
                                    {{ $bcrLabel }}
                                </span>
                            </div>
                        @else
                            <span class="roi-none">—</span>
                        @endif
                    </td>

                    {{-- Status Progres ── --}}
                    <td class="tc">
                        <span class="status-badge {{ $s['cls'] }}">
                            <i class="fas {{ $s['icon'] }}" style="font-size:9px;"></i>
                            {{ $s['label'] }}
                        </span>
                        <div class="prog-wrap">
                            <div class="prog-bg">
                                <div class="prog-fill" style="width:{{ $s['pct'] }}%; background:{{ $barColor }};"></div>
                            </div>
                            <span class="prog-pct">{{ $s['pct'] }}%</span>
                        </div>
                    </td>

                    {{-- Aksi ── --}}
                    <td class="tc">
                        <a href="{{ route('manager.approvals.show', $req->id) }}" class="btn-tbl btn-tbl-view">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
    <div style="padding: 16px 24px; border-top: 1px solid var(--pink-50);">
        {{ $requests->appends(request()->query())->links() }}
    </div>
    @endif

    @else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h5>Tidak Ada Pengajuan</h5>
        <p>Tidak ada pengajuan yang sesuai dengan filter yang dipilih.</p>
    </div>
    @endif
</div>

@endsection
