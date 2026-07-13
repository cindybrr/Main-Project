@php
    $oldAsset = $assetRequest->replacedAsset;

    $fmtRp = function ($value) {
        return $value !== null && $value !== ''
            ? 'Rp ' . number_format((float) $value, 0, ',', '.')
            : null;
    };

    $fmtDate = function ($value) {
        if (!$value) return null;
        try {
            return \Carbon\Carbon::parse($value)->format('d M Y');
        } catch (\Throwable $e) {
            return $value;
        }
    };

    $normalizeRows = function (array $rows) {
        return collect($rows)
            ->filter(fn ($row) => isset($row[1]) && $row[1] !== null && $row[1] !== '')
            ->values();
    };

    $oldRows = $oldAsset ? $normalizeRows([
        ['Kode Aset', $oldAsset->kode_aset],
        ['Nama Aset', $oldAsset->nama_aset],
        ['Kategori', $oldAsset->category->name ?? null],
        ['Merek / Model', trim(collect([$oldAsset->merk, $oldAsset->model])->filter()->implode(' / '))],
        ['Serial Number', $oldAsset->serial_number],
        ['Processor / CPU', $oldAsset->processor ?: $oldAsset->cpu_server],
        ['RAM', $oldAsset->ram ?: $oldAsset->ram_server],
        ['Storage', $oldAsset->storage ?: $oldAsset->storage_server],
        ['Kondisi Baterai', $oldAsset->kondisi_baterai],
        ['Vendor Cloud', $oldAsset->vendor_cloud],
        ['Paket Layanan', $oldAsset->paket_layanan],
        ['Tahun Mulai Cloud', $oldAsset->tahun_mulai_cloud],
        ['Biaya Maintenance', $fmtRp($oldAsset->biaya_maintenance ?: $oldAsset->biaya_maintenance_server ?: $oldAsset->biaya_maintenance_cloud)],
        ['Biaya Operasional / Subscription', $fmtRp($oldAsset->biaya_operasional ?: $oldAsset->biaya_subscription)],
        ['Biaya Listrik / Bandwidth', $fmtRp($oldAsset->biaya_listrik ?: $oldAsset->biaya_bandwidth)],
        ['Downtime', ($oldAsset->downtime_server ?: $oldAsset->downtime_cloud) ? (($oldAsset->downtime_server ?: $oldAsset->downtime_cloud) . ' jam/bulan') : null],
        ['Harga Perolehan', $fmtRp($oldAsset->harga_perolehan)],
        ['Tanggal Perolehan', $fmtDate($oldAsset->tanggal_perolehan)],
        ['Umur Ekonomis', $oldAsset->umur_ekonomis ? $oldAsset->umur_ekonomis . ' tahun' : null],
        ['Kondisi', $oldAsset->kondisi_label ?? ucfirst(str_replace('_', ' ', $oldAsset->kondisi ?? ''))],
        ['Status', $oldAsset->status_label ?? ucfirst(str_replace('_', ' ', $oldAsset->status ?? ''))],
        ['Lokasi', $oldAsset->lokasi],
        ['Pengguna / PIC', $oldAsset->pengguna],
        ['Keterangan', $oldAsset->keterangan],
    ]) : collect();

    $newRows = collect([
        ['Nama Aset', $assetRequest->asset_name],
        ['Kategori', $assetRequest->category->name ?? null],
        ['Deskripsi', $assetRequest->description],
        ['Jumlah', $assetRequest->quantity ? $assetRequest->quantity . ' unit' : null],
        ['Harga per Unit', $fmtRp($assetRequest->estimated_price)],
        ['Total Investasi', $fmtRp(((float) $assetRequest->estimated_price) * ((int) $assetRequest->quantity))],
        ['Umur Ekonomis', $assetRequest->economic_life ? $assetRequest->economic_life . ' tahun' : null],
        ['Durasi Layanan', $assetRequest->duration_months ? $assetRequest->duration_months . ' bulan' : null],
        ['Tanggal Dibutuhkan', $fmtDate($assetRequest->needed_date)],
        ['Vendor', $assetRequest->vendor_name],
        ['Link Survei', $assetRequest->survey_link],
        ['Link Pembelian', $assetRequest->purchase_link],
    ]);

    $specs = $assetRequest->specifications;
    if (is_string($specs)) {
        $decoded = json_decode($specs, true);
        $specs = is_array($decoded) ? $decoded : [];
    }

    if (is_array($specs)) {
        foreach ($specs as $key => $spec) {
            if (is_array($spec)) {
                $label = $spec['key'] ?? $spec['name'] ?? $key;
                $value = $spec['value'] ?? null;
            } else {
                $label = is_string($key) ? $key : 'Spesifikasi';
                $value = $spec;
            }

            if ($label !== null && $label !== '' && $value !== null && $value !== '') {
                $newRows->push([$label, $value]);
            }
        }
    }

    $newRows = $normalizeRows($newRows->all());
@endphp

