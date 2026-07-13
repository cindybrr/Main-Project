@extends('layouts.app')
@section('page-title', 'Detail Pengajuan')

@section('content')
@php
/*
 * 7 step sesuai alur bisnis:
 * 1 → Pengajuan       (submitted)
 * 2 → Review Finance  (finance_review)
 * 3 → Review Manager  (manager_review / revision_required)
 * 4 → Pencairan Dana  (approved / funded / disbursed)
 * 5 → Upload Bukti    (asset_created)
 * 6 → Menunggu Verifikasi  (evidence)
 * 7 → Selesai         (completed)
 * -1 → Ditolak        (rejected)
 */
$stepMap = [
    'draft'             => 0,
    'submitted'         => 1,
    'finance_review'    => 2,
    'manager_review'    => 3,
    'revision_required' => 3,
    'approved'          => 4,
    'funded'            => 5,
    'disbursed'         => 5,
    'asset_created'     => 6,
    'completed'         => 7,
    'rejected'          => -1,
];
$cur        = $stepMap[$assetRequest->status] ?? 1;
$isRejected = ($assetRequest->status === 'rejected');
$isRevision = ($assetRequest->status === 'revision_required');

$steps = [
    1 => ['label' => 'Pengajuan',            'sub' => 'Staff mengajukan pembelian aset',             'icon' => 'fa-paper-plane'],
    2 => ['label' => 'Review Finance',        'sub' => 'Finance review & hitung ROI',                'icon' => 'fa-calculator'],
    3 => ['label' => 'Review Manager',        'sub' => 'Manager menyetujui pengajuan',               'icon' => 'fa-user-tie'],
    4 => ['label' => 'Pencairan Dana',        'sub' => 'Finance mencairkan dana pembelian',          'icon' => 'fa-money-bill-wave'],
    5 => ['label' => 'Upload Bukti',          'sub' => 'Staff upload bukti pembelian',               'icon' => 'fa-upload'],
    6 => ['label' => 'Menunggu Verifikasi',   'sub' => 'Finance memverifikasi bukti pembelian',      'icon' => 'fa-hourglass-half'],
    7 => ['label' => 'Selesai',               'sub' => 'Proses bisnis selesai',                      'icon' => 'fa-flag-checkered'],
];

/* Summary bar */
if ($isRejected) {
    $sumBg='#fff1f2'; $sumBorder='#fecdd3'; $sumColor='#be123c';
    $sumIcon='fa-times-circle'; $sumText='Pengajuan ini ditolak.';
    $note = $assetRequest->manager_notes ?: $assetRequest->finance_notes;
    if ($note) $sumText .= ' Alasan: '.$note;
} elseif ($isRevision) {
    $sumBg='#fffbeb'; $sumBorder='#fde68a'; $sumColor='#92400e';
    $sumIcon='fa-redo'; $sumText='Perlu revisi — silakan perbaiki pengajuan Anda.';
    if ($assetRequest->manager_notes) $sumText .= ' Catatan: '.$assetRequest->manager_notes;
} elseif ($cur === 7) {
    $sumBg='#f0fdf4'; $sumBorder='#bbf7d0'; $sumColor='#15803d';
    $sumIcon='fa-flag-checkered'; $sumText='Selamat! Seluruh proses pengajuan aset telah selesai.';
} elseif ($cur === 5) {
    $sumBg='#fffbeb'; $sumBorder='#fde68a'; $sumColor='#92400e';
    $sumIcon='fa-upload'; $sumText='Dana telah dicairkan. Silakan upload bukti pembelian aset.';
} elseif ($cur >= 1) {
    $sumBg='#fff0f6'; $sumBorder='#ffb3d1'; $sumColor='#f0197d';
    $sumIcon='fa-sync-alt'; $sumText='Sedang dalam tahap: '.($steps[$cur]['label'] ?? '').' — '.($steps[$cur]['sub'] ?? '');
} else {
    $sumBg='#fff8fb'; $sumBorder='#ffe0ee'; $sumColor='#7d3554';
    $sumIcon='fa-clock'; $sumText='Pengajuan tersimpan sebagai draft, belum dikirim.';
}
@endphp

