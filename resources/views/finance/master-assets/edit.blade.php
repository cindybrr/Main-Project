@extends('layouts.app')

@section('title', 'Edit Aset')
@section('page-title', 'Edit Aset')

@section('styles')
@parent
<style>
    .form-card { background:var(--bg-card);border-radius: var(--r-lg);box-shadow:0 2px 8px rgba(0,0,0,.07);overflow:hidden;margin-bottom:20px; }
    .form-card-header { padding:16px 22px;border-bottom:1px solid var(--border);background:var(--bg-card);display:flex;align-items:center;gap:10px; }
    .form-card-header h5 { margin:0;font-weight:700;font-size:15px;color:var(--text-primary); }
    .form-card-body { padding:24px; }
    .form-grid-2 { display:grid;grid-template-columns:1fr 1fr;gap:18px; }
    .form-grid-3 { display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px; }
    @media(max-width:768px){.form-grid-2,.form-grid-3{grid-template-columns:1fr;}}
    .form-group { display:flex;flex-direction:column;gap:6px; }
    .form-label { font-size:13px;font-weight:600;color:var(--text-primary); }
    .form-label .req { color:#ef4444; }
    .form-control,.form-select { padding:10px 14px;border:1.5px solid var(--pink-100);border-radius: var(--r-md);font-size:14px;color:var(--text-primary);background:var(--bg-card);transition:border-color .2s;width:100%;box-sizing:border-box; }
    .form-control:focus,.form-select:focus { outline:none;border-color:var(--primary-color);box-shadow:0 0 0 3px rgba(200,0,94,.08); }
    .form-control.is-invalid,.form-select.is-invalid { border-color:#ef4444; }
    .invalid-feedback { color:#ef4444;font-size:12px; }
    textarea.form-control { resize:vertical;min-height:90px; }
    .btn-submit { padding:11px 28px;background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:white;border:none;border-radius: var(--r-md);font-size:14px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:all .2s; }
    .btn-submit:hover { transform:translateY(-1px);box-shadow:0 4px 14px rgba(200,0,94,.35); }
    .btn-cancel { padding:11px 22px;background:var(--bg-card);color:var(--text-secondary);border:1.5px solid var(--pink-100);border-radius: var(--r-md);font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all .2s; }
    .btn-cancel:hover { background:var(--bg-card); }
</style>
@endsection

@section('content')

<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
    <a href="{{ route('finance.master-assets.index') }}" class="btn-cancel">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h3 style="font-weight:800;margin:0;color:var(--text-primary);">Edit Aset</h3>
        <p style="color:var(--text-muted);margin:0;font-size:13px;">
            <span style="font-family:monospace;background:var(--bg-card);padding:2px 8px;border-radius:4px;font-size:12px;">{{ $asset->kode_aset }}</span>
        </p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger" style="margin-bottom:18px;">
    <i class="fas fa-exclamation-circle"></i>
    <strong>Terdapat kesalahan:</strong>
    <ul style="margin:6px 0 0;padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<form action="{{ route('finance.master-assets.update', $asset->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="form-card">
        <div class="form-card-header"><i class="fas fa-tag" style="color:var(--pink-500);"></i><h5>Identitas Aset</h5></div>
        <div class="form-card-body">
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Nama Aset <span class="req">*</span></label>
                    <input type="text" name="nama_aset" class="form-control @error('nama_aset') is-invalid @enderror"
                           value="{{ old('nama_aset', $asset->nama_aset) }}" required>
                    @error('nama_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori <span class="req">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $cat)
                            @php
                                $name = strtolower($cat->name);
                                $dataCat = '';
                                if (str_contains($name, 'pc') || str_contains($name, 'komputer')) $dataCat = 'pc';
                                elseif (str_contains($name, 'laptop')) $dataCat = 'laptop';
                                elseif (str_contains($name, 'cloud')) $dataCat = 'cloud';
                                elseif (str_contains($name, 'server') || str_contains($name, 'on premise') || str_contains($name, 'on-premise')) $dataCat = 'server';
                            @endphp
                            <option value="{{ $cat->id }}" data-cat="{{ $dataCat }}"
                                {{ old('category_id', $asset->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Spesifikasi Per Kategori (dinamis) --}}
            <div class="form-card" id="category-specs-card" style="margin-bottom:0;box-shadow:none;border:1.5px solid var(--pink-100);">
                <div class="form-card-header">
                    <i class="fas fa-sliders-h" style="color:#06b6d4;"></i>
                    <h5>Spesifikasi Kategori</h5>
                </div>
                <div class="form-card-body">
                    {{-- PC & Laptop (digabung, field sama) --}}
                    <div class="category-fields" data-cat="pc" style="display:none;">
                        <div class="form-grid-3" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Processor</label>
                                <input type="text" name="processor" class="form-control" value="{{ old('processor', $asset->processor) }}" placeholder="Contoh: Intel Core i5">
                            </div>
                            <div class="form-group">
                                <label class="form-label">RAM (GB)</label>
                                <input type="text" name="ram" class="form-control" value="{{ old('ram', $asset->ram) }}" placeholder="Contoh: 8 GB">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Storage</label>
                                <input type="text" name="storage" class="form-control" value="{{ old('storage', $asset->storage) }}" placeholder="Contoh: 256GB SSD">
                            </div>
                        </div>
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Kondisi Baterai <small style="color:var(--text-muted);">(khusus laptop)</small></label>
                                <select name="kondisi_baterai" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="baik"   {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'baik'   ? 'selected' : '' }}>Baik</option>
                                    <option value="kurang" {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'kurang' ? 'selected' : '' }}>Kurang</option>
                                    <option value="rusak"  {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'rusak'  ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </div>
                            {{-- Biaya Sebelum Investasi: PC --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Aset Lama)
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Service PC Lama (Rp/bulan)</label>
                                        <input type="number" name="biaya_service_pc_lama" class="form-control" value="{{ old('biaya_service_pc_lama', $asset->biaya_service_pc_lama) }}" min="0" step="1" placeholder="Contoh: 500000" oninput="calcTotalSebelum()">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Listrik (Rp/bulan)</label>
                                        <input type="number" name="biaya_listrik_pc" class="form-control" value="{{ old('biaya_listrik_pc', $asset->biaya_listrik_pc) }}" min="0" step="1" placeholder="Contoh: 300000" oninput="calcTotalSebelum()">
                                    </div>
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="pc_total_sebelum_edit">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="pc_total_sebelum_thn_edit">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Laptop — pakai section yang sama dengan PC (data-cat="laptop" = alias ke PC) --}}
                    <div class="category-fields" data-cat="laptop" style="display:none;">
                        <div class="form-grid-3" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Processor</label>
                                <input type="text" name="processor" class="form-control spec-laptop" value="{{ old('processor', $asset->processor) }}" placeholder="Contoh: Intel Core i7">
                            </div>
                            <div class="form-group">
                                <label class="form-label">RAM (GB)</label>
                                <input type="text" name="ram" class="form-control spec-laptop" value="{{ old('ram', $asset->ram) }}" placeholder="Contoh: 16 GB">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Storage</label>
                                <input type="text" name="storage" class="form-control spec-laptop" value="{{ old('storage', $asset->storage) }}" placeholder="Contoh: 512GB SSD">
                            </div>
                        </div>
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Kondisi Baterai</label>
                                <select name="kondisi_baterai" class="form-select spec-laptop">
                                    <option value="">-- Pilih --</option>
                                    <option value="baik"   {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'baik'   ? 'selected' : '' }}>Baik</option>
                                    <option value="kurang" {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'kurang' ? 'selected' : '' }}>Kurang</option>
                                    <option value="rusak"  {{ old('kondisi_baterai', $asset->kondisi_baterai) === 'rusak'  ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </div>
                            {{-- Biaya Sebelum Investasi: Laptop --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Aset Lama)
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Transport &amp; Kerja Lambat (Rp/bulan)</label>
                                    <input type="number" name="biaya_transport_kerja_lambat" class="form-control" value="{{ old('biaya_transport_kerja_lambat', $asset->biaya_transport_kerja_lambat) }}" min="0" step="1" placeholder="Contoh: 2500000" oninput="calcTotalSebelum()">
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="laptop_total_sebelum_edit">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="laptop_total_sebelum_thn_edit">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Server --}}
                    <div class="category-fields" data-cat="server" style="display:none;">
                        <div class="form-grid-3" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">CPU Server</label>
                                <input type="text" name="cpu_server" class="form-control" value="{{ old('cpu_server', $asset->cpu_server) }}" placeholder="Contoh: 2x Intel Xeon">
                            </div>
                            <div class="form-group">
                                <label class="form-label">RAM Server (GB)</label>
                                <input type="text" name="ram_server" class="form-control" value="{{ old('ram_server', $asset->ram_server) }}" placeholder="Contoh: 64 GB">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Storage Server</label>
                                <input type="text" name="storage_server" class="form-control" value="{{ old('storage_server', $asset->storage_server) }}" placeholder="Contoh: 2TB RAID">
                            </div>
                        </div>
                        <div class="form-grid-3" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Biaya Listrik (Rp/bulan)</label>
                                <input type="number" name="biaya_listrik" class="form-control" value="{{ old('biaya_listrik', $asset->biaya_listrik) }}" min="0" step="1" placeholder="0" oninput="calcTotalBiaya()">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Downtime Server (jam/bulan)</label>
                                <input type="number" name="downtime_server" class="form-control" value="{{ old('downtime_server', $asset->downtime_server) }}" min="0" step="1" placeholder="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kondisi Server</label>
                            <select name="kondisi_server" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="baik"   {{ old('kondisi_server', $asset->kondisi_server) === 'baik'   ? 'selected' : '' }}>Baik</option>
                                <option value="kurang" {{ old('kondisi_server', $asset->kondisi_server) === 'kurang' ? 'selected' : '' }}>Kurang</option>
                                <option value="rusak"  {{ old('kondisi_server', $asset->kondisi_server) === 'rusak'  ? 'selected' : '' }}>Rusak</option>
                            </select>
                        </div>
                        {{-- Biaya Sebelum Investasi: Server --}}
                        <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                            <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                <i class="fas fa-history"></i> Biaya Sebelum Investasi (Server Lama)
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Kerugian Downtime (Rp/bulan)</label>
                                    <input type="number" name="biaya_kerugian_downtime" class="form-control" value="{{ old('biaya_kerugian_downtime', $asset->biaya_kerugian_downtime) }}" min="0" step="1" placeholder="Contoh: 5000000" oninput="calcTotalSebelum()">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Maintenance Lama (Rp/bulan)</label>
                                    <input type="number" name="biaya_maintenance_server" class="form-control" value="{{ old('biaya_maintenance_server', $asset->biaya_maintenance_server) }}" min="0" step="1" placeholder="Contoh: 3000000" oninput="calcTotalSebelum()">
                                </div>
                            </div>
                            <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                <span style="font-weight:900;" id="server_total_sebelum_edit">Rp 0</span>
                            </div>
                            <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                <span style="font-weight:900;" id="server_total_sebelum_thn_edit">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    {{-- Cloud --}}
                    <div class="category-fields" data-cat="cloud" style="display:none;">
                        <div class="form-grid-2" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Vendor Cloud</label>
                                <input type="text" name="vendor_cloud" class="form-control" value="{{ old('vendor_cloud', $asset->vendor_cloud) }}" placeholder="AWS / Azure / GCP">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Paket Layanan</label>
                                <input type="text" name="paket_layanan" class="form-control" value="{{ old('paket_layanan', $asset->paket_layanan) }}" placeholder="Contoh: t3.medium">
                            </div>
                        </div>
                        <div class="form-grid-3" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Tahun Mulai</label>
                                <input type="number" name="tahun_mulai_cloud" class="form-control" value="{{ old('tahun_mulai_cloud', $asset->tahun_mulai_cloud) }}" min="2000" max="2100" placeholder="2024">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Biaya Subscription (Rp/bulan)</label>
                                <input type="number" name="biaya_subscription" class="form-control" value="{{ old('biaya_subscription', $asset->biaya_subscription) }}" min="0" step="1" placeholder="0" oninput="calcTotalBiaya()">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Biaya Bandwidth (Rp/bulan)</label>
                                <input type="number" name="biaya_bandwidth" class="form-control" value="{{ old('biaya_bandwidth', $asset->biaya_bandwidth) }}" min="0" step="1" placeholder="0" oninput="calcTotalBiaya()">
                            </div>
                        </div>
                        <div style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Downtime (jam/bulan)</label>
                                <input type="number" name="downtime_cloud" class="form-control" value="{{ old('downtime_cloud', $asset->downtime_cloud) }}" min="0" step="1" placeholder="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kondisi Layanan Cloud</label>
                            <select name="kondisi_cloud" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="baik"     {{ old('kondisi_cloud', $asset->kondisi_cloud) === 'baik'     ? 'selected' : '' }}>Baik</option>
                                <option value="kurang"   {{ old('kondisi_cloud', $asset->kondisi_cloud) === 'kurang'   ? 'selected' : '' }}>Kurang</option>
                                <option value="gangguan" {{ old('kondisi_cloud', $asset->kondisi_cloud) === 'gangguan' ? 'selected' : '' }}>Gangguan</option>
                            </select>
                        </div>
                        {{-- Biaya Sebelum Investasi: Cloud --}}
                        <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                            <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                <i class="fas fa-history"></i> Biaya Sebelum Investasi (Infrastruktur Lama)
                            </div>
                            <div class="form-grid-3">
                                <div class="form-group">
                                    <label class="form-label">Listrik &amp; Pendingin (Rp/bulan)</label>
                                    <input type="number" name="biaya_listrik_pendingin_cloud" class="form-control" value="{{ old('biaya_listrik_pendingin_cloud', $asset->biaya_listrik_pendingin_cloud) }}" min="0" step="1" placeholder="Contoh: 12000000" oninput="calcTotalSebelum()">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Maintenance Lama (Rp/bulan)</label>
                                    <input type="number" name="biaya_maintenance_lama_cloud" class="form-control" value="{{ old('biaya_maintenance_lama_cloud', $asset->biaya_maintenance_lama_cloud) }}" min="0" step="1" placeholder="Contoh: 5000000" oninput="calcTotalSebelum()">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Gaji Admin IT (Rp/bulan)</label>
                                    <input type="number" name="biaya_gaji_admin_it" class="form-control" value="{{ old('biaya_gaji_admin_it', $asset->biaya_gaji_admin_it) }}" min="0" step="1" placeholder="Contoh: 24000000" oninput="calcTotalSebelum()">
                                </div>
                            </div>
                            <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                <span style="font-weight:900;" id="cloud_total_sebelum_edit">Rp 0</span>
                            </div>
                            <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                <span style="font-weight:900;" id="cloud_total_sebelum_thn_edit">Rp 0</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="form-grid-3" style="margin-top:18px;">
                <div class="form-group">
                    <label class="form-label">Merek / Brand</label>
                    <input type="text" name="merk" class="form-control" value="{{ old('merk', $asset->merk) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Model / Tipe</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $asset->model) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                           value="{{ old('serial_number', $asset->serial_number) }}">
                    @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header"><i class="fas fa-coins" style="color:#f59e0b;"></i><h5>Data Perolehan</h5></div>
        <div class="form-card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Harga Perolehan (Rp)</label>
                    <input type="number" name="harga_perolehan" class="form-control"
                           value="{{ old('harga_perolehan', $asset->harga_perolehan) }}" min="0" step="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Perolehan</label>
                    <input type="date" name="tanggal_perolehan" class="form-control"
                           value="{{ old('tanggal_perolehan', $asset->tanggal_perolehan?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Umur Ekonomis (Tahun)</label>
                    <input type="number" name="umur_ekonomis" class="form-control"
                           value="{{ old('umur_ekonomis', $asset->umur_ekonomis) }}" min="1" max="50">
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header"><i class="fas fa-map-marker-alt" style="color:#10b981;"></i><h5>Status & Lokasi</h5></div>
        <div class="form-card-body">
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Kondisi <span class="req">*</span></label>
                    <select name="kondisi" class="form-select" required>
                        <option value="baik"        {{ old('kondisi',$asset->kondisi) === 'baik'        ? 'selected':'' }}>Baik</option>
                        <option value="rusak_ringan" {{ old('kondisi',$asset->kondisi) === 'rusak_ringan'? 'selected':'' }}>Rusak Ringan</option>
                        <option value="rusak_berat"  {{ old('kondisi',$asset->kondisi) === 'rusak_berat' ? 'selected':'' }}>Rusak Berat</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="aktif"       {{ old('status',$asset->status) === 'aktif'       ? 'selected':'' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status',$asset->status) === 'tidak_aktif' ? 'selected':'' }}>Tidak Aktif</option>
                        <option value="dihapuskan"  {{ old('status',$asset->status) === 'dihapuskan'  ? 'selected':'' }}>Dihapuskan</option>
                    </select>
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Lokasi / Ruangan</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $asset->lokasi) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Pengguna / PIC</label>
                    <input type="text" name="pengguna" class="form-control" value="{{ old('pengguna', $asset->pengguna) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $asset->keterangan) }}</textarea>
            </div>
        </div>
    </div>


    <div style="display:flex;gap:12px;align-items:center;">
        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
        <a href="{{ route('finance.master-assets.index') }}" class="btn-cancel"><i class="fas fa-times"></i> Batal</a>
    </div>
</form>

@endsection

@section('scripts')
<script>
// ── Helpers ──────────────────────────────────────────
function fmtRp(n) {
    var abs = Math.abs(n||0), pre = (n||0) < 0 ? '-Rp' : 'Rp';
    return pre + Math.round(abs).toLocaleString('id-ID');
}
function getNum(name) {
    var el = document.querySelector('[name="' + name + '"]');
    return el ? (parseFloat(el.value) || 0) : 0;
}
function setText(id, val) {
    var el = document.getElementById(id); if (el) el.textContent = val;
}

var activeCatType = '';

function calcTotalBiaya() {
    var totalCard = document.getElementById('total-biaya-card');
    var sections  = document.querySelectorAll('.total-biaya-section');
    sections.forEach(function(s){ s.style.display='none'; });

    if (!activeCatType) { if (totalCard) totalCard.style.display='none'; return; }
    if (totalCard) totalCard.style.display='';

    if (activeCatType === 'pc' || activeCatType === 'laptop') {
        var service = getNum('biaya_service_pc_lama');
        var listrik = getNum('biaya_listrik_pc');
        var total   = service + listrik;
        setText('tb_maintenance', fmtRp(service));
        setText('tb_operasional', fmtRp(listrik));
        setText('tb_total_pc',    fmtRp(total));
        setText('tb_tahunan_pc',  fmtRp(total * 12));
        var sec = document.querySelector('.total-biaya-section[data-cat-section="pc"]');
        if (sec) sec.style.display='';

    } else if (activeCatType === 'server') {
        var listrik = getNum('biaya_listrik');
        var maint   = getNum('biaya_maintenance_server');
        var total   = listrik + maint;
        setText('tb_listrik',            fmtRp(listrik));
        setText('tb_maintenance_server', fmtRp(maint));
        setText('tb_total_server',       fmtRp(total));
        setText('tb_tahunan_server',     fmtRp(total * 12));
        var sec = document.querySelector('.total-biaya-section[data-cat-section="server"]');
        if (sec) sec.style.display='';

    } else if (activeCatType === 'cloud') {
        var sub   = getNum('biaya_subscription');
        var bw    = getNum('biaya_bandwidth');
        var maint = getNum('biaya_maintenance_cloud');
        var total = sub + bw + maint;
        setText('tb_subscription',       fmtRp(sub));
        setText('tb_bandwidth',          fmtRp(bw));
        setText('tb_maintenance_cloud',  fmtRp(maint));
        setText('tb_total_cloud',        fmtRp(total));
        setText('tb_tahunan_cloud',      fmtRp(total * 12));
        var sec = document.querySelector('.total-biaya-section[data-cat-section="cloud"]');
        if (sec) sec.style.display='';

    } else {
        if (totalCard) totalCard.style.display='none';
    }
}

function calcTotalSebelum() {
    var suffix = '_edit';
    if (activeCatType === 'pc') {
        var service = getNum('biaya_service_pc_lama');
        var listrik = getNum('biaya_listrik_pc');
        var total   = service + listrik;
        setText('pc_total_sebelum' + suffix,     fmtRp(total));
        setText('pc_total_sebelum_thn' + suffix, fmtRp(total * 12));

    } else if (activeCatType === 'laptop') {
        var total = getNum('biaya_transport_kerja_lambat');
        setText('laptop_total_sebelum' + suffix,     fmtRp(total));
        setText('laptop_total_sebelum_thn' + suffix, fmtRp(total * 12));

    } else if (activeCatType === 'server') {
        var downtime = getNum('biaya_kerugian_downtime');
        var maint    = getNum('biaya_maintenance_server');
        var total    = downtime + maint;
        setText('server_total_sebelum' + suffix,     fmtRp(total));
        setText('server_total_sebelum_thn' + suffix, fmtRp(total * 12));

    } else if (activeCatType === 'cloud') {
        var listrik   = getNum('biaya_listrik_pendingin_cloud');
        var maintLama = getNum('biaya_maintenance_lama_cloud');
        var gaji      = getNum('biaya_gaji_admin_it');
        var total     = listrik + maintLama + gaji;
        setText('cloud_total_sebelum' + suffix,     fmtRp(total));
        setText('cloud_total_sebelum_thn' + suffix, fmtRp(total * 12));
    }
}

document.addEventListener('DOMContentLoaded', function(){
    var sel = document.querySelector('select[name="category_id"]');
    if (!sel) return;

    var groups = Array.from(document.querySelectorAll('.category-fields'));

    function setGroupEnabled(group, enabled) {
        group.querySelectorAll('input, select, textarea').forEach(function(field) {
            field.disabled = !enabled;
        });
    }

    function hideGroups() {
        groups.forEach(function(g){
            g.style.display='none';
            setGroupEnabled(g, false);
        });
    }

    function showGroup(cat) {
        var el = document.querySelector('.category-fields[data-cat="' + cat + '"]');
        if (el) {
            el.style.display='';
            setGroupEnabled(el, true);
        }
        return el;
    }

    function updateSpecs() {
        var opt     = sel.options[sel.selectedIndex];
        var txt     = (opt && opt.text || '').toLowerCase();
        var dataCat = opt ? (opt.dataset ? opt.dataset.cat : '') : '';

        if (!opt || !opt.value) {
            hideGroups();
            activeCatType = '';
            calcTotalBiaya();
            return;
        }

        hideGroups();

        if (dataCat === 'pc' || txt.includes('pc') || txt.includes('komputer')) {
            showGroup('pc');
            activeCatType = 'pc';
        } else if (dataCat === 'laptop' || txt.includes('laptop')) {
            showGroup('laptop');
            activeCatType = 'laptop';
        } else if (dataCat === 'cloud' || txt.includes('cloud')) {
            showGroup('cloud');
            activeCatType = 'cloud';
        } else if (dataCat === 'server' || txt.includes('server') || txt.includes('on premise') || txt.includes('on-premise')) {
            showGroup('server');
            activeCatType = 'server';
        } else {
            activeCatType = '';
        }

        calcTotalBiaya();
        calcTotalSebelum();
    }

    sel.addEventListener('change', updateSpecs);
    updateSpecs();
});
</script>
@endsection
