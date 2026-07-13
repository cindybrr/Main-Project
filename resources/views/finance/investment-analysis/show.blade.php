@extends('layouts.app')

@section('title', 'Detail Analisis Investasi')
@section('page-title', 'Detail Analisis Investasi')

@section('styles')
<style>
    .show-container { max-width: 1000px; margin: 0 auto; }

    .page-header {
        display: flex; justify-content: space-between; align-items: flex-start;
        margin-bottom: 28px;
    }
    .page-header h3 { font-weight: 700; margin: 0 0 4px; }
    .page-header p  { color: var(--text-muted); margin: 0; font-family: 'Courier New', monospace; }

    .btn-back {
        background: transparent; color: var(--primary-color);
        border: 2px solid var(--primary-color); padding: 10px 20px;
        border-radius: var(--r-md); font-weight: 500; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px; transition: all .2s;
    }
    .btn-back:hover { background: var(--pink-600); color: white; }

    /* Cards */
    .info-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm); margin-bottom: 22px; overflow: hidden;
    }
    .info-card-header {
        padding: 16px 24px; background: var(--bg-card);
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: 10px;
        font-weight: 600; color: var(--text-primary); font-size: 16px;
    }
    .info-card-body { padding: 24px; }

    .info-table { width: 100%; border-collapse: collapse; }
    .info-table tr { border-bottom: 1px solid var(--border-light); }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th {
        padding: 11px 0; font-weight: 600; color: var(--text-secondary);
        width: 220px; vertical-align: top; font-size: 14px;
    }
    .info-table td { padding: 11px 0; color: var(--text-primary); font-size: 14px; }

    /* Two-column result grid */
    .result-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 22px;
        margin-bottom: 22px;
    }

    .result-card { border-radius: var(--r-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .result-card-header {
        padding: 16px 22px; color: white; font-weight: 600; font-size: 15px;
        display: flex; align-items: center; gap: 10px;
    }
    .result-card-header.roi { background: linear-gradient(135deg,#10b981,#059669); }
    .result-card-header.pbp { background: #eff6ff; color: #1e40af; }
    .result-card-body { background: var(--bg-card); padding: 22px; }

    .big-value { font-size: 36px; font-weight: 700; margin: 0 0 4px; }
    .roi .big-value { color: #059669; }
    .pbp .big-value { color: var(--text-secondary); }

    .detail-row {
        display: flex; justify-content: space-between;
        font-size: 13px; padding: 7px 0;
        border-bottom: 1px solid var(--border-light);
    }
    .detail-row:last-of-type { border-bottom: none; }
    .detail-row-label { color: var(--text-muted); }
    .detail-row-value { font-weight: 600; color: var(--text-primary); }

    .feasibility-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600;
        margin-top: 14px;
    }
    .feasibility-badge.feasible   { background: #d1fae5; color: #065f46; }
    .feasibility-badge.infeasible { background: #fee2e2; color: #991b1b; }

    .formula-note {
        background: var(--bg-card); padding: 10px 14px; border-radius: var(--r-md);
        border-left: 4px solid; font-size: 12px; color: var(--text-secondary); margin-top: 14px;
    }
    .roi .formula-note { border-left-color: #10b981; }
    .pbp .formula-note { border-left-color: #ff6fab; }

    /* Overall verdict */
    .verdict-card {
        border-radius: var(--r-lg); overflow: hidden;
        box-shadow: var(--shadow-sm); margin-bottom: 22px;
    }
    .verdict-header {
        padding: 18px 24px; color: white; font-weight: 600; font-size: 17px;
        display: flex; align-items: center; gap: 12px;
    }
    .verdict-header.feasible   { background: linear-gradient(135deg,#10b981,#059669); }
    .verdict-header.infeasible { background: linear-gradient(135deg,#ef4444,#dc2626); }
    .verdict-body { background: var(--bg-card); padding: 22px; }
    .verdict-body p { margin: 0; font-size: 14px; color: var(--text-secondary); line-height: 1.7; }

    @media (max-width: 768px) {
        .result-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="show-container">

    <div class="page-header">
        <div>
            <h3>Detail Analisis Investasi</h3>
            <p>{{ $analysis->assetRequest->request_code }}</p>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="{{ route('finance.investment-analysis.print', $analysis->id) }}"
               target="_blank"
               style="background:white; color:var(--text-primary); border:2px solid var(--pink-100); padding:10px 18px; border-radius:8px; font-weight:500; text-decoration:none; display:inline-flex; align-items:center; gap:8px; font-size:14px; transition:all .2s;"
               onmouseover="this.style.background='#fff0f6'" onmouseout="this.style.background='white'">
                <i class="fas fa-print"></i> Cetak Analisis
            </a>
            <a href="{{ route('finance.investment-analysis.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Asset Info --}}
    <div class="info-card">
        <div class="info-card-header">
            <i class="fas fa-box" style="color:#ff6fab;"></i>
            Informasi Aset
        </div>
        <div class="info-card-body">
            <table class="info-table">
                <tr>
                    <th>Nama Aset</th>
                    <td><strong>{{ $analysis->assetRequest->asset_name }}</strong></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $analysis->assetRequest->category->name }}</td>
                </tr>
                <tr>
                    <th>Pengaju</th>
                    <td>{{ $analysis->assetRequest->staff->name }}</td>
                </tr>
                <tr>
                    <th>Harga Perolehan</th>
                    <td><strong>Rp {{ number_format($analysis->acquisition_cost, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Keuntungan Bersih / Tahun</th>
                    <td><strong>Rp {{ number_format($analysis->annual_net_profit, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Umur Ekonomis</th>
                    <td>{{ $analysis->economic_life }} tahun</td>
                </tr>
                <tr>
                    <th>Dianalisis oleh</th>
                    <td>{{ $analysis->analyzer->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Analisis</th>
                    <td>{{ $analysis->analyzed_at ? $analysis->analyzed_at->format('d M Y, H:i') . ' WIB' : '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ROI & PBP side by side --}}
    <div class="result-grid">

        {{-- ROI --}}
        <div class="result-card">
            <div class="result-card-header roi">
                <i class="fas fa-percentage"></i>
                Return on Investment (ROI)
            </div>
            <div class="result-card-body">
                @php
                    $totalProfit = $analysis->annual_net_profit * $analysis->economic_life;
                    $roiFeasible = $analysis->roi_percentage >= 10;
                @endphp
                @php
                    $req = $analysis->assetRequest;
                    $cb = $req->cost_breakdown ?? [];
                    $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
                    if (!$totalCost) {
                        $isCloud = str_contains(strtolower($req->category->name ?? ''), 'cloud');
                        if ($isCloud) {
                            $cbaCloudCostComponents = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                                + (float)($cb['biaya_setup_cloud'] ?? 0)
                                + (float)($cb['biaya_support_tahunan'] ?? 0);
                            $totalCost = $cbaCloudCostComponents * (int)($analysis->economic_life ?? 1);
                        } else {
                            $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                                + (float)($cb['biaya_setup'] ?? 0)
                                + (float)($cb['biaya_upgrade_awal'] ?? 0);
                        }
                        $totalCost += $analysis->acquisition_cost;
                    }
                @endphp
                <div class="big-value roi" style="font-size: 28px; line-height: 1.2;">
                    {{ number_format($analysis->roi_total, 2) }}% <span style="font-size:14px; font-weight:600; color:var(--text-secondary);">Masa Pakai</span>
                </div>
                <div class="big-value roi" style="font-size: 24px; line-height: 1.2; margin-top: 6px; color: #0891b2;">
                    {{ number_format($analysis->roi_percentage, 2) }}% <span style="font-size:13px; font-weight:600; color:var(--text-secondary);">Tahunan</span>
                </div>
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:16px;margin-top:4px;">
                    Berdasarkan umur ekonomis {{ $analysis->economic_life }} tahun
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Total Keuntungan</span>
                    <span class="detail-row-value">Rp {{ number_format($totalProfit, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Total Biaya</span>
                    <span class="detail-row-value">Rp {{ number_format($totalCost, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Selisih (Profit − Cost)</span>
                    <span class="detail-row-value">Rp {{ number_format($totalProfit - $totalCost, 0, ',', '.') }}</span>
                </div>
                <span class="feasibility-badge {{ $roiFeasible ? 'feasible' : 'infeasible' }}">
                    <i class="fas fa-{{ $roiFeasible ? 'check' : 'times' }}-circle"></i>
                    {{ $roiFeasible ? 'ROI Layak (≥ 10%)' : 'ROI Tidak Layak (< 10%)' }}
                </span>
                <div class="formula-note roi">
                    <strong>ROI</strong> = ((Total Keuntungan − Total Biaya) / Total Biaya) × 100%<br>
                    <strong>ROI Tahunan</strong> = ROI/ Umur Ekonomis
                </div>
            </div>
        </div>

        {{-- Payback Period --}}
        <div class="result-card">
            <div class="result-card-header pbp">
                <i class="fas fa-clock"></i>
                Payback Period (PBP)
            </div>
            <div class="result-card-body">
                @php
                    $pbpFeasible = $analysis->payback_period <= $analysis->economic_life;
                @endphp
                <div class="big-value pbp">
                    @php
                        $pbpShowY = (int) floor($analysis->payback_period);
                        $pbpShowM = (int) round(($analysis->payback_period - $pbpShowY) * 12);
                        if ($pbpShowM >= 12) { $pbpShowY++; $pbpShowM = 0; }
                        $pbpShowLbl = $pbpShowY . ' Thn' . ($pbpShowM > 0 ? ' ' . $pbpShowM . ' Bln' : '');
                    @endphp
                    {{ $pbpShowLbl }}
                </div>
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
                    Umur ekonomis aset: {{ $analysis->economic_life }} tahun
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Harga Perolehan</span>
                    <span class="detail-row-value">Rp {{ number_format($analysis->acquisition_cost, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Keuntungan / Tahun</span>
                    <span class="detail-row-value">Rp {{ number_format($analysis->annual_net_profit, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-row-label">Sisa Umur Setelah BEP</span>
                    <span class="detail-row-value">
                        @php
                            $sisaUmurShow = max(0, $analysis->economic_life - $analysis->payback_period);
                            $sisaY = (int) floor($sisaUmurShow);
                            $sisaM = (int) round(($sisaUmurShow - $sisaY) * 12);
                            if ($sisaM >= 12) { $sisaY++; $sisaM = 0; }
                        @endphp
                        {{ $sisaY > 0 ? $sisaY . ' Thn' : '' }}{{ $sisaM > 0 ? ' ' . $sisaM . ' Bln' : ($sisaY === 0 ? '0' : '') }}
                    </span>
                </div>
                <span class="feasibility-badge {{ $pbpFeasible ? 'feasible' : 'infeasible' }}">
                    <i class="fas fa-{{ $pbpFeasible ? 'check' : 'times' }}-circle"></i>
                    {{ $pbpFeasible ? 'PBP Layak (≤ Umur Ekonomis)' : 'PBP Tidak Layak (> Umur Ekonomis)' }}
                </span>
                <div class="formula-note pbp">
                    PBP = Investasi Awal / Benefit Rata-Rata per Tahun
                </div>
            </div>
        </div>
    </div>

    {{-- Verdict --}}
    <div class="verdict-card">
        <div class="verdict-header {{ $analysis->is_feasible ? 'feasible' : 'infeasible' }}">
            <i class="fas fa-{{ $analysis->is_feasible ? 'check-circle' : 'times-circle' }}"></i>
            Kesimpulan: Investasi {{ $analysis->is_feasible ? 'LAYAK' : 'TIDAK LAYAK' }}
        </div>
        <div class="verdict-body">
            @if($analysis->is_feasible)
                <p>
                    Berdasarkan analisis ROI sebesar <strong>{{ number_format($analysis->roi_percentage, 2) }}%</strong>
                    (standar ≥ 10%) dan Payback Period selama
                    @php
                        $pbpTextY = (int) floor($analysis->payback_period);
                        $pbpTextM = (int) round(($analysis->payback_period - $pbpTextY) * 12);
                        if ($pbpTextM >= 12) { $pbpTextY++; $pbpTextM = 0; }
                    @endphp
                    <strong>{{ $pbpTextY . ' Thn' . ($pbpTextM > 0 ? ' ' . $pbpTextM . ' Bln' : '') }}</strong>
                    (≤ umur ekonomis {{ $analysis->economic_life }} tahun),
                    investasi ini dinyatakan <strong>layak</strong> dan telah diteruskan ke Manager untuk persetujuan.
                </p>
            @else
                <p>
                    Investasi ini dinyatakan <strong>tidak layak</strong> karena:
                    @php $reasons = []; @endphp
                    @if($analysis->roi_percentage < 10)
                        @php $reasons[] = 'ROI ' . number_format($analysis->roi_percentage, 2) . '% di bawah standar minimum (10%)'; @endphp
                    @endif
                    @if($analysis->payback_period > $analysis->economic_life)
                        @php $reasons[] = 'Payback Period ' . (int)floor($analysis->payback_period) . ' Thn' . (round(($analysis->payback_period - floor($analysis->payback_period))*12) > 0 ? ' '.round(($analysis->payback_period - floor($analysis->payback_period))*12).' Bln' : '') . ' melebihi umur ekonomis (' . $analysis->economic_life . ' tahun)'; @endphp
                    @endif
                    {{ implode('; ', $reasons) }}.
                </p>
            @endif
            @if($analysis->feasibility_reason)
                <p style="margin-top:10px;"><strong>Catatan Analis:</strong> {{ $analysis->feasibility_reason }}</p>
            @endif
        </div>
    </div>

</div>
@endsection
