@extends('layouts.app')

@section('title', 'Riwayat Pengajuan Aset - Asset Management')
@section('page-title', 'Riwayat Pengajuan Aset')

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

    .btn-new-request {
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

    .btn-new-request:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
        color: white;
    }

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
        align-items: end;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-dark);
    }

    .filter-group input[type="date"] {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        color: var(--text-dark);
        background-color: var(--bg-card);
        transition: all 0.2s ease;
    }

    .filter-group input[type="date"]:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(240, 25, 125, 0.1);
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

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(240, 25, 125, 0.4);
    }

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

    .btn-reset:hover {
        background: var(--pink-200);
        color: var(--text-primary);
    }

    .table-responsive {
        overflow-x: auto;
        border-radius: var(--r-md);
        box-shadow: 0 1px 3px rgba(240,25,125,0.08);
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
        font-weight: 600;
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

    .data-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .data-table tbody tr:hover {
        background-color: #fafafa;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-draft          { background-color: var(--border); color: var(--text-secondary); }
    .status-submitted      { background-color: #fef3c7; color: #92400e; }
    .status-manager-review { background-color: var(--bg-page); color: var(--pink-600); }
    .status-finance-review { background-color: var(--bg-page); color: var(--text-secondary); }
    .status-approved       { background-color: #d1fae5; color: #065f46; }
    .status-rejected       { background-color: #fee2e2; color: #991b1b; }
    .status-funded         { background-color: var(--pink-200); color: var(--pink-600); }
    .status-completed      { background-color: var(--border); color: var(--text-primary); }
    .status-revision       { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .progress-steps {
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .step {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
        cursor: default;
        transition: transform 0.15s;
    }
    .step:hover { transform: scale(1.15); }

    .step-done {
        background-color: #10b981;
        color: white;
    }

    .step-current {
        background-color: var(--text-secondary);
        color: white;
        box-shadow: 0 0 0 3px rgba(200, 0, 94, 0.2);
    }

    .step-rejected {
        background-color: #ef4444;
        color: white;
    }

    .step-revision {
        background-color: #f59e0b;
        color: white;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
    }

    .step-pending {
        background-color: var(--bg-page);
        color: var(--text-muted);
    }

    .step-connector {
        width: 14px;
        height: 2px;
        background-color: var(--bg-page);
        flex-shrink: 0;
        border-radius: 1px;
    }

    .step-connector.done     { background-color: #10b981; }
    .step-connector.revision { background-color: #f59e0b; }

    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: var(--r-sm);
        cursor: pointer;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-detail {
        background-color: var(--info-color);
        color: white;
    }

    .btn-detail:hover {
        background-color: var(--text-secondary);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .empty-state h4 {
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    @media (max-width: 768px) {
        .header-actions { flex-direction: column; align-items: stretch; }
        .btn-new-request { justify-content: center; }
        .data-table th, .data-table td { padding: 10px 8px; }
        .progress-steps { display: none; }
    }
</style>
@endsection

@section('content')

<!-- Header Actions -->
<div class="header-actions">
    <div>
        <h4 style="margin: 0; color: var(--text-dark);">
            <i class="fas fa-history"></i> Riwayat Pengajuan Aset
        </h4>
        <p style="margin: 5px 0 0 0; color: var(--text-secondary); font-size: 14px;">
            Lihat seluruh riwayat pengajuan aset yang pernah Anda buat
        </p>
    </div>
    <a href="{{ route('staff.request.create') }}" class="btn-new-request">
        <i class="fas fa-plus-circle"></i>
        <span>Ajukan Aset Baru</span>
    </a>
</div>

<!-- Filter Tanggal -->
<div class="filter-section">
    <form method="GET" action="{{ route('staff.request.index') }}">
        <div class="filter-row">
            <div class="filter-group">
                <label><i class="fas fa-calendar-alt"></i> Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-calendar-alt"></i> Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}">
            </div>
            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i> Filter
            </button>
            @if(request('from') || request('to'))
                <a href="{{ route('staff.request.index') }}" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($requests->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pengajuan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Qty</th>
                        <th>Total Estimasi</th>
                        <th>Progres</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $index => $request)
                    @php
                        /*
                         * 7 step sesuai alur bisnis:
                         * 1 → Pengajuan       (submitted)
                         * 2 → Review Finance  (finance_review)
                         * 3 → Review Manager  (manager_review / revision_required)
                         * 4 → Pencairan Dana  (approved / funded / disbursed)
                         * 5 → Upload Bukti    (disbursed / funded)
                         * 6 → Menunggu Verifikasi  (asset_created / evidence pending/approved)
                         * 7 → Selesai         (completed)
                         * -1 → Ditolak        (rejected)
                         */
                        $statusMap = [
                            'draft'             => ['class'=>'status-draft',          'icon'=>'fa-file',             'label'=>'Draft',            'step'=>0],
                            'submitted'         => ['class'=>'status-submitted',      'icon'=>'fa-paper-plane',      'label'=>'Diajukan',         'step'=>1],
                            'finance_review'    => ['class'=>'status-finance-review', 'icon'=>'fa-calculator',       'label'=>'Review Finance',   'step'=>2],
                            'manager_review'    => ['class'=>'status-manager-review', 'icon'=>'fa-user-tie',         'label'=>'Review Manager',   'step'=>3],
                            'revision_required' => ['class'=>'status-revision',       'icon'=>'fa-redo',             'label'=>'Perlu Revisi',     'step'=>3],
                            'approved'          => ['class'=>'status-approved',       'icon'=>'fa-money-bill-wave',  'label'=>'Pencairan Dana',   'step'=>4],
                            'disbursed'         => ['class'=>'status-funded',         'icon'=>'fa-upload',           'label'=>'Upload Bukti',     'step'=>5],
                            'funded'            => ['class'=>'status-funded',         'icon'=>'fa-upload',           'label'=>'Upload Bukti',     'step'=>5],
                            'asset_created'     => ['class'=>'status-funded',         'icon'=>'fa-hourglass-half',    'label'=>'Menunggu Verifikasi','step'=>6],
                            'completed'         => ['class'=>'status-completed',      'icon'=>'fa-flag-checkered',   'label'=>'Selesai',          'step'=>7],
                            'rejected'          => ['class'=>'status-rejected',       'icon'=>'fa-times-circle',     'label'=>'Ditolak',          'step'=>-1],
                        ];

                        $s          = $statusMap[$request->status] ?? ['class'=>'status-submitted', 'icon'=>'fa-question', 'label'=>$request->status, 'step'=>1];
                        $curStep    = $s['step'];
                        $isReject   = ($request->status === 'rejected');
                        $isRevision = ($request->status === 'revision_required');

                        /* 7 step label */
                        $steps = [
                            1 => ['label' => 'Pengajuan',      'icon' => 'fa-paper-plane'],
                            2 => ['label' => 'Review Finance', 'icon' => 'fa-calculator'],
                            3 => ['label' => 'Review Manager', 'icon' => 'fa-user-tie'],
                            4 => ['label' => 'Pencairan Dana', 'icon' => 'fa-money-bill-wave'],
                            5 => ['label' => 'Upload Bukti',   'icon' => 'fa-upload'],
                            6 => ['label' => 'Menunggu Verifikasi', 'icon' => 'fa-hourglass-half'],
                            7 => ['label' => 'Selesai',        'icon' => 'fa-flag-checkered'],
                        ];
                    @endphp
                    <tr>
                        <td>{{ $requests->firstItem() + $index }}</td>
                        <td>
                            <strong style="color: var(--primary-color);">{{ $request->request_code }}</strong>
                        </td>
                        <td>
                            {{ $request->created_at->format('d/m/Y') }}<br>
                            <small style="color: var(--text-secondary);">{{ $request->created_at->format('H:i') }}</small>
                        </td>
                        <td><strong>{{ $request->asset_name }}</strong></td>
                        <td>{{ $request->category->name ?? '-' }}</td>
                        <td>{{ $request->quantity }}</td>
                        <td>
                            <strong>Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}</strong>
                        </td>

                        {{-- Kolom Progres --}}
                        <td>
                            <div class="progress-steps">
                                @foreach($steps as $num => $stepInfo)
                                    {{-- Connector sebelum step (kecuali step pertama) --}}
                                    @if($num > 1)
                                        @php
                                            $connClass = '';
                                            if (!$isReject) {
                                                if ($isRevision && $num <= $curStep) {
                                                    $connClass = 'revision';
                                                } elseif ($curStep >= $num) {
                                                    $connClass = 'done';
                                                }
                                            }
                                        @endphp
                                        <div class="step-connector {{ $connClass }}"></div>
                                    @endif

                                    @if($isReject)
                                        <div class="step step-rejected" title="Ditolak">
                                            <i class="fas fa-times" style="font-size:9px;"></i>
                                        </div>
                                    @elseif($isRevision && $num === $curStep)
                                        {{-- Step aktif saat revision_required — kuning --}}
                                        <div class="step step-revision" title="{{ $stepInfo['label'] }} — Perlu Revisi">
                                            <i class="fas fa-redo" style="font-size:9px;"></i>
                                        </div>
                                    @elseif($curStep > $num)
                                        <div class="step step-done" title="{{ $stepInfo['label'] }}">
                                            <i class="fas fa-check" style="font-size:9px;"></i>
                                        </div>
                                    @elseif($curStep === $num)
                                        <div class="step step-current" title="{{ $stepInfo['label'] }} (Aktif)">
                                            {{ $num }}
                                        </div>
                                    @else
                                        <div class="step step-pending" title="{{ $stepInfo['label'] }}">
                                            {{ $num }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            {{-- Label step aktif --}}
                            @if($isReject)
                                <div style="font-size:10px;color:#ef4444;margin-top:4px;font-weight:600;">
                                    <i class="fas fa-times-circle" style="font-size:9px;"></i> Ditolak
                                </div>
                            @elseif($isRevision)
                                <div style="font-size:10px;color:#d97706;margin-top:4px;font-weight:600;">
                                    <i class="fas fa-redo" style="font-size:9px;"></i> Perlu Revisi
                                </div>
                            @elseif($curStep >= 1)
                                <div style="font-size:10px;color:var(--text-muted);margin-top:4px;white-space:nowrap;">
                                    {{ $steps[$curStep]['label'] ?? '' }}
                                </div>
                            @endif
                        </td>

                        {{-- Status Badge --}}
                        <td>
                            <span class="status-badge {{ $s['class'] }}">
                                <i class="fas {{ $s['icon'] }}"></i> {{ $s['label'] }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('staff.request.show', $request->id) }}" class="btn-action btn-detail">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @if(in_array($request->status, ['disbursed', 'funded']))
                                @php
                                    $hasActiveEvidence = $request->evidences()
                                        ->whereIn('status', ['pending', 'approved'])
                                        ->exists();
                                @endphp
                                @if(!$hasActiveEvidence)
                                <a href="{{ route('staff.evidence.create') }}?asset={{ $request->id }}"
                                   class="btn-action"
                                   style="background:linear-gradient(135deg,#f59e0b,#d97706);color:white;border-color:transparent;margin-top:4px;">
                                    <i class="fas fa-upload"></i> Upload Bukti
                                </a>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div style="padding: 20px;">
            {{ $requests->withQueryString()->links() }}
        </div>

        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h4>Belum Ada Riwayat Pengajuan</h4>
            <p>Anda belum pernah mengajukan aset. Mulai dengan mengajukan aset baru.</p>
            <a href="{{ route('staff.request.create') }}" class="btn-new-request" style="margin-top: 20px;">
                <i class="fas fa-plus-circle"></i>
                <span>Ajukan Aset Baru</span>
            </a>
        </div>
        @endif
    </div>
</div>
@endsection