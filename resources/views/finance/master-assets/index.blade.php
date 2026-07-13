@extends('layouts.app')

@section('title', 'Aset Lama')
@section('page-title', 'Aset Lama')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all .2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
    .stat-card.blue   { border-left-color: #ff6fab; }
    .stat-card.green  { border-left-color: #10b981; }
    .stat-card.gray   { border-left-color: var(--text-muted); }
    .stat-card.red    { border-left-color: #ef4444; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 5px; }
    .stat-value { font-size: 28px; font-weight: 800; line-height: 1; }
    .stat-card.blue  .stat-value { color: #ff6fab; }
    .stat-card.green .stat-value { color: #10b981; }
    .stat-card.gray  .stat-value { color: var(--text-muted); }
    .stat-card.red   .stat-value { color: #ef4444; }
    .stat-icon { width: 46px; height: 46px; border-radius: var(--r-md); display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .stat-card.blue  .stat-icon { background: rgba(240,25,125,.1);  color: #ff6fab; }
    .stat-card.green .stat-icon { background: rgba(16,185,129,.1);  color: #10b981; }
    .stat-card.gray  .stat-icon { background: rgba(148,163,184,.1); color: var(--text-muted); }
    .stat-card.red   .stat-icon { background: rgba(239,68,68,.1);   color: #ef4444; }

    .filter-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        padding: 18px 22px; box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .filter-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 140px; }
    .filter-group label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .4px; }
    .filter-input {
        padding: 9px 12px; border: 1.5px solid var(--pink-100); border-radius: var(--r-md);
        font-size: 13px; color: var(--text-primary); background: var(--bg-card); width: 100%;
        transition: border-color .2s;
    }
    .filter-input:focus { outline: none; border-color: var(--primary-color); }

    .table-card { background: var(--bg-card); border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden; }
    .table-card-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        display: flex; justify-content: space-between; align-items: center;
    }
    .table-card-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }

    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: var(--bg-page); }
    .data-table th {
        padding: 12px 16px; text-align: left; font-size: 12px;
        font-weight: 600; color: var(--text-secondary); text-transform: uppercase;
        letter-spacing: .5px; white-space: nowrap;
    }
    .data-table td {
        padding: 13px 16px; border-bottom: 1px solid var(--border-light);
        font-size: 13px; color: var(--text-primary); vertical-align: middle;
    }
    .data-table tbody tr:nth-child(even) { background: var(--bg-card); }
    .data-table tbody tr:hover { background-color: #fafafa; }
    .data-table tbody tr:last-child td { border-bottom: none; }

    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700; white-space: nowrap;
    }
    .badge-aktif       { background: #d1fae5; color: #065f46; }
    .badge-tidak_aktif { background: #fef3c7; color: #92400e; }
    .badge-dihapuskan  { background: #fee2e2; color: #991b1b; }
    .badge-baik        { background: var(--bg-page); color: var(--text-secondary); }
    .badge-rusak_ringan { background: #fef3c7; color: #92400e; }
    .badge-rusak_berat  { background: #fee2e2; color: #991b1b; }

    .asset-code {
        font-family: monospace; font-size: 11px; font-weight: 700;
        background: var(--bg-card); color: var(--text-secondary);
        padding: 2px 7px; border-radius: 4px;
    }

    .btn-act {
        padding: 5px 11px; border: none; border-radius: var(--r-sm);
        font-size: 12px; font-weight: 600; cursor: pointer;
        text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
        transition: all .15s; white-space: nowrap;
    }
    .btn-view   { background: var(--bg-page); color: var(--text-secondary); }
    .btn-view:hover { background: var(--pink-200); }
    .btn-edit   { background: #fef3c7; color: #92400e; }
    .btn-edit:hover { background: #fde68a; }
    .btn-del    { background: #fee2e2; color: #991b1b; }
    .btn-del:hover { background: #fecaca; }

    .btn-add {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white; border: none; border-radius: var(--r-md);
        font-size: 14px; font-weight: 600; cursor: pointer;
        text-decoration: none; transition: all .2s;
    }
    .btn-add:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(200,0,94,.35); color: white; }

    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 52px; margin-bottom: 14px; display: block; }
</style>
@endsection

@section('content')

{{-- Header --}}
<div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:24px;">
    <div>
        <h3 style="font-weight:800; margin-bottom:4px; color:var(--text-primary);">Aset Lama</h3>
        <p style="color:var(--text-muted); margin:0; font-size:14px;">Kelola daftar aset yang dapat dijadikan referensi pengajuan penggantian</p>
    </div>
    <a href="{{ route('finance.master-assets.create') }}" class="btn-add">
        <i class="fas fa-plus"></i> Tambah Aset
    </a>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:18px;">
        <i class="fas fa-check-circle"></i> {!! session('success') !!}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom:18px;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card blue">
        <div><div class="stat-label">Total Aset</div><div class="stat-value">{{ $stats['total'] }}</div></div>
        <div class="stat-icon"><i class="fas fa-database"></i></div>
    </div>
    <div class="stat-card green">
        <div><div class="stat-label">Aktif</div><div class="stat-value">{{ $stats['aktif'] }}</div></div>
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card gray">
        <div><div class="stat-label">Tidak Aktif</div><div class="stat-value">{{ $stats['tidak_aktif'] }}</div></div>
        <div class="stat-icon"><i class="fas fa-pause-circle"></i></div>
    </div>
    <div class="stat-card red">
        <div><div class="stat-label">Rusak</div><div class="stat-value">{{ $stats['rusak'] }}</div></div>
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('finance.master-assets.index') }}">
        <div class="filter-row">
            <div class="filter-group" style="flex:2; min-width:200px;">
                <label>Cari Aset</label>
                <input type="text" name="search" class="filter-input"
                       placeholder="Nama, kode, merek, pengguna..."
                       value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label>Kategori</label>
                <select name="category_id" class="filter-input">
                    <option value="">Semua</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" class="filter-input">
                    <option value="">Semua</option>
                    <option value="aktif"       {{ request('status') === 'aktif'       ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ request('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="dihapuskan"  {{ request('status') === 'dihapuskan'  ? 'selected' : '' }}>Dihapuskan</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Kondisi</label>
                <select name="kondisi" class="filter-input">
                    <option value="">Semua</option>
                    <option value="baik"         {{ request('kondisi') === 'baik'         ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan"  {{ request('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat"   {{ request('kondisi') === 'rusak_berat'  ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>
            <div style="display:flex; gap:8px; align-items:flex-end;">
                <button type="submit"
                        style="padding:9px 18px;background:var(--primary-color);color:white;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if(request()->hasAny(['search','category_id','status','kondisi']))
                <a href="{{ route('finance.master-assets.index') }}"
                   style="padding:9px 14px;background:white;color:var(--text-muted);border:1.5px solid var(--pink-100);border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:5px;">
                    <i class="fas fa-times"></i> Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-card-header">
        <h5><i class="fas fa-list" style="color:var(--primary-color);margin-right:7px;"></i>Daftar Aset</h5>
        <span style="font-size:13px;color:var(--text-muted);">{{ $assets->total() }} aset</span>
    </div>

    @if($assets->count() > 0)
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Aset</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Merek / Model</th>
                    <th>Pengguna</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assets as $i => $asset)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">{{ $assets->firstItem() + $i }}</td>
                    <td><span class="asset-code">{{ $asset->kode_aset }}</span></td>
                    <td><strong>{{ $asset->nama_aset }}</strong></td>
                    <td>
                        <span style="background:var(--bg-card);color:var(--pink-500);padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700;">
                            {{ $asset->category->name ?? '-' }}
                        </span>
                    </td>
                    <td>
                        @if($asset->merk || $asset->model)
                            <div style="font-size:13px;font-weight:600;color:var(--text-primary);">{{ $asset->merk }}</div>
                            <div style="font-size:11px;color:var(--text-muted);">{{ $asset->model }}</div>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td>{{ $asset->pengguna ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $asset->kondisi }}">
                            {{ $asset->kondisi_label }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $asset->status }}">
                            {{ $asset->status_label }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        <div style="display:flex;gap:5px;justify-content:center;">
                            <a href="{{ route('finance.master-assets.show', $asset->id) }}" class="btn-act btn-view">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('finance.master-assets.edit', $asset->id) }}" class="btn-act btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('finance.master-assets.destroy', $asset->id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Hapus aset {{ $asset->nama_aset }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-act btn-del">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:18px 22px;">
        {{ $assets->links() }}
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-database"></i>
        <p style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum Ada Data Aset Lama</p>
        <p style="font-size:13px;margin-bottom:20px;">Tambahkan aset pertama untuk mulai mengelola data aset lama.</p>
        <a href="{{ route('finance.master-assets.create') }}" class="btn-add" style="display:inline-flex;">
            <i class="fas fa-plus"></i> Tambah Aset Pertama
        </a>
    </div>
    @endif
</div>

@endsection
