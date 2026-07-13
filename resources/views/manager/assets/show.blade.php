@extends('layouts.app')

@section('title', 'Detail Aset - Manager')
@section('page-title', 'Detail Aset')

@section('styles')
<style>
    .detail-wrap {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 980px) {
        .detail-wrap { grid-template-columns: 1fr; }
    }
    .panel {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 18px;
    }
    .panel-head {
        padding: 17px 20px;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
        font-weight: 800;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .panel-body { padding: 20px; }
    .hero {
        background: var(--text-primary);
        color: #fff;
        border-radius: var(--r-lg);
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }
    .hero-code {
        display: inline-flex;
        font-family: 'Courier New', monospace;
        font-size: 12px;
        color: var(--pink-100);
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 99px;
        padding: 5px 10px;
        margin-bottom: 12px;
    }
    .hero-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 8px;
        line-height: 1.25;
    }
    .hero-meta {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        color: var(--text-muted);
        font-size: 13px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
    }
    .info-item {
        background: var(--bg-page);
        border-radius: var(--r-md);
        padding: 14px;
        border: 1px solid var(--border-light);
    }
    .info-label {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 6px;
    }
    .info-value {
        font-size: 14px;
        color: var(--text-primary);
        font-weight: 700;
        word-break: break-word;
    }
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 99px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 800;
    }
    .status-active { background: #d1fae5; color: #065f46; }
    .status-disposed { background: #fee2e2; color: #991b1b; }
    .timeline-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
    }
    .timeline-item:last-child { border-bottom: none; }
    .timeline-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--bg-page);
        color: var(--pink-600);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .timeline-title {
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 3px;
    }
    .timeline-sub {
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.5;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 18px;
        background: var(--bg-card);
    }
    .btn-back:hover { color: var(--pink-600); border-color: var(--pink-600); }
</style>
@endsection

@section('content')
@php
    $assetRequest = $asset->assetRequest;
    $investmentReport = $assetRequest?->investmentReport;
    $managerApproval = $assetRequest?->managerApproval;
    $evidences = $assetRequest?->evidences ?? collect();
    $statusClass = $asset->status === 'active' ? 'status-active' : 'status-disposed';
    $statusLabel = $asset->status === 'active' ? 'Aktif' : 'Disposed';
@endphp

<a href="{{ route('manager.assets.index') }}" class="btn-back">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Aset
</a>

<div class="hero">
    <div class="hero-code">{{ $asset->asset_code }}</div>
    <h2 class="hero-title">{{ $assetRequest?->asset_name ?? 'Aset tanpa pengajuan' }}</h2>
    <div class="hero-meta">
        <span><i class="fas fa-tag"></i> {{ $assetRequest?->category?->name ?? '-' }}</span>
        <span><i class="fas fa-user"></i> {{ $assetRequest?->staff?->name ?? '-' }}</span>
        <span><i class="fas fa-calendar"></i> {{ $asset->purchase_date?->format('d M Y') ?? '-' }}</span>
    </div>
</div>

<div class="detail-wrap">
    <div>
        <div class="panel">
            <div class="panel-head"><i class="fas fa-circle-info"></i> Informasi Aset</div>
            <div class="panel-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Status Aset</div>
                        <div class="info-value">
                            <span class="status-chip {{ $statusClass }}">
                                <i class="fas {{ $asset->status === 'active' ? 'fa-check-circle' : 'fa-box-open' }}"></i>
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nilai Perolehan</div>
                        <div class="info-value">Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Kode Pengajuan</div>
                        <div class="info-value">{{ $assetRequest?->request_code ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jumlah Pengajuan</div>
                        <div class="info-value">{{ $assetRequest?->quantity ?? '-' }} unit</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Vendor</div>
                        <div class="info-value">{{ $assetRequest?->vendor_name ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Dibuat</div>
                        <div class="info-value">{{ $asset->created_at?->format('d M Y, H:i') ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><i class="fas fa-align-left"></i> Detail Pengajuan</div>
            <div class="panel-body">
                <div style="font-size:14px;color:var(--text-secondary);line-height:1.75;white-space:pre-wrap;">{{ $assetRequest?->description ?? 'Tidak ada deskripsi.' }}</div>

                @if($assetRequest?->specifications)
                    <div style="margin-top:18px;">
                        <div class="info-label">Spesifikasi</div>
                        <div style="background:var(--bg-page);border:1px solid var(--border-light);border-radius:var(--r-md);padding:14px;font-size:13px;color:var(--text-primary);line-height:1.7;white-space:pre-wrap;">{{ is_array($assetRequest->specifications) ? json_encode($assetRequest->specifications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $assetRequest->specifications }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><i class="fas fa-receipt"></i> Bukti Pembelian</div>
            <div class="panel-body">
                @forelse($evidences as $evidence)
                    <div class="timeline-item">
                        <div class="timeline-icon"><i class="fas fa-file"></i></div>
                        <div>
                            <div class="timeline-title">{{ $evidence->file_name }}</div>
                            <div class="timeline-sub">
                                Status: {{ $evidence->status_label }}<br>
                                Upload: {{ $evidence->created_at?->format('d M Y, H:i') ?? '-' }}
                                @if($evidence->reviewer)
                                    <br>Reviewer: {{ $evidence->reviewer->name }}
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="color:var(--text-muted);font-size:13px;">Belum ada bukti pembelian untuk aset ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <aside>
        <div class="panel">
            <div class="panel-head"><i class="fas fa-chart-line"></i> Ringkasan Investasi</div>
            <div class="panel-body">
                <div class="info-item" style="margin-bottom:10px;">
                    <div class="info-label">ROI</div>
                    <div class="info-value">{{ $investmentReport ? number_format($investmentReport->roi_total, 2) . '%' : '-' }}</div>
                </div>
                <div class="info-item" style="margin-bottom:10px;">
                    <div class="info-label">ROI Tahunan</div>
                    <div class="info-value">{{ $investmentReport ? number_format($investmentReport->roi_tahunan, 2) . '%' : '-' }}</div>
                </div>
                <div class="info-item" style="margin-bottom:10px;">
                    <div class="info-label">Payback Period</div>
                    <div class="info-value">{{ $investmentReport ? number_format($investmentReport->payback_period, 2) . ' tahun' : '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kesimpulan</div>
                    <div class="info-value">{{ $investmentReport?->conclusion ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><i class="fas fa-user-tie"></i> Approval Manager</div>
            <div class="panel-body">
                <div class="timeline-item">
                    <div class="timeline-icon"><i class="fas fa-check"></i></div>
                    <div>
                        <div class="timeline-title">{{ $managerApproval?->getStatusLabel() ?? '-' }}</div>
                        <div class="timeline-sub">
                            {{ $managerApproval?->created_at?->format('d M Y, H:i') ?? '-' }}
                            @if($managerApproval?->notes)
                                <br>{{ $managerApproval->notes }}
                            @endif
                        </div>
                    </div>
                </div>
                @if($assetRequest)
                    <a href="{{ route('manager.approvals.show', $assetRequest->id) }}" class="btn-back" style="margin:12px 0 0;">
                        <i class="fas fa-file-lines"></i> Lihat Pengajuan
                    </a>
                @endif
            </div>
        </div>
    </aside>
</div>
@endsection
