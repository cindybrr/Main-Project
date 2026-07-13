@extends('layouts.app')

@section('title', 'Laporan Investasi - Manager Dashboard')
@section('page-title', 'Laporan Investasi')

@section('styles')
<style>
    /* ─── Buttons ─────────────────────────────────────────── */
    .btn-excel {
        padding: 9px 20px;
        background: linear-gradient(135deg, #166534, #15803d);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-excel:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,101,52,0.4); color: white; }

    /* ─── Filter Card ─────────────────────────────────────── */
    .filter-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px 25px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }
    .filter-card form { display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; flex: 1; min-width: 140px; }
    .filter-group label { font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    .filter-group input,
    .filter-group select {
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background: var(--bg-card);
        cursor: pointer;
    }
    .filter-group input:focus,
    .filter-group select:focus { outline: none; border-color: #ff6fab; }
    
    .btn-filter {
        padding: 9px 20px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-filter:hover { background: var(--secondary-color); }

    .btn-reset {
        padding: 9px 20px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-reset:hover { background: var(--bg-card); color: var(--text-primary); }

    /* ─── Summary Cards ───────────────────────────────────── */
    .summary-row { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
    .summary-card {
        flex: 1; min-width: 200px;
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 18px 22px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid;
    }
    .summary-card.investasi { border-left-color: #ff6fab; }
    .summary-card.roi       { border-left-color: #10b981; }
    .summary-card.feasible  { border-left-color: #3b82f6; }
    .summary-card.total     { border-left-color: #f59e0b; }
    
    .summary-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; }
    .summary-value { font-size: 20px; font-weight: 700; color: var(--text-primary); }

    /* ─── Report Cards Grid ───────────────────────────────── */
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .report-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        padding: 20px;
        transition: all 0.2s;
        border-left: 4px solid transparent;
    }
    .report-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    .report-card.feasible   { border-left-color: #10b981; }
    .report-card.infeasible { border-left-color: #ef4444; }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-light);
    }
    .report-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 4px;
        line-height: 1.3;
    }
    .report-code {
        font-size: 12px;
        font-family: monospace;
        color: var(--text-muted);
        font-weight: 600;
    }
    .report-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .report-badge.layak {
        background: #d1fae5;
        color: #065f46;
    }
    .report-badge.tidak-layak {
        background: #fee2e2;
        color: #991b1b;
    }

    .report-meta {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 14px;
    }
    .report-meta-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }
    .report-meta-label {
        color: var(--text-muted);
        font-weight: 500;
    }
    .report-meta-value {
        color: var(--text-primary);
        font-weight: 600;
    }

    .report-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 14px;
    }
    .stat-box {
        background: var(--bg-page);
        padding: 10px 12px;
        border-radius: var(--r-md);
        text-align: center;
    }
    .stat-label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }
    .stat-value {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-primary);
    }
    .stat-value.roi-positive { color: #059669; }
    .stat-value.roi-negative { color: #dc2626; }

    .report-footer {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .report-date {
        font-size: 12px;
        color: var(--text-muted);
    }
    .btn-detail {
        padding: 6px 16px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-detail:hover { background: var(--secondary-color); color: white; }

    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 48px; margin-bottom: 16px; display: block; }
    .empty-state p { font-size: 15px; }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h3 style="font-weight:700; margin-bottom:4px; color:var(--text-primary);">Laporan Investasi Aset</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Review analisis investasi yang dibuat oleh Finance</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('manager.investment-reports.export-excel', request()->query()) }}" class="btn-excel">
            <i class="fas fa-file-excel"></i> Ekspor Excel
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('manager.investment-reports.index') }}">
        <div class="filter-group">
            <label>Cari Aset</label>
            <input type="text" name="search" placeholder="Nama aset atau kode request" 
                   value="{{ request('search') }}">
        </div>
        <div class="filter-group">
            <label>Kategori</label>
            <select name="category_id">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Bulan</label>
            <select name="bulan">
                <option value="">Semua</option>
                @foreach($bulanList as $b)
                    <option value="{{ $b['value'] }}" {{ request('bulan') == $b['value'] ? 'selected' : '' }}>
                        {{ $b['label'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Tahun</label>
            <select name="tahun">
                <option value="">Semua</option>
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="fas fa-filter"></i> Filter
        </button>
        <a href="{{ route('manager.investment-reports.index') }}" class="btn-reset">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>
</div>

{{-- Summary Cards --}}
<div class="summary-row">
    <div class="summary-card investasi">
        <div class="summary-label">Total Investasi</div>
        <div class="summary-value">Rp {{ number_format($totalInvestasi, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card roi" style="min-width: 250px;">
        <div class="summary-label">Rata-rata ROI</div>
        <div style="display: flex; gap: 15px; margin-top: 4px;">
            <div>
                <div class="summary-value" style="font-size: 18px; color: #10b981;">{{ number_format($avgRoiTotal, 2) }}%</div>
                <div style="font-size: 10px; color: var(--text-muted); font-weight: 600;">Masa Pakai</div>
            </div>
            <div style="border-left: 1px solid var(--border); padding-left: 15px;">
                <div class="summary-value" style="font-size: 18px; color: #059669;">{{ number_format($avgRoiTahunan, 2) }}%</div>
                <div style="font-size: 10px; color: var(--text-muted); font-weight: 600;">Tahunan</div>
            </div>
        </div>
    </div>
    <div class="summary-card feasible">
        <div class="summary-label">Investasi Layak</div>
        <div class="summary-value">{{ $feasibleCount }} dari {{ $totalReports }}</div>
    </div>
    <div class="summary-card total">
        <div class="summary-label">Total Laporan</div>
        <div class="summary-value">{{ $totalReports }}</div>
    </div>
</div>

{{-- Reports Grid --}}
@if($reports->isEmpty())
    <div class="empty-state">
        <i class="fas fa-chart-line"></i>
        <p>Belum ada laporan investasi untuk filter yang dipilih.</p>
    </div>
@else
    <div class="reports-grid">
        @foreach($reports as $report)
        <div class="report-card {{ $report->is_feasible ? 'feasible' : 'infeasible' }}">
            <div class="report-header">
                <div style="flex:1;">
                    <h4 class="report-title">{{ $report->asset_name }}</h4>
                    <p class="report-code">{{ $report->request_code }}</p>
                </div>
                <span class="report-badge {{ $report->is_feasible ? 'layak' : 'tidak-layak' }}">
                    {{ $report->conclusion }}
                </span>
            </div>

            <div class="report-meta">
                <div class="report-meta-item">
                    <span class="report-meta-label"><i class="fas fa-tag"></i> Kategori</span>
                    <span class="report-meta-value">{{ $report->category }}</span>
                </div>
                <div class="report-meta-item">
                    <span class="report-meta-label"><i class="fas fa-user"></i> Staff</span>
                    <span class="report-meta-value">{{ $report->staff_name }}</span>
                </div>
                <div class="report-meta-item">
                    <span class="report-meta-label"><i class="fas fa-wallet"></i> Investasi</span>
                    <span class="report-meta-value">Rp {{ number_format($report->acquisition_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="report-stats">
                <div class="stat-box" style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
                    <div class="stat-label">ROI (MP / Thn)</div>
                    <div class="stat-value {{ $report->roi_total >= 0 ? 'roi-positive' : 'roi-negative' }}" style="font-size: 14px; font-weight: 700;">
                        {{ number_format($report->roi_total, 2) }}% <span style="font-size: 8px; font-weight: normal; color: var(--text-muted);">MP</span>
                    </div>
                    <div class="stat-value {{ $report->roi_tahunan >= 0 ? 'roi-positive' : 'roi-negative' }}" style="font-size: 12px; font-weight: 600; margin-top: 2px;">
                        {{ number_format($report->roi_tahunan, 2) }}% <span style="font-size: 8px; font-weight: normal; color: var(--text-muted);">Thn</span>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Payback</div>
                    <div class="stat-value">{{ $report->payback_label }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">BCR</div>
                    <div class="stat-value">{{ number_format($report->bcr, 2) }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Umur Ekonomis</div>
                    <div class="stat-value">{{ $report->economic_life }} Tahun</div>
                </div>
            </div>

            <div class="report-footer">
                <span class="report-date">
                    <i class="fas fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($report->analyzed_at)->format('d M Y') }}
                </span>
                <a href="{{ route('manager.investment-reports.show', $report->id) }}" class="btn-detail">
                    Detail <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div style="margin-top:24px;">
        {{ $reports->links() }}
    </div>
@endif

@endsection
