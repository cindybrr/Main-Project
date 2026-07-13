<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Analisis Investasi — {{ $report->assetRequest->request_code }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9.5pt;
        color: #2e0a19;
        background: #fff;
    }

    .page { width: 100%; }

    /* ── Header ── */
    .header-table { width: 100%; border-bottom: 3px solid var(--accent-600); padding-bottom: 10px; margin-bottom: 4px; }
    .header-table td { vertical-align: top; }
    .company-name { font-size: 15pt; font-weight: bold; color: var(--accent-600); }
    .company-sub  { font-size: 8.5pt; color: #7d3554; margin-top: 2px; }
    .doc-meta     { text-align: right; font-size: 8pt; color: #a85677; line-height: 1.7; }
    .doc-meta b   { color: #2e0a19; }

    /* ── Title ── */
    .doc-title { text-align: center; margin: 12px 0 16px; }
    .doc-title h2 { font-size: 12pt; font-weight: bold; color: var(--accent-600); text-transform: uppercase; letter-spacing: 1px; }
    .doc-title p  { font-size: 8.5pt; color: #a85677; margin-top: 3px; }

    /* ── Section bar ── */
    .section-bar {
        background-color: var(--accent-600);
        color: #ffffff;
        font-size: 9pt;
        font-weight: bold;
        padding: 5px 10px;
        width: 100%;
    }

    /* ── Info table ── */
    .info-table { width: 100%; border-collapse: collapse; border: 1px solid #ffe0ee; margin-bottom: 14px; }
    .info-table tr { border-bottom: 1px solid #ffe0ee; }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th {
        padding: 6px 9px; font-weight: bold; color: #7d3554;
        width: 22%; background-color: #fff8fb; font-size: 8.5pt;
        text-align: left; border-right: 1px solid #ffe0ee;
    }
    .info-table td { padding: 6px 9px; color: #2e0a19; font-size: 8.5pt; }

    /* ── Result boxes ── */
    .result-outer { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 14px; }
    .result-outer td { vertical-align: top; width: 25%; }

    .result-box { border: 1px solid #ffe0ee; width: 100%; }
    .result-box-header { padding: 6px 10px; font-weight: bold; font-size: 9pt; color: #ffffff; width: 100%; }
    .result-box-header.roi { background-color: #059669; }
    .result-box-header.pbp { background-color: #f0197d; }
    .result-box-header.bcr { background-color: #0284c7; }
    .result-box-body { padding: 10px; background: #ffffff; }

    .big-num { font-size: 20pt; font-weight: bold; line-height: 1; margin-bottom: 3px; }
    .big-num.roi { color: #059669; }
    .big-num.pbp { color: #f0197d; }
    .big-num.bcr { color: #0284c7; }
    .result-sub { font-size: 7.5pt; color: #a85677; margin-bottom: 8px; }

    .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
    .detail-table tr { border-bottom: 1px solid #fff0f6; }
    .detail-table tr:last-child { border-bottom: none; }
    .detail-table td { padding: 3px 0; font-size: 8pt; }
    .detail-table .lbl { color: #a85677; }
    .detail-table .val { text-align: right; font-weight: bold; color: #2e0a19; }

    .feasibility-tag { display: inline-block; padding: 2px 9px; border-radius: 10px; font-size: 7.5pt; font-weight: bold; margin-top: 6px; }
    .tag-ok  { background-color: #d1fae5; color: #065f46; }
    .tag-nok { background-color: #fee2e2; color: #991b1b; }

    .formula-note { font-size: 7pt; color: #a85677; background-color: #fff8fb; padding: 4px 7px; border-left: 3px solid #ffb3d1; margin-top: 7px; font-style: italic; }

    /* ── PBP table ── */
    .pbp-table { width: 100%; border-collapse: collapse; font-size: 8pt; margin-bottom: 14px; }
    .pbp-table thead tr { background-color: var(--accent-600); }
    .pbp-table thead th { padding: 5px 8px; color: #ffffff; font-weight: bold; text-align: left; border: 1px solid var(--accent-600); }
    .pbp-table tbody tr.even { background-color: #fff8fb; }
    .pbp-table tbody td { padding: 4px 8px; border: 1px solid #ffe0ee; color: #2e0a19; }
    .pbp-table tbody tr.bep-row td { background-color: #fef9c3; font-weight: bold; color: #92400e; }

    /* ── Verdict ── */
    .verdict-header { padding: 7px 12px; font-weight: bold; font-size: 9.5pt; color: #ffffff; width: 100%; }
    .verdict-header.ok  { background-color: #059669; }
    .verdict-header.nok { background-color: #dc2626; }
    .verdict-body { padding: 10px 12px; background: #ffffff; border: 1px solid #ffe0ee; border-top: none; font-size: 8.5pt; color: #7d3554; line-height: 1.7; margin-bottom: 14px; }

    /* ── Signature ── */
    .sig-table { width: 100%; border-collapse: collapse; margin-top: 28px; }
    .sig-table td { text-align: center; width: 33.33%; padding: 0 10px; vertical-align: bottom; }
    .sig-label { font-size: 8pt; color: #a85677; margin-bottom: 48px; }
    .sig-line  { border-top: 1px solid #2e0a19; padding-top: 4px; font-size: 8pt; font-weight: bold; color: #2e0a19; }
    .sig-role  { font-size: 7.5pt; color: #a85677; margin-top: 2px; }

    /* ── Footer ── */
    .doc-footer { margin-top: 16px; padding-top: 7px; border-top: 1px solid #ffe0ee; font-size: 7pt; color: #d47fa3; width: 100%; }
    .doc-footer .right { text-align: right; }
</style>
</head>
<body>
<div class="page">

@php
    $req         = $report->assetRequest;
    $initialInv  = $req->estimated_price * $req->quantity;
    $isFeasible  = $report->isFeasible();
    $roiFeasible = $report->roi_tahunan >= 10;
    $pbpFeasible = $report->economic_life > 0 && $report->payback_period <= $report->economic_life;
    $totalProfit = $report->annual_cashflow * $report->economic_life;
    
    $cb          = $req->cost_breakdown ?? [];
    $bcr         = isset($cb['bcr']) ? (float)$cb['bcr'] : ($initialInv > 0 ? $totalProfit / $initialInv : 0);
    $bcrFeasible = $bcr >= 1.0;
@endphp

{{-- ── Header ── --}}
<table class="header-table">
    <tr>
        <td>
            <div class="company-name">PT Human Plus</div>
            <div class="company-sub">Sistem Manajemen Aset &amp; Investasi</div>
        </td>
        <td>
            <div class="doc-meta">
                <b>No. Dokumen:</b> ANA/{{ $req->request_code }}/{{ $report->created_at->format('Y') }}<br>
                <b>Tanggal Cetak:</b> {{ now()->translatedFormat('d F Y') }}<br>
                <b>Dicetak oleh:</b> {{ auth()->user()->name }}
            </div>
        </td>
    </tr>
</table>

<div class="doc-title">
    <h2>Laporan Analisis Investasi Aset</h2>
    <p>Lampiran Persetujuan &mdash; {{ $req->request_code }}</p>
</div>

@if(isset($previewMode) && $previewMode)
<div class="print-bar" style="margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:10px;">
    <div style="font-size:12px; color:#7d3554;">Pratinjau sebelum mencetak. Klik unduh untuk menghasilkan PDF.</div>
    <div>
        <a href="{{ route('finance.reports.print-report', ['id' => $report->id, 'download' => 1]) }}"
           class="btn-print"
           style="background:#059669; color:white; border:none; padding:8px 16px; border-radius:6px; text-decoration:none;">
            Unduh PDF
        </a>
        <a href="{{ route('finance.investment-analysis.show', $report->assetRequest->id) }}"
           style="margin-left:10px; color:#7d3554; text-decoration:none; font-weight:600;">
            Batal
        </a>
    </div>
</div>
@endif

{{-- ── A. Informasi Aset ── --}}
<div class="section-bar">A. Informasi Aset</div>
<table class="info-table">
    <tr>
        <th>Nama Aset</th>
        <td><b>{{ $req->asset_name }}</b></td>
        <th>Kode Pengajuan</th>
        <td><b>{{ $req->request_code }}</b></td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td>{{ $req->category->name ?? '-' }}</td>
        <th>Pengaju</th>
        <td>{{ $req->staff->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Nilai Investasi</th>
        <td><b>Rp {{ number_format($initialInv, 0, ',', '.') }}</b></td>
        <th>Umur Ekonomis</th>
        <td>{{ $report->economic_life }} tahun</td>
    </tr>
    <tr>
        <th>Cashflow / Tahun</th>
        <td><b>Rp {{ number_format($report->annual_cashflow, 0, ',', '.') }}</b></td>
        <th>Tanggal Laporan</th>
        <td>{{ $report->created_at->translatedFormat('d F Y') }}</td>
    </tr>
</table>

{{-- ── B. Hasil Perhitungan ── --}}
<div class="section-bar">B. Hasil Perhitungan Analisis Investasi (ROI, PBP, &amp; BCR)</div>
<br>
<table class="result-outer">
    <tr>
        {{-- ROI--}}
        <td>
            <table class="result-box">
                <tr><td class="result-box-header roi">&#9654; ROI</td></tr>
                <tr>
                    <td class="result-box-body">
                        <div class="big-num roi">{{ number_format($report->roi_total, 2) }}%</div>
                        <div class="result-sub">Total ROI selama {{ $report->economic_life }} tahun</div>
                        @php
                            $cb = $req->cost_breakdown ?? [];
                            $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
                            if (!$totalCost) {
                                $isCloud = str_contains(strtolower($req->category->name ?? ''), 'cloud');
                                if ($isCloud) {
                                    $cbaCloudCostComponents = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                                        + (float)($cb['biaya_setup_cloud'] ?? 0)
                                        + (float)($cb['biaya_support_tahunan'] ?? 0);
                                    $totalCost = $cbaCloudCostComponents * (int)($report->economic_life ?? 1);
                                } else {
                                    $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                                        + (float)($cb['biaya_setup'] ?? 0)
                                        + (float)($cb['biaya_upgrade_awal'] ?? 0);
                                }
                                $totalCost += $initialInv;
                            }
                        @endphp
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Total Cashflow</td>
                                <td class="val">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Total Biaya</td>
                                <td class="val">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Selisih (Cashflow &minus; Biaya)</td>
                                <td class="val">Rp {{ number_format($totalProfit - $totalCost, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $report->roi_total >= 0 ? 'tag-ok' : 'tag-nok' }}">
                            @if($report->roi_total >= 0)
                                &#10003; ROI Positif
                            @else
                                &#10007; ROI Negatif
                            @endif
                        </span>
                        <div class="formula-note">
                            ROI = (Total Benefit &minus; Investasi) / Investasi x 100%
                        </div>
                    </td>
                </tr>
            </table>
        </td>

        {{-- ROI Tahunan --}}
        <td>
            <table class="result-box">
                <tr><td class="result-box-header roi">&#9654; ROI Tahunan</td></tr>
                <tr>
                    <td class="result-box-body">
                        <div class="big-num roi">{{ number_format($report->roi_tahunan, 2) }}%</div>
                        <div class="result-sub">Rata-rata ROI per tahun</div>
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">ROI</td>
                                <td class="val">{{ number_format($report->roi_total, 2) }}%</td>
                            </tr>
                            <tr>
                                <td class="lbl">Umur Ekonomis</td>
                                <td class="val">{{ $report->economic_life }} tahun</td>
                            </tr>
                            <tr>
                                <td class="lbl">Standar Minimum</td>
                                <td class="val">10% / tahun</td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $roiFeasible ? 'tag-ok' : 'tag-nok' }}">
                            @if($roiFeasible)
                                &#10003; ROI Layak (&ge; 10%)
                            @else
                                &#10007; ROI Tidak Layak (&lt; 10%)
                            @endif
                        </span>
                        <div class="formula-note">
                            ROI Tahunan = ROI/ Umur Ekonomis
                        </div>
                    </td>
                </tr>
            </table>
        </td>

        {{-- PBP --}}
        <td>
            <table class="result-box">
                <tr><td class="result-box-header pbp">&#9654; Payback Period (PBP)</td></tr>
                <tr>
                    <td class="result-box-body">
                        @php
                            $pbpRpY = (int) floor($report->payback_period);
                            $pbpRpM = (int) round(($report->payback_period - $pbpRpY) * 12);
                            if ($pbpRpM >= 12) { $pbpRpY++; $pbpRpM = 0; }
                            $pbpRpLbl = $pbpRpY . ' Thn' . ($pbpRpM > 0 ? ' ' . $pbpRpM . ' Bln' : '');
                        @endphp
                        <div class="big-num pbp">{{ $pbpRpLbl }}</div>
                        <div class="result-sub">Umur ekonomis aset: {{ $report->economic_life }} tahun</div>
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Nilai Investasi</td>
                                <td class="val">Rp {{ number_format($initialInv, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Cashflow / Tahun</td>
                                <td class="val">Rp {{ number_format($report->annual_cashflow, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Sisa Umur Setelah BEP</td>
                                @php
                                    $sisaRpU = max(0, $report->economic_life - $report->payback_period);
                                    $sisaRpY = (int) floor($sisaRpU); $sisaRpM = (int) round(($sisaRpU - $sisaRpY) * 12);
                                    if ($sisaRpM >= 12) { $sisaRpY++; $sisaRpM = 0; }
                                @endphp
                                <td class="val">{{ $sisaRpY . ' Thn' . ($sisaRpM > 0 ? ' ' . $sisaRpM . ' Bln' : '') }}</td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $pbpFeasible ? 'tag-ok' : 'tag-nok' }}">
                            @if($pbpFeasible)
                                &#10003; PBP Layak (<= Umur Ekonomis)
                            @else
                                &#10007; PBP Tidak Layak (> Umur Ekonomis)
                            @endif
                        </span>
                        <div class="formula-note">
                            PBP = Investasi Awal / Benefit Rata-Rata per Tahun
                        </div>
                    </td>
                </tr>
            </table>
        </td>

        {{-- BCR --}}
        <td>
            <table class="result-box">
                <tr><td class="result-box-header bcr">&#9654; Benefit-Cost Ratio (BCR)</td></tr>
                <tr>
                    <td class="result-box-body">
                        <div class="big-num bcr">{{ number_format($bcr, 2) }}</div>
                        <div class="result-sub">Nilai kelayakan rasio manfaat-biaya</div>
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Total Cashflow</td>
                                <td class="val">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Investasi Awal</td>
                                <td class="val">Rp {{ number_format($initialInv, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Status Hasil</td>
                                <td class="val" style="color: {{ $bcrFeasible ? '#059669' : '#dc2626' }};">
                                    {{ $bcrFeasible ? 'Menguntungkan' : 'Tidak Menguntungkan' }}
                                </td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $bcrFeasible ? 'tag-ok' : 'tag-nok' }}">
                            @if($bcrFeasible)
                                &#10003; BCR Layak (>= 1)
                            @else
                                &#10007; BCR Tidak Layak (< 1)
                            @endif
                        </span>
                        <div class="formula-note">
                            BCR = Total Benefit / Nilai Investasi Awal
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- ── C. Tabel Payback Period per Tahun ── --}}
<div class="section-bar">C. Tabel Payback Period per Tahun</div>
<br>
<table class="pbp-table">
    <thead>
        <tr>
            <th style="width:10%; text-align:center;">Tahun ke-</th>
            <th>Cashflow / Tahun</th>
            <th>Kumulatif Cashflow</th>
            <th>Sisa Investasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @php
            $cumulative = 0;
            $bepReached = false;
        @endphp
        @for($y = 1; $y <= $report->economic_life; $y++)
            @php
                $cumulative += $report->annual_cashflow;
                $remaining   = $initialInv - $cumulative;
                $isBep       = !$bepReached && $cumulative >= $initialInv;
                if ($isBep) $bepReached = true;
                $rowClass = $isBep ? 'bep-row' : ($y % 2 === 0 ? 'even' : '');
            @endphp
            <tr class="{{ $rowClass }}">
                <td style="text-align:center;">{{ $y }}</td>
                <td>Rp {{ number_format($report->annual_cashflow, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($cumulative, 0, ',', '.') }}</td>
                <td>
                    @if($remaining > 0)
                        Rp {{ number_format($remaining, 0, ',', '.') }}
                    @else
                        <b style="color:#059669;">Lunas</b>
                    @endif
                </td>
                <td>
                    @if($isBep)
                        <b>&#9733; Break Even Point</b>
                    @elseif($remaining <= 0)
                        Profit
                    @else
                        Dalam proses
                    @endif
                </td>
            </tr>
        @endfor
    </tbody>
</table>

{{-- ── D. Kesimpulan ── --}}
<div class="section-bar">D. Kesimpulan &amp; Rekomendasi</div>
<br>
<div class="verdict-header {{ $isFeasible ? 'ok' : 'nok' }}">
    @if($isFeasible)
        &#10003; INVESTASI LAYAK — Direkomendasikan untuk Disetujui
    @else
        &#10007; INVESTASI TIDAK LAYAK — Tidak Direkomendasikan
    @endif
</div>
<div class="verdict-body">
    @if($isFeasible)
        Berdasarkan analisis investasi, aset <b>{{ $req->asset_name }}</b> dinyatakan
        <b>layak</b> dengan ROIsebesar <b>{{ number_format($report->roi_total, 2) }}%</b>, ROI Tahunan sebesar <b>{{ number_format($report->roi_tahunan, 2) }}%</b>
        (standar minimum &ge; 10%), Payback Period selama
        @php $pbpRpNarY=(int)floor($report->payback_period); $pbpRpNarM=(int)round(($report->payback_period-$pbpRpNarY)*12); if($pbpRpNarM>=12){$pbpRpNarY++;$pbpRpNarM=0;} @endphp
        <b>{{ $pbpRpNarY . ' Thn' . ($pbpRpNarM > 0 ? ' ' . $pbpRpNarM . ' Bln' : '') }}</b>
        yang masih dalam batas umur ekonomis {{ $report->economic_life }} tahun, dan Benefit-Cost Ratio (BCR) sebesar <b>{{ number_format($bcr, 2) }}</b>.
    @else
        Berdasarkan analisis investasi, aset <b>{{ $req->asset_name }}</b> dinyatakan
        <b>tidak layak</b>.
        @php $reasons = []; @endphp
        @if($report->roi_tahunan < 10)
            @php $reasons[] = 'ROI Tahunan ' . number_format($report->roi_tahunan, 2) . '% berada di bawah standar minimum (10%)'; @endphp
        @endif
        @if($report->payback_period > $report->economic_life)
            @php $reasons[] = 'Payback Period ' . (int)floor($report->payback_period) . ' Thn' . (round(($report->payback_period-floor($report->payback_period))*12)>0?' '.round(($report->payback_period-floor($report->payback_period))*12).' Bln':'') . ' melebihi umur ekonomis (' . $report->economic_life . ' tahun)'; @endphp
        @endif
        @if($bcr < 1.0)
            @php $reasons[] = 'BCR ' . number_format($bcr, 2) . ' berada di bawah standar minimum (1.00)'; @endphp
        @endif
        @if(count($reasons)) Alasan: {{ implode('; ', $reasons) }}. @endif
    @endif
</div>

{{-- ── Tanda Tangan ── --}}
<table class="sig-table">
    <tr>
        <td>
            <div class="sig-label">Dibuat oleh,</div>
            <div class="sig-line">{{ auth()->user()->name }}</div>
            <div class="sig-role">Finance</div>
        </td>
        <td>
            <div class="sig-label">Diketahui oleh,</div>
            <div class="sig-line">___________________</div>
            <div class="sig-role">Kepala Keuangan</div>
        </td>
        <td>
            <div class="sig-label">Disetujui oleh,</div>
            <div class="sig-line">___________________</div>
            <div class="sig-role">Manager</div>
        </td>
    </tr>
</table>

{{-- ── Footer ── --}}
<table class="doc-footer">
    <tr>
        <td>PT Human Plus &mdash; Laporan Analisis Investasi &mdash; {{ $req->request_code }}</td>
        <td class="right">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB &mdash; Dokumen digenerate otomatis oleh sistem</td>
    </tr>
</table>

</div>
</body>
</html>
