@extends('layouts.app')
@section('title','Cost-Benefit Analysis - Finance')
@section('page-title','Cost-Benefit Analysis')

@section('styles')
<style>
/* ─── Base ─────────────────────────────────────────── */
.breadcrumb{background:transparent;padding:0;margin-bottom:20px;display:flex;gap:10px;align-items:center;font-size:14px;}
.breadcrumb-item{color:var(--text-muted);}
.breadcrumb-item a{color:var(--primary-color);text-decoration:none;}
.breadcrumb-item.active{color:var(--text-dark);font-weight:500;}
.breadcrumb-item+.breadcrumb-item::before{content:'/';margin-right:10px;color:var(--pink-200);}

/* ─── Layout ─────────────────────────────────────────── */
.cba-grid{display:grid;grid-template-columns:1fr 340px;gap:20px;}
@media(max-width:992px){.cba-grid{grid-template-columns:1fr;}}

/* ─── Cards ─────────────────────────────────────────── */
.card{background:var(--bg-card);border-radius: var(--r-lg);box-shadow:var(--shadow-sm);margin-bottom:20px;overflow:hidden;}
.card-header{padding:18px 24px;border-bottom:1px solid var(--border);background:var(--bg-card);display:flex;align-items:center;justify-content:space-between;}
.card-header h5{margin:0;font-weight:700;color:var(--text-primary);display:flex;align-items:center;gap:10px;font-size:15px;}
.card-body{padding:24px;}

/* ─── Info Table ─────────────────────────────────────── */
.info-table{width:100%;}
.info-table tr{border-bottom:1px solid var(--border-light);}
.info-table tr:last-child{border-bottom:none;}
.info-table th{padding:10px 0;font-weight:600;color:var(--text-secondary);width:200px;vertical-align:top;font-size:13px;}
.info-table td{padding:10px 0;color:var(--text-primary);font-size:13px;}