{{-- ── Back button ── --}}
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
    <a href="{{ route('staff.request.index') }}"
       style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:var(--bg-card);color:var(--text-secondary);border:1px solid var(--border);border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;">
        ← Kembali ke Daftar
    </a>
    @if($assetRequest->canBeEdited())
    <a href="{{ route('staff.request.edit', $assetRequest->id) }}"
       style="display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:var(--pink-600);color:#fff;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;">
        <i class="fas fa-edit"></i> Edit Pengajuan
    </a>
    @endif
</div>

{{-- ══════════════════════════════════════════════════════
     PROGRESS TRACKER
     ══════════════════════════════════════════════════════ --}}
<div style="background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(15,23,42,.08);padding:28px 32px;margin-bottom:24px;border:1px solid var(--border);">

    <div style="font-size:15px;font-weight:700;color:var(--text-primary);margin-bottom:4px;">
        <i class="fas fa-map-signs" style="color:var(--pink-600);margin-right:8px;"></i>Progress Pengajuan
        <span style="font-family:monospace;font-size:12px;color:var(--text-muted);font-weight:400;margin-left:8px;">{{ $assetRequest->request_code }}</span>
    </div>
    <div style="font-size:12px;color:var(--text-muted);margin-bottom:24px;">Pantau posisi pengajuan aset Anda secara real-time</div>

    {{-- Stepper --}}
    <div style="display:flex;align-items:flex-start;overflow-x:auto;padding-bottom:8px;">

        @foreach($steps as $num => $step)
        @php
            if ($isRejected) {
                $circBg='#dc2626'; $circBorder='#dc2626'; $circColor='#fff';
                $nameColor='#dc2626'; $iconClass='fa-times';
                $isActive = false;
            } elseif ($isRevision && $num === $cur) {
                /* Step aktif saat revision — kuning */
                $circBg='#f59e0b'; $circBorder='#f59e0b'; $circColor='#fff';
                $nameColor='#92400e'; $iconClass='fa-redo';
                $isActive = true;
            } elseif ($cur > $num) {
                $circBg='#16a34a'; $circBorder='#16a34a'; $circColor='#fff';
                $nameColor='#15803d'; $iconClass='fa-check';
                $isActive = false;
            } elseif ($cur === $num) {
                $circBg='var(--accent-600)'; $circBorder='var(--accent-600)'; $circColor='#fff';
                $nameColor='var(--accent-600)'; $iconClass=$step['icon'];
                $isActive = true;
            } else {
                $circBg='#fff8fb'; $circBorder='#ffb3d1'; $circColor='#d47fa3';
                $nameColor='#d47fa3'; $iconClass=$step['icon'];
                $isActive = false;
            }

            /* Connector color after this step */
            if ($isRejected) {
                $connBg = '#dc2626';
            } elseif ($isRevision && $num < $cur) {
                $connBg = '#f59e0b';
            } elseif ($cur > $num) {
                $connBg = '#16a34a';
            } elseif ($cur === $num) {
                $connBg = 'linear-gradient(90deg,#16a34a 0%,#ffe0ee 100%)';
            } else {
                $connBg = '#ffe0ee';
            }
        @endphp

        {{-- Step item --}}
        <div style="display:flex;flex-direction:column;align-items:center;flex-shrink:0;width:100px;">

            {{-- Circle --}}
            <div style="
                width:44px;height:44px;border-radius:50%;
                background:{{ $circBg }};
                border:3px solid {{ $circBorder }};
                color:{{ $circColor }};
                display:flex;align-items:center;justify-content:center;
                font-size:15px;font-weight:700;
                position:relative;z-index:1;
                {{ $isActive ? 'box-shadow:0 0 0 6px rgba(200,0,94,.12);' : '' }}
                {{ (!$isRejected && !$isRevision && $cur > $num) ? 'box-shadow:0 0 0 4px rgba(22,163,74,.12);' : '' }}
            ">
                <i class="fas {{ $iconClass }}" style="font-size:14px;"></i>
            </div>

            {{-- Label --}}
            <div style="margin-top:10px;text-align:center;line-height:1.3;">
                <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:2px;">
                    Tahap {{ $num }}
                </div>
                <div style="font-size:11px;font-weight:{{ $isActive ? '700' : '600' }};color:{{ $nameColor }};">
                    {{ $step['label'] }}
                </div>
                <div style="font-size:10px;color:var(--text-muted);margin-top:2px;line-height:1.3;">
                    {{ $isRevision && $num === $cur ? 'Perlu diperbaiki' : $step['sub'] }}
                </div>
            </div>
        </div>

        {{-- Connector (not after last step) --}}
        @if(!$loop->last)
        <div style="flex:1;height:3px;margin-top:20px;border-radius:2px;min-width:16px;background:{{ $connBg }};"></div>
        @endif

        @endforeach
    </div>

    {{-- Summary bar --}}
    <div style="
        display:flex;align-items:center;gap:12px;
        padding:13px 18px;border-radius:10px;margin-top:22px;
        font-size:13px;font-weight:600;
        background:{{ $sumBg }};border:1px solid {{ $sumBorder }};color:{{ $sumColor }};
    ">
        <i class="fas {{ $sumIcon }}" style="font-size:16px;flex-shrink:0;"></i>
        <span>{{ $sumText }}</span>
        <span style="margin-left:auto;font-size:11px;opacity:.65;font-weight:400;">
            Diperbarui {{ $assetRequest->updated_at->diffForHumans() }}
        </span>
    </div>
