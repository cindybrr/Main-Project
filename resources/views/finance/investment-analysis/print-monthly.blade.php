<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ 'Laporan Analisis Investasi' . ($month ? ' — ' . $periodLabel : '') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 10pt;
            color: #333;
            background: white;
            padding: 20mm 18mm;
            line-height: 1.6;
        }

        /* ── Header Perusahaan ── */
        .company-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 14px;
            border-bottom: 2px solid #f0197d;
            margin-bottom: 8px;
        }
        .company-name {
            font-size: 16pt;
            font-weight: 900;
            color: #f0197d;
            letter-spacing: -0.5px;
        }
        .company-sub { 
            font-size: 8.5pt; 
            color: #888; 
            margin-top: 2px;
            font-weight: 500;
        }
        .doc-meta {
            text-align: right;
            font-size: 8.5pt;
            color: #666;
            line-height: 1.8;
        }
        .doc-meta strong { 
            color: #333;
            font-weight: 700;
        }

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

        /* ── Summary Header ── */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }
        .summary-card {
            border: 1px solid #eee;
            border-radius: 6px;
            padding: 12px 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }
        .summary-card .s-label {
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #888;
            margin-bottom: 6px;
        }
        .summary-card .s-value {
            font-size: 14pt;
            font-weight: 900;
            color: #333;
            line-height: 1;
        }
        .summary-card .s-sub {
            font-size: 7.5pt;
            color: #999;
            margin-top: 4px;
            font-weight: 500;
        }
        .summary-card.highlight { 
            background: linear-gradient(135deg, #f0197d, #d14d7b);
            border-color: transparent;
        }
        .summary-card.highlight .s-label { 
            color: rgba(255,255,255,0.8);
        }
        .summary-card.highlight .s-value { 
            color: white; 
            font-size: 13pt; 
        }
        .summary-card.highlight .s-sub { 
            color: rgba(255,255,255,0.7); 
        }

        /* ── Section ── */

        /* ── Main Table ── */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #eee;
        }
        .main-table thead tr { background: linear-gradient(135deg, #f0197d, #d14d7b); }
        .main-table thead th {
            padding: 8px 10px;
            color: white;
            font-weight: 700;
            text-align: left;
            border: none;
            white-space: nowrap;
            font-size: 8.5pt;
        }
        .main-table thead th.center { text-align: center; }
        .main-table tbody tr { border-bottom: 1px solid #eee; }
        .main-table tbody tr:last-child { border-bottom: none; }
        .main-table tbody tr:nth-child(even) { background: #faf9fc; }
        .main-table tbody tr:hover { background: #f5f3f9; }
        .main-table tbody td {
            padding: 7px 10px;
            color: #333;
            vertical-align: middle;
            border: none;
        }
        .main-table tbody td.center { text-align: center; }
        .main-table tbody td.right  { text-align: right; }
        .main-table tfoot tr { background: #faf9fc; border-top: 2px solid #eee; }
        .main-table tfoot td {
            padding: 8px 10px;
            border: none;
            font-weight: 700;
            font-size: 8.5pt;
            color: #1a1a1a;
        }
        .main-table tfoot td.right { text-align: right; }

        /* ── Badges ── */
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 12px;
            font-size: 8pt;
            font-weight: 700;
        }
        .badge-ok  { background: #d1fae5; color: #065f46; }
        .badge-nok { background: #fee2e2; color: #991b1b; }

        .roi-ok  { color: #059669; font-weight: 700; }
        .roi-nok { color: #dc2626; font-weight: 700; }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 32px;
            color: #999;
            font-size: 9.5pt;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        /* ── Month Picker (screen only) ── */
        .controls {
            position: fixed;
            top: 16px;
            right: 16px;
            display: flex;
            gap: 8px;
            align-items: center;
            z-index: 999;
        }
        .controls input[type="month"] {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
            background: white;
            color: #333;
        }
        .controls button {
            padding: 8px 16px;
            background: #f0197d;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .controls button:hover { 
            background: #d14d7b;
            transform: translateY(-1px);
        }
        .controls .print-btn {
            background: #059669;
        }
        .controls .print-btn:hover { 
            background: #047857; 
        }

        /* ── Footer ── */
        .doc-footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            color: #999;
        }

        /* ── Signature ── */
        .signature-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 32px;
        }
        .sig-box { text-align: center; }
        .sig-box .sig-label { 
            font-size: 8pt; 
            color: #888; 
            margin-bottom: 52px;
            font-weight: 500;
        }
        .sig-box .sig-line {
            border-top: 1px solid #333;
            padding-top: 6px;
            font-size: 8.5pt;
            font-weight: 600;
            color: #1a1a1a;
        }
        .sig-box .sig-role { 
            font-size: 8pt; 
            color: #888;
            margin-top: 3px;
            font-weight: 500;
        }

        @media print {
            .controls { display: none !important; }
            body { padding: 0; }
            @page { size: A4 landscape; margin: 12mm 14mm 16mm 14mm; }
        }
    </style>
</head>
<body>

{{-- ── Controls (screen only) ── --}}
<div class="controls">
    <form method="GET" action="{{ route('finance.reports.print-monthly') }}" style="display:flex; gap:8px; align-items:center;">
        <input type="month" name="month" value="{{ $month }}" max="{{ now()->format('Y-m') }}">
        <button type="submit">Tampilkan</button>
    </form>
    <button type="button" class="print-btn" onclick="window.print()" {{ $month ? '' : 'disabled' }} style="{{ $month ? '' : 'opacity:0.5;cursor:not-allowed;' }}">&#128438; Cetak / PDF</button>
</div>

{{-- ── Header Perusahaan ── --}}
<div class="company-header">
    <div>
        <div class="company-name">PT Pengembang Sistem Manajemen </div>
        <div class="company-sub">Sistem Manajemen Aset &amp; Investasi</div>
    </div>
    <div class="doc-meta">
        <strong>Periode:</strong> {{ $periodLabel }}<br>
        <strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}<br>
        <strong>Dicetak oleh:</strong> {{ auth()->user()->name }}
    </div>
</div>

<div class="doc-title">
    <h2>Laporan Analisis Investasi</h2>
    @if($month)
        <p>Periode: {{ $periodLabel }}</p>
    @else
        <p>Pilih bulan untuk menampilkan laporan.</p>
    @endif
</div>

@if(!$month)
    <div class="empty-state" style="margin-top: 0;">
        <strong>Pilih bulan terlebih dahulu.</strong>
        <p style="margin-top:10px; color:#666; line-height:1.6; font-size:9pt;">
            Gunakan kontrol bulan di pojok kanan atas, lalu klik "Tampilkan" untuk melihat laporan.
        </p>
    </div>
@endif

@if($month && $analyses->count() > 0)
<div class="summary-grid">
    <div class="summary-card highlight">
        <div class="s-label">Total Spending</div>
        <div class="s-value">Rp {{ number_format($totalSpending, 0, ',', '.') }}</div>
        <div class="s-sub">Harga perolehan kumulatif</div>
    </div>
    <div class="summary-card">
        <div class="s-label">Total Aset Dianalisis</div>
        <div class="s-value">{{ $analyses->count() }}</div>
        <div class="s-sub">unit aset</div>
    </div>
    <div class="summary-card">
        <div class="s-label">Rata-rata ROI</div>
        <div class="s-value">{{ $avgRoi }}%</div>
        <div class="s-sub">standar min. 10%</div>
    </div>
    <div class="summary-card">
        <div class="s-label">Rata-rata Payback</div>
        <div class="s-value">{{ $avgPbp }}</div>
        <div class="s-sub">{{ $feasibleCount }}/{{ $analyses->count() }} layak</div>
    </div>
    <div class="summary-card">
        <div class="s-label">Rata-rata BCR</div>
        <div class="s-value">{{ number_format($avgBcr, 2) }}</div>
        <div class="s-sub">per analisis</div>
    </div>
</div>
@endif

{{-- ── Tabel Ringkasan ── --}}
<div class="section-title">Ringkasan Analisis Investasi — {{ $periodLabel }}</div>

@if($month && $analyses->count() > 0)
<table class="main-table">
    <thead>
        <tr>
            <th class="center" style="width:30px;">No</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Pengaju</th>
            <th class="right">Harga Perolehan</th>
            <th class="right">Keuntungan/Thn</th>
            <th class="center">Umur Eko.</th>
            <th class="center" style="width:130px;">ROI (Masa Pakai/Thn)</th>
            <th class="center">Payback (Thn)</th>
            <th class="center">BCR</th>
            <th class="center">Kelayakan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($analyses as $i => $a)
        @php
            $roiOk = $a->roi_percentage >= 10;
            $pbpOk = $a->payback_period <= $a->economic_life;
            
            // Calculate BCR
            $cb = $a->assetRequest->cost_breakdown ?? [];
            $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
            if (!$totalCost) {
                $isCloud = str_contains(strtolower($a->assetRequest->category->name ?? ''), 'cloud');
                if ($isCloud) {
                    $cbaCloudCostComponents = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                        + (float)($cb['biaya_setup_cloud'] ?? 0)
                        + (float)($cb['biaya_support_tahunan'] ?? 0);
                    $totalCost = $cbaCloudCostComponents * (int)($a->economic_life ?? 1);
                } else {
                    $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                        + (float)($cb['biaya_setup'] ?? 0)
                        + (float)($cb['biaya_upgrade_awal'] ?? 0);
                }
                $totalCost += $a->acquisition_cost;
            }
            $totalProfit = $a->annual_net_profit * $a->economic_life;
            $bcr = $totalCost > 0 ? $totalProfit / $totalCost : 0;
            $bcrOk = $bcr > 1;
        @endphp
        <tr>
            <td class="center">{{ $i + 1 }}</td>
            <td>
                <strong>{{ $a->assetRequest->asset_name }}</strong><br>
                <span style="font-size:7.5pt; color:#999; font-family:monospace;">{{ $a->assetRequest->request_code }}</span>
            </td>
            <td>{{ $a->assetRequest->category->name ?? '-' }}</td>
            <td>{{ $a->assetRequest->staff->name ?? '-' }}</td>
            <td class="right">Rp {{ number_format($a->acquisition_cost, 0, ',', '.') }}</td>
            <td class="right">Rp {{ number_format($a->annual_net_profit, 0, ',', '.') }}</td>
            <td class="center">{{ $a->economic_life }} thn</td>
            <td class="center">
                <div class="roi-ok" style="font-size: 8.5pt;">{{ number_format($a->roi_total, 2) }}%</div>
                <div style="font-size: 7.5pt; color: #888; margin-top: 1px;">{{ number_format($a->roi_percentage, 2) }}%/thn</div>
            </td>
            <td class="center {{ $pbpOk ? 'roi-ok' : 'roi-nok' }}">
                @php $pbpMoY=(int)floor($a->payback_period); $pbpMoM=(int)round(($a->payback_period-$pbpMoY)*12); if($pbpMoM>=12){$pbpMoY++;$pbpMoM=0;} @endphp
                {{ $pbpMoY . ' Thn' . ($pbpMoM > 0 ? ' ' . $pbpMoM . ' Bln' : '') }}
            </td>
            <td class="center {{ $bcrOk ? 'roi-ok' : 'roi-nok' }}">
                {{ number_format($bcr, 2) }}
            </td>
            <td class="center">
                <span class="badge {{ $a->is_feasible ? 'badge-ok' : 'badge-nok' }}">
                    {{ $a->is_feasible ? 'Layak' : 'Tidak Layak' }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="font-weight:700;">TOTAL / RATA-RATA</td>
            <td class="right">Rp {{ number_format($totalSpending, 0, ',', '.') }}</td>
            <td class="right">Rp {{ number_format($analyses->avg('annual_net_profit'), 0, ',', '.') }}</td>
            <td class="center">—</td>
            <td class="center">
                <div style="font-weight:700; color:#059669; font-size: 8.5pt;">{{ number_format($analyses->count() > 0 ? $analyses->avg('roi_total') : 0, 2) }}%</div>
                <div style="font-size: 7.5pt; color:#888;">{{ $avgRoi }}%/thn</div>
            </td>
            <td class="center">{{ $avgPbp }}</td>
            <td class="center" style="font-weight:700; color:#0891b2;">{{ number_format($avgBcr, 2) }}</td>
            <td class="center">{{ $feasibleCount }}/{{ $analyses->count() }} Layak</td>
        </tr>
    </tfoot>
</table>
@else
    @if($month)
        <div class="empty-state">
            Tidak ada data analisis investasi untuk periode <strong>{{ $periodLabel }}</strong>.
        </div>
    @endif
@endif

{{-- ── Tanda Tangan ── --}}
<div class="signature-row">
    <div class="sig-box">
        <div class="sig-label">Dibuat oleh,</div>
        <div class="sig-line">{{ auth()->user()->name }}</div>
        <div class="sig-role">Finance</div>
    </div>
    <div class="sig-box">
        <div class="sig-label">Disetujui oleh,</div>
        <div class="sig-line">___________________</div>
        <div class="sig-role">Manager</div>
    </div>
</div>

{{-- ── Footer ── --}}
<div class="doc-footer">
    <span>PT Pengembang Sistem Manajemen  &mdash; Laporan Analisis Investasi{{ $month ? ' — '.$periodLabel : '' }}</span>
    <span>Dicetak: {{ now()->format('d/m/Y H:i') }} WIB &mdash; Dokumen ini digenerate otomatis oleh sistem</span>
</div>

</body>
</html>
