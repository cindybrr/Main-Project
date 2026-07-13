@extends('layouts.app')

@section('title', 'Laporan Analisis Investasi')
@section('page-title', 'Laporan Analisis Investasi')

@section('styles')
<style>
    /* ── Stats Grid ── */
    .stats-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    .stats-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    @media (max-width: 1024px) {
        .stats-grid-4, .stats-grid-3 {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 640px) {
        .stats-grid-4, .stats-grid-3 {
            grid-template-columns: 1fr;
        }
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-left: 4px solid;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
    }
    .stat-card:hover { 
        transform: translateY(-4px); 
        box-shadow: var(--shadow-md); 
        border-color: rgba(0, 0, 0, 0.1);
    }
    
    .stat-label { 
        font-size: 11px; 
        font-weight: 700; 
        color: var(--text-muted); 
        text-transform: uppercase; 
        letter-spacing: .8px; 
        margin-bottom: 8px; 
    }
    .stat-value { 
        font-size: 22px; 
        font-weight: 800; 
        line-height: 1.2; 
        letter-spacing: -0.5px;
    }
    .stat-sub { 
        font-size: 12px; 
        color: var(--text-secondary); 
        margin-top: 6px; 
    }

    .stat-icon {
        width: 46px; 
        height: 46px; 
        border-radius: 12px;
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 18px; 
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .stat-card:hover .stat-icon {
        transform: scale(1.08);
    }

    /* Card styling definitions */
    .stat-card.blue   { border-left-color: #6366f1; }
    .stat-card.blue   .stat-value { color: #6366f1; }
    .stat-card.blue   .stat-icon { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

    .stat-card.green  { border-left-color: #10b981; }
    .stat-card.green  .stat-value { color: #10b981; }
    .stat-card.green  .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }

    .stat-card.teal   { border-left-color: #14b8a6; }
    .stat-card.teal   .stat-value { color: #14b8a6; }
    .stat-card.teal   .stat-icon { background: rgba(20, 184, 166, 0.1); color: #14b8a6; }

    .stat-card.red    { border-left-color: #ef4444; }
    .stat-card.red    .stat-value { color: #ef4444; }
    .stat-card.red    .stat-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .stat-card.purple { border-left-color: #db2777; }
    .stat-card.purple .stat-value { color: #db2777; }
    .stat-card.purple .stat-icon { background: rgba(219, 39, 119, 0.1); color: #db2777; }

    .stat-card.orange { border-left-color: #f59e0b; }
    .stat-card.orange .stat-value { color: #f59e0b; }
    .stat-card.orange .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    .stat-card.cyan   { border-left-color: #3b82f6; }
    .stat-card.cyan   .stat-value { color: #3b82f6; }
    .stat-card.cyan   .stat-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }

    /* ── Filter Card ── */
    .filter-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        padding: 20px 24px; box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }
    .filter-row { display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end; }
    .filter-row select, .filter-row input { background: var(--bg-card) !important; color: var(--text-primary) !important; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; flex: 1; min-width: 150px; }
    .filter-group label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
    .filter-input {
        padding: 9px 12px; border: 1.5px solid var(--pink-100); border-radius: var(--r-md);
        font-size: 13px; color: var(--text-primary); background: var(--bg-card); width: 100%;
        transition: border-color .2s;
    }
    .filter-input:focus { outline: none; border-color: var(--primary-color); }
    .btn-filter {
        padding: 9px 20px; background: var(--pink-600); color: white;
        border: none; border-radius: var(--r-md); font-size: 13px; font-weight: 600;
        cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        transition: background .2s; white-space: nowrap;
    }
    .btn-filter:hover { background: var(--secondary-color); }
    .btn-reset {
        padding: 9px 16px; background: var(--bg-card); color: var(--text-muted);
        border: 1.5px solid var(--pink-100); border-radius: var(--r-md); font-size: 13px;
        font-weight: 600; cursor: pointer; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
    }
    .btn-reset:hover { background: var(--bg-card); }

    /* ── Section Cards ── */
    .section-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 24px;
    }
    .section-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; justify-content: space-between; align-items: center;
    }
    .section-header h5 {
        margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary);
        display: flex; align-items: center; gap: 8px;
    }
    .section-body { padding: 0; }

    /* ── Table ── */
    .report-table { width: 100%; border-collapse: collapse; }
    .report-table thead {
        background: var(--bg-page), var(--secondary-color));
    }
    .report-table th {
        padding: 12px 16px; text-align: left; font-size: 12px;
        font-weight: 700; color: white; text-transform: uppercase;
        letter-spacing: .5px; white-space: nowrap;
    }
    .report-table td {
        padding: 13px 16px; border-bottom: 1px solid var(--border-light);
        font-size: 13px; color: var(--text-primary); vertical-align: middle;
    }
    .report-table tbody tr:nth-child(even) { background: var(--bg-card); }
    .report-table tbody tr:hover { background-color: #fafafa; }
    .report-table tbody tr:last-child td { border-bottom: none; }

    /* ── Badges ── */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700; white-space: nowrap;
    }
    .badge-success  { background: #d1fae5; color: #065f46; }
    .badge-danger   { background: #fee2e2; color: #991b1b; }
    .badge-warning  { background: #fef3c7; color: #92400e; }
    .badge-info     { background: var(--bg-page); color: var(--text-secondary); }
    .badge-purple   { background: var(--bg-page); color: var(--pink-600); }
    .badge-gray     { background: var(--bg-card); color: var(--text-secondary); }

    .req-code {
        font-family: monospace; font-size: 11px; font-weight: 700;
        background: var(--bg-card); color: var(--text-secondary);
        padding: 2px 7px; border-radius: 4px;
    }

    /* ── Category chart ── */
    .cat-bar-wrap { padding: 20px 24px; }
    .cat-bar-item { margin-bottom: 16px; }
    .cat-bar-item:last-child { margin-bottom: 0; }
    .cat-bar-label {
        display: flex; justify-content: space-between;
        font-size: 13px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px;
    }
    .cat-bar-label span { color: var(--text-muted); font-weight: 400; }
    .cat-bar-bg { height: 10px; background: var(--bg-card); border-radius: 5px; overflow: hidden; }
    .cat-bar-fill { height: 100%; border-radius: 5px; transition: width .6s ease; }

    /* ── Payment method ── */
    .payment-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; padding: 20px 24px; }
    .payment-item {
        border-radius: var(--r-md); padding: 16px 18px;
        border: 1.5px solid var(--pink-100);
    }
    .payment-item-label { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; margin-bottom: 8px; }
    .payment-item-count { font-size: 24px; font-weight: 800; color: var(--text-primary); line-height: 1; }
    .payment-item-total { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

    /* ── Empty state ── */
    .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 48px; margin-bottom: 14px; display: block; }
    .empty-state p { font-size: 14px; margin: 0; }

    /* ── Quick links ── */
    .quick-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px; }
    .quick-link-card {
        background: var(--bg-card); border-radius: var(--r-lg); padding: 20px;
        box-shadow: var(--shadow-sm);
        text-decoration: none; display: flex; align-items: center; gap: 14px;
        transition: all .2s; border: 1.5px solid transparent;
    }
    .quick-link-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,0.1); border-color: var(--border); }
    .quick-link-icon {
        width: 44px; height: 44px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .quick-link-text .ql-title { font-size: 14px; font-weight: 700; color: var(--text-primary); }
    .quick-link-text .ql-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .filter-row { flex-direction: column; }
        .payment-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:24px;">
    <div>
        <h3 style="font-weight:800; margin-bottom:4px; color:var(--text-primary);">Ringkasan Analisis Investasi</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Ringkasan laporan pengajuan, aset, dan analisis investasi</p>
    </div>
</div>

{{-- Quick Links --}}
<div class="quick-links">
    <a href="{{ route('finance.investment-analysis.index') }}" class="quick-link-card">
        <div class="quick-link-icon" style="background:var(--bg-card); color:#ff6fab;">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="quick-link-text">
            <div class="ql-title">Analisis Investasi</div>
            <div class="ql-sub">ROI & Payback Period</div>
        </div>
    </a>
    <a href="{{ route('finance.jurnal-umum.index') }}" class="quick-link-card">
        <div class="quick-link-icon" style="background:#f0fdf4; color:#10b981;">
            <i class="fas fa-book"></i>
        </div>
        <div class="quick-link-text">
            <div class="ql-title">Jurnal Umum</div>
            <div class="ql-sub">Riwayat pencatatan jurnal</div>
        </div>
    </a>
    <a href="{{ route('finance.buku-besar.index') }}" class="quick-link-card">
        <div class="quick-link-icon" style="background:#fdf4ff; color:#d946ef;">
            <i class="fas fa-book-open"></i>
        </div>
        <div class="quick-link-text">
            <div class="ql-title">Buku Besar</div>
            <div class="ql-sub">Saldo per akun COA</div>
        </div>
    </a>
    <a href="{{ route('finance.payment.index') }}" class="quick-link-card">
        <div class="quick-link-icon" style="background:#fff7ed; color:#f59e0b;">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="quick-link-text">
            <div class="ql-title">Pencairan Dana</div>
            <div class="ql-sub">Riwayat disbursement</div>
        </div>
    </a>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('finance.reports.index') }}">
        <div class="filter-row">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" class="filter-input" value="{{ request('start_date') }}">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" class="filter-input" value="{{ request('end_date') }}">
            </div>
            <div class="filter-group">
                <label>Kategori</label>
                <select name="category" class="filter-input">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:8px; align-items:flex-end;">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if(request()->hasAny(['start_date','end_date','category']))
                    <a href="{{ route('finance.reports.index') }}" class="btn-reset">
                        <i class="fas fa-times"></i> Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Stats Cards --}}
<div class="stats-grid-4">
    <div class="stat-card blue">
        <div>
            <div class="stat-label">Total Aset Tercatat</div>
            <div class="stat-value">{{ $stats['total_assets'] }}</div>
            <div class="stat-sub">Aset Aktif Terdaftar</div>
        </div>
        <div class="stat-icon"><i class="fas fa-boxes"></i></div>
    </div>
    <div class="stat-card green">
        <div>
            <div class="stat-label">Total Nilai Aset</div>
            <div class="stat-value">
                Rp{{ number_format($stats['total_investment'], 0, ',', '.') }}
            </div>
            <div class="stat-sub">Akumulasi Harga Perolehan</div>
        </div>
        <div class="stat-icon"><i class="fas fa-coins"></i></div>
    </div>
    <div class="stat-card teal">
        <div>
            <div class="stat-label">Pengajuan Disetujui</div>
            <div class="stat-value">{{ $stats['approved_count'] }}</div>
            <div class="stat-sub">Total Pengajuan Disetujui</div>
        </div>
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card red">
        <div>
            <div class="stat-label">Pengajuan Ditolak</div>
            <div class="stat-value">{{ $stats['rejected_count'] }}</div>
            <div class="stat-sub">Total Pengajuan Ditolak</div>
        </div>
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
    </div>
</div>

<div class="stats-grid-3">
    <div class="stat-card purple">
        <div style="flex-grow: 1;">
            <div class="stat-label">Rata-Rata ROI</div>
            <div style="display: flex; gap: 20px;">
                <div>
                    <div class="stat-value" style="font-size: 20px;">{{ number_format($stats['avg_roi_total'], 2) }}%</div>
                    <div class="stat-sub" style="margin-top: 2px; font-size: 11px;">Masa Pakai</div>
                </div>
                <div style="border-left: 1px solid rgba(219, 39, 119, 0.2); padding-left: 20px;">
                    <div class="stat-value" style="font-size: 20px; color: #db2777;">{{ number_format($stats['avg_roi_tahunan'], 2) }}%</div>
                    <div class="stat-sub" style="margin-top: 2px; font-size: 11px;">Tahunan</div>
                </div>
            </div>
        </div>
        <div class="stat-icon"><i class="fas fa-percentage"></i></div>
    </div>
    <div class="stat-card orange">
        <div>
            <div class="stat-label">Rata-rata Payback</div>
            <div class="stat-value">{{ $stats['avg_pbp'] }}</div>
            <div class="stat-sub">Rata-rata Balik Modal</div>
        </div>
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat-card cyan">
        <div>
            <div class="stat-label">Rata-rata BCR</div>
            <div class="stat-value">
                {{ isset($stats['avg_bcr']) ? number_format((float)$stats['avg_bcr'], 2, ',', '.') : '—' }}
            </div>
            <div class="stat-sub">
                @if(isset($stats['avg_bcr']) && (float)$stats['avg_bcr'] >= 1)
                    <span style="color:#059669; font-weight: 700;">Menguntungkan (≥ 1)</span>
                @elseif(isset($stats['avg_bcr']) && (float)$stats['avg_bcr'] > 0)
                    <span style="color:#dc2626; font-weight: 700;">Tidak Menguntungkan (< 1)</span>
                @else
                    Per Analisis Investasi
                @endif
            </div>
        </div>
        <div class="stat-icon"><i class="fas fa-balance-scale"></i></div>
    </div>
</div>

{{-- Two-column: Komposisi Kategori + Metode Pembayaran --}}
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">

    {{-- Komposisi Kategori --}}
    <div class="section-card">
        <div class="section-header">
            <h5><i class="fas fa-chart-pie" style="color:var(--pink-500);"></i> Komposisi per Kategori</h5>
        </div>
        <div class="cat-bar-wrap">
            @php
                $maxTotal = $categoryComposition->max('total') ?: 1;
                $barColors = ['#ff6fab','#10b981','#f59e0b','#ef4444','#f0197d','#14b8a6'];
                $ci = 0;
            @endphp
            @forelse($categoryComposition as $catName => $data)
            @php $pct = round(($data['total'] / $maxTotal) * 100); @endphp
            <div class="cat-bar-item">
                <div class="cat-bar-label">
                    <strong>{{ $catName }}</strong>
                    <span>{{ $data['count'] }} pengajuan · Rp{{ number_format($data['total'], 0, ',', '.') }}</span>
                </div>
                <div class="cat-bar-bg">
                    <div class="cat-bar-fill" style="width:{{ $pct }}%; background:{{ $barColors[$ci % count($barColors)] }};"></div>
                </div>
            </div>
            @php $ci++; @endphp
            @empty
            <div class="empty-state">
                <i class="fas fa-chart-pie"></i>
                <p>Belum ada data kategori</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Metode Pembayaran --}}
    <div class="section-card">
        <div class="section-header">
            <h5><i class="fas fa-credit-card" style="color:#10b981;"></i> Metode Pembayaran</h5>
        </div>
        <div class="payment-grid">
            <div class="payment-item" style="border-color:var(--pink-200); background:var(--bg-card);">
                <div class="payment-item-label">Transfer Bank</div>
                <div class="payment-item-count" style="color:var(--pink-500);">{{ $paymentMethods['transfer']['count'] }}</div>
                <div class="payment-item-total">Rp {{ number_format($paymentMethods['transfer']['total'], 0, ',', '.') }}</div>
            </div>
            <div class="payment-item" style="border-color:#a7f3d0; background:#f0fdf4;">
                <div class="payment-item-label">Tunai</div>
                <div class="payment-item-count" style="color:#065f46;">{{ $paymentMethods['cash']['count'] }}</div>
                <div class="payment-item-total">Rp {{ number_format($paymentMethods['cash']['total'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

</div>

{{-- Tabel Pengajuan Disetujui --}}
<div class="section-card">
    <div class="section-header">
        <h5><i class="fas fa-check-circle" style="color:#10b981;"></i> Pengajuan Disetujui</h5>
        <span style="font-size:13px; color:var(--text-muted);">{{ $approvedRequests->count() }} pengajuan</span>
    </div>
    <div class="section-body">
        @if($approvedRequests->count() > 0)
        <div style="overflow-x:auto;">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Staff</th>
                        <th>Nilai</th>
                        <th>ROI</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($approvedRequests as $i => $req)
                    @php
                        $ir = $req->investmentReport;
                    @endphp
                    <tr>
                        <td style="color:var(--text-muted); font-size:12px;">{{ $i + 1 }}</td>
                        <td><span class="req-code">{{ $req->request_code }}</span></td>
                        <td><strong>{{ $req->asset_name }}</strong></td>
                        <td>
                            <span class="badge badge-info">{{ $req->category->name ?? '-' }}</span>
                        </td>
                        <td>{{ $req->staff->name ?? '-' }}</td>
                        <td>
                            <strong>Rp{{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($ir)
                                <div style="font-weight:700; color:{{ $ir->roi_total >= 0 ? '#059669' : '#dc2626' }};">
                                    {{ number_format($ir->roi_total, 2) }}% <span style="font-size:11px; font-weight:normal; color:var(--text-muted);">Masa Pakai</span>
                                </div>
                                <div style="font-weight:600; color:{{ $ir->roi_tahunan >= 0 ? '#10b981' : '#ef4444' }}; font-size:12px; margin-top:2px;">
                                    {{ number_format($ir->roi_tahunan, 2) }}% <span style="font-size:10px; font-weight:normal; color:var(--text-muted);">Tahunan</span>
                                </div>
                            @else
                                <span style="color:var(--text-muted); font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusMap = [
                                    'approved'      => ['badge-success', 'Disetujui'],
                                    'disbursed'     => ['badge-purple',  'Dana Cair'],
                                    'funded'        => ['badge-purple',  'Terdanai'],
                                    'asset_created' => ['badge-info',    'Bukti Diupload'],
                                    'completed'     => ['badge-gray',    'Selesai'],
                                ];
                                [$cls, $lbl] = $statusMap[$req->status] ?? ['badge-gray', ucfirst($req->status)];
                            @endphp
                            <span class="badge {{ $cls }}">{{ $lbl }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada pengajuan yang disetujui</p>
        </div>
        @endif
    </div>
</div>

{{-- Tabel Pengajuan Ditolak --}}
<div class="section-card">
    <div class="section-header">
        <h5><i class="fas fa-times-circle" style="color:#ef4444;"></i> Pengajuan Ditolak</h5>
        <span style="font-size:13px; color:var(--text-muted);">{{ $rejectedRequests->count() }} pengajuan</span>
    </div>
    <div class="section-body">
        @if($rejectedRequests->count() > 0)
        <div style="overflow-x:auto;">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Staff</th>
                        <th>Nilai</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rejectedRequests as $i => $req)
                    <tr>
                        <td style="color:var(--text-muted); font-size:12px;">{{ $i + 1 }}</td>
                        <td><span class="req-code">{{ $req->request_code }}</span></td>
                        <td><strong>{{ $req->asset_name }}</strong></td>
                        <td>
                            <span class="badge badge-info">{{ $req->category->name ?? '-' }}</span>
                        </td>
                        <td>{{ $req->staff->name ?? '-' }}</td>
                        <td>Rp{{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}</td>
                        <td style="color:var(--text-muted); font-size:12px;">
                            {{ $req->manager_approved_at ? $req->manager_approved_at->format('d M Y') : $req->created_at->format('d M Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-check"></i>
            <p>Tidak ada pengajuan yang ditolak</p>
        </div>
        @endif
    </div>
</div>

@endsection
