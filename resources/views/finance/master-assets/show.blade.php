@extends('layouts.app')

@section('title', 'Detail Aset')
@section('page-title', 'Detail Aset')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:24px;">
    <div>
        <h3 style="font-weight:800;margin-bottom:4px;color:var(--text-primary);">{{ $asset->nama_aset }}</h3>
        <span style="font-family:monospace;background:var(--bg-card);color:var(--text-secondary);padding:3px 10px;border-radius:5px;font-size:13px;font-weight:700;">
            {{ $asset->kode_aset }}
        </span>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('finance.master-assets.edit', $asset->id) }}"
           style="padding:9px 18px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:7px;">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('finance.master-assets.index') }}"
           style="padding:9px 18px;background:white;color:var(--text-secondary);border:1.5px solid var(--pink-100);border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:7px;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

    {{-- Left --}}
    <div>
        {{-- Info Utama --}}
        <div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);overflow:hidden;margin-bottom:18px;">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);background:var(--bg-card);font-weight:700;font-size:14px;color:var(--text-primary);display:flex;align-items:center;gap:8px;">
                <i class="fas fa-info-circle" style="color:var(--pink-500);"></i> Informasi Aset
            </div>
            <div style="padding:20px;">
                @foreach([
                    ['Nama Aset',        $asset->nama_aset],
                    ['Kategori',         $asset->category->name ?? '-'],
                    ['Merek',            $asset->merk ?? '-'],
                    ['Model / Tipe',     $asset->model ?? '-'],
                    ['Serial Number',    $asset->serial_number ?? '-'],
                    ['Lokasi',           $asset->lokasi ?? '-'],
                    ['Pengguna / PIC',   $asset->pengguna ?? '-'],
                ] as [$label, $val])
                <div style="display:flex;padding:10px 0;border-bottom:1px solid var(--border-light);font-size:13px;gap:16px;">
                    <div style="width:160px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.3px;">{{ $label }}</div>
                    <div style="color:var(--text-primary);flex:1;">{{ $val }}</div>
                </div>
                @endforeach
                @if($asset->keterangan)
                <div style="display:flex;padding:10px 0;font-size:13px;gap:16px;">
                    <div style="width:160px;flex-shrink:0;font-weight:600;color:var(--text-muted);font-size:12px;text-transform:uppercase;letter-spacing:.3px;">Keterangan</div>
                    <div style="color:var(--text-primary);flex:1;white-space:pre-wrap;">{{ $asset->keterangan }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Riwayat Pengajuan --}}
        @if($asset->assetRequests->count() > 0)
        <div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);overflow:hidden;">
            <div style="padding:14px 20px;border-bottom:1px solid var(--border);background:var(--bg-card);font-weight:700;font-size:14px;color:var(--text-primary);display:flex;align-items:center;gap:8px;">
                <i class="fas fa-history" style="color:#f59e0b;"></i>
                Riwayat Pengajuan Penggantian ({{ $asset->assetRequests->count() }})
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <thead style="background:var(--bg-card);">
                        <tr>
                            <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;">Kode</th>
                            <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;">Aset Baru</th>
                            <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;">Staff</th>
                            <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asset->assetRequests as $req)
                        <tr style="border-bottom:1px solid var(--border-light);">
                            <td style="padding:10px 16px;font-family:monospace;font-size:11px;color:var(--text-secondary);background:var(--bg-card);">{{ $req->request_code }}</td>
                            <td style="padding:10px 16px;font-weight:600;">{{ $req->asset_name }}</td>
                            <td style="padding:10px 16px;">{{ $req->staff->name ?? '-' }}</td>
                            <td style="padding:10px 16px;">
                                <span style="padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700;background:var(--pink-100);color:var(--pink-500);">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- Right --}}
    <div>
        {{-- Status Card --}}
        <div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);padding:20px;margin-bottom:16px;">
            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;">Status Aset</div>
            @php
                $kondisiColor = match($asset->kondisi) {
                    'baik'         => ['#d1fae5','#065f46'],
                    'rusak_ringan' => ['#fef3c7','#92400e'],
                    'rusak_berat'  => ['#fee2e2','#991b1b'],
                    default        => ['#fff0f6','#7d3554'],
                };
                $statusColor = match($asset->status) {
                    'aktif'       => ['#d1fae5','#065f46'],
                    'tidak_aktif' => ['#fef3c7','#92400e'],
                    'dihapuskan'  => ['#fee2e2','#991b1b'],
                    default       => ['#fff0f6','#7d3554'],
                };
            @endphp
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg-card);border-radius:8px;">
                    <span style="font-size:13px;font-weight:600;color:var(--text-muted);">Kondisi</span>
                    <span style="padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;background:{{ $kondisiColor[0] }};color:{{ $kondisiColor[1] }};">
                        {{ $asset->kondisi_label }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg-card);border-radius:8px;">
                    <span style="font-size:13px;font-weight:600;color:var(--text-muted);">Status</span>
                    <span style="padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;background:{{ $statusColor[0] }};color:{{ $statusColor[1] }};">
                        {{ $asset->status_label }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Perolehan --}}
        <div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);padding:20px;margin-bottom:16px;">
            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;">Data Perolehan</div>
            @foreach([
                ['Harga Perolehan', $asset->harga_perolehan ? 'Rp ' . number_format($asset->harga_perolehan, 0, ',', '.') : '-'],
                ['Tanggal Perolehan', $asset->tanggal_perolehan ? $asset->tanggal_perolehan->format('d M Y') : '-'],
                ['Umur Ekonomis', $asset->umur_ekonomis ? $asset->umur_ekonomis . ' Tahun' : '-'],
                ['Ditambahkan', $asset->created_at->format('d M Y')],
            ] as [$label, $val])
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-light);font-size:13px;">
                <span style="color:var(--text-muted);font-weight:500;">{{ $label }}</span>
                <span style="font-weight:600;color:var(--text-primary);">{{ $val }}</span>
            </div>
            @endforeach
        </div>

        {{-- Total Biaya Operasional (per kategori) --}}
        @php
            $catNameShow = strtolower($asset->category->name ?? '');
            $isPC     = str_contains($catNameShow,'pc') || str_contains($catNameShow,'komputer');
            $isLaptop = str_contains($catNameShow,'laptop');
            $isServer = str_contains($catNameShow,'server') || str_contains($catNameShow,'on premise') || str_contains($catNameShow,'on-premise');
            $isCloud  = str_contains($catNameShow,'cloud');

            // Biaya Sebelum (aset lama) sesuai kategori
            if ($isPC) {
                $biayaSebelum = [
                    ['Service PC Lama', $asset->biaya_service_pc_lama ?? 0],
                    ['Listrik',         $asset->biaya_listrik_pc ?? 0],
                ];
            } elseif ($isLaptop) {
                $biayaSebelum = [
                    ['Transport & Kerja Lambat', $asset->biaya_transport_kerja_lambat ?? 0],
                ];
            } elseif ($isServer) {
                $biayaSebelum = [
                    ['Kerugian Downtime',   $asset->biaya_kerugian_downtime ?? 0],
                    ['Maintenance Lama',    $asset->biaya_maintenance_server ?? 0],
                ];
            } elseif ($isCloud) {
                $biayaSebelum = [
                    ['Listrik & Pendingin', $asset->biaya_listrik_pendingin_cloud ?? 0],
                    ['Maintenance Lama',    $asset->biaya_maintenance_lama_cloud ?? 0],
                    ['Gaji Admin IT',       $asset->biaya_gaji_admin_it ?? 0],
                ];
            } else {
                $biayaSebelum = [];
            }
            $totalSebelumBulanan = array_sum(array_column($biayaSebelum, 1));
            $totalSebelumTahunan = $totalSebelumBulanan * 12;
        @endphp

        @if($totalSebelumBulanan > 0)
        <div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);padding:20px;border-top:3px solid #dc2626;">
            <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;">
                <i class="fas fa-history"></i> Biaya Sebelum Investasi (Aset Lama)
            </div>
            @foreach($biayaSebelum as [$label, $val])
            @if($val > 0)
            <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--border-light);font-size:13px;">
                <span style="color:var(--text-muted);font-weight:500;">{{ $label }}/Bln</span>
                <span style="font-weight:600;color:#dc2626;">Rp {{ number_format($val, 0, ',', '.') }}</span>
            </div>
            @endif
            @endforeach
            <div style="display:flex;justify-content:space-between;padding:8px 12px;margin-top:8px;background:#dc2626;border-radius:8px;color:white;font-size:13px;">
                <span style="font-weight:700;">Total Sebelum / Bulan</span>
                <span style="font-weight:900;">Rp {{ number_format($totalSebelumBulanan, 0, ',', '.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 12px;margin-top:6px;background:#b91c1c;border-radius:8px;color:white;font-size:13px;">
                <span style="font-weight:700;">Total Sebelum / Tahun</span>
                <span style="font-weight:900;">Rp {{ number_format($totalSebelumTahunan, 0, ',', '.') }}</span>
            </div>
        </div>
        @endif
    </div>

</div>

@endsection
