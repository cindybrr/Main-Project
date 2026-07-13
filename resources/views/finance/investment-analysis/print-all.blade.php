<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Analisis Investasi � {{ $periodLabel }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9.5pt;
        color: #2e0a19;
        background: #fff;
    }

    /* -- Print button (hanya tampil di layar) -- */
    .print-bar {
        background: var(--accent-600);
        padding: 12px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .print-bar span { color: white; font-size: 14px; font-weight: 600; }
    .print-bar-actions { display: flex; gap: 10px; }
    .btn-print {
        background: white; color: var(--accent-600);
        border: none; padding: 8px 20px; border-radius: 6px;
        font-size: 13px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; gap: 7px;
        transition: all .15s;
    }
    .btn-print:hover { background: #f0f4ff; }
    .btn-back {
        background: transparent; color: rgba(255,255,255,.8);
        border: 1px solid rgba(255,255,255,.3); padding: 8px 16px;
        border-radius: 6px; font-size: 13px; font-weight: 600;
        cursor: pointer; text-decoration: none;
        display: inline-flex; align-items: center; gap: 7px;
        transition: all .15s;
    }
    .btn-back:hover { background: rgba(255,255,255,.1); color: white; }

    @media print {
        .print-bar { display: none; }
        body { font-size: 9pt; }
        .page-break { page-break-before: always; }
    }

    /* -- Page wrapper -- */
    .page { max-width: 900px; margin: 0 auto; padding: 24px 28px; }

    /* -- Header -- */
    .header-table { width: 100%; border-bottom: 3px solid var(--accent-600); padding-bottom: 10px; margin-bottom: 6px; }
    .header-table td { vertical-align: top; }
    .company-name { font-size: 15pt; font-weight: bold; color: var(--accent-600); }
    .company-sub  { font-size: 8.5pt; color: #7d3554; margin-top: 2px; }
    .doc-meta     { text-align: right; font-size: 8pt; color: #a85677; line-height: 1.7; }
    .doc-meta b   { color: #2e0a19; }

    /* -- Title -- */
    .doc-title { text-align: center; margin: 14px 0 18px; }
    .doc-title h2 { font-size: 13pt; font-weight: bold; color: var(--accent-600); text-transform: uppercase; letter-spacing: 1px; }
    .doc-title p  { font-size: 9pt; color: #a85677; margin-top: 4px; }

    /* -- Summary cards -- */
    .summary-grid {
        display: table;
        width: 100%;
        border-collapse: separate;
        border-spacing: 8px 0;
        margin-bottom: 18px;
    }
    .summary-grid td { display: table-cell; width: 20%; vertical-align: top; }
    .summary-card {
        border: 1px solid #ffe0ee;
        border-radius: 8px;
        padding: 12px 14px;
        text-align: center;
        background: #fff8fb;
    }
    .summary-card .sc-label { font-size: 8pt; color: #a85677; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
    .summary-card .sc-value { font-size: 18pt; font-weight: bold; color: var(--accent-600); line-height: 1; }
    .summary-card .sc-sub   { font-size: 7.5pt; color: #d47fa3; margin-top: 4px; }
    .summary-card.green .sc-value { color: #059669; }
    .summary-card.blue  .sc-value { color: #f0197d; }
    .summary-card.red   .sc-value { color: #dc2626; }

    /* -- Section bar -- */
    .section-bar {
        background: var(--accent-600); color: white;
        font-size: 9pt; font-weight: bold;
        padding: 5px 10px; margin-bottom: 0;
        letter-spacing: .3px; width: 100%;
    }

    /* -- Main table -- */
    .main-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        font-size: 8.5pt;
    }
    .main-table thead tr { background: var(--accent-600); }
    .main-table thead th {
        padding: 7px 8px; color: white; font-weight: bold;
        text-align: left; border: 1px solid var(--accent-600);
        font-size: 8pt; text-transform: uppercase; letter-spacing: .3px;
    }
    .main-table tbody tr:nth-child(even) { background: #fff8fb; }
    .main-table tbody td {
        padding: 7px 8px; border: 1px solid #ffe0ee; color: #2e0a19;
        vertical-align: middle;
    }
    .main-table tbody tr:hover { background: #fff0f6; }

    .badge {
        display: inline-block; padding: 2px 8px; border-radius: 10px;
        font-size: 7.5pt; font-weight: bold;
    }
    .badge-ok  { background: #d1fae5; color: #065f46; }
    .badge-nok { background: #fee2e2; color: #991b1b; }

    .roi-ok  { color: #059669; font-weight: bold; }
    .roi-nok { color: #dc2626; font-weight: bold; }

    /* -- Footer -- */
    .doc-footer {
        margin-top: 18px; padding-top: 8px;
        border-top: 1px solid #ffe0ee;
        font-size: 7.5pt; color: #d47fa3;
        display: flex; justify-content: space-between;
    }

    /* -- Signature -- */
    .sig-table { width: 100%; border-collapse: collapse; margin-top: 32px; }
    .sig-table td { text-align: center; width: 33.33%; padding: 0 10px; vertical-align: bottom; }
    .sig-label { font-size: 8pt; color: #a85677; margin-bottom: 48px; }
    .sig-line  { border-top: 1px solid #2e0a19; padding-top: 4px; font-size: 8pt; font-weight: bold; color: #2e0a19; }
    .sig-role  { font-size: 7.5pt; color: #a85677; margin-top: 2px; }
</style>
</head>
<body>

{{-- -- Print Bar (hanya di layar) -- --}}
<div class="print-bar">
    <span>Laporan Analisis Investasi � {{ $periodLabel }}</span>
    <div class="print-bar-actions">
        <a href="{{ route('finance.investment-analysis.index') }}" class="btn-back">
            ? Kembali
        </a>
        <button class="btn-print" onclick="window.print()">
            Cetak / Simpan PDF
        </button>
    </div>
</div>

<div class="page">

{{-- -- Header Perusahaan -- --}}
<table class="header-table">
    <tr>
        <td>
            <div class="company-name">PT Pengembang Sistem Manajemen </div>
            <div class="company-sub">Sistem Manajemen Aset &amp; Investasi</div>
        </td>
        <td>
            <div class="doc-meta">
                <b>No. Dokumen:</b> RPT-ANL/{{ now()->format('Ymd') }}<br>
                <b>Tanggal Cetak:</b> {{ now()->translatedFormat('d F Y') }}<br>
                <b>Dicetak oleh:</b> {{ auth()->user()->name }}
            </div>
        </td>
    </tr>
</table>

{{-- -- Judul -- --}}
<div class="doc-title">
    <h2>Laporan Analisis Investasi Aset</h2>
    <p>Periode: {{ $periodLabel }} &mdash; Total {{ $analyses->count() }} Analisis</p>
</div>

{{-- -- Summary Cards -- --}}
<table class="summary-grid">
    <tr>
        <td>
            <div class="summary-card">
                <div class="sc-label">Total Analisis</div>
                <div class="sc-value">{{ $analyses->count() }}</div>
                <div class="sc-sub">data</div>
            </div>
        </td>
        <td>
            <div class="summary-card green">
                <div class="sc-label">Layak</div>
                <div class="sc-value">{{ $feasibleCount }}</div>
                <div class="sc-sub">{{ $analyses->count() > 0 ? round($feasibleCount / $analyses->count() * 100) : 0 }}%</div>
            </div>
        </td>
        <td>
            <div class="summary-card blue">
                <div class="sc-label">Rata-rata ROI</div>
                <div class="sc-value">{{ $avgRoi }}%</div>
                <div class="sc-sub">per analisis</div>
            </div>
        </td>
        <td>
            <div class="summary-card">
                <div class="sc-label">Rata-rata PBP</div>
                <div class="sc-value">{{ $avgPbp }}</div>
                <div class="sc-sub">balik modal</div>
            </div>
        </td>
        <td>
            <div class="summary-card blue">
                <div class="sc-label">Rata-rata BCR</div>
                <div class="sc-value">{{ number_format($avgBcr, 2) }}</div>
                <div class="sc-sub">per analisis</div>
            </div>
        </td>
    </tr>
</table>

{{-- -- Tabel Data -- --}}
<div class="section-bar">Daftar Analisis Investasi</div>
<table class="main-table">
    <thead>
        <tr>
            <th style="width:4%; text-align:center;">No</th>
            <th style="width:11%;">Kode</th>
            <th style="width:20%;">Nama Aset</th>
            <th style="width:10%;">Kategori</th>
            <th style="width:12%;">Pengaju</th>
            <th style="width:10%; text-align:right;">Harga Perolehan</th>
            <th style="width:6%; text-align:center;">UE (Thn)</th>
            <th style="width:13%; text-align:right;">ROI (Masa Pakai / Tahunan)</th>
            <th style="width:8%; text-align:right;">PBP (Thn)</th>
            <th style="width:10%; text-align:center;">Kelayakan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($analyses as $i => $analysis)
        <tr>
            <td style="text-align:center; color:#d47fa3;">{{ $i + 1 }}</td>
            <td style="font-family:monospace; font-size:8pt; font-weight:bold; color:var(--accent-600);">
                {{ $analysis->assetRequest->request_code ?? '-' }}
            </td>
            <td><strong>{{ $analysis->assetRequest->asset_name ?? '-' }}</strong></td>
            <td>{{ $analysis->assetRequest->category->name ?? '-' }}</td>
            <td>{{ $analysis->assetRequest->staff->name ?? '-' }}</td>
            <td style="text-align:right;">
                Rp {{ number_format($analysis->acquisition_cost, 0, ',', '.') }}
            </td>
            <td style="text-align:center;">{{ $analysis->economic_life }}</td>
            <td style="text-align:right;">
                <div class="roi-ok" style="font-size: 9pt;">{{ number_format($analysis->roi_total, 2) }}%</div>
                <div style="font-size: 7.5pt; color: #a85677; margin-top: 1px;">{{ number_format($analysis->roi_percentage, 2) }}%/thn</div>
            </td>
            <td style="text-align:right; color:var(--accent-600); font-weight:bold;">
                @php $pbpAlY=(int)floor($analysis->payback_period); $pbpAlM=(int)round(($analysis->payback_period-$pbpAlY)*12); if($pbpAlM>=12){$pbpAlY++;$pbpAlM=0;} @endphp
                {{ $pbpAlY . ' Thn' . ($pbpAlM > 0 ? ' ' . $pbpAlM . ' Bln' : '') }}
            </td>
            <td style="text-align:center;">
                @if($analysis->is_feasible)
                    <span class="badge badge-ok">Layak</span>
                @else
                    <span class="badge badge-nok">Tidak Layak</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center; padding:20px; color:#d47fa3;">
                Tidak ada data analisis investasi
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- -- Ringkasan Total -- --}}
<table style="width:100%; border-collapse:collapse; margin-bottom:24px; font-size:8.5pt;">
    <tr>
        <td style="width:60%;"></td>
        <td style="width:40%; background:#fff8fb; border:1px solid #ffe0ee; padding:10px 14px;">
            <table style="width:100%;">
                <tr>
                    <td style="color:#a85677; padding:3px 0;">Total Harga Perolehan</td>
                    <td style="text-align:right; font-weight:bold; color:#2e0a19;">
                        Rp {{ number_format($totalSpending, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td style="color:#a85677; padding:3px 0;">Jumlah Layak</td>
                    <td style="text-align:right; font-weight:bold; color:#059669;">
                        {{ $feasibleCount }} dari {{ $analyses->count() }}
                        ({{ $analyses->count() > 0 ? round($feasibleCount / $analyses->count() * 100) : 0 }}%)
                    </td>
                </tr>
                <tr>
                    <td style="color:#a85677; padding:3px 0;">Rata-rata ROI</td>
                    <td style="text-align:right; font-weight:bold; color:#f0197d;">{{ $avgRoi }}%</td>
                </tr>
                <tr>
                    <td style="color:#a85677; padding:3px 0;">Rata-rata Payback Period</td>
                    <td style="text-align:right; font-weight:bold; color:var(--accent-600);">{{ $avgPbp }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- -- Tanda Tangan -- --}}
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

{{-- -- Footer -- --}}
<div class="doc-footer">
    <span>PT Pengembang Sistem Manajemen � Laporan Analisis Investasi � {{ $periodLabel }}</span>
    <span>Dicetak: {{ now()->format('d/m/Y H:i') }} WIB � Dokumen digenerate otomatis oleh sistem</span>
</div>

</div>

<script>
// Auto-trigger print dialog jika ada query ?autoprint=1
if (new URLSearchParams(window.location.search).get('autoprint') === '1') {
    window.addEventListener('load', function() { window.print(); });
}
</script>
</body>
</html>
