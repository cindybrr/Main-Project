@extends('layouts.app')

@section('title', 'Chart of Accounts - Asset Management')
@section('page-title', 'Chart of Accounts (COA)')

@section('styles')
<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .btn-add {
        background: linear-gradient(135deg, var(--accent-orange) 0%, #d97706 100%);
        color: white;
        padding: 14px 28px;
        border-radius: var(--r-md);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
    }
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
        color: white;
    }

    /* ── Filter ── */
    .filter-section {
        background-color: var(--bg-card);
        padding: 25px;
        border-radius: var(--r-lg);
        margin-bottom: 25px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }

    .filter-row {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 160px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-dark);
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-dark);
        background-color: var(--bg-card);
        transition: all 0.2s ease;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200,0,94,0.1);
    }

    .btn-filter {
        padding: 12px 24px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-filter:hover { transform: translateY(-2px); box-shadow: var(--shadow-sm); }

    .btn-reset {
        padding: 12px 20px;
        background: var(--bg-page);
        color: var(--text-secondary);
        border: none;
        border-radius: var(--r-md);
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-reset:hover { background: var(--pink-200); color: var(--text-primary); }

    /* ── Table ── */
    .table-responsive {
        overflow-x: auto;
        border-radius: var(--r-md);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background-color: var(--bg-card);
    }

    .data-table thead {
        background: var(--bg-page);
        color: var(--text-secondary);
    }

    .data-table th {
        padding: 15px;
        text-align: left;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        vertical-align: middle;
    }

    .data-table tbody tr { transition: background-color 0.2s ease; }
    .data-table tbody tr:hover { background-color: #fafafa; }
    .data-table tbody tr:last-child td { border-bottom: none; }

    /* ── Badges ── */
    .no-akun-badge {
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        color: var(--primary-color);
        background: var(--bg-page);
        padding: 3px 10px;
        border-radius: var(--r-sm);
    }

    .jenis-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .jenis-Aset       { background: var(--bg-page); color: var(--text-secondary); }
    .jenis-Kewajiban  { background: #fee2e2; color: #991b1b; }
    .jenis-Ekuitas    { background: #d1fae5; color: #065f46; }
    .jenis-Pendapatan { background: #fef3c7; color: #92400e; }
    .jenis-Beban      { background: var(--bg-page); color: #6b21a8; }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-active   { background: #d1fae5; color: #065f46; }
    .status-inactive { background: var(--bg-card); color: var(--text-muted); }

    /* ── Action button ── */
    .btn-action {
        padding: 6px 12px;
        border: none; border-radius: var(--r-sm);
        cursor: pointer; font-size: 12px;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 5px;
        transition: all 0.2s ease; white-space: nowrap;
    }
    .btn-edit-act { background: var(--info-color); color: white; }
    .btn-edit-act:hover { background: var(--pink-500); color: white; }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 64px; margin-bottom: 20px; opacity: 0.3; }
    .empty-state h4 { margin-bottom: 10px; color: var(--text-dark); }

    @media (max-width: 768px) {
        .header-actions { flex-direction: column; align-items: stretch; }
        .btn-add { justify-content: center; }
        .data-table th, .data-table td { padding: 10px 8px; }
    }
</style>
@endsection

@section('content')

{{-- Header --}}
<div class="header-actions">
    <div>
        <h4 style="margin:0; color:var(--text-dark);">
            <i class="fas fa-list-ol"></i> Daftar Akun (COA)
        </h4>
        <p style="margin:5px 0 0; color:var(--text-secondary); font-size:14px;">
            Kelola Chart of Accounts untuk pencatatan jurnal otomatis
        </p>
    </div>
    <a href="{{ route('finance.coa.create') }}" class="btn-add">
        <i class="fas fa-plus-circle"></i>
        <span>Tambah Akun</span>
    </a>
</div>

{{-- Filter --}}
<div class="filter-section">
    <form method="GET" action="{{ route('finance.coa.index') }}">
        <div class="filter-row">
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Cari</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="No. akun / nama akun...">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-tag"></i> Kelompok Akun</label>
                <select name="jenis">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $j)
                        <option value="{{ $j }}" {{ $jenis === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fas fa-layer-group"></i> Jenis Akun</label>
                <select name="kelompok">
                    <option value="">Semua Kelompok</option>
                    @foreach($kelompokList as $k)
                        <option value="{{ $k }}" {{ $kelompok === $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if($search || $jenis || $kelompok)
                <a href="{{ route('finance.coa.index') }}" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">
        @if($accounts->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:120px;">No. Akun</th>
                        <th>Nama Akun</th>
                        <th style="width:130px;">Kelompok Akun</th>
                        <th>Jenis Akun</th>
                        <th style="width:120px;">Saldo Awal</th>
                        <th style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $i => $akun)
                    <tr>
                        <td>{{ $accounts->firstItem() + $i }}</td>
                        <td><span class="no-akun-badge">{{ $akun->no_akun }}</span></td>
                        <td><strong>{{ $akun->nama_akun }}</strong></td>
                        <td>
                            <span class="jenis-badge jenis-{{ $akun->jenis_akun }}">
                                {{ $akun->jenis_akun }}
                            </span>
                        </td>
                        <td style="color:var(--text-secondary);">{{ $akun->kelompok_akun }}</td>
                        <td style="text-align:right; font-weight:600;">Rp {{ number_format($akun->saldo_awal, 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('finance.coa.edit', $akun) }}" class="btn-action btn-edit-act">
                                <i class="fas fa-pencil-alt"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="padding:20px;">
            {{ $accounts->withQueryString()->links() }}
        </div>

        @else
        <div class="empty-state">
            <i class="fas fa-list-ol"></i>
            <h4>Belum Ada Akun</h4>
            <p>Mulai dengan menambahkan akun pertama.</p>
            <a href="{{ route('finance.coa.create') }}" class="btn-add" style="margin-top:20px; display:inline-flex;">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Akun Pertama</span>
            </a>
        </div>
        @endif
    </div>
</div>

@endsection
