@extends('layouts.app')

@section('title', 'Laporan Investasi - Manager')
@section('page-title', 'Laporan Investasi')

@section('styles')
<style>
    @media print {
        .sidebar, .topbar, .breadcrumb, button, .btn, .modal { display: none !important; }
        .card { border: 1px solid var(--border) !important; box-shadow: none !important; }
    }

    /* ── Page header ── */
    .ph { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:22px; }
    .ph h3 { font-size:20px; font-weight:800; color:var(--text-primary); margin-bottom:4px; letter-spacing:-.3px; }
    .ph p  { font-size:13.5px; color:var(--text-muted); margin:0; }
    .ph-actions { display:flex; gap:8px; flex-wrap:wrap; }

    /* ── Stat cards ── */
    .stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px; }
    @media(max-width:900px){ .stats-row { grid-template-columns:1fr 1fr; } }
    @media(max-width:480px){ .stats-row { grid-template-columns:1fr; } }

    .stat-box {
        background:#fff; border-radius:14px; border:1px solid var(--border);
        box-shadow:var(--shadow-sm); padding:18px 20px;
        display:flex; align-items:center; gap:14px;
        border-left:4px solid transparent;
    }
    .stat-box-icon { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0; }
    .stat-box-label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:4px; }
    .stat-box-value { font-size:26px;font-weight:800;color:var(--text-primary);line-height:1; }

    .stat-box.pink   { border-left-color:var(--accent-500); } .stat-box.pink   .stat-box-icon { background:var(--accent-50);  color:var(--accent-600); }
    .stat-box.green  { border-left-color:#10b981; }            .stat-box.green  .stat-box-icon { background:#ecfdf5; color:#059669; }
    .stat-box.blue   { border-left-color:#3b82f6; }            .stat-box.blue   .stat-box-icon { background:#eff6ff; color:#2563eb; }
    .stat-box.orange { border-left-color:#f59e0b; }            .stat-box.orange .stat-box-icon { background:#fffbeb; color:#d97706; }

    /* ── Filter card ── */
    .filter-card {
        background:#fff; border-radius:14px; border:1px solid var(--border);
        box-shadow:var(--shadow-sm); padding:18px 20px; margin-bottom:20px;
    }
    .filter-row { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; }
    .filter-col { flex:1; min-width:160px; }
    .filter-label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:var(--text-muted);margin-bottom:5px; }
    .filter-col select {
        width:100%; padding:9px 12px;
        border:1.5px solid var(--border); border-radius:10px;
        font-size:13.5px; font-family:inherit;
        color:var(--text-primary); background:#fff;
        outline:none; transition:border-color .18s;
    }
    .filter-col select:focus { border-color:var(--accent-500); box-shadow:0 0 0 3px rgba(236,72,153,.10); }
    .btn-filter {
        padding:10px 22px; background:var(--gradient-main);
        color:#fff; border:none; border-radius:10px;
        font-size:13.5px; font-weight:700; font-family:inherit;
        cursor:pointer; display:inline-flex; align-items:center; gap:7px;
        box-shadow:0 4px 14px rgba(236,72,153,.25); transition:opacity .18s; white-space:nowrap;
    }
    .btn-filter:hover { opacity:.9; }

    /* ── Table ── */
    .rpt-card { background:#fff; border-radius:14px; border:1px solid var(--border); box-shadow:var(--shadow-sm); overflow:hidden; }
    .rpt-card-head {
        padding:16px 22px; border-bottom:1px solid var(--border-light);
        display:flex; align-items:center; justify-content:space-between;
    }
    .rpt-card-head h5 { margin:0; font-size:14px; font-weight:700; color:var(--text-primary); display:flex; align-items:center; gap:8px; }
    .rpt-card-head h5 i { color:var(--accent-500); }

    .rpt-table { width:100%; border-collapse:collapse; font-size:13.5px; }
    .rpt-table thead tr { background:#fafafa; }
    .rpt-table thead th {
        padding:11px 16px; text-align:left; font-weight:700;
        font-size:11.5px; text-transform:uppercase; letter-spacing:.5px;
        color:var(--text-secondary); border-bottom:1px solid var(--border); white-space:nowrap;
    }
    .rpt-table thead th.tc { text-align:center; }
    .rpt-table tbody tr { border-bottom:1px solid var(--border-light); transition:background .12s; }
    .rpt-table tbody tr:last-child { border-bottom:none; }
    .rpt-table tbody tr:hover { background:var(--accent-50); }
    .rpt-table tbody td { padding:13px 16px; vertical-align:middle; }
    .rpt-table tbody td.tc { text-align:center; }

    /* ── Pills ── */
    .pill-layak    { display:inline-flex;align-items:center;gap:4px;padding:4px 11px;border-radius:99px;font-size:11.5px;font-weight:700;background:#ecfdf5;color:#059669;border:1px solid #a7f3d0; }
    .pill-notlayak { display:inline-flex;align-items:center;gap:4px;padding:4px 11px;border-radius:99px;font-size:11.5px;font-weight:700;background:#fff1f2;color:#dc2626;border:1px solid #fecaca; }
    .pill-roi-pos  { display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:800;background:#ecfdf5;color:#059669; }
    .pill-roi-neg  { display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:800;background:#fff1f2;color:#dc2626; }
    .pill-roi-zero { display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:800;background:#fffbeb;color:#d97706; }

    .btn-detail {
        display:inline-flex;align-items:center;gap:5px;padding:5px 13px;border-radius:8px;
        font-size:12px;font-weight:600;background:#fdf2f8;color:var(--accent-600);
        border:1px solid var(--accent-200);text-decoration:none;transition:all .18s;white-space:nowrap;
    }
    .btn-detail:hover { background:var(--accent-100); }

    .btn-export {
        display:inline-flex;align-items:center;gap:7px;padding:9px 18px;
        background:#ecfdf5;color:#059669;border:1.5px solid #a7f3d0;border-radius:10px;
        font-size:13px;font-weight:700;text-decoration:none;transition:all .18s;
    }
    .btn-export:hover { background:#d1fae5; }
    .btn-print {
        display:inline-flex;align-items:center;gap:7px;padding:9px 18px;
        background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;border-radius:10px;
        font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .18s;
    }
    .btn-print:hover { background:#dbeafe; }

    .empty-state { text-align:center; padding:60px 24px; color:var(--text-muted); }
    .empty-state i { font-size:44px; display:block; margin-bottom:14px; opacity:.2; }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<nav class="breadcrumb" style="margin-bottom:20px;">
    <a href="{{ route('manager.dashboard') }}">Dashboard</a>
    <span style="color:var(--border);margin:0 6px;">/</span>
    <span style="color:var(--text-primary);font-weight:600;">Laporan Investasi</span>
</nav>

{{-- Page Header --}}
<div class="ph">
    <div>
        <h3><i class="fas fa-chart-line" style="color:var(--accent-500);margin-right:8px;"></i>Laporan Investasi Aset</h3>
        <p>Analisis ROI dan performa investasi aset perusahaan</p>
    </div>
    <div class="ph-actions">
        <a href="{{ route('manager.reports.export') }}" class="btn-export">
            <i class="fas fa-file-csv"></i> Export CSV
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>
</div>

{{-- Stat Cards --}}
@php
    $totalRpt  = $reports->count();
    $roiPos    = $reports->filter(fn($r) => $r->roi > 0)->count();
    $layak     = $reports->filter(fn($r) => $r->conclusion == 'Layak')->count();
    $avgRoiTotalNum = $totalRpt ? (float)$reports->avg('roi') : 0;
    $avgRoiTotal    = $totalRpt ? number_format($avgRoiTotalNum, 2) : '0.00';
    $avgRoiTahunanNum = $totalRpt ? (float)$reports->avg(fn($r) => $r->roi_tahunan) : 0;
    $avgRoiTahunan    = $totalRpt ? number_format($avgRoiTahunanNum, 2) : '0.00';
@endphp
<div class="stats-row">
    <div class="stat-box pink">
        <div class="stat-box-icon"><i class="fas fa-file-chart-line"></i></div>
        <div><div class="stat-box-label">Total Laporan</div><div class="stat-box-value">{{ $totalRpt }}</div></div>
    </div>
    <div class="stat-box green">
        <div class="stat-box-icon"><i class="fas fa-arrow-trend-up"></i></div>
        <div><div class="stat-box-label">ROI Positif</div><div class="stat-box-value">{{ $roiPos }}</div></div>
    </div>
    <div class="stat-box blue">
        <div class="stat-box-icon"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-box-label">Investasi Layak</div><div class="stat-box-value">{{ $layak }}</div></div>
    </div>
    <div class="stat-box orange" style="min-width: 250px;">
        <div class="stat-box-icon"><i class="fas fa-percent"></i></div>
        <div>
            <div class="stat-box-label">Rata-rata ROI</div>
            <div style="display: flex; gap: 15px; margin-top: 2px;">
                <div>
                    <div class="stat-box-value" style="font-size:18px;color:{{ $avgRoiTotalNum >= 0 ? '#d97706' : '#dc2626' }};">{{ $avgRoiTotal }}%</div>
                    <div style="font-size: 10px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Masa Pakai</div>
                </div>
                <div style="border-left: 1px solid var(--border); padding-left: 15px;">
                    <div class="stat-box-value" style="font-size:18px;color:{{ $avgRoiTahunanNum >= 0 ? '#10b981' : '#dc2626' }};">{{ $avgRoiTahunan }}%</div>
                    <div style="font-size: 10px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Tahunan</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('manager.reports.index') }}">
        <div class="filter-row">
            <div class="filter-col">
                <div class="filter-label">Kesimpulan</div>
                <select name="conclusion">
                    <option value="">Semua</option>
                    <option value="Layak"       {{ request('conclusion') == 'Layak'       ? 'selected' : '' }}>Layak</option>
                    <option value="Tidak Layak" {{ request('conclusion') == 'Tidak Layak' ? 'selected' : '' }}>Tidak Layak</option>
                </select>
            </div>
            <div class="filter-col">
                <div class="filter-label">ROI</div>
                <select name="roi_filter">
                    <option value="">Semua</option>
                    <option value="positive" {{ request('roi_filter') == 'positive' ? 'selected' : '' }}>Positif</option>
                    <option value="negative" {{ request('roi_filter') == 'negative' ? 'selected' : '' }}>Negatif</option>
                </select>
            </div>
            <div class="filter-col">
                <div class="filter-label">Urutan</div>
                <select name="sort">
                    <option value="latest"   {{ request('sort','latest') == 'latest'   ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest"   {{ request('sort') == 'oldest'            ? 'selected' : '' }}>Terlama</option>
                    <option value="roi_high" {{ request('sort') == 'roi_high'          ? 'selected' : '' }}>ROI Tertinggi</option>
                    <option value="roi_low"  {{ request('sort') == 'roi_low'           ? 'selected' : '' }}>ROI Terendah</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Terapkan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="rpt-card">
    <div class="rpt-card-head">
        <h5><i class="fas fa-table"></i> Daftar Laporan Investasi</h5>
        <span style="font-size:12.5px;color:var(--text-muted);background:#f9fafb;padding:3px 11px;border-radius:99px;border:1px solid var(--border);">
            {{ $reports->count() }} laporan
        </span>
    </div>

    @if($reports->count())
    <div style="overflow-x:auto;">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th style="width:44px;" class="tc">#</th>
                    <th>Kode</th>
                    <th>Nama Aset</th>
                    <th>Investasi</th>
                    <th class="tc" style="width: 150px;">ROI (Masa Pakai / Tahunan)</th>
                    <th class="tc">Payback Period</th>
                    <th class="tc">BCR</th>
                    <th class="tc">Kesimpulan</th>
                    <th class="tc">Tanggal</th>
                    <th class="tc" style="width:90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($reports as $i => $report)
                @php
                    $ar      = $report->assetRequest;
                    $rCapex  = $ar ? ((float)$ar->estimated_price * (int)$ar->quantity) : 0;
                    $rAnnual = (float)$report->annual_cashflow;
                    $rLife   = (int)$report->economic_life;

                    if ($rLife > 0 && $rCapex > 0
                        && ($rAnnual * $rLife) < ($rCapex * 0.05)
                        && (($rAnnual * 12) * $rLife) >= ($rCapex * 0.05)) {
                        $rAnnual = $rAnnual * 12;
                    }

                    $cb          = $ar ? ($ar->cost_breakdown ?? []) : [];
                    $rTotalCost  = $cb['total_biaya'] ?? $cb['total_investasi'] ?? 0;
                    if (!$rTotalCost) {
                        $rAnnualOp  = $ar && $ar->financeReview ? (float)($ar->financeReview->annual_operational_cost ?? 0) : 0;
                        $rTotalCost = $rCapex + ($rAnnualOp * $rLife);
                    }

                    $rTotalBen   = $rAnnual * $rLife;
                    $rRoiTahunan = ($rCapex > 0 && $rLife > 0) ? ((($rTotalBen - $rCapex) / $rLife) / $rCapex) * 100 : 0;
                    $rRoiTotal   = ($rCapex > 0) ? (($rTotalBen - $rCapex) / $rCapex) * 100 : 0;
                    $rPayback    = isset($report->payback_period) ? (float)$report->payback_period : ($rAnnual > 0 ? $rCapex / $rAnnual : 0);
                    $rBcr        = isset($cb['bcr']) ? (float)$cb['bcr'] : ($rCapex > 0 ? $rTotalBen / $rCapex : 0);
                    $rConclusion = $report->conclusion ?? (($rRoi > 0 && $rBcr >= 1) ? 'Layak' : 'Tidak Layak');

                    $rPbpY = (int)floor($rPayback);
                    $rPbpM = (int)round(($rPayback - $rPbpY) * 12);
                    if ($rPbpM >= 12) { $rPbpY++; $rPbpM = 0; }
                    $rPbpStr = trim(($rPbpY > 0 ? $rPbpY.' Thn' : '') . ($rPbpM > 0 ? ' '.$rPbpM.' Bln' : ''));
                    if (!$rPbpStr && $rPayback > 0) $rPbpStr = '< 1 Thn';
                @endphp
                <tr>
                    <td class="tc" style="color:var(--text-muted);font-size:12px;font-weight:600;">{{ $i+1 }}</td>

                    <td>
                        <span style="font-family:monospace;font-size:12px;font-weight:700;background:#f9fafb;padding:3px 8px;border-radius:6px;border:1px solid var(--border);">
                            {{ $ar?->request_code ?? '-' }}
                        </span>
                    </td>

                    <td>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $ar?->asset_name ?? '-' }}</div>
                        @if($ar?->category)
                            <span style="font-size:11px;color:var(--text-muted);">{{ $ar->category->name }}</span>
                        @endif
                    </td>

                    <td style="font-weight:700;">Rp {{ number_format($rCapex,0,',','.') }}</td>

                    <td class="tc" style="vertical-align: middle;">
                        <div style="margin-bottom: 4px;">
                            @if($rRoiTotal > 0)
                                <span class="pill-roi-pos" style="font-size: 11px; padding: 2px 8px;"><i class="fas fa-arrow-up" style="font-size:8px;"></i>{{ number_format($rRoiTotal,2) }}%</span>
                            @elseif($rRoiTotal == 0)
                                <span class="pill-roi-zero" style="font-size: 11px; padding: 2px 8px;">0.00%</span>
                            @else
                                <span class="pill-roi-neg" style="font-size: 11px; padding: 2px 8px;"><i class="fas fa-arrow-down" style="font-size:8px;"></i>{{ number_format($rRoiTotal,2) }}%</span>
                            @endif
                            <span style="font-size: 9px; color: var(--text-muted); display: block; margin-top: 1px;">Masa Pakai</span>
                        </div>
                        <div>
                            @if($rRoiTahunan > 0)
                                <span class="pill-roi-pos" style="font-size: 11px; padding: 2px 8px; background:#eff6ff; color:#2563eb;"><i class="fas fa-arrow-up" style="font-size:8px;"></i>{{ number_format($rRoiTahunan,2) }}%</span>
                            @elseif($rRoiTahunan == 0)
                                <span class="pill-roi-zero" style="font-size: 11px; padding: 2px 8px;">0.00%</span>
                            @else
                                <span class="pill-roi-neg" style="font-size: 11px; padding: 2px 8px;"><i class="fas fa-arrow-down" style="font-size:8px;"></i>{{ number_format($rRoiTahunan,2) }}%</span>
                            @endif
                            <span style="font-size: 9px; color: var(--text-muted); display: block; margin-top: 1px;">Tahunan</span>
                        </div>
                    </td>

                    <td class="tc">
                        @if($rPbpStr)
                            <div style="font-weight:700;font-size:13.5px;">{{ $rPbpStr }}</div>
                            <div style="font-size:11px;color:var(--text-muted);">{{ number_format($rPayback,2) }} tahun</div>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>

                    <td class="tc">
                        @if($rCapex > 0)
                            @php $bc = $rBcr >= 1 ? '#059669' : '#dc2626'; $bb = $rBcr >= 1 ? '#ecfdf5' : '#fff1f2'; @endphp
                            <div style="font-weight:800;font-size:14px;color:{{ $bc }};">{{ number_format($rBcr,2) }}</div>
                            <div style="font-size:10px;font-weight:700;color:{{ $bc }};background:{{ $bb }};display:inline-block;padding:1px 7px;border-radius:99px;margin-top:2px;">
                                {{ $rBcr >= 1 ? '≥1 Layak' : '<1 Tidak' }}
                            </div>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>

                    <td class="tc">
                        @if($rConclusion === 'Layak')
                            <span class="pill-layak"><i class="fas fa-check" style="font-size:9px;"></i> Layak</span>
                        @else
                            <span class="pill-notlayak"><i class="fas fa-times" style="font-size:9px;"></i> Tidak Layak</span>
                        @endif
                    </td>

                    <td class="tc" style="color:var(--text-muted);font-size:12.5px;">
                        {{ $report->created_at->format('d M Y') }}
                    </td>

                    <td class="tc">
                        @if($ar)
                            <a href="{{ route('manager.approvals.show', $ar->id) }}" class="btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @else
        <div class="empty-state">
            <i class="fas fa-chart-line"></i>
            <p>Belum ada laporan investasi tersedia.</p>
        </div>
    @endif
</div>

@endsection
