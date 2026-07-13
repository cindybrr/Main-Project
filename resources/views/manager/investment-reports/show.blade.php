@extends('layouts.app')

@section('title', 'Detail Laporan Investasi - Manager Dashboard')
@section('page-title', 'Detail Laporan Investasi')

@section('styles')
<style>
    .btn-back {
        padding: 9px 18px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .btn-back:hover { background: var(--bg-card); color: var(--text-primary); }

    .detail-header {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
        border-left: 4px solid;
    }
    .detail-header.feasible   { border-left-color: #10b981; }
    .detail-header.infeasible { border-left-color: #ef4444; }

    .detail-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 6px;
    }
    .detail-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin: 0 0 16px;
    }
    .detail-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .detail-badge.layak {
        background: #d1fae5;
        color: #065f46;
    }
    .detail-badge.tidak-layak {
        background: #fee2e2;
        color: #991b1b;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .info-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
    }
    .info-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-card-title i { color: var(--pink-600); }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-light);
    }
    .info-item:last-child { border-bottom: none; }
    .info-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-muted);
    }
    .info-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
        text-align: right;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .metric-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        text-align: center;
        border-top: 3px solid;
    }
    .metric-card.roi-metric      { border-top-color: #10b981; }
    .metric-card.payback-metric  { border-top-color: #3b82f6; }
    .metric-card.bcr-metric      { border-top-color: #f59e0b; }
    .metric-card.life-metric     { border-top-color: #8b5cf6; }

    .metric-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }
    .metric-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
    }
    .metric-value.positive { color: #059669; }
    .metric-value.negative { color: #dc2626; }

    .full-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }
    .full-card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--pink-100);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .full-card-title i { color: var(--pink-600); font-size: 18px; }

    .cost-breakdown-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 16px;
    }
    .cost-item {
        background: var(--bg-page);
        padding: 14px 16px;
        border-radius: var(--r-md);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cost-item-label {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-muted);
    }
    .cost-item-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary);
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="flex:1;">
        <h3 style="font-weight:700; margin-bottom:4px; color:var(--text-primary);">Detail Laporan Investasi</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">{{ $report->request_code }} — {{ $report->asset_name }}</p>
    </div>
    <a href="{{ route('manager.investment-reports.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

{{-- Header Card --}}
<div class="detail-header {{ $report->is_feasible ? 'feasible' : 'infeasible' }}">
    <h2 class="detail-title">{{ $report->asset_name }}</h2>
    <p class="detail-subtitle">{{ $report->request_code }} &nbsp;|&nbsp; {{ $report->category }}</p>
    <span class="detail-badge {{ $report->is_feasible ? 'layak' : 'tidak-layak' }}">
        <i class="fas fa-{{ $report->is_feasible ? 'check-circle' : 'times-circle' }}"></i>
        {{ $report->conclusion }}
    </span>
</div>

{{-- Key Metrics --}}
<div class="metrics-grid">
    <div class="metric-card roi-metric" style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <div class="metric-label">Return on Investment (ROI)</div>
        <div style="display: flex; gap: 20px; margin-top: 5px; width: 100%; justify-content: space-around;">
            <div>
                <div class="metric-value {{ $report->roi_total >= 0 ? 'positive' : 'negative' }}" style="font-size: 22px;">
                    {{ number_format($report->roi_total, 2) }}%
                </div>
                <div style="font-size: 10px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Masa Pakai</div>
            </div>
            <div style="border-left: 1px solid var(--border); padding-left: 20px;">
                <div class="metric-value {{ $report->roi_tahunan >= 0 ? 'positive' : 'negative' }}" style="font-size: 22px;">
                    {{ number_format($report->roi_tahunan, 2) }}%
                </div>
                <div style="font-size: 10px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Tahunan</div>
            </div>
        </div>
    </div>
    <div class="metric-card payback-metric">
        <div class="metric-label">Payback Period</div>
        <div class="metric-value" style="font-size:20px;">
            {{ $report->payback_label }}
        </div>
    </div>
    <div class="metric-card bcr-metric">
        <div class="metric-label">Benefit-Cost Ratio (BCR)</div>
        <div class="metric-value">
            {{ number_format($report->bcr, 2) }}
        </div>
    </div>
    <div class="metric-card life-metric">
        <div class="metric-label">Umur Ekonomis</div>
        <div class="metric-value">
            {{ $report->economic_life }} <span style="font-size:16px;">Tahun</span>
        </div>
    </div>
</div>