@if($oldAsset)
<div style="background:#fff;border-radius:14px;box-shadow:var(--shadow-sm);border:1px solid var(--border);overflow:hidden;margin-bottom:20px;">
    <div style="padding:15px 22px;border-bottom:1px solid var(--border-light);background:var(--bg-card);display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;border-radius:8px;background:#fff7ed;color:#ea580c;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
            <i class="fas fa-balance-scale"></i>
        </div>
        <span style="font-size:13px;font-weight:700;color:var(--text-primary);text-transform:uppercase;letter-spacing:.04em;">Perbandingan Aset Lama &amp; Aset Diajukan</span>
    </div>

    <div style="padding:20px 22px;">
        <div style="display:grid;grid-template-columns:minmax(0,1fr) 70px minmax(0,1fr);gap:14px;align-items:stretch;margin-bottom:18px;">
            <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:14px 16px;min-width:0;">
                <div style="font-size:10px;font-weight:800;color:#c2410c;text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Aset Lama</div>
                <div style="font-size:15px;font-weight:800;color:#7c2d12;line-height:1.35;word-break:break-word;">{{ $oldAsset->nama_aset }}</div>
                <div style="font-size:12px;color:#9a3412;margin-top:5px;font-family:monospace;">{{ $oldAsset->kode_aset }}</div>
            </div>

            <div style="display:flex;align-items:center;justify-content:center;position:relative;min-height:74px;">
                <div style="position:absolute;top:50%;left:0;right:0;height:2px;background:var(--pink-200);"></div>
                <div style="width:42px;height:42px;border-radius:50%;background:#fff;border:2px solid var(--pink-200);color:var(--text-secondary);display:flex;align-items:center;justify-content:center;z-index:1;box-shadow:0 2px 8px rgba(15,23,42,.08);">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>

            <div style="background:var(--bg-card);border:1px solid var(--pink-200);border-radius:10px;padding:14px 16px;min-width:0;">
                <div style="font-size:10px;font-weight:800;color:var(--pink-500);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Aset yang Diajukan</div>
                <div style="font-size:15px;font-weight:800;color:var(--pink-700);line-height:1.35;word-break:break-word;">{{ $assetRequest->asset_name }}</div>
                <div style="font-size:12px;color:var(--pink-500);margin-top:5px;">{{ $assetRequest->category->name ?? '-' }}</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:minmax(0,1fr) 18px minmax(0,1fr);gap:0;">
            <div style="border:1px solid #fed7aa;border-radius:10px;overflow:hidden;min-width:0;background:#fff;">
                <div style="background:#fff7ed;color:#9a3412;padding:11px 14px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid #fed7aa;display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-history"></i>
                    Detail Spesifikasi Aset Lama
                </div>
                <div style="overflow:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            @forelse($oldRows as $row)
                            <tr>
                                <td style="width:42%;padding:10px 12px;border-bottom:1px solid var(--border-light);color:var(--text-muted);font-weight:700;vertical-align:top;">{{ $row[0] }}</td>
                                <td style="padding:10px 12px;border-bottom:1px solid var(--border-light);color:var(--text-primary);vertical-align:top;word-break:break-word;">{{ $row[1] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td style="padding:14px;color:var(--text-muted);">Tidak ada aset lama yang dipilih.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="display:flex;align-items:stretch;justify-content:center;">
                <div style="width:2px;background:linear-gradient(180deg,#fed7aa,var(--pink-200));border-radius:99px;"></div>
            </div>

            <div style="border:1px solid var(--pink-200);border-radius:10px;overflow:hidden;min-width:0;background:#fff;">
                <div style="background:var(--bg-card);color:var(--pink-500);padding:11px 14px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid var(--pink-200);display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-plus-circle"></i>
                    Detail Spesifikasi Aset Diajukan
                </div>
                <div style="overflow:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            @forelse($newRows as $row)
                            <tr>
                                <td style="width:42%;padding:10px 12px;border-bottom:1px solid var(--border-light);color:var(--text-muted);font-weight:700;vertical-align:top;">{{ $row[0] }}</td>
                                <td style="padding:10px 12px;border-bottom:1px solid var(--border-light);color:var(--text-primary);vertical-align:top;word-break:break-word;">
                                    @if(str_starts_with((string) $row[1], 'http'))
                                        <a href="{{ $row[1] }}" target="_blank" style="color:var(--pink-500);font-weight:600;">{{ $row[1] }}</a>
                                    @else
                                        {{ $row[1] }}
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td style="padding:14px;color:var(--text-muted);">Belum ada spesifikasi aset baru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($assetRequest->comparison_notes)
        <div style="margin-top:14px;background:var(--bg-card);border:1px solid var(--border);border-radius:10px;padding:12px 14px;font-size:13px;color:var(--text-primary);line-height:1.6;">
            <strong style="display:block;color:var(--text-primary);margin-bottom:4px;">Catatan Perbandingan</strong>
            {{ $assetRequest->comparison_notes }}
        </div>
        @endif
    </div>
</div>
@endif
