<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analisis Investasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #f0197d;
        }
        
        .header h1 {
            font-size: 18px;
            color: #f0197d;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 11px;
            color: #6b7280;
        }
        
        .meta-info {
            margin-bottom: 20px;
            background-color: #f3f4f6;
            padding: 10px;
            border-radius: 5px;
        }
        
        .meta-info table {
            width: 100%;
        }
        
        .meta-info td {
            padding: 3px 0;
            font-size: 9px;
        }
        
        .meta-info td:first-child {
            width: 120px;
            font-weight: bold;
            color: #374151;
        }
        
        .statistics {
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .stat-card {
            display: table-cell;
            width: 20%;
            padding: 10px;
            text-align: center;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
        }
        
        .stat-card .label {
            font-size: 8px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .stat-card .value {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .stat-card .sub-value {
            font-size: 8px;
            color: #9ca3af;
            margin-top: 3px;
        }
        
        .roi-distribution {
            margin-bottom: 20px;
        }
        
        .roi-distribution h3 {
            font-size: 12px;
            margin-bottom: 10px;
            color: #1f2937;
        }
        
        .roi-grid {
            display: table;
            width: 100%;
        }
        
        .roi-item {
            display: table-cell;
            width: 20%;
            padding: 8px;
            text-align: center;
            border: 1px solid #e5e7eb;
        }
        
        .roi-item.excellent { background-color: #d1fae5; }
        .roi-item.very-good { background-color: #ffe0ee; }
        .roi-item.acceptable { background-color: #fef3c7; }
        .roi-item.marginal { background-color: #fed7aa; }
        .roi-item.poor { background-color: #fee2e2; }
        
        .roi-item .count {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .roi-item .category {
            font-size: 8px;
            color: #4b5563;
        }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        table.data-table thead {
            background-color: #f3f4f6;
        }
        
        table.data-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
            color: #374151;
            border: 1px solid #d1d5db;
            text-transform: uppercase;
        }
        
        table.data-table td {
            padding: 6px 5px;
            font-size: 8px;
            border: 1px solid #e5e7eb;
        }
        
        table.data-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }
        
        .badge.feasible {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge.not-feasible {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge.category {
            background-color: #ffe0ee;
            color: #f0197d;
        }
        
        .roi-excellent { color: #059669; font-weight: bold; }
        .roi-good { color: #f0197d; font-weight: bold; }
        .roi-acceptable { color: #d97706; font-weight: bold; }
        .roi-poor { color: #dc2626; font-weight: bold; }
        
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            font-size: 8px;
            color: #6b7280;
        }
        
        .summary {
            margin-top: 15px;
            background-color: #f9fafb;
            padding: 10px;
            border-radius: 5px;
        }
        
        .summary table {
            width: 100%;
        }
        
        .summary td {
            padding: 5px 0;
            font-size: 9px;
        }
        
        .summary td:first-child {
            font-weight: bold;
            color: #374151;
        }
        
        .summary td:last-child {
            text-align: right;
            color: #1f2937;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN ANALISIS INVESTASI ASET</h1>
        <p>Periode {{ isset($filters['start_date']) ? date('d/m/Y', strtotime($filters['start_date'])) : 'Semua' }} - {{ isset($filters['end_date']) ? date('d/m/Y', strtotime($filters['end_date'])) : 'Semua' }}</p>
    </div>

    <!-- Meta Information -->
    <div class="meta-info">
        <table>
            <tr>
                <td>Tanggal Laporan</td>
                <td>: {{ $generated_at->format('d F Y, H:i:s') }}</td>
            </tr>
            <tr>
                <td>Total Analisis</td>
                <td>: {{ $statistics['total_analyses'] }} data</td>
            </tr>
            @if(isset($filters['category_id']))
            <tr>
                <td>Filter Kategori</td>
                <td>: {{ $filters['category_id'] }}</td>
            </tr>
            @endif
            @if(isset($filters['feasibility']))
            <tr>
                <td>Filter Kelayakan</td>
                <td>: {{ $filters['feasibility'] == '1' ? 'Layak' : 'Tidak Layak' }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Statistics Overview -->
    <div class="statistics">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Analisis</div>
                <div class="value">{{ $statistics['total_analyses'] }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Layak</div>
                <div class="value" style="color: #059669;">{{ $statistics['feasible_count'] }}</div>
                <div class="sub-value">{{ $statistics['total_analyses'] > 0 ? number_format(($statistics['feasible_count'] / $statistics['total_analyses']) * 100, 1) : 0 }}%</div>
            </div>
            <div class="stat-card">
                <div class="label">Tidak Layak</div>
                <div class="value" style="color: #dc2626;">{{ $statistics['not_feasible_count'] }}</div>
                <div class="sub-value">{{ $statistics['total_analyses'] > 0 ? number_format(($statistics['not_feasible_count'] / $statistics['total_analyses']) * 100, 1) : 0 }}%</div>
            </div>
            <div class="stat-card">
                <div class="label">Rata-rata ROI (Masa Pakai)</div>
                <div class="value" style="color: #f0197d;">{{ number_format($statistics['avg_roi_total'], 2) }}%</div>
            </div>
            <div class="stat-card">
                <div class="label">Rata-rata ROI (Tahunan)</div>
                <div class="value" style="color: #db2777;">{{ number_format($statistics['avg_roi_tahunan'], 2) }}%</div>
            </div>
            <div class="stat-card">
                <div class="label">Rata-rata PBP</div>
                <div class="value" style="color: #f0197d;">{{ $statistics['avg_pbp'] }}</div>
                <div class="sub-value">rata-rata balik modal</div>
            </div>
            <div class="stat-card">
                <div class="label">Rata-rata BCR</div>
                <div class="value" style="color: #0284c7;">{{ number_format($statistics['avg_bcr'] ?? 0, 2) }}</div>
                <div class="sub-value">per analisis</div>
            </div>
        </div>
    </div>

    <!-- ROI Distribution -->
    <div class="roi-distribution">
        <h3>Distribusi Kategori ROI</h3>
        <div class="roi-grid">
            <div class="roi-item excellent">
                <div class="count">{{ $statistics['roi_categories']['excellent'] }}</div>
                <div class="category">Sangat Baik<br>(≥30%)</div>
            </div>
            <div class="roi-item very-good">
                <div class="count">{{ $statistics['roi_categories']['very_good'] }}</div>
                <div class="category">Baik Sekali<br>(20-29%)</div>
            </div>
            <div class="roi-item acceptable">
                <div class="count">{{ $statistics['roi_categories']['acceptable'] }}</div>
                <div class="category">Layak<br>(10-19%)</div>
            </div>
            <div class="roi-item marginal">
                <div class="count">{{ $statistics['roi_categories']['marginal'] }}</div>
                <div class="category">Rendah<br>(0-9%)</div>
            </div>
            <div class="roi-item poor">
                <div class="count">{{ $statistics['roi_categories']['poor'] }}</div>
                <div class="category">Negatif<br>(<0%)</div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 13%;">Nama Aset</th>
                <th style="width: 10%;">Kategori</th>
                <th style="width: 12%;">Pengaju</th>
                <th style="width: 12%;">Harga</th>
                <th style="width: 6%;">UE</th>
                <th style="width: 12%;">ROI (Masa Pakai / Tahunan)</th>
                <th style="width: 7%;">PBP</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 7%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($analyses as $index => $analysis)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $analysis->assetRequest->request_code ?? '-' }}</td>
                <td>{{ $analysis->assetRequest->asset_name ?? '-' }}</td>
                <td>
                    <span class="badge category">{{ $analysis->assetRequest->category->name ?? '-' }}</span>
                </td>
                <td>{{ $analysis->assetRequest->staff->name ?? '-' }}</td>
                <td style="text-align: right;">Rp {{ number_format($analysis->assetRequest->estimated_price ?? 0, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ $analysis->economic_life ?? 0 }} th</td>
                <td style="text-align: left; padding: 4px;">
                    <div style="font-weight: bold; color: {{ $analysis->roi_total >= 10 ? '#059669' : '#dc2626' }};">
                        {{ number_format($analysis->roi_total, 2) }}% <span style="font-size: 6px; font-weight: normal; color: #6b7280;">Masa Pakai</span>
                    </div>
                    <div style="color: {{ $analysis->roi_tahunan >= 10 ? '#db2777' : '#dc2626' }}; font-size: 7.5px; margin-top: 1px;">
                        {{ number_format($analysis->roi_tahunan, 2) }}% <span style="font-size: 6px; font-weight: normal; color: #6b7280;">Tahunan</span>
                    </div>
                </td>
                <td style="text-align: right;">@php $pbpPdfY=(int)floor($analysis->payback_period); $pbpPdfM=(int)round(($analysis->payback_period-$pbpPdfY)*12); if($pbpPdfM>=12){$pbpPdfY++;$pbpPdfM=0;} @endphp{{ $pbpPdfY . 'T' . ($pbpPdfM > 0 ? ' ' . $pbpPdfM . 'B' : '') }}</td>
                <td style="text-align: center;">
                    @if($analysis->is_feasible)
                        <span class="badge feasible">LAYAK</span>
                    @else
                        <span class="badge not-feasible">TIDAK</span>
                    @endif
                </td>
                <td style="text-align: center;">{{ $analysis->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary -->
    <div class="summary">
        <table>
            <tr>
                <td style="width: 70%;">Total Data Analisis</td>
                <td>{{ $analyses->count() }} data</td>
            </tr>
            <tr>
                <td>Total Estimasi Investasi</td>
                <td>Rp {{ number_format($statistics['total_investment'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Persentase Kelayakan</td>
                <td>
                    {{ $statistics['total_analyses'] > 0 ? number_format(($statistics['feasible_count'] / $statistics['total_analyses']) * 100, 2) : 0 }}% 
                    ({{ $statistics['feasible_count'] }} dari {{ $statistics['total_analyses'] }})
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem Manajemen Aset</p>
        <p>Dicetak pada: {{ $generated_at->format('d F Y, H:i:s') }} WIB</p>
    </div>
</body>
</html>