</div>

{{-- ── Notifikasi kontekstual ── --}}
@if($assetRequest->status === 'disbursed')
<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #f59e0b;border-radius:10px;padding:16px 20px;display:flex;gap:12px;align-items:flex-start;margin-bottom:20px;">
    <span style="color:#d97706;font-size:18px;flex-shrink:0;"><i class="fas fa-exclamation-triangle"></i></span>
    <div>
        <div style="font-size:13px;font-weight:700;color:#92400e;margin-bottom:4px;">Tindakan Diperlukan: Upload Bukti Pembelian</div>
        <div style="font-size:12px;color:#78350f;line-height:1.5;">
            Dana telah dicairkan. Silakan upload bukti pembelian (nota/invoice/foto aset).
            <a href="{{ route('staff.evidence.create') }}" style="color:#d97706;font-weight:700;margin-left:6px;">
                Upload Sekarang →
            </a>
        </div>
    </div>
</div>
@endif

@if($assetRequest->status === 'asset_created')
<div style="background:var(--bg-card);border:1px solid var(--pink-200);border-left:4px solid #ff6fab;border-radius:10px;padding:16px 20px;display:flex;gap:12px;align-items:flex-start;margin-bottom:20px;">
    <span style="color:var(--pink-500);font-size:18px;flex-shrink:0;"><i class="fas fa-hourglass-half"></i></span>
    <div>
        <div style="font-size:13px;font-weight:700;color:var(--pink-500);margin-bottom:4px;">Bukti Pembelian Sedang Diverifikasi</div>
        <div style="font-size:12px;color:var(--pink-700);line-height:1.5;">
            Bukti pembelian Anda telah diupload dan sedang diverifikasi oleh tim Finance. Tidak perlu tindakan lebih lanjut.
            <a href="{{ route('staff.evidence.index') }}" style="color:var(--pink-500);font-weight:700;margin-left:6px;">
                Lihat Status Bukti →
            </a>
        </div>
    </div>
</div>
@endif

