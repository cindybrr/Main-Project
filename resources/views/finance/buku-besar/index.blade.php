@extends('layouts.app')

@section('title', 'Buku Besar - Asset Management')
@section('page-title', 'Buku Besar')

@section('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   BUKU BESAR — Styles
═══════════════════════════════════════════════════════════ */

/* ── Action Buttons ──────────────────────────────────────── */
.btn-excel {
    padding: 9px 18px;
    background: linear-gradient(135deg,#166534,#15803d);
    color: white; border: none; border-radius: var(--r-md);
    font-size: 13px; font-weight: 600; cursor: pointer;
    display: inline-flex; align-items: center; gap: 7px;
    transition: all 0.2s; text-decoration: none;
}
.btn-excel:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(22,101,52,.45); color: white; }

.btn-print {
    padding: 9px 18px;
    background: var(--text-primary);
    color: white; border: none; border-radius: var(--r-md);
    font-size: 13px; font-weight: 600; cursor: pointer;
    display: inline-flex; align-items: center; gap: 7px;
    transition: all 0.2s; text-decoration: none;
}
.btn-print:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,0,0,.3); color: white; }

/* ── Filter Card ─────────────────────────────────────────── */
.filter-card {
    background: var(--bg-card);
    border-radius: var(--r-lg);
    padding: 18px 24px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 22px;
    border: 1px solid var(--border-light);
}
.filter-card form { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; }
.filter-group { display: flex; flex-direction: column; gap: 5px; }
.filter-group label {
    font-size: 11px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .6px;
}
.filter-group select {
    padding: 8px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    font-size: 13.5px; color: var(--text-primary);
    background: var(--bg-card); min-width: 160px; cursor: pointer;
    transition: border-color .15s;
}
.filter-group select:focus { outline: none; border-color: var(--pink-600); }
.btn-filter {
    padding: 9px 20px;
    background: var(--pink-600); color: white;
    border: none; border-radius: var(--r-md);
    font-size: 13.5px; font-weight: 600; cursor: pointer;
    transition: background .2s;
    display: inline-flex; align-items: center; gap: 7px;
}
.btn-filter:hover { background: var(--secondary-color); }

/* ── Akun Info Card ──────────────────────────────────────── */
.akun-card {
    background: var(--bg-card);
    border-radius: var(--r-lg);
    padding: 18px 22px;
    margin-bottom: 22px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
    display: flex; align-items: center; gap: 18px;
    border-left: 4px solid var(--pink-600);
}
.akun-card-icon {
    width: 50px; height: 50px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--pink-600), #ff91c0);
    border-radius: var(--r-lg);
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 20px;
    box-shadow: 0 4px 12px rgba(200,0,94,.3);
}
.akun-card-body { flex: 1; }
.akun-card-body h4 { font-size: 17px; font-weight: 700; color: var(--text-primary); margin: 0 0 3px; }
.akun-card-body p  { font-size: 13px; color: var(--text-muted); margin: 0; }
.akun-card-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px;
    background: rgba(200,0,94,.08);
    color: var(--pink-600);
    border: 1px solid rgba(200,0,94,.2);
    border-radius: 99px;
    font-size: 12px; font-weight: 700;
    white-space: nowrap;
}

