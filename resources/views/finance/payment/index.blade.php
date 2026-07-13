@extends('layouts.app')

@section('title', 'Pembayaran Aset')
@section('page-title', 'Pembayaran Aset')

@section('styles')
<style>
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 28px;
    }
    .page-header h3 { font-weight: 800; margin: 0 0 4px; }
    .page-header p  { color: var(--text-muted); margin: 0; font-size: 14px; }

    .stats-row {
        display: grid; grid-template-columns: repeat(3, 1fr);
        gap: 16px; margin-bottom: 28px;
    }
    .stat-box {
        background: var(--bg-card); border-radius: var(--r-lg);
        padding: 20px 22px; box-shadow: var(--shadow-sm);
        border-left: 4px solid;
    }
    .stat-box.green  { border-left-color: #10b981; }
    .stat-box.blue   { border-left-color: #ff6fab; }
    .stat-box.purple { border-left-color: var(--text-secondary); }
    .stat-box .sb-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; }
    .stat-box .sb-value { font-size: 26px; font-weight: 800; color: var(--text-primary); }

    .section-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 28px;
    }
    .section-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .section-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }

    table { width: 100%; border-collapse: collapse; }
    thead th {
        padding: 11px 16px; background: var(--bg-card);
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; color: var(--text-secondary); text-align: left;
        border-bottom: 1px solid var(--border);
    }
    tbody td {
        padding: 13px 16px; font-size: 14px; color: var(--text-primary);
        border-bottom: 1px solid var(--border-light); vertical-align: middle;
    }
    tbody tr:hover { background-color: #fafafa; }

    .badge-approved { background:#d1fae5; color:#065f46; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-paid     { background:var(--bg-page); color:var(--text-secondary); padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
    .badge-method   { background:var(--bg-card); color:var(--text-secondary); padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }

    .btn-pay {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; background: linear-gradient(135deg,#10b981,#059669);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 13px; font-weight: 700; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
    }
    .btn-pay:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,0.4); color: white; }

    .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 48px; margin-bottom: 14px; display: block; }

    .alert-success {
        background: #d1fae5; border-left: 4px solid #10b981;
        border-radius: var(--r-md); padding: 14px 18px; margin-bottom: 20px;
        color: #065f46; font-weight: 600; display: flex; align-items: center; gap: 10px;
    }
    .alert-error {
        background: #fee2e2; border-left: 4px solid #ef4444;
        border-radius: var(--r-md); padding: 14px 18px; margin-bottom: 20px;
        color: #991b1b; font-weight: 600; display: flex; align-items: center; gap: 10px;
    }

    .manager-info { font-size: 12px; color: var(--text-muted); margin-top: 3px; }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h3>Pembayaran Aset</h3>
        <p>Eksekusi pembayaran untuk pengajuan yang telah disetujui Manager. Setiap transaksi otomatis tercatat di Jurnal Umum & Buku Besar.</p>
    </div>
    <a href="{{ route('finance.dashboard') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border:2px solid var(--pink-600);color:var(--pink-600);border-radius:8px;text-decoration:none;font-weight:600;font-size:14px;transition:all 0.2s;" onmouseover="this.style.background='var(--accent-600)';this.style.color='white'" onmouseout="this.style.background='transparent';this.style.color='var(--accent-600)'">
        <i class="fas fa-arrow-left"></i> Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<!-- Stats -->
<div class="stats-row">
    <div class="stat-box green">
        <div class="sb-label">Menunggu Pembayaran</div>
        <div class="sb-value">{{ $countApproved }}</div>
    </div>
    <div class="stat-box blue">
        <div class="sb-label">Sudah Dibayar</div>
        <div class="sb-value">{{ $countPaid }}</div>
    </div>
    <div class="stat-box purple">
        <div class="sb-label">Total Dana Dicairkan</div>
        <div class="sb-value" style="font-size:18px;">Rp {{ number_format($totalDisbursed, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Menunggu Pembayaran -->
<div class="section-card">
    <div class="section-header">
        <i class="fas fa-clock" style="color:#f59e0b; font-size:18px;"></i>
        <h5>Menunggu Pembayaran — Disetujui Manager</h5>
        @if($pendingPayments->count() > 0)
            <span style="margin-left:auto; background:#fef3c7; color:#92400e; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700;">{{ $pendingPayments->count() }} item</span>
        @endif
    </div>

    @if($pendingPayments->isEmpty())
        <div class="empty-state">
            <i class="fas fa-check-double" style="color:#10b981;"></i>
            <p style="font-size:15px; font-weight:600; color:var(--text-primary);">Semua pengajuan sudah dibayar</p>
            <p>Tidak ada pengajuan dengan status "Disetujui" yang menunggu pembayaran.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pengajuan</th>
                        <th>Nama Aset</th>
                        <th>Staff Pengaju</th>
                        <th>Total Nilai</th>
                        <th>Disetujui Manager</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingPayments as $req)
                    <tr>
                        <td>
                            <strong style="font-family:monospace; color:var(--pink-600);">{{ $req->request_code }}</strong>
                        </td>
                        <td>
                            <strong>{{ $req->asset_name }}</strong>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $req->category->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div>{{ $req->staff->name }}</div>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $req->staff->email }}</div>
                        </td>
                        <td>
                            <strong style="color:#059669; font-size:15px;">Rp {{ number_format($req->estimated_price * $req->quantity, 0, ',', '.') }}</strong>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $req->quantity }} unit × Rp {{ number_format($req->estimated_price, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            @if($req->managerApproval)
                                <div style="font-size:13px;">{{ $req->managerApproval->created_at->format('d M Y') }}</div>
                                <div class="manager-info"><i class="fas fa-user-tie"></i> Manager</div>
                            @else
                                <span style="color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td><span class="badge-approved">Disetujui</span></td>
                        <td style="text-align:center;">
                            <a href="{{ route('finance.payment.disburse', $req->id) }}" class="btn-pay">
                                <i class="fas fa-money-check-alt"></i> Bayar Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Riwayat Pembayaran -->
<div class="section-card">
    <div class="section-header">
        <i class="fas fa-history" style="color:#ff6fab; font-size:18px;"></i>
        <h5>Riwayat Pembayaran</h5>
    </div>

    @if($completedPayments->isEmpty())
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <p>Belum ada riwayat pembayaran.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Aset</th>
                        <th>Jumlah Dibayar</th>
                        <th>Metode</th>
                        <th>Diproses Oleh</th>
                        <th>Jurnal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($completedPayments as $d)
                    <tr>
                        <td>{{ $d->disbursement_date->format('d M Y') }}</td>
                        <td>
                            <strong>{{ $d->assetRequest->asset_name ?? '-' }}</strong>
                            <div style="font-size:12px; color:var(--text-muted); font-family:monospace;">{{ $d->assetRequest->request_code ?? '' }}</div>
                        </td>
                        <td><strong style="color:#059669;">Rp {{ number_format($d->amount, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge-method">
                                @if($d->payment_method === 'transfer') Transfer Bank
                                @elseif($d->payment_method === 'cash') Tunai
                                @else {{ ucfirst($d->payment_method) }}
                                @endif
                            </span>
                        </td>
                        <td>{{ $d->finance->name ?? '-' }}</td>
                        <td>
                            @php
                                $journal = \App\Models\JournalEntry::where('fund_disbursement_id', $d->id)->first();
                            @endphp
                            @if($journal)
                                <span style="background:var(--pink-100); color:var(--pink-500); padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; font-family:monospace;">
                                    {{ $journal->no_ref }}
                                </span>
                            @else
                                <span style="color:var(--text-muted); font-size:12px;">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