@if($isRejected)
<div style="background:#fff1f2;border:1px solid #fecdd3;border-left:4px solid #e11d48;border-radius:10px;padding:16px 20px;display:flex;gap:12px;align-items:flex-start;margin-bottom:20px;">
    <span style="color:#e11d48;font-size:18px;flex-shrink:0;"><i class="fas fa-times"></i></span>
    <div>
        <div style="font-size:13px;font-weight:700;color:#9f1239;margin-bottom:4px;">Pengajuan Ditolak</div>
        <div style="font-size:12px;color:#881337;line-height:1.5;">
            @if($assetRequest->manager_notes)
                <strong>Catatan Manager:</strong> {{ $assetRequest->manager_notes }}
            @elseif($assetRequest->finance_notes)
                <strong>Catatan Finance:</strong> {{ $assetRequest->finance_notes }}
            @else
                Pengajuan tidak dapat diproses. Hubungi tim Finance untuk informasi lebih lanjut.
            @endif
        </div>
    </div>
</div>
@endif

@if($assetRequest->status === 'revision_required')
<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #f59e0b;border-radius:10px;padding:16px 20px;display:flex;gap:12px;align-items:flex-start;margin-bottom:20px;">
    <i class="fas fa-redo" style="color:#d97706;font-size:18px;flex-shrink:0;margin-top:1px;"></i>
    <div>
        <div style="font-size:13px;font-weight:700;color:#92400e;margin-bottom:4px;">Revisi Diperlukan</div>
        <div style="font-size:12px;color:#78350f;line-height:1.5;">
            @if($assetRequest->manager_notes) <strong>Catatan:</strong> {{ $assetRequest->manager_notes }} @endif
            <a href="{{ route('staff.request.edit', $assetRequest->id) }}" style="color:#d97706;font-weight:700;margin-left:6px;">Edit Pengajuan →</a>
        </div>
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════
     INFORMASI DASAR
     ══════════════════════════════════════════════════════ --}}
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:var(--bg-card);color:var(--pink-500);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">ℹ</div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Informasi Dasar Pengajuan</span>
    </div>
    <div style="padding:20px 22px;">

        @php
        $rows = [
            ['Kode Pengajuan',  '<code style="background:var(--bg-card);padding:2px 8px;border-radius:5px;font-size:12px;">'.$assetRequest->request_code.'</code>'],
            ['Nama Aset',       '<strong style="color:var(--text-primary);">'.$assetRequest->asset_name.'</strong>'],
            ['Kategori',        '<span style="background:var(--bg-card);color:var(--pink-500);border:1px solid var(--pink-200);padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;">'.($assetRequest->category->name ?? '—').'</span>'],
            ['Deskripsi',       $assetRequest->description ?: '—'],
            ['Jumlah',          $assetRequest->quantity.' unit'],
            ['Harga per Unit',  'Rp '.number_format($assetRequest->estimated_price,0,',','.')],
            ['Total Investasi',  '<strong style="font-size:15px;color:var(--text-primary);">Rp '.number_format($assetRequest->estimated_price * $assetRequest->quantity,0,',','.').'</strong>'],
            ['Umur Ekonomis',   $assetRequest->economic_life.' tahun'],
            ['Tanggal Pengajuan', $assetRequest->created_at->format('d M Y, H:i').' WIB'],
        ];
        if ($assetRequest->needed_date) {
            $rows[] = ['Tanggal Dibutuhkan', $assetRequest->needed_date->format('d M Y')];
        }
        @endphp

        @foreach($rows as $row)
        <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.03em;padding-top:1px;">{{ $row[0] }}</div>
            <div style="color:var(--text-primary);flex:1;line-height:1.5;">{!! $row[1] !!}</div>
        </div>
        @endforeach

    </div>
</div>

@include('partials.asset-spec-comparison', ['assetRequest' => $assetRequest])

{{-- ══════════════════════════════════════════════════════
     VENDOR & LINK
     ══════════════════════════════════════════════════════ --}}