/* ── Summary Cards ───────────────────────────────────────── */
.summary-row { display: flex; gap: 14px; margin-bottom: 22px; flex-wrap: wrap; }
.summary-card {
    flex: 1; min-width: 180px;
    background: var(--bg-card);
    border-radius: var(--r-lg);
    padding: 18px 20px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
    display: flex; align-items: center; gap: 14px;
    transition: box-shadow .2s;
}
.summary-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); }
.summary-icon {
    width: 44px; height: 44px; flex-shrink: 0;
    border-radius: var(--r-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.summary-card.debit  .summary-icon { background: rgba(255,111,171,.12); color: var(--pink-600); }
.summary-card.kredit .summary-icon { background: rgba(16,185,129,.12);  color: #059669; }
.summary-card.saldo  .summary-icon { background: rgba(245,158,11,.12);  color: #d97706; }
.summary-body {}
.summary-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text-muted); margin-bottom: 4px; }
.summary-value { font-size: 18px; font-weight: 800; color: var(--text-primary); line-height: 1.2; }
.summary-badge {
    display: inline-block; margin-top: 4px;
    padding: 1px 8px; border-radius: 99px;
    font-size: 11px; font-weight: 700;
}
.badge-debit  { background: rgba(255,111,171,.1); color: var(--pink-600); border: 1px solid rgba(200,0,94,.15); }
.badge-kredit { background: rgba(16,185,129,.1);  color: #059669;         border: 1px solid rgba(16,185,129,.2); }

/* ── Table Card ──────────────────────────────────────────── */
.table-card {
    background: var(--bg-card);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
    overflow: hidden;
}
.table-card-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border-light);
    display: flex; align-items: center; justify-content: space-between;
    background: var(--bg-card);
}
.table-card-header-left { display: flex; align-items: center; gap: 10px; }
.table-card-header-left i { color: var(--primary-color); font-size: 17px; }
.table-card-header-left h5 { font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; }
.table-card-header-right { font-size: 12.5px; color: var(--text-muted); }

/* ── Buku Besar Table ────────────────────────────────────── */
.bb-table { width: 100%; border-collapse: collapse; }

/* Header */
.bb-table thead tr th {
    background: linear-gradient(135deg, var(--pink-600), #c8005e);
    color: white;
    padding: 11px 16px;
    font-size: 11.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px;
    text-align: left;
    border-bottom: 2px solid var(--pink-600);
    white-space: nowrap;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.bb-table thead tr.header-top th.saldo-group {
    text-align: center;
    background: linear-gradient(135deg, #d946a6, var(--pink-600));
    border-bottom: 1px solid var(--border);
    border-left: 1px solid rgba(255,255,255,.2);
    color: white;
    letter-spacing: .8px;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.bb-table thead tr.header-sub th {
    background: linear-gradient(135deg, var(--pink-600), #a8004e);
    text-align: right;
    border-bottom: 2px solid var(--pink-600);
    border-left: 1px solid rgba(255,255,255,.2);
    color: white;
    font-size: 11px;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.bb-table thead tr.header-sub th:first-child { border-left: none; }

/* Month separator row */
.bb-table tbody tr.month-row td {
    padding: 10px 16px;
    background: linear-gradient(90deg, rgba(200,0,94,.06) 0%, transparent 100%);
    border-top: 1px solid var(--border-light);
    border-bottom: 1px solid var(--border-light);
}
.month-pill {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 3px 12px;
    background: rgba(200,0,94,.1);
    color: var(--pink-600);
    border-radius: 99px;
    font-size: 12px; font-weight: 800;
    border: 1px solid rgba(200,0,94,.2);
    text-transform: uppercase; letter-spacing: .4px;
}

/* Saldo Awal row */
.bb-table tbody tr.saldo-awal-row td {
    padding: 10px 16px;
    background: rgba(245,158,11,.04);
    font-size: 13px; font-style: italic;
    color: var(--text-secondary);
    border-bottom: 1px dashed var(--border-light);
}

/* Data rows */
.bb-table tbody tr.data-row td {
    padding: 12px 16px;
    font-size: 13.5px;
    color: var(--text-primary);
    border-bottom: 1px solid var(--border-light);
    vertical-align: middle;
    transition: background .12s;
}
.bb-table tbody tr.data-row:nth-child(even) { background: rgba(0,0,0,.015); }
.bb-table tbody tr.data-row:hover td { background: rgba(200,0,94,.03) !important; }

/* Footer */
.bb-table tfoot tr td {
    padding: 13px 16px;
    font-size: 13.5px; font-weight: 700;
    color: var(--text-primary);
    background: var(--bg-page);
    border-top: 2px solid var(--pink-600);
}

/* Utilities */
.text-right  { text-align: right !important; }
.text-center { text-align: center !important; }

.ref-badge {
    display: inline-block; padding: 3px 10px;
    background: var(--bg-page);
    color: var(--text-secondary);
    border-radius: 99px;
    font-size: 11.5px; font-weight: 700; font-family: monospace;
    white-space: nowrap;
    border: 1px solid var(--border);
}

.amount-debit  { color: var(--text-secondary); font-weight: 600; }
.amount-kredit { color: #059669; font-weight: 600; }
.saldo-debit   { color: var(--text-secondary); font-weight: 700; }
.saldo-kredit  { color: #059669; font-weight: 700; }
.dash          { color: var(--border); }

/* Empty state */
.empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
.empty-state i { font-size: 44px; margin-bottom: 14px; display: block; opacity: .4; }
.empty-state p { font-size: 15px; }

/* ── Print ───────────────────────────────────────────────── */
.print-header { display: none; margin-bottom: 18px; }
.print-header .ph-top {
    display: flex; justify-content: space-between; align-items: flex-start;
    padding-bottom: 10px; border-bottom: 2px solid var(--pink-600); margin-bottom: 8px;
}
.print-header .ph-logo {
    width: 36px; height: 36px; background: var(--pink-600); border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 13px; font-weight: 900;
    -webkit-print-color-adjust: exact; print-color-adjust: exact;
}
.print-header .ph-company { display: flex; align-items: center; gap: 10px; }
.print-header .ph-company-name { font-size: 15pt; font-weight: 900; color: var(--pink-600); line-height: 1; margin: 0; }
.print-header .ph-company-sub  { font-size: 8pt; color: #666; margin: 2px 0 0; }
.print-header .ph-doc          { text-align: right; }
.print-header .ph-doc-title    { font-size: 13pt; font-weight: 800; color: var(--text-primary); margin: 0 0 3px; text-transform: uppercase; }
.print-header .ph-doc-meta     { font-size: 8.5pt; color: #555; line-height: 1.6; margin: 0; }

/* Print only - All accounts view */
.print-all-accounts { display: none; }
.print-account-block {
    margin-bottom: 20px;
    page-break-inside: avoid;
}
.print-account-header {
    background: #1e3a5f;
    color: white;
    padding: 8px 12px;
    font-size: 10pt;
    font-weight: 700;
    border-radius: 4px 4px 0 0;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.print-account-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}
.print-account-table thead th {
    background: #f1f5f9;
    color: #1e293b;
    padding: 6px 8px;
    font-size: 8pt;
    font-weight: 700;
    text-transform: uppercase;
    border: 1px solid #cbd5e1;
    text-align: left;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.print-account-table thead th.text-right { text-align: right; }
.print-account-table tbody td {
    padding: 4px 8px;
    font-size: 8pt;
    border: 1px solid #e2e8f0;
}
.print-account-table tbody td.text-right { text-align: right; }
.print-saldo-awal-row {
    background: #fef3c7 !important;
    font-style: italic;
    color: #92400e;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

@media print {
    .sidebar, .topbar, .filter-card, .btn-print, .btn-excel,
    .summary-row, .akun-card, .table-card-header, .no-print, .table-card { display: none !important; }
    body { background: white !important; font-size: 9pt; }
    .main-content  { margin-left: 0 !important; }
    .content-area  { padding: 0 !important; }
    .app-container { display: block !important; }
    .print-header  { display: block !important; }
    .print-all-accounts { display: block !important; }
    tr { page-break-inside: avoid; }
    @page { size: A4 landscape; margin: 12mm 14mm; }
}
</style>
@endsection

@section('content')

{{-- ── Print Header ─────────────────────────────────────── --}}
<div class="print-header">
    <div class="ph-top">
        <div class="ph-company">
            <div class="ph-logo">BB</div>
            <div>
                <p class="ph-company-name">PT Sistem Pengembang Manajemen</p>
                <p class="ph-company-sub">Asset Submission, Evaluation, Tracking &amp; Reporting App</p>
            </div>
        </div>
        <div class="ph-doc">
            <p class="ph-doc-title">Buku Besar</p>
            <p class="ph-doc-meta">
                Periode: {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}<br>
                Dicetak: {{ now()->format('d M Y, H:i') }} WIB &nbsp;&bull;&nbsp; {{ auth()->user()->name }}
            </p>
        </div>
    </div>
</div>

{{-- ── Print: All Accounts View ────────────────────────── --}}
<div class="print-all-accounts">
    @if(!empty($allAccountsData))
        @foreach($allAccountsData as $accountData)
            <div class="print-account-block">
                <div class="print-account-header">
                    Akun {{ $accountData['akun_kode'] }} | {{ $accountData['akun_nama'] }}
                </div>
                <table class="print-account-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Tanggal</th>
                            <th>Keterangan</th>
                            <th class="text-right" style="width: 110px;">Debit</th>
                            <th class="text-right" style="width: 110px;">Kredit</th>
                            <th class="text-right" style="width: 110px;">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Saldo Awal --}}
                        <tr class="print-saldo-awal-row">
                            <td>—</td>
                            <td>Saldo Awal</td>
                            <td class="text-right">—</td>
                            <td class="text-right">—</td>
                            <td class="text-right">{{ number_format(abs($accountData['saldo_awal']), 0, ',', '.') }}</td>
                        </tr>
                        {{-- Transactions --}}
                        @foreach($accountData['entries'] as $entry)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($entry['tanggal'])->format('d/m/Y') }}</td>
                                <td>{{ $entry['keterangan'] }}</td>
                                <td class="text-right">{{ $entry['debit'] > 0 ? number_format($entry['debit'], 0, ',', '.') : '—' }}</td>
                                <td class="text-right">{{ $entry['kredit'] > 0 ? number_format($entry['kredit'], 0, ',', '.') : '—' }}</td>
                                <td class="text-right">{{ number_format(abs($entry['saldo']), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @else
        <p style="text-align: center; padding: 40px 20px; color: #64748b;">
            Tidak ada transaksi untuk periode ini.
        </p>
    @endif
</div>

{{-- ── Page Header ──────────────────────────────────────── --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;" class="no-print">
    <div>
        <h3 style="font-weight:800;margin-bottom:3px;color:var(--text-primary);font-size:22px;">
            <i class="fas fa-book-open" style="color:var(--pink-600);margin-right:8px;font-size:18px;"></i>Buku Besar
        </h3>
        <p style="color:var(--text-muted);margin:0;font-size:13.5px;">
            <span style="font-weight:600;color:var(--text-secondary);">{{ $akunKode }}</span>
            &mdash; {{ $akunNama }}
            &nbsp;<span style="color:var(--border);">|</span>&nbsp;
            {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}
        </p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <a href="{{ route('finance.buku-besar.export-excel', ['akun'=>$akunKode,'bulan'=>$bulan,'tahun'=>$tahun]) }}"
           class="btn-excel">
            <i class="fas fa-file-excel"></i> Ekspor Excel
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> Cetak PDF
        </button>
    </div>
</div>

{{-- ── Filter ───────────────────────────────────────────── --}}
<div class="filter-card no-print">
    <form method="GET" action="{{ route('finance.buku-besar.index') }}">
        <div class="filter-group">
            <label><i class="fas fa-hashtag" style="margin-right:4px;"></i>Akun</label>
            <select name="akun">
                @foreach($akunList as $kode => $nama)
                    <option value="{{ $kode }}" {{ $akunKode === $kode ? 'selected' : '' }}>
                        {{ $kode }} &mdash; {{ $nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label><i class="fas fa-calendar" style="margin-right:4px;"></i>Bulan</label>
            <select name="bulan">
                @foreach($bulanList as $b)
                    <option value="{{ $b['value'] }}" {{ $bulan == $b['value'] ? 'selected' : '' }}>
                        {{ $b['label'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label><i class="fas fa-calendar-alt" style="margin-right:4px;"></i>Tahun</label>
            <select name="tahun">
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i> Tampilkan
        </button>
    </form>
</div>

{{-- ── Akun Info Card ───────────────────────────────────── --}}
<div class="akun-card no-print">
    <div class="akun-card-icon">
        <i class="fas fa-book-open"></i>
    </div>
    <div class="akun-card-body">
        <h4>{{ $akunKode }} &mdash; {{ $akunNama }}</h4>
        <p>Periode: {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}</p>
    </div>
    <div>
        <span class="akun-card-badge">
            <i class="fas fa-circle" style="font-size:7px;"></i>
            {{ count($entries) }} Transaksi
        </span>
    </div>
</div>

{{-- ── Summary Cards ────────────────────────────────────── --}}
<div class="summary-row no-print">
    <div class="summary-card debit">
        <div class="summary-icon"><i class="fas fa-arrow-up"></i></div>
        <div class="summary-body">
            <div class="summary-label">Total Debit</div>
            <div class="summary-value">Rp {{ number_format($totalDebit, 0, ',', '.') }}</div>
            <span class="summary-badge badge-debit">Debit</span>
        </div>
    </div>
    <div class="summary-card kredit">
        <div class="summary-icon"><i class="fas fa-arrow-down"></i></div>
        <div class="summary-body">
            <div class="summary-label">Total Kredit</div>
            <div class="summary-value">Rp {{ number_format($totalKredit, 0, ',', '.') }}</div>
            <span class="summary-badge badge-kredit">Kredit</span>
        </div>
    </div>
    <div class="summary-card saldo">
        <div class="summary-icon" style="background:rgba(245,158,11,.12);color:#d97706;">
            <i class="fas fa-balance-scale"></i>
        </div>
        <div class="summary-body">
            <div class="summary-label">Total Balance</div>
            <div class="summary-value">Rp {{ number_format(abs($saldoAkhir), 0, ',', '.') }}</div>
            @if($saldoAkhir >= 0)
                <span class="summary-badge badge-debit">Posisi Debit</span>
            @else
                <span class="summary-badge badge-kredit">Posisi Kredit</span>
            @endif
        </div>
    </div>
</div>

{{-- ── Tabel Buku Besar ─────────────────────────────────── --}}
<div class="table-card">
    <div class="table-card-header no-print">
        <div class="table-card-header-left">
            <i class="fas fa-table"></i>
            <h5>{{ $akunKode }} &mdash; {{ $akunNama }}</h5>
        </div>
        <div class="table-card-header-right">
            <i class="fas fa-calendar-alt" style="margin-right:5px;"></i>
            {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}
        </div>
    </div>

    @if(empty($entries))
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <p>Tidak ada transaksi pada akun ini untuk periode yang dipilih.</p>
        </div>
    @else
        @php
            $grouped = collect($entries)->groupBy(fn($e) =>
                \Carbon\Carbon::parse($e['tanggal'])->format('Y-m')
            );
        @endphp
        <div style="overflow-x:auto;">
        <table class="bb-table">
            <thead>
                <tr class="header-top">
                    <th rowspan="2" style="width:100px;">Tanggal</th>
                    <th rowspan="2">Keterangan</th>
                    <th rowspan="2" style="width:130px;">Ref</th>
                    <th rowspan="2" class="text-right" style="width:160px;">Debit (Rp)</th>
                    <th rowspan="2" class="text-right" style="width:160px;">Kredit (Rp)</th>
                    <th colspan="2" class="saldo-group text-center" style="width:320px;">
                        <i class="fas fa-balance-scale" style="margin-right:5px;font-size:11px;"></i>Saldo
                    </th>
                </tr>
                <tr class="header-sub">
                    <th class="text-right" style="width:160px;">Debit</th>
                    <th class="text-right" style="width:160px;">Kredit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grouped as $yearMonth => $monthEntries)
                    @php
                        $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $yearMonth)
                                            ->translatedFormat('F Y');
                        // Ambil saldo awal bulan ini dari array yang dikirim controller
                        $saldoAwalBulan = $saldoAwalPerBulan[$yearMonth] ?? 0;
                    @endphp

                    {{-- Month row --}}
                    <tr class="month-row">
                        <td colspan="7">
                            <span class="month-pill">
                                <i class="fas fa-calendar-alt" style="font-size:10px;"></i>
                                {{ $monthLabel }}
                            </span>
                        </td>
                    </tr>

                    {{-- Saldo Awal per bulan --}}
                    <tr class="saldo-awal-row">
                        <td style="color:var(--text-muted);font-size:12px;">—</td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:6px;">
                                <i class="fas fa-history" style="font-size:11px;color:#d97706;"></i>
                                Saldo Awal {{ $monthLabel }}
                            </span>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-right">
                            @if($saldoAwalBulan > 0)
                                <span class="saldo-debit">{{ number_format($saldoAwalBulan, 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($saldoAwalBulan < 0)
                                <span class="saldo-kredit">{{ number_format(abs($saldoAwalBulan), 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Data rows --}}
                    @foreach($monthEntries as $entry)
                    <tr class="data-row">
                        <td style="white-space:nowrap;color:var(--text-secondary);font-size:12.5px;">
                            {{ \Carbon\Carbon::parse($entry['tanggal'])->format('d/m/Y') }}
                        </td>
                        <td style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                            title="{{ $entry['keterangan'] }}">
                            {{ $entry['keterangan'] }}
                        </td>
                        <td>
                            <span class="ref-badge">{{ $entry['no_ref'] }}</span>
                        </td>
                        <td class="text-right">
                            @if($entry['debit'] > 0)
                                <span class="amount-debit">{{ number_format($entry['debit'], 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($entry['kredit'] > 0)
                                <span class="amount-kredit">{{ number_format($entry['kredit'], 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($entry['saldo_debit'] > 0)
                                <span class="saldo-debit">{{ number_format($entry['saldo_debit'], 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($entry['saldo_kredit'] > 0)
                                <span class="saldo-kredit">{{ number_format($entry['saldo_kredit'], 0, ',', '.') }}</span>
                            @else
                                <span class="dash">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

@endsection