{{-- Information Grid --}}
<div class="detail-grid">
    {{-- Informasi Aset --}}
    <div class="info-card">
        <h4 class="info-card-title">
            <i class="fas fa-box"></i> Informasi Aset
        </h4>
        <div class="info-item">
            <span class="info-label">Nama Aset</span>
            <span class="info-value">{{ $assetRequest->asset_name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Kategori</span>
            <span class="info-value">{{ $assetRequest->category->name ?? 'N/A' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Quantity</span>
            <span class="info-value">{{ $assetRequest->quantity }} Unit</span>
        </div>
        <div class="info-item">
            <span class="info-label">Staff Pengaju</span>
            <span class="info-value">{{ $assetRequest->staff->name ?? 'N/A' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Status Pengajuan</span>
            <span class="info-value">
                @php
                    $statusLabels = [
                        'submitted' => 'Submitted',
                        'finance_review' => 'Finance Review',
                        'manager_review' => 'Manager Review',
                        'approved' => 'Approved',
                        'funded' => 'Funded',
                        'disbursed' => 'Disbursed',
                        'asset_created' => 'Asset Created',
                        'completed' => 'Completed',
                        'rejected' => 'Rejected',
                    ];
                @endphp
                {{ $statusLabels[$assetRequest->status] ?? ucfirst($assetRequest->status) }}
            </span>
        </div>
    </div>

    {{-- Financial Summary --}}
    <div class="info-card">
        <h4 class="info-card-title">
            <i class="fas fa-wallet"></i> Ringkasan Keuangan
        </h4>
        <div class="info-item">
            <span class="info-label">Investasi Awal</span>
            <span class="info-value">Rp {{ number_format($report->acquisition_cost, 0, ',', '.') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Annual Cashflow</span>
            <span class="info-value">Rp {{ number_format($report->annual_cashflow, 0, ',', '.') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Total Benefit ({{ $report->economic_life }} Thn)</span>
            <span class="info-value">Rp {{ number_format($report->total_benefit, 0, ',', '.') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Net Benefit</span>
            <span class="info-value" style="color:{{ $report->total_benefit - $report->acquisition_cost > 0 ? '#059669' : '#dc2626' }};">
                Rp {{ number_format($report->total_benefit - $report->acquisition_cost, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>

{{-- Cost Breakdown --}}
@if(!empty($report->cost_breakdown))
<div class="full-card">
    <h4 class="full-card-title">
        <i class="fas fa-receipt"></i> Rincian Biaya (Cost Breakdown)
    </h4>
    <div class="cost-breakdown-grid">
        @foreach($report->cost_breakdown as $key => $value)
            @if($value && !in_array($key, ['total_investasi', 'total_biaya']))
            <div class="cost-item">
                <span class="cost-item-label">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                <span class="cost-item-value">
                    @if(is_numeric($value))
                        Rp {{ number_format($value, 0, ',', '.') }}
                    @else
                        {{ $value }}
                    @endif
                </span>
            </div>
            @endif
        @endforeach
    </div>
</div>
@endif

{{-- Timeline --}}
<div class="full-card">
    <h4 class="full-card-title">
        <i class="fas fa-history"></i> Timeline Pengajuan
    </h4>
    <div style="display:flex; flex-direction:column; gap:12px;">
        @if($assetRequest->submitted_at)
        <div class="info-item">
            <span class="info-label"><i class="fas fa-paper-plane" style="color:#3b82f6;"></i> Submitted</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($assetRequest->submitted_at)->format('d M Y, H:i') }}</span>
        </div>
        @endif
        
        @if($assetRequest->finance_reviewed_at)
        <div class="info-item">
            <span class="info-label"><i class="fas fa-chart-line" style="color:#10b981;"></i> Finance Review</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($assetRequest->finance_reviewed_at)->format('d M Y, H:i') }}</span>
        </div>
        @endif
        
        @if($assetRequest->manager_approved_at)
        <div class="info-item">
            <span class="info-label"><i class="fas fa-user-check" style="color:#8b5cf6;"></i> Manager Approved</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($assetRequest->manager_approved_at)->format('d M Y, H:i') }}</span>
        </div>
        @endif
        
        @if($assetRequest->funded_at)
        <div class="info-item">
            <span class="info-label"><i class="fas fa-hand-holding-usd" style="color:#f59e0b;"></i> Funded</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($assetRequest->funded_at)->format('d M Y, H:i') }}</span>
        </div>
        @endif
    </div>
</div>

@endsection