/* ─── Category Badge ─────────────────────────────────── */
.cat-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;}
.cat-cloud{background:#e0f2fe;color:#0369a1;}
.cat-pc{background:var(--bg-page);color:var(--pink-600);}
.cat-laptop{background:var(--bg-card);color:var(--pink-600);}
.cat-server{background:#fef3c7;color:#92400e;}
.cat-network{background:#d1fae5;color:#065f46;}
.cat-printer{background:#fee2e2;color:#991b1b;}
.cat-furniture{background:#f0fdf4;color:#14532d;}
.cat-vehicle{background:#fff7ed;color:#c2410c;}
.cat-other{background:var(--bg-card);color:var(--text-secondary);}

/* ─── Section Title ──────────────────────────────────── */
.section-title{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;margin-bottom:14px;display:flex;align-items:center;gap:8px;color:var(--text-secondary);}
.icon-box{width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;background:var(--bg-page);color:var(--pink-600);}

/* ─── Form ───────────────────────────────────────────── */
.form-group{margin-bottom:16px;}
.form-label{display:block;font-weight:600;margin-bottom:6px;color:var(--text-primary);font-size:13px;}
.form-label small{font-weight:400;color:var(--text-muted);margin-left:6px;}
.input-wrap{position:relative;}
.input-wrap .prefix{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-weight:600;font-size:13px;pointer-events:none;z-index:5;}
.form-input{width:100%;padding:9px 12px 9px 45px !important;border:1.5px solid var(--border);border-radius:var(--r-md);font-size:13px;font-family:'Plus Jakarta Sans',sans-serif;transition:border-color .2s;box-sizing:border-box;color:var(--text-primary);background:var(--bg-card);}
.form-input:focus{outline:none;border-color:var(--text-secondary);box-shadow:0 0 0 3px rgba(240,25,125,.08);}
.form-input.no-prefix{padding-left:12px !important;}
.form-input:disabled{background:var(--bg-page);color:var(--text-muted);cursor:not-allowed;}
.readonly-field{background:var(--bg-page);border:1.5px solid var(--border);border-radius:var(--r-md);padding:9px 12px;font-size:13px;color:var(--text-secondary);font-weight:600;}

/* ─── Category Sections ──────────────────────────────── */
.cba-section{display:none;}
.cba-section.active{display:block;}

/* ─── Info Box ───────────────────────────────────────── */
.info-box{border-radius:var(--r-md);padding:12px 14px;font-size:12px;display:flex;align-items:flex-start;gap:10px;margin-bottom:14px;}
.info-box-blue{background:var(--bg-page);border:1px solid var(--border);color:var(--text-secondary);}
.info-box-yellow{background:#fefce8;border:1px solid #fde68a;color:#854d0e;}

/* ─── Historical Table ───────────────────────────────── */
.hist-table{width:100%;border-collapse:collapse;font-size:12px;}
.hist-table thead th{background:var(--bg-card);padding:10px 12px;text-align:left;font-weight:700;color:var(--text-secondary);border-bottom:1px solid var(--border);white-space:nowrap;}
.hist-table tbody tr{border-bottom:1px solid var(--border-light);cursor:pointer;transition:background .15s;}
.hist-table tbody tr:hover{background-color: #fafafa;}
.hist-table tbody tr.selected-row{background:var(--bg-card);outline:2px solid var(--pink-500);outline-offset:-2px;}
.hist-table tbody tr.replaced-row{background:#fef9c3;}
.hist-table tbody td{padding:10px 12px;vertical-align:middle;}
.hist-table .cost-cell{font-weight:700;color:#dc2626;}
.hist-table .zero-cell{color:var(--text-muted);font-style:italic;}
.kondisi-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700;}
.kondisi-baik{background:#d1fae5;color:#065f46;}
.kondisi-rusak_ringan{background:#fef3c7;color:#92400e;}
.kondisi-rusak_berat{background:#fee2e2;color:#991b1b;}
.hist-use-btn{padding:5px 11px;border:1px solid var(--border);border-radius:var(--r-sm);background:var(--bg-card);color:var(--text-secondary);font-size:11px;font-weight:600;cursor:pointer;transition:all .15s;white-space:nowrap;}
.hist-use-btn:hover{border-color:var(--pink-400);color:var(--pink-600);background:var(--bg-card);}
.hist-use-btn.active{background:var(--pink-600);color:white;border-color:var(--pink-600);}

/* ─── Biaya Lama Acuan (readonly strip) ─────────────── */
.acuan-strip{background:#fff7ed;border:1.5px solid #fed7aa;border-radius: var(--r-md);padding:14px 16px;margin-bottom:20px;}
.acuan-strip .as-title{font-size:11px;font-weight:700;color:#c2410c;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:7px;}
.acuan-row{display:flex;justify-content:space-between;align-items:center;font-size:12px;padding:5px 0;border-bottom:1px solid #fed7aa;}
.acuan-row:last-child{border-bottom:none;}
.acuan-row .ak{color:#92400e;}
.acuan-row .av{font-weight:700;color:#dc2626;}
.acuan-total{display:flex;justify-content:space-between;font-size:13px;font-weight:800;padding:8px 0 0;color:#c2410c;border-top:2px solid #fed7aa;margin-top:4px;}

/* ─── Savings Breakdown ──────────────────────────────── */
.savings-breakdown{background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius: var(--r-md);padding:14px 16px;margin-top:16px;}
.savings-breakdown .sb-title{font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:7px;}
.sb-row{display:flex;justify-content:space-between;align-items:center;font-size:12px;padding:5px 0;border-bottom:1px solid #bbf7d0;}
.sb-row:last-child{border-bottom:none;}
.sb-row .sk{color:var(--text-primary);}
.sb-row .sv-pos{font-weight:700;color:#059669;}
.sb-row .sv-neg{font-weight:700;color:#dc2626;}
.sb-row .sv-zero{color:var(--text-muted);}
.sb-total{display:flex;justify-content:space-between;font-size:14px;font-weight:900;padding:8px 0 0;border-top:2px solid #6ee7b7;margin-top:4px;}

/* ─── Result Sidebar ─────────────────────────────────── */
.sidebar-sticky{position:sticky;top:20px;}
.result-card{border-radius:var(--r-md);padding:13px;text-align:center;border:1px solid var(--border);background:var(--bg-card);margin-bottom:10px;}
.result-card .rc-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px;color:var(--text-muted);}
.result-card .rc-value{font-size:18px;font-weight:800;line-height:1.2;color:var(--text-primary);}
.result-card .rc-sub{font-size:10px;margin-top:4px;color:var(--text-muted);}
.rc-cost{background:#fff7ed;border-color:#fed7aa;}
.rc-cost .rc-label{color:#92400e;}
.rc-cost .rc-value{color:#dc2626;}
.rc-saving{background:#f0fdf4;border-color:#bbf7d0;}
.rc-saving .rc-label{color:#065f46;}
.rc-saving .rc-value{color:#059669;}
.rc-net-pos{background:#ecfdf5;border-color:#6ee7b7;}
.rc-net-pos .rc-label{color:#065f46;}
.rc-net-pos .rc-value{color:#059669;font-size:20px;}
.rc-net-neg{background:#fff1f2;border-color:#fecdd3;}
.rc-net-neg .rc-label{color:#991b1b;}
.rc-net-neg .rc-value{color:#dc2626;font-size:20px;}

/* ─── BCR Bar ────────────────────────────────────────── */
.bcr-bar-wrap{background:var(--bg-card);border-radius: var(--r-md);height:10px;overflow:hidden;margin:6px 0;}
.bcr-bar-fill{height:100%;border-radius: var(--r-md);transition:width .5s ease;}

/* ─── Verdict ────────────────────────────────────────── */
.verdict-banner{border-radius:var(--r-md);padding:14px 16px;display:flex;align-items:center;gap:12px;margin-bottom:16px;transition:all .25s;border:1px solid var(--border);}
.verdict-banner .vb-icon{font-size:20px;flex-shrink:0;}
.verdict-banner .vb-title{font-size:13.5px;font-weight:700;margin-bottom:2px;}
.verdict-banner .vb-sub{font-size:11px;opacity:.85;}
.vb-layak{background:#ecfdf5;border-color:#6ee7b7;color:#065f46;}
.vb-tolak{background:#fff1f2;border-color:#fecdd3;color:#991b1b;}
.vb-neutral{background:var(--bg-page);border-color:var(--border);color:var(--text-muted);}

/* ─── Buttons ────────────────────────────────────────── */
.btn-submit-cba{width:100%;padding:12px;background:var(--pink-600);color:white;border:none;border-radius:var(--r-md);font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;transition:all .2s;font-family:'Plus Jakarta Sans',sans-serif;}
.btn-submit-cba:hover{background:var(--pink-700);transform:translateY(-1px);box-shadow:0 4px 12px rgba(200,0,94,.25);}
.btn-submit-cba:disabled{background:var(--bg-page);border:1px solid var(--border);color:var(--text-muted);cursor:not-allowed;transform:none;box-shadow:none;}
.btn-back-link{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border:1px solid var(--border);color:var(--text-secondary);border-radius:var(--r-md);font-weight:600;text-decoration:none;font-size:13.5px;transition:all .2s;}
.btn-back-link:hover{background:var(--bg-page);color:var(--text-primary);}

/* ─── Flash ──────────────────────────────────────────── */
@keyframes flashGreen{0%{background:#d1fae5}100%{background:transparent}}
.flash-field{animation:flashGreen .8s ease;}
</style>
@endsection

@section('content')
<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('finance.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('finance.requests.index') }}">Review Pengajuan</a></div>
    <div class="breadcrumb-item"><a href="{{ route('finance.requests.show', $assetRequest->id) }}">Detail</a></div>
    <div class="breadcrumb-item active">CBA Analysis</div>
</nav>

<div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <div>
        <h3 style="font-weight:800;margin-bottom:4px;color:var(--text-primary);">
            <i class="fas fa-balance-scale" style="color:var(--pink-500);margin-right:8px;"></i>Cost-Benefit Analysis
        </h3>
        <p style="color:var(--text-muted);margin:0;font-size:13px;">
            Analisis kelayakan investasi berdasarkan kategori aset &bull;
            <code style="background:var(--bg-card);padding:2px 8px;border-radius:4px;font-size:12px;">{{ $assetRequest->request_code }}</code>
        </p>
    </div>
    <a href="{{ route('finance.requests.show', $assetRequest->id) }}" class="btn-back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Detail
    </a>
</div>

@if(session('success'))
<div style="background:#d1fae5;border:1px solid #6ee7b7;border-radius:10px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#065f46;font-weight:600;">
    <i class="fas fa-check-circle" style="font-size:18px;"></i> {{ session('success') }}
</div>
@endif

<div class="cba-grid">
{{-- ══════════ LEFT COLUMN ══════════ --}}
<div>

{{-- ── Informasi Aset Baru ── --}}
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-box" style="color:var(--pink-500);"></i> Aset yang Diajukan</h5>
        <span class="cat-badge cat-{{ $catType }}"><i class="fas {{ $catIcon }}"></i> {{ $assetRequest->category->name }}</span>
    </div>
    <div class="card-body">
        <table class="info-table">
            <tr><th>Nama Aset</th><td><strong>{{ $assetRequest->asset_name }}</strong></td></tr>
            <tr><th>Jumlah</th><td>{{ $assetRequest->quantity }} unit</td></tr>
            <tr><th>Harga Satuan</th><td>Rp {{ number_format($assetRequest->estimated_price,0,',','.') }}</td></tr>
            <tr>
                <th>Total Investasi Awal</th>
                <td><strong style="color:var(--pink-500);font-size:16px;">Rp {{ number_format($assetRequest->estimated_price * $assetRequest->quantity,0,',','.') }}</strong></td>
            </tr>
            <tr>
                <th>Masa Pakai</th>
                <td>
                    @if($assetRequest->economic_life)
                        <strong>{{ $assetRequest->economic_life }} Tahun</strong>
                    @elseif($assetRequest->duration_months)
                        <strong>{{ $assetRequest->duration_months }} Bulan</strong>
                        <small style="color:var(--text-muted);">({{ round($assetRequest->duration_months/12,1) }} thn)</small>
                    @else <span style="color:var(--text-muted);">—</span>
                    @endif
                </td>
            </tr>
            <tr><th>Staff Pengaju</th><td>{{ $assetRequest->staff->name }}</td></tr>
        </table>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════
     TABEL HISTORIS ASET LAMA
     Tujuan: acuan biaya operasional aset lama per kategori.
     Finance memilih satu baris → biaya lama tampil sebagai
     referensi di form → finance isi biaya aset BARU →
     sistem hitung selisih (penghematan) otomatis.
══════════════════════════════════════════════════════ --}}
<div class="card" style="border-top:3px solid #f59e0b;">
    <div class="card-header">
        <h5>
            <i class="fas fa-history" style="color:#d97706;"></i>
            Data Historis Aset Lama
            <span style="font-size:11px;font-weight:600;background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:20px;margin-left:4px;">
                Kategori: {{ $assetRequest->category->name }}
            </span>
        </h5>
        <span style="font-size:12px;color:var(--text-muted);font-weight:500;">{{ $historicalAssets->count() }} aset</span>
    </div>
    <div class="card-body" style="padding:0;">

        @if($historicalAssets->isEmpty())
        <div style="padding:32px;text-align:center;color:var(--text-muted);">
            <i class="fas fa-inbox" style="font-size:36px;display:block;margin-bottom:12px;opacity:.4;"></i>
            <p style="margin:0;font-size:14px;">Belum ada data historis untuk kategori <strong>{{ $assetRequest->category->name }}</strong>.</p>
            <p style="margin:6px 0 0;font-size:12px;">Tambahkan aset ke data Aset Lama terlebih dahulu.</p>
        </div>
        @else

        <div style="padding:12px 20px;background:#fefce8;border-bottom:1px solid #fde68a;font-size:12px;color:#854d0e;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-lightbulb"></i>
            <span>Pilih aset lama sebagai <strong>acuan biaya</strong>. Biaya aset lama akan ditampilkan di form sebagai referensi. Finance mengisi biaya aset baru, lalu sistem menghitung penghematan secara otomatis.</span>
        </div>

        <div style="overflow-x:auto;">
        <table class="hist-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Aset Lama</th>
                    <th>Merk / Model</th>
                    <th>Kondisi</th>
                    @if($catType === 'cloud')
                        <th>Subscription/Bln</th>
                        <th>Bandwidth/Bln</th>
                        <th>Maintenance/Bln</th>
                        <th>Downtime (jam/bln)</th>
                        <th>Total Biaya/Thn</th>
                    @elseif($catType === 'server')
                        <th>Listrik/Bln</th>
                        <th>Maintenance/Bln</th>
                        <th>Downtime (jam/bln)</th>
                        <th>Total Biaya/Thn</th>
                    @else
                        <th>Maintenance/Bln</th>
                        <th>Operasional/Bln</th>
                        <th>Total Biaya/Thn</th>
                    @endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($historicalAssets as $i => $hist)
            @php
                $isReplaced = $replacedAsset && $replacedAsset->id === $hist->id;
                if ($catType === 'cloud') {
                    $oldTotal = (($hist->biaya_subscription??0)+($hist->biaya_bandwidth??0)+($hist->biaya_maintenance_cloud??0))*12;
                } elseif ($catType === 'server') {
                    $oldTotal = (($hist->biaya_listrik??0)+($hist->biaya_maintenance_server??0))*12;
                } else {
                    $oldTotal = (($hist->biaya_maintenance??0)+($hist->biaya_operasional??0))*12;
                }
                $hd = [
                    'id'                       => $hist->id,
                    'nama_aset'                => $hist->nama_aset,
                    'merk'                     => $hist->merk ?? '',
                    'kondisi'                  => $hist->kondisi,
                    'kondisi_label'            => $hist->kondisiLabel,
                    'harga_perolehan'          => (float)($hist->harga_perolehan??0),
                    'biaya_maintenance'        => (float)($hist->biaya_maintenance??0),
                    'biaya_operasional'        => (float)($hist->biaya_operasional??0),
                    'biaya_listrik'            => (float)($hist->biaya_listrik??0),
                    'biaya_maintenance_server' => (float)($hist->biaya_maintenance_server??0),
                    'downtime_server'          => (int)($hist->downtime_server??0),
                    'biaya_subscription'       => (float)($hist->biaya_subscription??0),
                    'biaya_bandwidth'          => (float)($hist->biaya_bandwidth??0),
                    'biaya_maintenance_cloud'  => (float)($hist->biaya_maintenance_cloud??0),
                    'downtime_cloud'           => (int)($hist->downtime_cloud??0),
                    'old_total_per_year'       => round($oldTotal),
                    'cat_type'                 => $catType,
                ];
            @endphp
            <tr class="{{ $isReplaced ? 'replaced-row' : '' }}" id="hist-row-{{ $hist->id }}" data-hist='@json($hd)'>
                <td style="color:var(--text-muted);font-size:11px;">{{ $i+1 }}</td>
                <td>
                    <div style="font-weight:700;color:var(--text-primary);font-size:13px;">{{ $hist->nama_aset }}</div>
                    @if($isReplaced)
                    <span style="font-size:10px;font-weight:700;background:#fef3c7;color:#92400e;padding:2px 7px;border-radius:20px;"><i class="fas fa-star"></i> Dipilih Staff</span>
                    @endif
                    <div style="font-size:10px;color:var(--text-muted);margin-top:2px;">{{ $hist->kode_aset }}</div>
                </td>
                <td>
                    <div style="font-size:12px;font-weight:600;">{{ $hist->merk ?? '—' }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">{{ $hist->model ?? '' }}</div>
                </td>
                <td><span class="kondisi-badge kondisi-{{ $hist->kondisi }}">{{ $hist->kondisiLabel }}</span></td>

                @if($catType === 'cloud')
                <td class="{{ $hist->biaya_subscription ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_subscription ? 'Rp '.number_format($hist->biaya_subscription,0,',','.') : '—' }}</td>
                <td class="{{ $hist->biaya_bandwidth ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_bandwidth ? 'Rp '.number_format($hist->biaya_bandwidth,0,',','.') : '—' }}</td>
                <td class="{{ $hist->biaya_maintenance_cloud ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_maintenance_cloud ? 'Rp '.number_format($hist->biaya_maintenance_cloud,0,',','.') : '—' }}</td>
                <td style="font-size:12px;">{{ $hist->downtime_cloud ? $hist->downtime_cloud.' jam' : '—' }}</td>
                @elseif($catType === 'server')
                <td class="{{ $hist->biaya_listrik ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_listrik ? 'Rp '.number_format($hist->biaya_listrik,0,',','.') : '—' }}</td>
                <td class="{{ $hist->biaya_maintenance_server ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_maintenance_server ? 'Rp '.number_format($hist->biaya_maintenance_server,0,',','.') : '—' }}</td>
                <td style="font-size:12px;">{{ $hist->downtime_server ? $hist->downtime_server.' jam' : '—' }}</td>
                @else
                <td class="{{ $hist->biaya_maintenance ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_maintenance ? 'Rp '.number_format($hist->biaya_maintenance,0,',','.') : '—' }}</td>
                <td class="{{ $hist->biaya_operasional ? 'cost-cell' : 'zero-cell' }}">{{ $hist->biaya_operasional ? 'Rp '.number_format($hist->biaya_operasional,0,',','.') : '—' }}</td>
                @endif

                <td style="font-weight:700;color:#dc2626;font-size:12px;">
                    {{ $oldTotal > 0 ? 'Rp '.number_format($oldTotal,0,',','.') : '—' }}
                </td>
                <td onclick="event.stopPropagation()">
                    <button type="button" id="btn-hist-{{ $hist->id }}" class="hist-use-btn" onclick="selectHistorical({{ $hist->id }})">
                        <i class="fas fa-check-circle"></i> Pilih
                    </button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        @endif
    </div>
</div>
{{-- ══ END TABEL HISTORIS ══ --}}

{{-- ══ CBA FORM ══ --}}
<form id="cbaForm" action="{{ route('finance.requests.cba.store', $assetRequest->id) }}" method="POST">
@csrf
<input type="hidden" name="cat_type"          value="{{ $catType }}">
<input type="hidden" name="total_biaya_lama"        id="h_total_biaya_lama"        value="0">
<input type="hidden" name="total_biaya_baru"        id="h_total_biaya_baru"        value="0">
<input type="hidden" name="total_investasi"         id="h_total_investasi"         value="0">
<input type="hidden" name="total_penghematan"       id="h_total_penghematan"       value="0">
<input type="hidden" name="total_setelah_per_bulan" id="h_total_setelah_per_bulan" value="0">
<input type="hidden" name="total_setelah_per_tahun" id="h_total_setelah_per_tahun" value="0">
<input type="hidden" name="net_benefit"             id="h_net_benefit"             value="0">
<input type="hidden" name="roi"                     id="h_roi"                     value="0">
<input type="hidden" name="roi_tahunan"             id="h_roi_tahunan"             value="0">
<input type="hidden" name="roi_total"               id="h_roi_total"               value="0">
<input type="hidden" name="payback"                 id="h_payback"                 value="0">
<input type="hidden" name="bcr"                     id="h_bcr"                     value="0">
<input type="hidden" name="selected_hist_id"  id="h_selected_hist_id"  value="">

{{-- ══ CLOUD FORM ══ --}}
<div class="cba-section {{ $catType==='cloud' ? 'active' : '' }}" id="section-cloud">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-cloud" style="color:#0369a1;"></i> Biaya Aset Baru — Cloud / SaaS</h5>
    </div>
    <div class="card-body">
        <div class="info-box info-box-blue">
            <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px;"></i>
            <span>Isi biaya-biaya aset baru di bawah. Jika sudah memilih aset lama dari tabel historis, biaya lama akan tampil sebagai <strong>acuan</strong> di setiap field. Penghematan dihitung otomatis dari selisih biaya lama − biaya baru.</span>
        </div>

        {{-- Acuan biaya lama (muncul setelah pilih historis) --}}
        <div class="acuan-strip" id="acuan-cloud" style="display:none;">
            <div class="as-title"><i class="fas fa-archive"></i> Biaya Aset Lama (Acuan) — <span id="acuan_cloud_nama">—</span></div>
            <div class="acuan-row"><span class="ak">Subscription/Bln</span><span class="av" id="acuan_cloud_sub">—</span></div>
            <div class="acuan-row"><span class="ak">Bandwidth/Bln</span><span class="av" id="acuan_cloud_bw">—</span></div>
            <div class="acuan-row"><span class="ak">Maintenance/Bln</span><span class="av" id="acuan_cloud_maint">—</span></div>
            <div class="acuan-row"><span class="ak">Downtime</span><span class="av" id="acuan_cloud_dt">—</span></div>
            <div class="acuan-total"><span>Total Biaya Lama/Thn</span><span id="acuan_cloud_total">—</span></div>
        </div>

        {{-- Data dari Staff --}}
        <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:14px 16px;margin-bottom:20px;">
            <div class="section-title" style="color:#0369a1;margin-bottom:8px;">
                <div class="icon-box" style="background:#0ea5e9;color:white;"><i class="fas fa-user"></i></div>
                Data dari Staff (Read-Only)
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;">
                <div><div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Nama Layanan</div><div class="readonly-field">{{ $assetRequest->asset_name }}</div></div>
                <div><div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Biaya/Bulan (Estimasi)</div><div class="readonly-field">Rp {{ number_format($assetRequest->estimated_price,0,',','.') }}</div></div>
                <div><div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Durasi Langganan</div><div class="readonly-field">{{ $assetRequest->duration_months ?? ($assetRequest->economic_life*12) }} Bulan</div></div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
            <div class="section-title" style="color:#c2410c;"><div class="icon-box" style="background:#f97316;color:white;"><i class="fas fa-minus-circle"></i></div>Biaya Aset Baru</div>
            <div class="form-group">
                <label class="form-label">Biaya Langganan Total <small>(seluruh periode)</small>
                    <span class="acuan-hint" id="hint_biaya_langganan" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_langganan" id="f_biaya_langganan" class="form-input" min="0" step="1"
                           value="{{ old('biaya_langganan',$cba['biaya_langganan']??'') }}"
                           placeholder="{{ number_format($assetRequest->estimated_price*($assetRequest->duration_months??($assetRequest->economic_life*12)),0,',','.') }}"
                           oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Estimasi: Rp {{ number_format($assetRequest->estimated_price,0,',','.') }}/bln × {{ $assetRequest->duration_months??($assetRequest->economic_life*12) }} bln</div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Migrasi & Setup Awal</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_migrasi_setup" id="f_biaya_migrasi_setup" class="form-input" min="0" step="1"
                           value="{{ old('biaya_migrasi_setup',$cba['biaya_migrasi_setup']??'') }}" placeholder="Contoh: 2000000" oninput="calcCba()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Security & SSL</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_security_ssl" id="f_biaya_security_ssl" class="form-input" min="0" step="1"
                           value="{{ old('biaya_security_ssl',$cba['biaya_security_ssl']??'') }}" placeholder="Contoh: 500000" oninput="calcCba()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Training Pengguna</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_training_cloud" id="f_biaya_training_cloud" class="form-input" min="0" step="1"
                           value="{{ old('biaya_training_cloud',$cba['biaya_training_cloud']??'') }}" placeholder="Contoh: 1000000" oninput="calcCba()">
                </div>
            </div>
        </div>
        <div>
            <div class="section-title" style="color:#0369a1;"><div class="icon-box" style="background:#0ea5e9;color:white;"><i class="fas fa-calculator"></i></div>Biaya Operasional Baru/Thn</div>
            <div class="form-group">
                <label class="form-label">Biaya Subscription/Bulan (Baru)
                    <span class="acuan-hint" id="hint_sub_baru" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_sub_baru_per_bulan" id="f_biaya_sub_baru_per_bulan" class="form-input" min="0" step="1"
                           value="{{ old('biaya_sub_baru_per_bulan',$cba['biaya_sub_baru_per_bulan']??'') }}"
                           placeholder="Biaya subscription aset baru/bln" oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Akan dikalikan × 12 untuk mendapat nilai tahunan</div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Bandwidth/Bulan (Baru)
                    <span class="acuan-hint" id="hint_bw_baru" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_bw_baru_per_bulan" id="f_biaya_bw_baru_per_bulan" class="form-input" min="0" step="1"
                           value="{{ old('biaya_bw_baru_per_bulan',$cba['biaya_bw_baru_per_bulan']??'') }}"
                           placeholder="Biaya bandwidth aset baru/bln" oninput="calcCba()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Maintenance/Bulan (Baru)
                    <span class="acuan-hint" id="hint_maint_baru" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_maint_baru_per_bulan" id="f_biaya_maint_baru_per_bulan" class="form-input" min="0" step="1"
                           value="{{ old('biaya_maint_baru_per_bulan',$cba['biaya_maint_baru_per_bulan']??'') }}"
                           placeholder="Biaya maintenance aset baru/bln" oninput="calcCba()">
                </div>
            </div>
        </div>
        </div>

        {{-- Savings Breakdown (muncul setelah ada acuan) --}}
        <div class="savings-breakdown" id="savings-cloud" style="display:none;">
            <div class="sb-title"><i class="fas fa-chart-line"></i> Penghematan Otomatis (Biaya Lama − Biaya Baru)</div>
            <div class="sb-row"><span class="sk">Biaya Operasional Lama/Thn</span><span class="sv-neg" id="sb_cloud_lama">—</span></div>
            <div class="sb-row"><span class="sk">Biaya Operasional Baru/Thn</span><span class="sv-neg" id="sb_cloud_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan/Thn</span><span id="sb_cloud_hemat" style="color:#059669;">—</span></div>
        </div>
    </div>
</div>
</div>

{{-- ══ PC / LAPTOP FORM ══ --}}
<div class="cba-section {{ in_array($catType,['pc','laptop']) ? 'active' : '' }}" id="section-pc">
<div class="card">
    <div class="card-header">
        <h5><i class="fas {{ $catType==='laptop' ? 'fa-laptop' : 'fa-desktop' }}" style="color:var(--pink-600);"></i>
            CBA — {{ $catType==='laptop' ? 'Laptop' : 'PC / Komputer' }}</h5>
    </div>
    <div class="card-body">
        <div class="info-box info-box-blue">
            <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px;"></i>
            <span>Isi biaya aset baru. Total Setelah per Bulan dan Total Setelah per Tahun dihitung otomatis. Penghematan dihitung dari selisih biaya aset lama (acuan historis) vs biaya aset baru.</span>
        </div>

        {{-- Acuan biaya lama --}}
        <div class="acuan-strip" id="acuan-pc" style="display:none;">
            <div class="as-title"><i class="fas fa-archive"></i> Biaya Aset Lama (Acuan) — <span id="acuan_pc_nama">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Maintenance/Bln</span><span class="av" id="acuan_pc_maint">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Operasional/Bln</span><span class="av" id="acuan_pc_ops">—</span></div>
            <div class="acuan-total"><span>Total Biaya Lama/Thn</span><span id="acuan_pc_total">—</span></div>
        </div>

        {{-- Form sederhana: 5 field (Harga Investasi dihidden) --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

        {{-- Kolom kiri: input --}}
        <div>
            {{-- Hidden input untuk harga investasi, auto dari staff --}}
            <input type="hidden" name="harga_investasi_pc" id="f_harga_investasi_pc" 
                   value="{{ old('harga_investasi_pc', isset($cba['harga_investasi_pc']) ? round($cba['harga_investasi_pc']) : round($assetRequest->estimated_price * $assetRequest->quantity)) }}">

            <div class="form-group">
                <label class="form-label">Maintenance
                    <small>(per bulan)</small>
                    <span class="acuan-hint" id="hint_pc_maint" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_maintenance_baru" id="f_biaya_maintenance_baru" class="form-input" min="0" step="1"
                           value="{{ old('biaya_maintenance_baru', $cba['biaya_maintenance_baru'] ?? '') }}"
                           placeholder="Contoh: 500000" oninput="calcCba()">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Listrik
                    <small>(per bulan)</small>
                    <span class="acuan-hint" id="hint_pc_listrik" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_listrik_pc" id="f_biaya_listrik_pc" class="form-input" min="0" step="1"
                           value="{{ old('biaya_listrik_pc', $cba['biaya_listrik_pc'] ?? '') }}"
                           placeholder="Contoh: 200000" oninput="calcCba()">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Umur Ekonomis
                    <small>(tahun)</small>
                </label>
                <div style="position:relative;">
                    <input type="number" name="umur_ekonomis_pc" id="f_umur_ekonomis_pc" class="form-input no-prefix" min="1" max="50" step="1"
                           value="{{ old('umur_ekonomis_pc', $cba['umur_ekonomis_pc'] ?? $assetRequest->economic_life) }}"
                           placeholder="{{ $assetRequest->economic_life ?? 5 }}"
                           oninput="calcCba()" style="padding-right:50px;">
                    <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;font-weight:600;pointer-events:none;">Thn</span>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: hasil kalkulasi otomatis --}}
        <div>
            <div class="section-title" style="color:var(--pink-600);margin-bottom:16px;">
                <div class="icon-box" style="background:var(--pink-500);color:white;"><i class="fas fa-calculator"></i></div>
                Hasil Kalkulasi Otomatis
            </div>

            {{-- Total Setelah per Bulan --}}
            <div style="background:var(--bg-card);border:1.5px solid var(--pink-200);border-radius:10px;padding:16px;margin-bottom:14px;">
                <div style="font-size:11px;font-weight:700;color:var(--pink-600);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
                    <i class="fas fa-calendar-alt"></i> Total Setelah per Bulan
                </div>
                <div style="display:flex;flex-direction:column;gap:5px;font-size:12px;margin-bottom:10px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Maintenance/Bln</span>
                        <span id="pc_maint_display" style="font-weight:600;color:#dc2626;">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Listrik/Bln</span>
                        <span id="pc_listrik_display" style="font-weight:600;color:#dc2626;">Rp 0</span>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;padding:10px 12px;background:linear-gradient(135deg,#f0197d,var(--pink-600));border-radius:8px;color:white;">
                    <span style="font-size:13px;font-weight:700;">Total / Bulan</span>
                    <span style="font-size:17px;font-weight:900;" id="pc_total_bulanan">Rp 0</span>
                </div>
            </div>

            {{-- Total Setelah per Tahun --}}
            <div style="background:var(--gradient-main);border-radius:10px;padding:16px;color:white;">
                <div style="font-size:11px;font-weight:700;opacity:.8;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">
                    <i class="fas fa-calendar-check"></i> Total Setelah per Tahun
                </div>
                <div style="font-size:11px;opacity:.65;margin-bottom:10px;">
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-size:11px;opacity:.75;">Per Tahun</div>
                        <div style="font-size:15px;font-weight:800;" id="pc_total_per_tahun">Rp 0</div>
                        <div style="font-size:9px;opacity:.6;margin-top:3px;font-style:italic;">Total/bln × 12 bln</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:11px;opacity:.75;">Total {{ $assetRequest->economic_life ?? 5 }} Tahun</div>
                        <div style="font-size:20px;font-weight:900;" id="pc_total_tahunan">Rp 0</div>
                        <div style="font-size:9px;opacity:.6;margin-top:3px;font-style:italic;">Per tahun × Umur Ekonomis</div>
                    </div>
                </div>
            </div>
        </div>

        </div>{{-- /grid --}}

        {{-- Savings Breakdown --}}
        <div class="savings-breakdown" id="savings-pc" style="display:none;margin-top:16px;">
            <div class="sb-title"><i class="fas fa-chart-line"></i> Penghematan Otomatis (Biaya Lama − Biaya Baru per Thn)</div>
            <div class="sb-row"><span class="sk">Total Biaya Lama/Thn</span><span class="sv-neg" id="sb_pc_maint_lama">—</span></div>
            <div class="sb-row"><span class="sk">Total Biaya Baru/Thn</span><span class="sv-neg" id="sb_pc_maint_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan/Thn</span><span id="sb_pc_hemat_maint" style="font-weight:700;">—</span></div>
            <div class="sb-row" style="display:none;"><span class="sk">—</span><span id="sb_pc_ops_lama">—</span></div>
            <div class="sb-row" style="display:none;"><span class="sk">—</span><span id="sb_pc_ops_baru">—</span></div>
            <div class="sb-row" style="display:none;"><span class="sk">—</span><span id="sb_pc_hemat_ops">—</span></div>
            <div class="sb-total"><span>Total Penghematan Selama Umur Ekonomis</span><span id="sb_pc_total" style="color:#059669;">—</span></div>
        </div>
    </div>
</div>
</div>

{{-- ══ SERVER FORM ══ --}}
<div class="cba-section {{ $catType==='server' ? 'active' : '' }}" id="section-server">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-server" style="color:#92400e;"></i> Biaya Aset Baru — Server On-Premise</h5>
    </div>
    <div class="card-body">
        <div class="info-box info-box-yellow">
            <i class="fas fa-exclamation-triangle" style="flex-shrink:0;margin-top:1px;"></i>
            <span>Isi biaya operasional server baru. Penghematan dihitung dari selisih biaya listrik & maintenance server lama (acuan) vs server baru yang diisi finance.</span>
        </div>

        <div class="acuan-strip" id="acuan-server" style="display:none;">
            <div class="as-title"><i class="fas fa-archive"></i> Biaya Server Lama (Acuan) — <span id="acuan_server_nama">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Listrik/Bln</span><span class="av" id="acuan_server_listrik">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Maintenance/Bln</span><span class="av" id="acuan_server_maint">—</span></div>
            <div class="acuan-row"><span class="ak">Downtime</span><span class="av" id="acuan_server_dt">—</span></div>
            <div class="acuan-total"><span>Total Biaya Lama/Thn</span><span id="acuan_server_total">—</span></div>
        </div>

        <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:14px;">
            <div style="background:#d97706;color:white;width:40px;height:40px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-lock" style="font-size:14px;"></i></div>
            <div>
                <div style="font-size:10px;font-weight:700;color:#92400e;text-transform:uppercase;margin-bottom:2px;">Investasi Awal (dari Staff)</div>
                <div style="font-size:18px;font-weight:900;color:#78350f;">Rp {{ number_format($assetRequest->estimated_price*$assetRequest->quantity,0,',','.') }}</div>
                <div style="font-size:11px;color:#92400e;">{{ $assetRequest->quantity }} unit × Rp {{ number_format($assetRequest->estimated_price,0,',','.') }}</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
            <div class="section-title" style="color:#c2410c;"><div class="icon-box" style="background:#f97316;color:white;"><i class="fas fa-minus-circle"></i></div>Biaya Awal (Satu Kali)</div>
            <div class="form-group">
                <label class="form-label">Biaya Instalasi & Konfigurasi</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_instalasi_server" id="f_biaya_instalasi_server" class="form-input" min="0" step="1"
                           value="{{ old('biaya_instalasi_server',$cba['biaya_instalasi_server']??'') }}" placeholder="Contoh: 3000000" oninput="calcCba()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Infrastruktur (Rack, UPS, dll)</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_infrastruktur_server" id="f_biaya_infrastruktur_server" class="form-input" min="0" step="1"
                           value="{{ old('biaya_infrastruktur_server',$cba['biaya_infrastruktur_server']??'') }}" placeholder="Contoh: 5000000" oninput="calcCba()">
                </div>
            </div>
        </div>
        <div>
            <div class="section-title" style="color:#92400e;"><div class="icon-box" style="background:#d97706;color:white;"><i class="fas fa-sync-alt"></i></div>Biaya Operasional Server Baru/Thn</div>
            <div class="form-group">
                <label class="form-label">Biaya Listrik & Pendingin/Thn (Baru)
                    <span class="acuan-hint" id="hint_server_listrik" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_listrik_server_baru" id="f_biaya_listrik_server_baru" class="form-input" min="0" step="1"
                           value="{{ old('biaya_listrik_server_baru',$cba['biaya_listrik_server_baru']??'') }}"
                           placeholder="Estimasi listrik server baru/thn" oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Akan dikalikan × masa pakai</div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Maintenance/Thn (Baru)
                    <span class="acuan-hint" id="hint_server_maint" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_maintenance_server_baru" id="f_biaya_maintenance_server_baru" class="form-input" min="0" step="1"
                           value="{{ old('biaya_maintenance_server_baru',$cba['biaya_maintenance_server_baru']??'') }}"
                           placeholder="Estimasi maintenance server baru/thn" oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Akan dikalikan × masa pakai</div>
            </div>
        </div>
        </div>

        <div class="savings-breakdown" id="savings-server" style="display:none;">
            <div class="sb-title"><i class="fas fa-chart-line"></i> Penghematan Otomatis (Biaya Lama − Biaya Baru)</div>
            <div class="sb-row"><span class="sk">Biaya Listrik Lama/Thn</span><span class="sv-neg" id="sb_srv_listrik_lama">—</span></div>
            <div class="sb-row"><span class="sk">Biaya Listrik Baru/Thn</span><span class="sv-neg" id="sb_srv_listrik_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan Listrik/Thn</span><span id="sb_srv_hemat_listrik" style="font-weight:700;">—</span></div>
            <div class="sb-row" style="margin-top:6px;"><span class="sk">Biaya Maintenance Lama/Thn</span><span class="sv-neg" id="sb_srv_maint_lama">—</span></div>
            <div class="sb-row"><span class="sk">Biaya Maintenance Baru/Thn</span><span class="sv-neg" id="sb_srv_maint_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan Maintenance/Thn</span><span id="sb_srv_hemat_maint" style="font-weight:700;">—</span></div>
            <div class="sb-total"><span>Total Penghematan Selama Umur Ekonomis</span><span id="sb_srv_total" style="color:#059669;">—</span></div>
        </div>
    </div>
</div>
</div>

{{-- ══ OTHER FORM ══ --}}
<div class="cba-section {{ in_array($catType,['network','printer','furniture','vehicle','other']) ? 'active' : '' }}" id="section-other">
<div class="card">
    <div class="card-header">
        <h5><i class="fas {{ $catIcon }}" style="color:var(--text-secondary);"></i> Biaya Aset Baru — {{ $assetRequest->category->name }}</h5>
    </div>
    <div class="card-body">
        <div class="info-box info-box-blue">
            <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px;"></i>
            <span>Isi biaya operasional aset baru. Penghematan dihitung dari selisih biaya aset lama (acuan) vs biaya aset baru yang diisi finance.</span>
        </div>

        <div class="acuan-strip" id="acuan-other" style="display:none;">
            <div class="as-title"><i class="fas fa-archive"></i> Biaya Aset Lama (Acuan) — <span id="acuan_other_nama">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Maintenance/Bln</span><span class="av" id="acuan_other_maint">—</span></div>
            <div class="acuan-row"><span class="ak">Biaya Operasional/Bln</span><span class="av" id="acuan_other_ops">—</span></div>
            <div class="acuan-total"><span>Total Biaya Lama/Thn</span><span id="acuan_other_total">—</span></div>
        </div>

        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:10px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:14px;">
            <div style="background:var(--text-secondary);color:white;width:40px;height:40px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-lock" style="font-size:14px;"></i></div>
            <div>
                <div style="font-size:10px;font-weight:700;color:var(--text-secondary);text-transform:uppercase;margin-bottom:2px;">Investasi Awal (dari Staff)</div>
                <div style="font-size:18px;font-weight:900;color:var(--text-primary);">Rp {{ number_format($assetRequest->estimated_price*$assetRequest->quantity,0,',','.') }}</div>
                <div style="font-size:11px;color:var(--text-muted);">{{ $assetRequest->quantity }} unit × Rp {{ number_format($assetRequest->estimated_price,0,',','.') }}</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
            <div class="section-title" style="color:#c2410c;"><div class="icon-box" style="background:#f97316;color:white;"><i class="fas fa-minus-circle"></i></div>Biaya Awal (Satu Kali)</div>
            <div class="form-group">
                <label class="form-label">Biaya Pengiriman & Instalasi</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_pengiriman_instalasi" id="f_biaya_pengiriman_instalasi" class="form-input" min="0" step="1"
                           value="{{ old('biaya_pengiriman_instalasi',$cba['biaya_pengiriman_instalasi']??'') }}" placeholder="Contoh: 500000" oninput="calcCba()">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Pelatihan Pengguna</label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_pelatihan" id="f_biaya_pelatihan" class="form-input" min="0" step="1"
                           value="{{ old('biaya_pelatihan',$cba['biaya_pelatihan']??'') }}" placeholder="Contoh: 1000000" oninput="calcCba()">
                </div>
            </div>
        </div>
        <div>
            <div class="section-title" style="color:var(--text-secondary);"><div class="icon-box" style="background:var(--text-muted);color:white;"><i class="fas fa-sync-alt"></i></div>Biaya Operasional Aset Baru/Thn</div>
            <div class="form-group">
                <label class="form-label">Biaya Maintenance/Thn (Baru)
                    <span class="acuan-hint" id="hint_other_maint" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_maintenance_baru_other" id="f_biaya_maintenance_baru_other" class="form-input" min="0" step="1"
                           value="{{ old('biaya_maintenance_baru_other',$cba['biaya_maintenance_baru_other']??'') }}"
                           placeholder="Estimasi maintenance aset baru/thn" oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Akan dikalikan × masa pakai</div>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Operasional/Thn (Baru)
                    <span class="acuan-hint" id="hint_other_ops" style="display:none;font-size:10px;font-weight:600;color:#dc2626;margin-left:6px;"></span>
                </label>
                <div class="input-wrap"><span class="prefix">Rp</span>
                    <input type="number" name="biaya_operasional_baru_other" id="f_biaya_operasional_baru_other" class="form-input" min="0" step="1"
                           value="{{ old('biaya_operasional_baru_other',$cba['biaya_operasional_baru_other']??'') }}"
                           placeholder="Estimasi operasional aset baru/thn" oninput="calcCba()">
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Akan dikalikan × masa pakai</div>
            </div>
        </div>
        </div>

        <div class="savings-breakdown" id="savings-other" style="display:none;">
            <div class="sb-title"><i class="fas fa-chart-line"></i> Penghematan Otomatis (Biaya Lama − Biaya Baru)</div>
            <div class="sb-row"><span class="sk">Biaya Maintenance Lama/Thn</span><span class="sv-neg" id="sb_oth_maint_lama">—</span></div>
            <div class="sb-row"><span class="sk">Biaya Maintenance Baru/Thn</span><span class="sv-neg" id="sb_oth_maint_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan Maintenance/Thn</span><span id="sb_oth_hemat_maint" style="font-weight:700;">—</span></div>
            <div class="sb-row" style="margin-top:6px;"><span class="sk">Biaya Operasional Lama/Thn</span><span class="sv-neg" id="sb_oth_ops_lama">—</span></div>
            <div class="sb-row"><span class="sk">Biaya Operasional Baru/Thn</span><span class="sv-neg" id="sb_oth_ops_baru">—</span></div>
            <div class="sb-row"><span class="sk">Penghematan Operasional/Thn</span><span id="sb_oth_hemat_ops" style="font-weight:700;">—</span></div>
            <div class="sb-total"><span>Total Penghematan Selama Umur Ekonomis</span><span id="sb_oth_total" style="color:#059669;">—</span></div>
        </div>
    </div>
</div>
</div>

{{-- ══ Catatan & Rekomendasi ══ --}}
<div class="card">
    <div class="card-header"><h5><i class="fas fa-comment-alt" style="color:var(--pink-500);"></i> Catatan Analisis</h5></div>
    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Catatan Analisis <small>(opsional)</small></label>
            <textarea name="cba_notes" class="form-input no-prefix" rows="3" style="padding:10px 12px;resize:vertical;"
                      placeholder="Tambahkan catatan, asumsi, atau pertimbangan khusus...">{{ old('cba_notes',$cba['cba_notes']??'') }}</textarea>
        </div>
    </div>
</div>

</form>
</div>{{-- /left --}}

{{-- ══════════ RIGHT SIDEBAR ══════════ --}}
<div>
<div class="sidebar-sticky">

{{-- Ringkasan Aset --}}
<div class="card">
    <div class="card-header"><h5><i class="fas fa-info-circle" style="color:var(--pink-500);"></i> Ringkasan Aset</h5></div>
    <div class="card-body" style="padding:16px;">
        <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;">
            <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border-light);">
                <span style="color:var(--text-muted);">Kategori</span>
                <span class="cat-badge cat-{{ $catType }}" style="font-size:11px;padding:3px 10px;">{{ $assetRequest->category->name }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border-light);">
                <span style="color:var(--text-muted);">Investasi Awal</span>
                <span style="font-weight:700;color:var(--pink-500);">Rp {{ number_format($assetRequest->estimated_price*$assetRequest->quantity,0,',','.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border-light);">
                <span style="color:var(--text-muted);">Masa Pakai</span>
                <span style="font-weight:700;">{{ $assetRequest->economic_life ?? round(($assetRequest->duration_months??12)/12,1) }} Tahun</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:6px 0;">
                <span style="color:var(--text-muted);">Status</span>
                <span style="font-weight:700;font-size:11px;background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:20px;">{{ $assetRequest->getStatusLabel() }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Aset Lama Dipilih --}}
<div class="card" id="card_acuan_selected" style="display:none;border-top:3px solid #f59e0b;">
    <div class="card-header">
        <h5><i class="fas fa-history" style="color:#d97706;"></i> Acuan Aset Lama</h5>
        <button type="button" onclick="clearHistorical()" style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px;" title="Hapus pilihan"><i class="fas fa-times"></i></button>
    </div>
    <div class="card-body" style="padding:14px 16px;">
        <div style="font-weight:700;color:var(--text-primary);font-size:13px;margin-bottom:8px;" id="sb_acuan_nama">—</div>
        <div style="display:flex;flex-direction:column;gap:5px;font-size:12px;" id="sb_acuan_detail"></div>
        <div style="margin-top:10px;padding:10px 12px;border-radius:8px;background:#fff7ed;border:1px solid #fed7aa;">
            <div style="font-size:10px;font-weight:700;color:#c2410c;text-transform:uppercase;margin-bottom:3px;">Total Biaya Lama/Thn</div>
            <div style="font-size:16px;font-weight:900;color:#dc2626;" id="sb_acuan_total">—</div>
        </div>
    </div>
</div>

{{-- Hasil Kalkulasi Live --}}
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-calculator" style="color:var(--pink-500);"></i> Hasil Kalkulasi</h5>
        <span style="font-size:10px;font-weight:700;background:#fef9c3;color:#854d0e;padding:3px 8px;border-radius:20px;">Live</span>
    </div>
    <div class="card-body" style="padding:16px;">

        <div class="result-card rc-cost" style="margin-bottom:10px;background:#fff1f2;border-color:#fecaca;">
            <div class="rc-label" style="color:#991b1b;">Total Biaya Baru/Thn</div>
            <div class="rc-value" id="r_total_biaya_baru" style="color:#dc2626;">Rp 0</div>
            <div class="rc-sub">Biaya operasional aset baru per tahun</div>
        </div>

        <div class="result-card rc-saving" id="r_saving_card" style="margin-bottom:10px;">
            <div class="rc-label">Penghematan Per Tahun</div>
            <div class="rc-value" id="r_penghematan_thn">—</div>
            <div class="rc-sub" id="r_saving_sub">Biaya lama/thn − Biaya baru/thn</div>
        </div>

        <div class="result-card rc-saving" style="margin-bottom:10px;background:#f0f9ff;border-color:#bae6fd;">
            <div class="rc-label" style="color:#0369a1;">Penghematan Per Bulan</div>
            <div class="rc-value" id="r_penghematan_bln" style="color:#0284c7;">—</div>
            <div class="rc-sub">Penghematan/Thn ÷ 12</div>
        </div>

        <div class="result-card rc-saving" style="margin-bottom:14px;background:var(--bg-card);border-color:var(--pink-200);">
            <div class="rc-label" style="color:var(--pink-500);">Total Penghematan Selama Umur Ekonomis</div>
            <div class="rc-value" id="r_penghematan_total" style="color:var(--pink-500);">—</div>
            <div class="rc-sub">Penghematan/Thn × Umur Ekonomis</div>
        </div>


        {{-- Indikator: CBA sudah tersimpan --}}
        @if(!empty($cba) && (isset($cba['total_biaya']) || isset($cba['total_investasi'])))
        <div style="background:#d1fae5;border:1px solid #a7f3d0;border-radius:8px;padding:8px 12px;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-check-circle" style="color:#065f46;font-size:16px;"></i>
            <span style="color:#065f46;font-size:12px;font-weight:700;">Ada Data Tersimpan</span>
            <span style="margin-left:auto;color:#059669;font-size:11px;">{{ \Carbon\Carbon::parse($assetRequest->updated_at)->format('d M Y, H:i') }}</span>
        </div>
        @endif




        @if(in_array($assetRequest->status,['submitted','finance_review']))
        <button type="submit" form="cbaForm" id="btnSubmitCba" class="btn-submit-cba" disabled>
            <i class="fas fa-save"></i> Simpan CBA Analysis
        </button>
        <div style="font-size:11px;color:var(--text-muted);text-align:center;margin-top:8px;">
            <i class="fas fa-info-circle"></i> Pilih aset lama & isi biaya aset baru untuk mengaktifkan
        </div>
        @else
        <div style="background:var(--bg-card);border-radius:8px;padding:12px;text-align:center;font-size:12px;color:var(--text-muted);">
            <i class="fas fa-lock"></i> CBA tidak dapat diubah pada status <strong>{{ $assetRequest->getStatusLabel() }}</strong>
        </div>
        @endif
    </div>
</div>

{{-- CBA Tersimpan --}}
@if(!empty($cba))
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-check-circle" style="color:#059669;"></i> CBA Tersimpan</h5>
    </div>
    <div class="card-body" style="padding:14px 16px;font-size:12px;">
        <div style="display:flex;flex-direction:column;gap:6px;">

            {{-- Total Setelah per Bulan --}}
            @if(isset($cba['total_setelah_per_bulan']) && $cba['total_setelah_per_bulan'] > 0)
            <div style="display:flex;justify-content:space-between;padding:7px 10px;border-bottom:1px solid var(--border-light);background:#fff7ed;border-radius:6px;">
                <span style="color:#92400e;font-weight:600;"><i class="fas fa-calendar-alt" style="margin-right:4px;"></i> Total Setelah / Bulan</span>
                <span style="font-weight:800;color:#dc2626;">Rp {{ number_format($cba['total_setelah_per_bulan'],0,',','.') }}</span>
            </div>
            @endif

            {{-- Total Setelah per Tahun --}}
            @if(isset($cba['total_setelah_per_tahun']) && $cba['total_setelah_per_tahun'] > 0)
            <div style="display:flex;justify-content:space-between;padding:7px 10px;border-bottom:1px solid var(--border-light);background:#fff7ed;border-radius:6px;">
                <span style="color:#92400e;font-weight:600;"><i class="fas fa-calendar-check" style="margin-right:4px;"></i> Total Setelah / Tahun</span>
                <span style="font-weight:800;color:#dc2626;">Rp {{ number_format($cba['total_setelah_per_tahun'],0,',','.') }}</span>
            </div>
            @elseif(isset($cba['total_biaya_baru']) && $cba['total_biaya_baru'] > 0)
            {{-- fallback untuk data lama --}}
            <div style="display:flex;justify-content:space-between;padding:7px 10px;border-bottom:1px solid var(--border-light);background:#fff7ed;border-radius:6px;">
                <span style="color:#92400e;font-weight:600;"><i class="fas fa-calendar-check" style="margin-right:4px;"></i> Total Setelah / Tahun</span>
                <span style="font-weight:800;color:#dc2626;">Rp {{ number_format($cba['total_biaya_baru'],0,',','.') }}</span>
            </div>
            @endif

            {{-- HASIL ROI/PAYBACK/BCR TIDAK DITAMPILKAN DI SINI --}}
            {{-- User harus klik tombol "Hitung ROI/Payback/BCR" di halaman detail request --}}
            {{-- untuk melihat dan menyimpan hasil perhitungan --}}

        </div>
    </div>
</div>
@endif

</div>{{-- /sidebar-sticky --}}
</div>{{-- /right --}}
</div>{{-- /cba-grid --}}
@endsection

@section('scripts')
<script>
// ══════════════════════════════════════════════════════
// CONSTANTS
// ══════════════════════════════════════════════════════
var CAT_TYPE  = '{{ $catType }}';
var BASE_COST = {{ (int)($assetRequest->estimated_price * $assetRequest->quantity) }};
var ECON_LIFE = {{ (float)($assetRequest->economic_life ?? round(($assetRequest->duration_months ?? 12)/12, 1)) }};

// State: biaya aset lama yang dipilih sebagai acuan
var histAcuan = null; // null = belum pilih

// ══════════════════════════════════════════════════════
// HELPERS
// ══════════════════════════════════════════════════════
function fmtRp(n) {
    var abs = Math.abs(n || 0), pre = n < 0 ? '-Rp' : 'Rp';
    return pre + Math.round(abs).toLocaleString('id-ID');
}
function parseRupiahNumber(value) {
    return parseFloat(String(value || '').replace(/[^\d-]/g, '')) || 0;
}
function formatRupiahInput(el) {
    var value = String(el.value || '').replace(/\D/g, '');
    el.value = value ? Number(value).toLocaleString('id-ID') : '';
}
function initRupiahInputs() {
    document.querySelectorAll('.input-wrap input.form-input').forEach(function(el) {
        el.type = 'text';
        el.inputMode = 'numeric';
        el.autocomplete = 'off';
        el.dataset.rupiahInput = 'true';
        formatRupiahInput(el);
        el.addEventListener('input', function() {
            formatRupiahInput(el);
            calcCba();
        });
    });
}
function stripRupiahInputs() {
    document.querySelectorAll('[data-rupiah-input="true"]').forEach(function(el) {
        el.value = String(parseRupiahNumber(el.value));
    });
}
function getVal(id) {
    var el = document.getElementById('f_' + id);
    return el ? parseRupiahNumber(el.value) : 0;
}
function setText(id, html) { var el = document.getElementById(id); if (el) el.innerHTML = html; }
function setHidden(id, v)  { var el = document.getElementById(id); if (el) el.value = v; }
function showEl(id)  { var el = document.getElementById(id); if (el) el.style.display = ''; }
function hideEl(id)  { var el = document.getElementById(id); if (el) el.style.display = 'none'; }

function fmtSaving(v) {
    if (v > 0) return '<span style="color:#059669;font-weight:700;">+' + fmtRp(v) + '</span>';
    if (v < 0) return '<span style="color:#dc2626;font-weight:700;">' + fmtRp(v) + '</span>';
    return '<span style="color:var(--text-muted);">Rp 0</span>';
}

// ══════════════════════════════════════════════════════
// SELECT HISTORICAL — tampilkan acuan biaya lama
// ══════════════════════════════════════════════════════
function selectHistorical(id) {
    var row = document.getElementById('hist-row-' + id);
    if (!row) return;
    histAcuan = JSON.parse(row.getAttribute('data-hist'));

    // Highlight row
    document.querySelectorAll('.hist-table tbody tr').forEach(function(r) { r.classList.remove('selected-row'); });
    row.classList.add('selected-row');

    // Reset semua tombol
    document.querySelectorAll('.hist-use-btn').forEach(function(b) {
        b.classList.remove('active');
        b.innerHTML = '<i class="fas fa-check-circle"></i> Pilih';
    });
    var btn = document.getElementById('btn-hist-' + id);
    if (btn) { btn.classList.add('active'); btn.innerHTML = '<i class="fas fa-check"></i> Dipilih'; }

    // Set hidden field
    setHidden('h_selected_hist_id', id);

    // Tampilkan acuan strip sesuai kategori
    renderAcuanStrip();

    // Update sidebar acuan
    renderSidebarAcuan();

    // Recalculate
    calcCba();

    // Toast
    showToast('Aset lama "' + histAcuan.nama_aset + '" dipilih sebagai acuan');
}

function renderAcuanStrip() {
    if (!histAcuan) return;
    var h = histAcuan;

    if (CAT_TYPE === 'cloud') {
        showEl('acuan-cloud');
        setText('acuan_cloud_nama', h.nama_aset);
        setText('acuan_cloud_sub',   h.biaya_subscription ? fmtRp(h.biaya_subscription)+'/bln' : '—');
        setText('acuan_cloud_bw',    h.biaya_bandwidth    ? fmtRp(h.biaya_bandwidth)+'/bln'    : '—');
        setText('acuan_cloud_maint', h.biaya_maintenance_cloud ? fmtRp(h.biaya_maintenance_cloud)+'/bln' : '—');
        setText('acuan_cloud_dt',    h.downtime_cloud ? h.downtime_cloud+' jam/bln' : '—');
        setText('acuan_cloud_total', fmtRp(h.old_total_per_year)+'/thn');
        // Hint di field
        showHint('hint_biaya_langganan', 'Lama: '+fmtRp(h.biaya_subscription*12*(ECON_LIFE||1))+' total');
        showHint('hint_sub_baru',  'Lama: '+fmtRp(h.biaya_subscription)+'/bln');
        showHint('hint_bw_baru',   'Lama: '+fmtRp(h.biaya_bandwidth)+'/bln');
        showHint('hint_maint_baru','Lama: '+fmtRp(h.biaya_maintenance_cloud)+'/bln');
        showEl('savings-cloud');

    } else if (CAT_TYPE === 'server') {
        showEl('acuan-server');
        setText('acuan_server_nama',   h.nama_aset);
        setText('acuan_server_listrik',h.biaya_listrik ? fmtRp(h.biaya_listrik)+'/bln' : '—');
        setText('acuan_server_maint',  h.biaya_maintenance_server ? fmtRp(h.biaya_maintenance_server)+'/bln' : '—');
        setText('acuan_server_dt',     h.downtime_server ? h.downtime_server+' jam/bln' : '—');
        setText('acuan_server_total',  fmtRp(h.old_total_per_year)+'/thn');
        showHint('hint_server_listrik', 'Lama: '+fmtRp(h.biaya_listrik*12)+'/thn');
        showHint('hint_server_maint',   'Lama: '+fmtRp(h.biaya_maintenance_server*12)+'/thn');
        showEl('savings-server');

    } else if (CAT_TYPE === 'pc' || CAT_TYPE === 'laptop') {
        showEl('acuan-pc');
        setText('acuan_pc_nama',  h.nama_aset);
        setText('acuan_pc_maint', h.biaya_maintenance ? fmtRp(h.biaya_maintenance)+'/bln' : '—');
        setText('acuan_pc_ops',   h.biaya_operasional ? fmtRp(h.biaya_operasional)+'/bln' : '—');
        setText('acuan_pc_total', fmtRp(h.old_total_per_year)+'/thn');
        showHint('hint_pc_maint',   'Lama: '+fmtRp(h.biaya_maintenance)+'/bln');
        showHint('hint_pc_ops',     'Lama: '+fmtRp(h.biaya_operasional)+'/bln');
        showEl('savings-pc');

    } else {
        showEl('acuan-other');
        setText('acuan_other_nama',  h.nama_aset);
        setText('acuan_other_maint', h.biaya_maintenance ? fmtRp(h.biaya_maintenance)+'/bln' : '—');
        setText('acuan_other_ops',   h.biaya_operasional ? fmtRp(h.biaya_operasional)+'/bln' : '—');
        setText('acuan_other_total', fmtRp(h.old_total_per_year)+'/thn');
        showHint('hint_other_maint', 'Lama: '+fmtRp(h.biaya_maintenance)+'/bln');
        showHint('hint_other_ops',   'Lama: '+fmtRp(h.biaya_operasional)+'/bln');
        showEl('savings-other');
    }
}

function showHint(id, text) {
    var el = document.getElementById(id);
    if (el) { el.textContent = '← '+text; el.style.display = ''; }
}

function renderSidebarAcuan() {
    if (!histAcuan) return;
    var h = histAcuan;
    showEl('card_acuan_selected');
    setText('sb_acuan_nama', h.nama_aset + (h.merk ? ' — '+h.merk : ''));
    var det = '';
    if (CAT_TYPE === 'cloud') {
        if (h.biaya_subscription) det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Subscription/Bln</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_subscription)+'</span></div>';
        if (h.biaya_bandwidth)    det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Bandwidth/Bln</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_bandwidth)+'</span></div>';
        if (h.biaya_maintenance_cloud) det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Maintenance/Bln</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_maintenance_cloud)+'</span></div>';
    } else if (CAT_TYPE === 'server') {
        if (h.biaya_listrik)            det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Listrik/Bln</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_listrik)+'</span></div>';
        if (h.biaya_maintenance_server) det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Maintenance/Bln</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_maintenance_server)+'</span></div>';
    } else {
        if (h.biaya_maintenance) det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Maintenance/Thn</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_maintenance)+'</span></div>';
        if (h.biaya_operasional) det += '<div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Operasional/Thn</span><span style="font-weight:700;color:#dc2626;">'+fmtRp(h.biaya_operasional)+'</span></div>';
    }
    setText('sb_acuan_detail', det || '<span style="color:#94a3b8;">Tidak ada data biaya</span>');
    setText('sb_acuan_total', fmtRp(h.old_total_per_year)+'/thn');
}

function clearHistorical() {
    histAcuan = null;
    setHidden('h_selected_hist_id', '');
    document.querySelectorAll('.hist-use-btn').forEach(function(b) {
        b.classList.remove('active');
        b.innerHTML = '<i class="fas fa-check-circle"></i> Pilih';
    });
    document.querySelectorAll('.hist-table tbody tr').forEach(function(r) { r.classList.remove('selected-row'); });
    ['acuan-cloud','acuan-pc','acuan-server','acuan-other'].forEach(hideEl);
    ['savings-cloud','savings-pc','savings-server','savings-other'].forEach(hideEl);
    hideEl('card_acuan_selected');
    document.querySelectorAll('.acuan-hint').forEach(function(e){ e.style.display='none'; });
    calcCba();
}

function calcCba() {
    var econLife = (CAT_TYPE === 'pc' || CAT_TYPE === 'laptop') ? (getVal('umur_ekonomis_pc') || ECON_LIFE) : ECON_LIFE;
    var biayaTambahan = 0;   // biaya satu kali (pengiriman, setup, dll)
    var biayaBaruThn  = 0;   // biaya operasional aset baru per tahun
    var biayaBaruBln  = 0;   // biaya operasional aset baru per bulan
    var biayaLamaThn  = histAcuan ? histAcuan.old_total_per_year : 0;
    var penghematanThn = 0;

    if (CAT_TYPE === 'cloud') {
        biayaTambahan = getVal('biaya_langganan') + getVal('biaya_migrasi_setup') + getVal('biaya_security_ssl') + getVal('biaya_training_cloud');
        var subBaru   = getVal('biaya_sub_baru_per_bulan') * 12;
        var bwBaru    = getVal('biaya_bw_baru_per_bulan')  * 12;
        var maintBaru = getVal('biaya_maint_baru_per_bulan') * 12;
        biayaBaruThn  = subBaru + bwBaru + maintBaru;
        biayaBaruBln  = biayaBaruThn / 12;

        if (histAcuan) {
            var subLama   = histAcuan.biaya_subscription * 12;
            var bwLama    = histAcuan.biaya_bandwidth * 12;
            var maintLama = histAcuan.biaya_maintenance_cloud * 12;
            penghematanThn = (subLama - subBaru) + (bwLama - bwBaru) + (maintLama - maintBaru);
            // Update savings breakdown
            setText('sb_cloud_lama', fmtRp(biayaLamaThn));
            setText('sb_cloud_baru', fmtRp(biayaBaruThn));
            setText('sb_cloud_hemat', fmtSaving(penghematanThn));
        }

    } else if (CAT_TYPE === 'pc' || CAT_TYPE === 'laptop') {
        // Harga Investasi = field baru (harga beli + biaya awal)
        var hargaInvestasi = getVal('harga_investasi_pc');
        var maintBaru      = getVal('biaya_maintenance_baru');      // per bulan
        var listrikBaru    = getVal('biaya_listrik_pc');            // per bulan
        var umurEkonomis   = getVal('umur_ekonomis_pc') || ECON_LIFE;

        // Total Setelah per Bulan = Maintenance + Listrik
        var totalBulanan   = maintBaru + listrikBaru;
        // Total Setelah per Tahun (1 tahun) = totalBulanan × 12
        var totalPerTahun  = totalBulanan * 12;
        // Total selama umur ekonomis = totalPerTahun × umur
        var totalTahunan   = totalPerTahun * umurEkonomis;

        // Total Investasi = Harga Investasi (satu kali)
        biayaTambahan  = hargaInvestasi;
        // Biaya operasional per tahun untuk TCO
        biayaBaruThn   = totalPerTahun;
        biayaBaruBln   = totalBulanan;

        // Update display kalkulasi otomatis
        setText('pc_maint_display',   fmtRp(maintBaru));
        setText('pc_listrik_display', fmtRp(listrikBaru));
        setText('pc_total_bulanan',   fmtRp(totalBulanan));
        setText('pc_total_per_tahun', fmtRp(totalPerTahun));
        setText('pc_total_tahunan',   fmtRp(totalTahunan));
        setText('pc_umur_display',    umurEkonomis);

        // Penghematan vs aset lama
        if (histAcuan) {
            var lamaThn = histAcuan.old_total_per_year;
            penghematanThn = lamaThn - totalPerTahun;
            setText('sb_pc_maint_lama',  fmtRp(lamaThn));
            setText('sb_pc_maint_baru',  fmtRp(totalPerTahun));
            setText('sb_pc_hemat_maint', fmtSaving(penghematanThn));
            setText('sb_pc_ops_lama',    '');
            setText('sb_pc_ops_baru',    '');
            setText('sb_pc_hemat_ops',   '');
            setText('sb_pc_total',       fmtSaving(penghematanThn * umurEkonomis));
        }

    } else if (CAT_TYPE === 'server') {
        biayaTambahan = getVal('biaya_instalasi_server') + getVal('biaya_infrastruktur_server');
        var listrikBaru = getVal('biaya_listrik_server_baru');
        var maintBaru   = getVal('biaya_maintenance_server_baru');
        biayaBaruThn    = listrikBaru + maintBaru;
        biayaBaruBln    = biayaBaruThn / 12;

        if (histAcuan) {
            var listrikLama = histAcuan.biaya_listrik * 12;
            var maintLama   = histAcuan.biaya_maintenance_server * 12;
            var hListrik    = listrikLama - listrikBaru;
            var hMaint      = maintLama   - maintBaru;
            penghematanThn  = hListrik + hMaint;
            setText('sb_srv_listrik_lama',  fmtRp(listrikLama));
            setText('sb_srv_listrik_baru',  fmtRp(listrikBaru));
            setText('sb_srv_hemat_listrik', fmtSaving(hListrik));
            setText('sb_srv_maint_lama',    fmtRp(maintLama));
            setText('sb_srv_maint_baru',    fmtRp(maintBaru));
            setText('sb_srv_hemat_maint',   fmtSaving(hMaint));
            setText('sb_srv_total',         fmtSaving(penghematanThn));
        }

    } else {
        biayaTambahan = getVal('biaya_pengiriman_instalasi') + getVal('biaya_pelatihan');
        var maintBaru = getVal('biaya_maintenance_baru_other');
        var opsBaru   = getVal('biaya_operasional_baru_other');
        biayaBaruThn  = maintBaru + opsBaru;
        biayaBaruBln  = biayaBaruThn / 12;

        if (histAcuan) {
            var maintLama = histAcuan.biaya_maintenance;
            var opsLama   = histAcuan.biaya_operasional;
            var hMaint    = maintLama - maintBaru;
            var hOps      = opsLama   - opsBaru;
            penghematanThn = hMaint + hOps;
            setText('sb_oth_maint_lama',  fmtRp(maintLama));
            setText('sb_oth_maint_baru',  fmtRp(maintBaru));
            setText('sb_oth_hemat_maint', fmtSaving(hMaint));
            setText('sb_oth_ops_lama',    fmtRp(opsLama));
            setText('sb_oth_ops_baru',    fmtRp(opsBaru));
            setText('sb_oth_hemat_ops',   fmtSaving(hOps));
            setText('sb_oth_total',       fmtSaving(penghematanThn));
        }
    }

    // ── Penghematan/Thn = Total Sebelum per Tahun (aset lama dari master data)
    //    − Total Setelah per Tahun (aset baru). Rumus tunggal & konsisten untuk semua kategori. ──
    if (histAcuan) {
        penghematanThn = biayaLamaThn - biayaBaruThn;
    } else {
        penghematanThn = 0;
    }

    // ── Hitung ROI, Payback, BCR dengan rumus yang benar ────────────────
    var investasiAwal    = (CAT_TYPE === 'pc' || CAT_TYPE === 'laptop')
                           ? (getVal('harga_investasi_pc') || BASE_COST)
                           : BASE_COST;
    var benefitBasisThn  = penghematanThn;

    // Update sidebar
    setText('r_total_biaya_baru', fmtRp(biayaBaruThn));

    if (histAcuan) {
        var savSign = penghematanThn >= 0 ? '+' : '';
        setText('r_penghematan_thn',   savSign + fmtRp(penghematanThn) + '/thn');
        
        // Hitung penghematan per bulan (Penghematan/Thn ÷ 12)
        var penghematanBln = penghematanThn / 12;
        var blnSign = penghematanBln >= 0 ? '+' : '';
        setText('r_penghematan_bln', blnSign + fmtRp(penghematanBln) + '/bln');
        var blnEl = document.getElementById('r_penghematan_bln');
        if (blnEl) blnEl.style.color = penghematanBln >= 0 ? '#0284c7' : '#dc2626';
        
        var benefitSign = benefitBasisThn >= 0 ? '+' : '';
        setText('r_penghematan_total', benefitSign + fmtRp(benefitBasisThn * econLife));

        var savCard = document.getElementById('r_saving_card');
        if (savCard) {
            savCard.style.background  = penghematanThn >= 0 ? '#f0fdf4' : '#fff1f2';
            savCard.style.borderColor = penghematanThn >= 0 ? '#bbf7d0' : '#fecaca';
        }
        var savEl = document.getElementById('r_penghematan_thn');
        if (savEl) savEl.style.color = penghematanThn >= 0 ? '#059669' : '#dc2626';
        setText('r_saving_sub', penghematanThn >= 0
            ? 'Biaya lama/thn − Biaya baru/thn'
            : 'Biaya baru lebih mahal dari aset lama');
    } else {
        setText('r_penghematan_thn',   '—');
        setText('r_penghematan_bln',   '—');
        setText('r_penghematan_total', '—');
        setText('r_saving_sub',        'Pilih aset lama sebagai acuan');
    }

    // ── Hitung ROI, Payback, BCR dengan rumus yang baru ────────────────
    // Investasi Awal = BASE_COST (harga beli saja)
    // Total Benefit  = penghematan per tahun × econLife
    // Benefit CBA    = penghematan bersih dari biaya lama - biaya baru.
    // ROI            = ((Total Benefit - Harga Pembelian) / Umur Ekonomis) / Harga Pembelian × 100%
    // Payback        = Investasi Awal / Benefit Rata-Rata per Tahun
    // BCR            = Total Benefit / Harga Pembelian

    var benefitPerBulan  = histAcuan ? (benefitBasisThn / 12) : 0;
    var biayaOpPerBulan  = 0;

    var annualBenefit    = benefitPerBulan * 12;
    var annualOpCost     = biayaOpPerBulan * 12;

    var totalBenefitCalc = annualBenefit * econLife;
    var totalOpCostCalc  = annualOpCost  * econLife;
    var totalCostCalc    = investasiAwal + totalOpCostCalc;

    var roiTotalCalc = investasiAwal > 0
        ? ((totalBenefitCalc - investasiAwal) / investasiAwal) * 100
        : 0;
    var roiTahunanCalc = econLife > 0 ? roiTotalCalc / econLife : 0;
    var roiCalc = roiTahunanCalc;

    var paybackCalc  = annualBenefit > 0 ? investasiAwal / annualBenefit : econLife;
    var bcrCalc      = investasiAwal > 0 ? (totalBenefitCalc / investasiAwal) : 0;

    // Format payback ke "X Tahun Y Bulan"
    var paybackYears  = Math.floor(paybackCalc);
    var paybackMonths = Math.round((paybackCalc - paybackYears) * 12);
    if (paybackMonths >= 12) { paybackYears++; paybackMonths = 0; }
    var paybackLabel = paybackYears + ' Tahun' + (paybackMonths > 0 ? ' ' + paybackMonths + ' Bulan' : '');

    // Update hidden fields
    setHidden('h_total_biaya_lama',        Math.round(histAcuan ? histAcuan.old_total_per_year * econLife : 0));
    setHidden('h_total_biaya_baru',        Math.round(biayaBaruThn));
    setHidden('h_total_investasi',         Math.round(investasiAwal));
    setHidden('h_total_penghematan',       Math.round(totalBenefitCalc));
    setHidden('h_total_setelah_per_bulan', Math.round(biayaBaruBln));
    setHidden('h_total_setelah_per_tahun', Math.round(biayaBaruThn));
    setHidden('h_net_benefit',             Math.round(totalBenefitCalc - investasiAwal));
    setHidden('h_roi',                     roiTahunanCalc.toFixed(2));
    setHidden('h_roi_tahunan',             roiTahunanCalc.toFixed(2));
    setHidden('h_roi_total',               roiTotalCalc.toFixed(2));
    setHidden('h_payback',                 paybackCalc.toFixed(4));
    setHidden('h_bcr',                     bcrCalc.toFixed(4));

    // ── Update semua elemen sidebar ──────────────────────────────────────
    if (histAcuan) {
        // ROI
        var roiTahunanEl = document.getElementById('r_roi_tahunan');
        if (roiTahunanEl) {
            roiTahunanEl.textContent = roiTahunanCalc.toFixed(2) + '%';
            roiTahunanEl.style.color = roiTahunanCalc > 0 ? '#059669' : '#dc2626';
        }
        var roiTotalEl = document.getElementById('r_roi_total');
        if (roiTotalEl) {
            roiTotalEl.textContent = roiTotalCalc.toFixed(2) + '%';
            roiTotalEl.style.color = roiTotalCalc > 0 ? '#059669' : '#dc2626';
        }
        // Payback
        var pbpEl = document.getElementById('r_payback');
        if (pbpEl) pbpEl.textContent = paybackLabel;

        // BCR
        var bcrEl = document.getElementById('r_bcr');
        if (bcrEl) {
            bcrEl.textContent  = bcrCalc.toFixed(2) + (bcrCalc >= 1 ? '' : '');
            bcrEl.style.color  = bcrCalc >= 1 ? '#059669' : '#dc2626';
        }

        // Verdict — gabungkan ROI + BCR
        var verdict2 = document.getElementById('r_verdict');
        if (verdict2) {
            var isLayakCba = roiTotalCalc > 0 && bcrCalc >= 1;
            if (isLayakCba) {
                verdict2.className = 'verdict-banner vb-layak';
                verdict2.innerHTML = '<div class="vb-icon"><i class="fas fa-check-circle"></i></div><div>'
                    + '<div class="vb-title">Investasi Layak</div>'
                    + '<div class="vb-sub">ROI' + roiTotalCalc.toFixed(2) + '% | BCR ' + bcrCalc.toFixed(2) + '</div>'
                    + '</div>';
            } else {
                verdict2.className = 'verdict-banner vb-tolak';
                var alasan = roiTotalCalc <= 0 ? 'ROInegatif (' + roiTotalCalc.toFixed(2) + '%)' : 'BCR ' + bcrCalc.toFixed(2) + ' < 1';
                verdict2.innerHTML = '<div class="vb-icon"><i class="fas fa-exclamation-triangle"></i></div><div>'
                    + '<div class="vb-title">Investasi Tidak Layak</div>'
                    + '<div class="vb-sub">' + alasan + '</div>'
                    + '</div>';
            }
        }
    } else {
        // Belum ada acuan
        var roiTahunanEl = document.getElementById('r_roi_tahunan'); if (roiTahunanEl) { roiTahunanEl.textContent = '—'; roiTahunanEl.style.color = '#a85677'; }
        var roiTotalEl = document.getElementById('r_roi_total'); if (roiTotalEl) { roiTotalEl.textContent = '—'; roiTotalEl.style.color = '#a85677'; }
        var pbpEl = document.getElementById('r_payback'); if (pbpEl) pbpEl.textContent = '—';
        var bcrEl = document.getElementById('r_bcr'); if (bcrEl) { bcrEl.textContent = '—'; bcrEl.style.color = '#a85677'; }
        var verdict2 = document.getElementById('r_verdict');
        if (verdict2) {
            verdict2.className = 'verdict-banner vb-neutral';
            verdict2.innerHTML = '<div class="vb-icon">️</div><div><div class="vb-title">Pilih aset lama sebagai acuan</div><div class="vb-sub">ROI, Payback, BCR akan dihitung otomatis</div></div>';
        }
    }

    // Enable submit jika ada acuan dan ada data biaya yang diisi
    var btn = document.getElementById('btnSubmitCba');
    if (btn) {
        var hasData = histAcuan && (biayaTambahan > 0 || biayaBaruThn > 0
            || (CAT_TYPE === 'pc' || CAT_TYPE === 'laptop' ? getVal('harga_investasi_pc') > 0 : false));
        btn.disabled = !hasData;
    }

}

// ══════════════════════════════════════════════════════
// REKOMENDASI
// ══════════════════════════════════════════════════════
// ══════════════════════════════════════════════════════
// FORM VALIDATION
// ══════════════════════════════════════════════════════
document.getElementById('cbaForm').addEventListener('submit', function(e) {
    if (!histAcuan) { e.preventDefault(); alert('Pilih aset lama sebagai acuan terlebih dahulu.'); return; }
    calcCba();
    // Warning dihapus - data langsung disimpan tanpa peringatan
    stripRupiahInputs();
});

// ══════════════════════════════════════════════════════
// TOAST
// ══════════════════════════════════════════════════════
function showToast(msg) {
    var t = document.getElementById('cbaToast');
    if (!t) {
        t = document.createElement('div'); t.id = 'cbaToast';
        t.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#059669;color:white;padding:13px 22px;border-radius:10px;box-shadow:0 4px 20px rgba(5,150,105,.4);z-index:99999;font-weight:700;font-size:13px;display:flex;align-items:center;gap:9px;transition:opacity .4s;white-space:nowrap;';
        document.body.appendChild(t);
    }
    t.innerHTML = '<i class="fas fa-check-circle"></i> ' + msg;
    t.style.opacity = '1';
    clearTimeout(t._t);
    t._t = setTimeout(function(){ t.style.opacity='0'; }, 3000);
}

// ══════════════════════════════════════════════════════
// INIT
// ══════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    initRupiahInputs();
    calcCba();

    // Auto-preview aset yang dipilih staff
    @if($replacedAsset)
    var rRow = document.getElementById('hist-row-{{ $replacedAsset->id }}');
    if (rRow) selectHistorical({{ $replacedAsset->id }});
    @endif
});
</script>
@endsection
