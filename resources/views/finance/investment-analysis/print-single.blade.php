<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Analisis Investasi — {{ $analysis->assetRequest->request_code }}</title>
<style>
    /* ── Reset ── */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        font-size: 10pt;
        color: #333;
        background: #fff;
        line-height: 1.6;
    }

    /* ── Page wrapper ── */
    .page {
        width: 100%;
        padding: 0;
    }

    /* ── Header ── */
    .header-table {
        width: 100%;
        border-bottom: 2px solid #f0197d;
        padding: 12px 0 14px 0;
        margin-bottom: 8px;
    }
    .header-table td { vertical-align: top; }
    .company-name {
        font-size: 16pt;
        font-weight: 900;
        color: #f0197d;
        letter-spacing: -0.5px;
    }
    .company-sub {
        font-size: 8pt;
        color: #888;
        margin-top: 1px;
        font-weight: 500;
    }
    .doc-meta {
        text-align: right;
        font-size: 8.5pt;
        color: #666;
        line-height: 1.8;
    }
    .doc-meta b { color: #333; font-weight: 700; }

    /* ── Doc Title ── */
    .doc-title {
        text-align: center;
        margin: 16px 0 18px;
    }
    .doc-title h2 {
        font-size: 13pt;
        font-weight: 900;
        color: #1a1a1a;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }
    .doc-title p {
        font-size: 9pt;
        color: #888;
        margin-top: 4px;
        font-weight: 500;
    }

    /* ── Section title bar ── */
    .section-bar {
        background: linear-gradient(135deg, #f0197d, #d14d7b);
        color: #ffffff;
        font-size: 9.5pt;
        font-weight: 700;
        padding: 8px 12px;
        margin: 12px 0 10px 0;
        letter-spacing: 0.3px;
        width: 100%;
        border-radius: 3px;
    }

    /* ── Info table ── */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0 16px 0;
        font-size: 8.5pt;
    }
    .info-table tr { border-bottom: 1px solid #eee; }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th {
        padding: 7px 10px;
        font-weight: 700;
        color: #f0197d;
        width: 22%;
        background-color: #faf5f8;
        font-size: 8.5pt;
        text-align: left;
        border-right: 1px solid #eee;
    }
    .info-table td {
        padding: 7px 10px;
        color: #333;
        font-size: 8.5pt;
    }
    .info-table b { font-weight: 700; color: #1a1a1a; }

    /* ── Result boxes (side by side via table) ── */
    .result-outer {
        width: 100%;
        border-collapse: separate;
        border-spacing: 8px 0;
        margin: 10px 0 18px 0;
    }
    .result-outer td { vertical-align: top; width: 33.33%; }

    .result-box {
        border: 1px solid #eee;
        width: 100%;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .result-box-header {
        padding: 8px 12px;
        font-weight: 700;
        font-size: 9.5pt;
        color: #ffffff;
        width: 100%;
    }
    .result-box-header.roi { background: linear-gradient(135deg, #059669, #047857); }
    .result-box-header.pbp { background: linear-gradient(135deg, #f0197d, #d14d7b); }
    .result-box-header.bcr { background: linear-gradient(135deg, #0891b2, #0e7490); }
    .result-box-body {
        padding: 12px;
        background: #ffffff;
    }

    .big-num {
        font-size: 22pt;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 4px;
        letter-spacing: -1px;
    }
    .big-num.roi { color: #059669; }
    .big-num.pbp { color: #f0197d; }
    .big-num.bcr { color: #0891b2; }
    .result-sub { font-size: 8pt; color: #888; margin-bottom: 8px; font-weight: 500; }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0;
        font-size: 8pt;
    }
    .detail-table tr { border-bottom: 1px solid #f0f0f0; }
    .detail-table tr:last-child { border-bottom: none; }
    .detail-table td {
        padding: 4px 0;
        font-size: 8pt;
    }
    .detail-table .lbl { color: #888; font-weight: 600; }
    .detail-table .val { text-align: right; font-weight: 700; color: #1a1a1a; }

    .feasibility-tag {
        display: inline-block;
        padding: 3px 11px;
        border-radius: 12px;
        font-size: 8pt;
        font-weight: 700;
        margin-top: 8px;
    }
    .tag-ok  { background-color: #d1fae5; color: #065f46; }
    .tag-nok { background-color: #fee2e2; color: #991b1b; }

    .formula-note {
        font-size: 7.5pt;
        color: #888;
        background-color: #fafafa;
        padding: 6px 8px;
        border-left: 3px solid #f0197d;
        margin-top: 8px;
        font-style: italic;
    }

    /* ── PBP yearly table ── */
    .pbp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 8.5pt;
        margin: 10px 0 18px 0;
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid #eee;
    }
    .pbp-table thead tr { background: linear-gradient(135deg, #f0197d, #d14d7b); }
    .pbp-table thead th {
        padding: 8px 10px;
        color: #ffffff;
        font-weight: 700;
        text-align: left;
        border: none;
        font-size: 8.5pt;
    }
    .pbp-table tbody tr { border-bottom: 1px solid #eee; }
    .pbp-table tbody tr:last-child { border-bottom: none; }
    .pbp-table tbody tr.even { background-color: #faf9fc; }
    .pbp-table tbody td {
        padding: 7px 10px;
        border: none;
        color: #333;
        font-size: 8.5pt;
    }
    .pbp-table tbody tr.bep-row { background-color: #fef9c3; }
    .pbp-table tbody tr.bep-row td {
        font-weight: 700;
        color: #92400e;
    }

    /* ── Verdict ── */
    .verdict-header {
        padding: 9px 13px;
        font-weight: 700;
        font-size: 9.5pt;
        color: #ffffff;
        width: 100%;
        border-radius: 4px 4px 0 0;
    }
    .verdict-header.ok  { background: linear-gradient(135deg, #059669, #047857); }
    .verdict-header.nok { background: linear-gradient(135deg, #dc2626, #b91c1c); }
    .verdict-body {
        padding: 12px 13px;
        background: #fafafa;
        border: 1px solid #eee;
        border-top: none;
        border-radius: 0 0 4px 4px;
        font-size: 8.5pt;
        color: #555;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    /* ── Signature ── */
    .sig-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 32px;
    }
    .sig-table td {
        text-align: center;
        width: 33.33%;
        padding: 0 12px;
        vertical-align: bottom;
    }
    .sig-label {
        font-size: 8pt;
        color: #888;
        margin-bottom: 52px;
        font-weight: 500;
    }
    .sig-line {
        border-top: 1px solid #333;
        padding-top: 6px;
        font-size: 8.5pt;
        font-weight: 600;
        color: #1a1a1a;
    }
    .sig-role {
        font-size: 8pt;
        color: #888;
        margin-top: 3px;
        font-weight: 500;
    }

    /* ── Footer ── */
    .doc-footer {
        margin-top: 18px;
        padding-top: 8px;
        border-top: 1px solid #ddd;
        font-size: 7.5pt;
        color: #999;
        width: 100%;
    }
    .doc-footer td { vertical-align: top; }
    .doc-footer .right { text-align: right; }
</style>
</head>
<body>
<div class="page">
@if(isset($previewMode) && $previewMode)
<div class="print-bar" style="margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:10px; padding:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;">
    <div style="font-size:12px; color:#475569;">Pratinjau sebelum mencetak. Klik unduh untuk menghasilkan PDF.</div>
    <div>
        <a href="{{ route('finance.investment-analysis.print', ['id' => $analysis->id, 'download' => 1]) }}"
           class="btn-print"
           style="background:#059669; color:white; border:none; padding:8px 16px; border-radius:6px; text-decoration:none;">
            Unduh PDF
        </a>
        <a href="{{ route('finance.investment-analysis.show', $analysis->id) }}"
           style="margin-left:10px; color:#475569; text-decoration:none; font-weight:600;">
            Batal
        </a>
    </div>
</div>
@endif

@php
    $req         = $analysis->assetRequest;
    $totalProfit = $analysis->annual_net_profit * $analysis->economic_life;
    $roiFeasible = $analysis->roi_percentage >= 10;
    $pbpFeasible = $analysis->payback_period <= $analysis->economic_life;
@endphp

{{-- ── Header Perusahaan ── --}}
<table class="header-table">
    <tr>
        <td>
            <div class="company-name">PT Human Plus</div>
            <div class="company-sub">Sistem Manajemen Aset &amp; Investasi</div>
        </td>
        <td>
            <div class="doc-meta">
                <b>No. Dokumen:</b> ANA/{{ $req->request_code }}/{{ $analysis->analyzed_at ? $analysis->analyzed_at->format('Y') : now()->format('Y') }}<br>
                <b>Tanggal Cetak:</b> {{ now()->translatedFormat('d F Y') }}<br>
                <b>Dicetak oleh:</b> {{ auth()->user()->name }}
            </div>
        </td>
    </tr>
</table>

{{-- ── Judul Dokumen ── --}}
<div class="doc-title">
    <h2>Laporan Analisis Investasi Aset</h2>
    <p>Lampiran Persetujuan &mdash; {{ $req->request_code }}</p>
</div>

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
        <th>Harga Perolehan</th>
        <td><b>Rp {{ number_format($analysis->acquisition_cost, 0, ',', '.') }}</b></td>
        <th>Umur Ekonomis</th>
        <td>{{ $analysis->economic_life }} tahun</td>
    </tr>
    <tr>
        <th>Keuntungan Bersih / Tahun</th>
        <td><b>Rp {{ number_format($analysis->annual_net_profit, 0, ',', '.') }}</b></td>
        <th>Dianalisis oleh</th>
        <td>{{ $analysis->analyzer->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Tanggal Analisis</th>
        <td colspan="3">
            {{ $analysis->analyzed_at ? $analysis->analyzed_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
        </td>
    </tr>
</table>

{{-- ── B. Hasil Perhitungan ROI, PBP & BCR ── --}}
<div class="section-bar">B. Hasil Perhitungan ROI &amp; Payback Period</div>
<br>
<table class="result-outer">
    <tr>
        {{-- ROI --}}
        <td>
            <table class="result-box">
                <tr>
                    <td class="result-box-header roi">&#9654; Return on Investment (ROI)</td>
                </tr>
                <tr>
                    <td class="result-box-body">
                        <div class="big-num roi" style="font-size: 20px;">
                            {{ number_format($analysis->roi_total, 2) }}% <span style="font-size: 11px; font-weight: normal; color: #666;">(Masa Pakai)</span>
                        </div>
                        <div class="big-num roi" style="font-size: 18px; margin-top: 4px; color: #0891b2;">
                            {{ number_format($analysis->roi_percentage, 2) }}% <span style="font-size: 11px; font-weight: normal; color: #666;">(Tahunan)</span>
                        </div>
                        <div class="result-sub" style="margin-top: 4px;">Berdasarkan umur ekonomis {{ $analysis->economic_life }} tahun</div>
                        @php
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
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Total Keuntungan</td>
                                <td class="val">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Total Biaya</td>
                                <td class="val">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Selisih (Profit &minus; Cost)</td>
                                <td class="val">Rp {{ number_format($totalProfit - $totalCost, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $roiFeasible ? 'tag-ok' : 'tag-nok' }}">
                            @if($roiFeasible)
                                &#10003; ROI Layak (>= 10%)
                            @else
                                &#10007; ROI Tidak Layak (< 10%)
                            @endif
                        </span>
                        <div class="formula-note">
                            <strong>ROI</strong> = ((Total Keuntungan &minus; Total Biaya) / Total Biaya) x 100%<br>
                            <strong>ROI Tahunan</strong> = ROI/ Umur Ekonomis
                        </div>
                    </td>
                </tr>
            </table>
        </td>

        {{-- PBP --}}
        <td>
            <table class="result-box">
                <tr>
                    <td class="result-box-header pbp">&#9654; Payback Period (PBP)</td>
                </tr>
                <tr>
                    <td class="result-box-body">
                        @php
                            $pbpPsY = (int) floor($analysis->payback_period);
                            $pbpPsM = (int) round(($analysis->payback_period - $pbpPsY) * 12);
                            if ($pbpPsM >= 12) { $pbpPsY++; $pbpPsM = 0; }
                            $pbpPsLbl = $pbpPsY . ' Thn' . ($pbpPsM > 0 ? ' ' . $pbpPsM . ' Bln' : '');
                        @endphp
                        <div class="big-num pbp">{{ $pbpPsLbl }}</div>
                        <div class="result-sub">Umur ekonomis aset: {{ $analysis->economic_life }} tahun</div>
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Harga Perolehan</td>
                                <td class="val">Rp {{ number_format($analysis->acquisition_cost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Keuntungan / Tahun</td>
                                <td class="val">Rp {{ number_format($analysis->annual_net_profit, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Sisa Umur Setelah BEP</td>
                                @php
                                    $sisaPsU = max(0, $analysis->economic_life - $analysis->payback_period);
                                    $sisaPsY = (int) floor($sisaPsU); $sisaPsM = (int) round(($sisaPsU - $sisaPsY) * 12);
                                    if ($sisaPsM >= 12) { $sisaPsY++; $sisaPsM = 0; }
                                @endphp
                                <td class="val">{{ $sisaPsY . ' Thn' . ($sisaPsM > 0 ? ' ' . $sisaPsM . ' Bln' : '') }}</td>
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
                <tr>
                    <td class="result-box-header bcr">&#9654; Benefit Cost Ratio (BCR)</td>
                </tr>
                <tr>
                    <td class="result-box-body">
                        @php
                            $bcr = $totalCost > 0 ? $totalProfit / $totalCost : 0;
                            $bcrFeasible = $bcr > 1;
                        @endphp
                        <div class="big-num bcr">{{ number_format($bcr, 2) }}</div>
                        <div class="result-sub">Perbandingan manfaat terhadap biaya</div>
                        <table class="detail-table">
                            <tr>
                                <td class="lbl">Total Manfaat</td>
                                <td class="val">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Total Biaya</td>
                                <td class="val">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Rasio (Benefit/Cost)</td>
                                <td class="val">{{ number_format($bcr, 4) }}</td>
                            </tr>
                        </table>
                        <span class="feasibility-tag {{ $bcrFeasible ? 'tag-ok' : 'tag-nok' }}">
                            @if($bcrFeasible)
                                &#10003; BCR Layak (> 1)
                            @else
                                &#10007; BCR Tidak Layak (≤ 1)
                            @endif
                        </span>
                        <div class="formula-note">
                            BCR = Total Manfaat / Total Biaya (nilai ideal > 1.0)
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
            <th>Keuntungan / Tahun</th>
            <th>Kumulatif Keuntungan</th>
            <th>Sisa Investasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @php
            $cumulative = 0;
            $bepReached = false;
        @endphp
        @for($y = 1; $y <= $analysis->economic_life; $y++)
            @php
                $cumulative += $analysis->annual_net_profit;
                $remaining   = $analysis->acquisition_cost - $cumulative;
                $isBep       = !$bepReached && $cumulative >= $analysis->acquisition_cost;
                if ($isBep) $bepReached = true;
                $rowClass = $isBep ? 'bep-row' : ($y % 2 === 0 ? 'even' : '');
            @endphp
            <tr class="{{ $rowClass }}">
                <td style="text-align:center;">{{ $y }}</td>
                <td>Rp {{ number_format($analysis->annual_net_profit, 0, ',', '.') }}</td>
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

{{-- ── D. Kesimpulan & Rekomendasi ── --}}
<div class="section-bar">D. Kesimpulan &amp; Rekomendasi</div>
<br>
<div class="verdict-header {{ $analysis->is_feasible ? 'ok' : 'nok' }}">
    @if($analysis->is_feasible)
        &#10003; INVESTASI LAYAK — Direkomendasikan untuk Disetujui
    @else
        &#10007; INVESTASI TIDAK LAYAK — Tidak Direkomendasikan
    @endif
</div>
<div class="verdict-body">
    @if($analysis->is_feasible)
        Berdasarkan analisis investasi, aset <b>{{ $req->asset_name }}</b> dinyatakan
        <b>layak</b> dengan ROI sebesar <b>{{ number_format($analysis->roi_percentage, 2) }}%</b>
        (standar minimum &ge; 10%) dan Payback Period selama
        @php $pbpPsNarY=(int)floor($analysis->payback_period); $pbpPsNarM=(int)round(($analysis->payback_period-$pbpPsNarY)*12); if($pbpPsNarM>=12){$pbpPsNarY++;$pbpPsNarM=0;} @endphp
        <b>{{ $pbpPsNarY . ' Thn' . ($pbpPsNarM > 0 ? ' ' . $pbpPsNarM . ' Bln' : '') }}</b>
        yang masih dalam batas umur ekonomis {{ $analysis->economic_life }} tahun.
        Investasi ini direkomendasikan untuk mendapat persetujuan Manager.
    @else
        Berdasarkan analisis investasi, aset <b>{{ $req->asset_name }}</b> dinyatakan
        <b>tidak layak</b>.
        @php $reasons = []; @endphp
        @if($analysis->roi_percentage < 10)
            @php $reasons[] = 'ROI ' . number_format($analysis->roi_percentage, 2) . '% berada di bawah standar minimum (10%)'; @endphp
        @endif
        @if($analysis->payback_period > $analysis->economic_life)
            @php $reasons[] = 'Payback Period ' . (int)floor($analysis->payback_period) . ' Thn' . (round(($analysis->payback_period-floor($analysis->payback_period))*12)>0?' '.round(($analysis->payback_period-floor($analysis->payback_period))*12).' Bln':'') . ' melebihi umur ekonomis (' . $analysis->economic_life . ' tahun)'; @endphp
        @endif
        Alasan: {{ implode('; ', $reasons) }}.
    @endif
    @if($analysis->feasibility_reason)
        <br><br><b>Catatan Analis:</b> {{ $analysis->feasibility_reason }}
    @endif
</div>

{{-- ── Tanda Tangan ── --}}
<table class="sig-table">
    <tr>
        <td>
            <div class="sig-label">Dianalisis oleh,</div>
            <div class="sig-line">{{ $analysis->analyzer->name ?? '___________________' }}</div>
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
