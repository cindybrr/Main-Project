@extends('layouts.app')

@section('title', 'Laporan Analisis Investasi')
@section('page-title', 'Laporan Analisis Investasi')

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
        white-space: nowrap;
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

    /* ── Badges ── */
    .req-code {
        font-family: monospace; font-size: 12px; font-weight: 700;
        color: var(--primary-color); background: var(--bg-page);
        padding: 3px 8px; border-radius: 5px; white-space: nowrap;
    }

    .badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600; text-transform: uppercase;
        white-space: nowrap;
    }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-danger  { background: #fee2e2; color: #991b1b; }

    .roi-value { font-weight: 700; font-size: 15px; }
    .roi-positive { color: #10b981; }
    .roi-negative { color: #ef4444; }

    /* ── Staff avatar ── */
    .staff-info { display: flex; align-items: center; gap: 8px; }
    .staff-avatar {
        width: 30px; height: 30px; border-radius: 50%;
        background: var(--pink-600); color: white;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; flex-shrink: 0;
    }
    .staff-name { font-size: 13px; font-weight: 500; }

    /* ── Action buttons ── */
    .btn-action {
        padding: 6px 12px; border: none; border-radius: var(--r-sm);
        cursor: pointer; font-size: 12px; text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.2s ease; white-space: nowrap;
    }
    .btn-detail { background: var(--info-color); color: white; }
    .btn-detail:hover { background: var(--pink-500); color: white; }

    /* ── Empty state ── */
    .empty-state {
        text-align: center; padding: 60px 20px; color: var(--text-secondary);
    }
    .empty-state i { font-size: 64px; margin-bottom: 20px; opacity: 0.3; }
    .empty-state h4 { margin-bottom: 10px; color: var(--text-dark); }

    @media (max-width: 768px) {
        .header-actions { flex-direction: column; align-items: stretch; }
        .data-table th, .data-table td { padding: 10px 8px; }
    }
</style>
@endsection

@section('content')

{{-- Header --}}
<div class="header-actions">
    <div>
        <h4 style="margin:0; color:var(--text-dark);">
            <i class="fas fa-chart-line"></i> Laporan Analisis Investasi
        </h4>
        <p style="margin:5px 0 0; color:var(--text-secondary); font-size:14px;">
            Riwayat analisis ROI dan kelayakan investasi aset
        </p>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <a href="{{ route('finance.investment-analysis.print-all') }}"
           target="_blank"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:linear-gradient(135deg,#dc2626,#b91c1c);color:white;border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;transition:all 0.2s;box-shadow:0 2px 8px rgba(220,38,38,0.3);"
           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(220,38,38,0.4)'"
           onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(220,38,38,0.3)'">
            <i class="fas fa-file-pdf"></i> Cetak PDF Semua
        </a>
        <a href="{{ route('finance.reports.print-monthly') }}"
           target="_blank"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:white;color:var(--text-secondary);border:2px solid var(--pink-100);border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;transition:all 0.2s;"
           onmouseover="this.style.background='#fff0f6'" onmouseout="this.style.background='white'">
            <i class="fas fa-calendar-alt"></i> Laporan Bulanan
        </a>
        <a href="{{ route('finance.dashboard') }}"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border:2px solid var(--pink-100);color:var(--text-secondary);border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;background:white;transition:all 0.2s;"
           onmouseover="this.style.background='#fff0f6'" onmouseout="this.style.background='white'">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:20px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">

        {{-- Card header --}}
        <div style="padding:16px 22px; border-bottom:1px solid var(--pink-100); display:flex; justify-content:space-between; align-items:center;">
            <h5 style="margin:0; font-weight:600; color:var(--text-primary); font-size:15px;">
                <i class="fas fa-list" style="color:var(--primary-color); margin-right:6px;"></i>
                Riwayat Analisis Investasi
            </h5>
            <span style="font-size:13px; color:var(--text-muted);">
                Total: <strong>{{ $analyses->total() }}</strong> analisis
            </span>
        </div>

        @if($analyses->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Kode Pengajuan</th>
                        <th>Nama Aset</th>
                        <th>Staff</th>
                        <th style="width:180px;">ROI (Persentase)</th>
                        <th style="width:130px;">PBP (Tahun)</th>
                        <th style="width:120px;">Kelayakan</th>
                        <th style="width:140px;">Tanggal Analisis</th>
                        <th style="width:100px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analyses as $index => $analysis)
                    <tr>
                        {{-- No --}}
                        <td>{{ $analyses->firstItem() + $index }}</td>

                        {{-- Kode --}}
                        <td>
                            <span class="req-code">{{ $analysis->assetRequest->request_code }}</span>
                        </td>

                        {{-- Nama Aset --}}
                        <td>
                            <strong style="color:var(--text-primary);">{{ $analysis->assetRequest->asset_name }}</strong>
                        </td>

                        {{-- Staff --}}
                        <td>
                            <div class="staff-info">
                                <div class="staff-avatar">
                                    {{ strtoupper(substr($analysis->assetRequest->staff->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="staff-name">{{ $analysis->assetRequest->staff->name ?? '-' }}</div>
                            </div>
                        </td>

                        {{-- ROI --}}
                        <td>
                            <div style="font-weight: 700; color: #10b981;">
                                {{ number_format($analysis->roi_total, 2) }}% <span style="font-size: 11px; font-weight: 500; color: var(--text-secondary);">Masa Pakai</span>
                            </div>
                            <div style="font-size: 12px; font-weight: 600; color: #0891b2; margin-top: 2px;">
                                {{ number_format($analysis->roi_percentage, 2) }}% <span style="font-size: 10px; font-weight: 500; color: var(--text-secondary);">Tahunan</span>
                            </div>
                        </td>

                        {{-- PBP --}}
                        <td>
                            @php
                                $pbpIdxY = (int) floor($analysis->payback_period);
                                $pbpIdxM = (int) round(($analysis->payback_period - $pbpIdxY) * 12);
                                if ($pbpIdxM >= 12) { $pbpIdxY++; $pbpIdxM = 0; }
                            @endphp
                            <strong style="color:#ff6fab;">{{ $pbpIdxY . ' Thn' . ($pbpIdxM > 0 ? ' ' . $pbpIdxM . ' Bln' : '') }}</strong>
                        </td>

                        {{-- Kelayakan --}}
                        <td>
                            @if($analysis->is_feasible)
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle"></i> Layak
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    <i class="fas fa-times-circle"></i> Tidak Layak
                                </span>
                            @endif
                        </td>

                        {{-- Tanggal --}}
                        <td>
                            {{ $analysis->analyzed_at->format('d/m/Y') }}<br>
                            <small style="color:var(--text-secondary);">{{ $analysis->analyzed_at->format('H:i') }}</small>
                        </td>

                        {{-- Aksi --}}
                        <td style="text-align:center;">
                            <a href="{{ route('finance.requests.show', $analysis->id) }}" class="btn-action btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @if($analysis->report_id)
                            <a href="{{ route('finance.reports.print-report', $analysis->report_id) }}"
                               target="_blank"
                               class="btn-action"
                               style="background:#dc2626;color:white;margin-top:4px;">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="padding:20px;">
            {{ $analyses->links() }}
        </div>

        @else
        <div class="empty-state">
            <i class="fas fa-chart-line"></i>
            <h4>Belum Ada Analisis</h4>
            <p>Belum ada analisis investasi yang dibuat.</p>
        </div>
        @endif

    </div>
</div>

@endsection
