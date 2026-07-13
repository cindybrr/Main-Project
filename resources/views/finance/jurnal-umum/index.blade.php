@extends('layouts.app')

@section('title', 'Jurnal Umum - Asset Management')
@section('page-title', 'Jurnal Umum')

@section('styles')
<style>
    .btn-excel {
        padding: 9px 20px;
        background: linear-gradient(135deg, #166534, #15803d);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-excel:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(22,101,52,0.4);
        color: white;
    }

    /* ─── Print Button ────────────────────────────────────── */
    .btn-print {
        padding: 9px 20px;
        background: var(--text-primary);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-print:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(200,0,94,0.35);
        color: white;
    }

    /* ─── Print Styles ────────────────────────────────────── */
    @media print {
        .sidebar, .topbar, .filter-card, .btn-print,
        .page-header-actions, .no-print {
            display: none !important;
        }

        body { background: white !important; font-family: 'Arial', sans-serif; font-size: 10pt; color: var(--text-primary); }
        .main-content { margin-left: 0 !important; }
        .content-area { padding: 0 !important; }
        .app-container { display: block !important; }

        .print-header { display: block !important; }

        .summary-row {
            display: flex !important;
            gap: 10px !important;
            margin-bottom: 14px !important;
        }
        .summary-card {
            flex: 1;
            padding: 10px 14px !important;
            box-shadow: none !important;
            border: 1px solid var(--border) !important;
            border-left: 3px solid !important;
        }
        .summary-value { font-size: 14px !important; }

        .table-card {
            box-shadow: none !important;
            border: 1px solid var(--border) !important;
        }
        .table-card-header {
            padding: 10px 14px !important;
            background: var(--bg-card) !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        thead th {
            background: linear-gradient(135deg, var(--pink-600), #c8005e) !important;
            color: white !important;
            font-size: 10pt !important;
            padding: 8px 12px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        tbody td { padding: 7px 12px !important; font-size: 9.5pt !important; }
        tfoot td {
            background: var(--bg-card) !important;
            font-size: 10pt !important;
            padding: 8px 12px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        tr { page-break-inside: avoid; }
        .ref-badge {
            background: transparent !important;
            color: var(--pink-600) !important;
            border: 1px solid var(--pink-600) !important;
            font-size: 9pt !important;
            padding: 1px 6px !important;
        }

        @page {
            size: A4 landscape;
            margin: 12mm 14mm;
        }
    }

    /* ─── Print Header ────────────────────────────────────── */
    .print-header {
        display: none;
        margin-bottom: 18px;
    }
    .print-header .ph-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border)-600);
        margin-bottom: 4px;
    }
    .print-header .ph-company {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .print-header .ph-logo {
        width: 36px;
        height: 36px;
        background: var(--pink-600);
        border-radius: var(--r-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: -0.5px;
        flex-shrink: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .print-header .ph-company-name {
        font-size: 16pt;
        font-weight: 900;
        color: var(--pink-600);
        line-height: 1;
        margin: 0;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .print-header .ph-company-sub {
        font-size: 8pt;
        color: var(--text-muted);
        margin: 2px 0 0;
    }
    .print-header .ph-doc {
        text-align: right;
    }
    .print-header .ph-doc-title {
        font-size: 13pt;
        font-weight: 800;
        color: var(--pink-600);
        margin: 0 0 3px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .print-header .ph-doc-meta {
        font-size: 8.5pt;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
    }
    .print-header .ph-accent {
        height: 3px;
        background: var(--pink-600);
        border-radius: 0 0 2px 2px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .filter-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px 25px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }

    .filter-card form {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-group label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-group select {
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-primary);
        background: var(--bg-card);
        min-width: 140px;
        cursor: pointer;
    }

    .filter-group select:focus {
        outline: none;
        border-color: #ff6fab;
        background: var(--bg-card);
    }

    .btn-filter {
        padding: 9px 20px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-filter:hover {
        background: var(--secondary-color);
    }

    .summary-row {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .summary-card {
        flex: 1;
        min-width: 200px;
        background: var(--bg-card);
        border-radius: var(--r-md);
        padding: 18px 22px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid;
    }

    .summary-card.debit  { border-left-color: #ff6fab; }
    .summary-card.kredit { border-left-color: #10b981; }
    .summary-card.balance { border-left-color: #f59e0b; }

    .summary-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .summary-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .table-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .table-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .table-card-header i {
        color: var(--primary-color);
        font-size: 18px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead th {
        background: linear-gradient(135deg, var(--pink-600), #c8005e);
        color: white;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
        border-bottom: 2px solid var(--pink-600);
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    thead th.text-right { text-align: right; }

    tbody td {
        padding: 13px 16px;
        font-size: 14px;
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-light);
        vertical-align: middle;
    }

    tbody td.text-right { text-align: right; }

    tbody tr:hover { background-color: #fafafa; }

    .ref-badge {
        display: inline-block;
        padding: 3px 10px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        font-family: monospace;
    }

    .akun-debit  { color: var(--text-secondary); font-weight: 500; }
    .akun-kredit { color: #065f46; font-weight: 500; padding-left: 24px; }

    .amount-debit  { color: var(--text-secondary); font-weight: 600; }
    .amount-kredit { color: #065f46; font-weight: 600; }

    tfoot td {
        padding: 14px 16px;
        font-weight: 700;
        font-size: 14px;
        background: var(--bg-card);
        border-top: 2px solid var(--pink-100);
    }

    tfoot td.text-right { text-align: right; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        display: block;
    }

    .empty-state p {
        font-size: 15px;
    }
</style>
@endsection

@section('content')

{{-- Print Header (hanya muncul saat cetak) --}}
<div class="print-header">
    <div class="ph-top">
        <div class="ph-company">
            <div class="ph-logo">HP</div>
            <div>
                <p class="ph-company-name">PT Sistem Pengembang Manajemen</p>
                <p class="ph-company-sub">Asset Submission, Evaluation,
Tracking & Reporting App</p>
            </div>
        </div>
        <div class="ph-doc">
            <p class="ph-doc-title">Jurnal Umum</p>
            <p class="ph-doc-meta">
                Periode: {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}<br>
                Dicetak: {{ now()->format('d M Y, H:i') }} WIB &nbsp;&bull;&nbsp; {{ auth()->user()->name }}
            </p>
        </div>
    </div>
    <div class="ph-accent"></div>
</div>

{{-- Page Header --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;" class="no-print">
    <div>
        <h3 style="font-weight:700; margin-bottom:4px; color:var(--text-primary);">Jurnal Umum</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Periode: {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <a href="{{ route('finance.jurnal-umum.export-excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="btn-excel">
            <i class="fas fa-file-excel"></i> Ekspor Excel
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> Cetak PDF
        </button>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('finance.jurnal-umum.index') }}">
        <div class="filter-group">
            <label>Bulan</label>
            <select name="bulan">
                @foreach($bulanList as $b)
                    <option value="{{ $b['value'] }}" {{ $bulan == $b['value'] ? 'selected' : '' }}>
                        {{ $b['label'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Tahun</label>
            <select name="tahun">
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="fas fa-filter"></i> Tampilkan
        </button>
    </form>
</div>

{{-- Summary --}}
<div class="summary-row">
    <div class="summary-card debit">
        <div class="summary-label">Total Debit</div>
        <div class="summary-value">Rp {{ number_format($totalDebit, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card kredit">
        <div class="summary-label">Total Kredit</div>
        <div class="summary-value">Rp {{ number_format($totalKredit, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card balance">
        <div class="summary-label">Selisih</div>
        <div class="summary-value">Rp {{ number_format(abs($totalDebit - $totalKredit), 0, ',', '.') }}</div>
        @if($totalDebit == $totalKredit)
            <div style="margin-top:6px;">
                <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;
                             background:#ecfdf5;color:#059669;border-radius:99px;
                             font-size:11px;font-weight:700;border:1px solid #a7f3d0;">
                    <i class="fas fa-check-circle"></i> Balance
                </span>
            </div>
        @else
            <div style="margin-top:6px;">
                <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;
                             background:#fff1f2;color:#dc2626;border-radius:99px;
                             font-size:11px;font-weight:700;border:1px solid #fecaca;">
                    <i class="fas fa-exclamation-circle"></i> Tidak Balance
                </span>
            </div>
        @endif
    </div>
</div>

{{-- Tabel Jurnal --}}
<div class="table-card">
    <div class="table-card-header">
        <i class="fas fa-book"></i>
        <h5>Jurnal Umum &mdash; Periode {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }} {{ $tahun }}</h5>
    </div>

    @if($jurnalEntries->isEmpty())
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <p>Tidak ada transaksi pada periode ini.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width:90px;">Tanggal</th>
                    <th style="width:100px;">Kode Akun</th>
                    <th style="width:280px;">Keterangan</th>
                    <th style="width:110px;white-space:nowrap;">Reff</th>
                    <th class="text-right" style="width:150px;">Debit (Rp)</th>
                    <th class="text-right" style="width:150px;">Kredit (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurnalEntries as $entry)
                <tr>
                    {{-- Tanggal — hanya tampil di baris pertama entry (rowspan) --}}
                    @if($entry['is_first_line'])
                    <td rowspan="{{ $entry['rowspan'] }}"
                        style="white-space:nowrap;color:var(--text-secondary);font-size:13px;
                               vertical-align:top;padding-top:14px;border-right:1px solid var(--border-light);">
                        {{ \Carbon\Carbon::parse($entry['tanggal'])->format('d/m/Y') }}
                    </td>
                    @endif

                    {{-- Kode Akun --}}
                    <td>
                        <span style="font-family:monospace; font-weight:700; font-size:13px;
                            color:{{ $entry['posisi'] === 'debit' ? '#f0197d' : '#065f46' }};">
                            {{ $entry['no_akun'] }}
                        </span>
                    </td>

                    {{-- Keterangan (nama akun + sumber transaksi) --}}
                    <td style="max-width:280px;">
                        {{-- Nama akun dengan indent kredit --}}
                        <span class="{{ $entry['posisi'] === 'kredit' ? 'akun-kredit' : 'akun-debit' }}"
                              style="display:block;font-weight:600;font-size:13px;">
                            {{ $entry['nama_akun'] }}
                        </span>
                        {{-- Keterangan sumber transaksi --}}
                        @if(!empty($entry['keterangan']))
                            <span style="display:block;font-size:11.5px;color:var(--text-muted);
                                         margin-top:2px;white-space:nowrap;overflow:hidden;
                                         text-overflow:ellipsis;max-width:260px;"
                                  title="{{ $entry['keterangan'] }}">
                                {{ $entry['keterangan'] }}
                            </span>
                        @endif
                    </td>

                    {{-- Reff --}}
                    <td style="white-space:nowrap;">
                        <span class="ref-badge">{{ $entry['no_ref'] }}</span>
                    </td>

                    {{-- Debit --}}
                    <td class="text-right">
                        @if($entry['debit'] > 0)
                            <span class="amount-debit">{{ number_format($entry['debit'], 0, ',', '.') }}</span>
                        @else
                            <span style="color:var(--pink-200)">—</span>
                        @endif
                    </td>

                    {{-- Kredit --}}
                    <td class="text-right">
                        @if($entry['kredit'] > 0)
                            <span class="amount-kredit">{{ number_format($entry['kredit'], 0, ',', '.') }}</span>
                        @else
                            <span style="color:var(--pink-200)">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4"><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalDebit, 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalKredit, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    @endif
</div>

@endsection
