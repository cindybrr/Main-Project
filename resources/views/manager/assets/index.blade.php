@extends('layouts.app')

@section('title', 'Aset Perusahaan - Manager')
@section('page-title', 'Aset Perusahaan')

@section('styles')
<style>
    .asset-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .asset-stat {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .asset-stat-label {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }
    .asset-stat-value {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-primary);
    }
    .asset-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--r-md);
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-page);
        color: var(--pink-600);
        font-size: 18px;
    }
    .asset-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .asset-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .asset-card-header h5 {
        margin: 0;
        color: var(--text-primary);
        font-size: 15px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .asset-table {
        width: 100%;
        border-collapse: collapse;
    }
    .asset-table th {
        padding: 12px 16px;
        text-align: left;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .asset-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-light);
        color: var(--text-primary);
        font-size: 13px;
        vertical-align: middle;
    }
    .asset-table tr:last-child td { border-bottom: none; }
    .code-chip {
        font-family: 'Courier New', monospace;
        font-size: 11px;
        font-weight: 700;
        background: var(--bg-page);
        color: var(--pink-600);
        padding: 4px 8px;
        border-radius: 6px;
        white-space: nowrap;
    }
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-active { background: #d1fae5; color: #065f46; }
    .status-disposed { background: #fee2e2; color: #991b1b; }
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 7px;
        border: 1px solid var(--pink-600);
        color: var(--pink-600);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }
    .btn-detail:hover {
        background: var(--pink-600);
        color: #fff;
    }
    .empty-state {
        text-align: center;
        padding: 54px 18px;
        color: var(--text-muted);
    }
</style>
@endsection

@section('content')
<div class="asset-summary">
    <div class="asset-stat">
        <div>
            <div class="asset-stat-label">Total Aset</div>
            <div class="asset-stat-value">{{ $assetStats['total'] }}</div>
        </div>
        <div class="asset-stat-icon"><i class="fas fa-boxes-stacked"></i></div>
    </div>
    <div class="asset-stat">
        <div>
            <div class="asset-stat-label">Aktif</div>
            <div class="asset-stat-value">{{ $assetStats['active'] }}</div>
        </div>
        <div class="asset-stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="asset-stat">
        <div>
            <div class="asset-stat-label">Disposed</div>
            <div class="asset-stat-value">{{ $assetStats['disposed'] }}</div>
        </div>
        <div class="asset-stat-icon"><i class="fas fa-box-open"></i></div>
    </div>
    <div class="asset-stat">
        <div>
            <div class="asset-stat-label">Nilai Aset</div>
            <div class="asset-stat-value">Rp {{ number_format($assetStats['value'], 0, ',', '.') }}</div>
        </div>
        <div class="asset-stat-icon"><i class="fas fa-coins"></i></div>
    </div>
</div>

<div class="asset-card">
    <div class="asset-card-header">
        <h5><i class="fas fa-table"></i> Daftar Aset</h5>
        <span style="font-size:13px;color:var(--text-muted);">{{ $assets->total() }} aset</span>
    </div>

    @if($assets->count())
        <div style="overflow-x:auto;">
            <table class="asset-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Staff Pengaju</th>
                        <th>Nilai</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assets as $asset)
                        @php
                            $assetRequest = $asset->assetRequest;
                            $statusClass = $asset->status === 'active' ? 'status-active' : 'status-disposed';
                            $statusLabel = $asset->status === 'active' ? 'Aktif' : 'Disposed';
                        @endphp
                        <tr>
                            <td><span class="code-chip">{{ $asset->asset_code }}</span></td>
                            <td>
                                <div style="font-weight:700;">{{ $assetRequest?->asset_name ?? '-' }}</div>
                                <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">{{ $assetRequest?->request_code ?? '-' }}</div>
                            </td>
                            <td>{{ $assetRequest?->category?->name ?? '-' }}</td>
                            <td>{{ $assetRequest?->staff?->name ?? '-' }}</td>
                            <td style="font-weight:700;color:var(--pink-600);">Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</td>
                            <td>{{ $asset->purchase_date?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="status-chip {{ $statusClass }}">
                                    <i class="fas {{ $asset->status === 'active' ? 'fa-check-circle' : 'fa-box-open' }}"></i>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <a href="{{ route('manager.assets.show', $asset->id) }}" class="btn-detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($assets->hasPages())
            <div style="padding:16px 22px;border-top:1px solid var(--border);">
                {{ $assets->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fas fa-box-open" style="font-size:46px;margin-bottom:12px;display:block;color:var(--pink-200);"></i>
            <div style="font-weight:800;color:var(--text-primary);margin-bottom:5px;">Belum ada aset</div>
            <div>Aset akan muncul setelah pengajuan disetujui dan dibuat oleh Finance.</div>
        </div>
    @endif
</div>
@endsection