@if($assetRequest->vendor_name || $assetRequest->survey_link || $assetRequest->purchase_link)
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:#f0fdf4;color:#16a34a;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="fas fa-store"></i></div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Vendor &amp; Tautan</span>
    </div>
    <div style="padding:20px 22px;">
        @foreach([
            ['Nama Vendor',    $assetRequest->vendor_name ?? null],
            ['Kontak Vendor',  $assetRequest->vendor_contact ?? null],
            ['Alamat Vendor',  $assetRequest->vendor_address ?? null],
        ] as $vr)
        @if($vr[1])
        <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.03em;">{{ $vr[0] }}</div>
            <div style="color:var(--text-primary);flex:1;">{{ $vr[1] }}</div>
        </div>
        @endif
        @endforeach
        @if($assetRequest->survey_link)
        <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.03em;">Link Survei</div>
            <div style="flex:1;"><a href="{{ $assetRequest->survey_link }}" target="_blank" style="color:var(--pink-500);font-size:12px;"><i class="fas fa-external-link-alt"></i> Buka Link</a></div>
        </div>
        @endif
        @if($assetRequest->purchase_link)
        <div style="display:flex;padding:10px 0;font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.03em;">Link Pembelian</div>
            <div style="flex:1;"><a href="{{ $assetRequest->purchase_link }}" target="_blank" style="color:var(--pink-500);font-size:12px;"><i class="fas fa-external-link-alt"></i> Buka Link</a></div>
        </div>
        @endif
        @if($assetRequest->product_image)
        <div style="display:flex;padding:10px 0;font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.03em;">Foto Produk</div>
            <div style="flex:1;">
                <img src="{{ Storage::url($assetRequest->product_image) }}" alt="Foto Produk"
                     style="max-width:180px;max-height:140px;border-radius:8px;border:1px solid var(--border);object-fit:cover;">
            </div>
        </div>
        @endif
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════
     HASIL ANALISIS ROI
     ══════════════════════════════════════════════════════ --}}
@if($assetRequest->investmentReport)
@php $ir = $assetRequest->investmentReport; @endphp
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:#fefce8;color:#ca8a04;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="fas fa-chart-line"></i></div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Hasil Analisis Investasi (ROI)</span>
    </div>
    <div style="padding:20px 22px;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; align-items:center; margin-bottom:18px;">
            <div style="background:{{ $ir->conclusion==='Layak' ? '#ecfdf5' : '#fef2f2' }}; border:1px solid {{ $ir->conclusion==='Layak' ? '#bbf7d0' : '#fecaca' }}; border-radius:16px; padding:22px; text-align:center;">
                <div style="font-size:10px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:.08em; margin-bottom:8px;">ROI Tahunan</div>
                <div style="font-size:42px; font-weight:900; line-height:1; color:{{ $ir->roi_tahunan>=0 ? '#10b981' : '#dc2626' }};">{{ number_format($ir->roi_tahunan,2) }}%</div>
                <div style="margin-top:10px; font-size:12px; color:var(--text-muted);">Rata-rata per tahun</div>
            </div>
            <div style="background:{{ $ir->conclusion==='Layak' ? '#ecfdf5' : '#fef2f2' }}; border:1px solid {{ $ir->conclusion==='Layak' ? '#bbf7d0' : '#fecaca' }}; border-radius:16px; padding:22px; text-align:center;">
                <div style="font-size:10px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:.08em; margin-bottom:8px;">ROI</div>
                <div style="font-size:42px; font-weight:900; line-height:1; color:{{ $ir->roi_total>=0 ? '#15803d' : '#dc2626' }};">{{ number_format($ir->roi_total,2) }}%</div>
                <div style="margin-top:10px; font-size:12px; color:var(--text-muted);">Total ROI selama {{ $ir->economic_life }} tahun</div>
            </div>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
            <span style="display:inline-flex; align-items:center; justify-content:center; padding:8px 16px; border-radius:999px; font-size:12px; font-weight:700; background:{{ $ir->conclusion==='Layak' ? '#dcfce7' : '#fee2e2' }}; color:{{ $ir->conclusion==='Layak' ? '#15803d' : '#dc2626' }}; border:1px solid {{ $ir->conclusion==='Layak' ? '#bbf7d0' : '#fecaca' }};">{{ $ir->conclusion }}</span>
            @php
                $pbpStY = (int) floor($ir->payback_period);
                $pbpStM = (int) round(($ir->payback_period - $pbpStY) * 12);
                if ($pbpStM >= 12) { $pbpStY++; $pbpStM = 0; }
                $pbpStLbl = $pbpStY . ' Thn' . ($pbpStM > 0 ? ' ' . $pbpStM . ' Bln' : '');
            @endphp
            <div style="font-size:12px; color:var(--text-muted);">Payback Period: <strong style="color:var(--text-primary);">{{ $pbpStLbl }}</strong></div>
        </div>
        <div style="display:flex;padding:18px 0 10px; border-bottom:1px solid var(--border-light); font-size:13px; gap:16px;">
            <div style="width:180px; flex-shrink:0; font-weight:600; color:var(--text-muted); font-size:12px; text-transform:uppercase;">Total Investasi</div>
            <div style="color:var(--text-primary); font-weight:600;">Rp {{ number_format($ir->annual_cashflow * $ir->economic_life,0,',','.') }}</div>
        </div>
        <div style="display:flex;padding:10px 0; font-size:13px; gap:16px;">
            <div style="width:180px; flex-shrink:0; font-weight:600; color:var(--text-muted); font-size:12px; text-transform:uppercase;">Cashflow Tahunan</div>
            <div style="color:#15803d; font-weight:600;">Rp {{ number_format($ir->annual_cashflow,0,',','.') }}</div>
        </div>
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════
     CATATAN REVIEW
     ══════════════════════════════════════════════════════ --}}
@if($assetRequest->finance_notes || $assetRequest->manager_notes)
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:var(--bg-card);color:var(--pink-500);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="fas fa-comment-alt"></i></div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Catatan Review</span>
    </div>
    <div style="padding:20px 22px;">
        @if($assetRequest->finance_notes)
        <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;">Catatan Finance</div>
            <div style="color:var(--text-primary);flex:1;">{{ $assetRequest->finance_notes }}</div>
        </div>
        @endif
        @if($assetRequest->manager_notes)
        <div style="display:flex;padding:10px 0;font-size:13px;gap:16px;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;">Catatan Manager</div>
            <div style="color:var(--text-primary);flex:1;">{{ $assetRequest->manager_notes }}</div>
        </div>
        @endif
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════
     BUKTI PEMBELIAN
     ══════════════════════════════════════════════════════ --}}
@if($assetRequest->evidences && $assetRequest->evidences->count() > 0)
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:#ecfdf5;color:#059669;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;"><i class="fas fa-receipt"></i></div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Bukti Pembelian</span>
    </div>
    <div style="padding:20px 22px;">
        @foreach($assetRequest->evidences as $ev)
        @php
            $evBg    = match($ev->status){ 'approved'=>'#dcfce7','rejected'=>'#fee2e2',default=>'#fef3c7' };
            $evColor = match($ev->status){ 'approved'=>'#15803d','rejected'=>'#dc2626',default=>'#92400e' };
            $evLabel = match($ev->status){ 'approved'=>'Disetujui','rejected'=>'Ditolak',default=>'Menunggu Verifikasi' };
        @endphp
        <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;align-items:center;">
            <div style="width:180px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;">{{ $ev->created_at->format('d M Y') }}</div>
            <div style="flex:1;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span>{{ $ev->description ?? 'Bukti #'.$loop->iteration }}</span>
                <span style="background:{{ $evBg }};color:{{ $evColor }};padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;">{{ $evLabel }}</span>
                @if($ev->file_path)
                <a href="{{ route('staff.evidence.download', $ev->id) }}" style="color:var(--pink-500);font-size:12px;">⬇ Unduh</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection
