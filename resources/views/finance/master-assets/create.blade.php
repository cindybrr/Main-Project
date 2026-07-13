@extends('layouts.app')

@section('title', 'Tambah Aset')
@section('page-title', 'Tambah Aset')

@section('styles')
<style>
    .form-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden; margin-bottom: 20px;
    }
    .form-card-header {
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: var(--bg-card); display: flex; align-items: center; gap: 10px;
    }
    .form-card-header h5 { margin: 0; font-weight: 700; font-size: 15px; color: var(--text-primary); }
    .form-card-body { padding: 24px; }

    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; }
    @media (max-width: 768px) {
        .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
    }

    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 13px; font-weight: 600; color: var(--text-primary); }
    .form-label .req { color: #ef4444; }
    .form-control, .form-select {
        padding: 10px 14px; border: 1.5px solid var(--pink-100); border-radius: var(--r-md);
        font-size: 14px; color: var(--text-primary); background: var(--bg-card);
        transition: border-color .2s; width: 100%; box-sizing: border-box;
    }
    .form-control:focus, .form-select:focus {
        outline: none; border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200,0,94,.08);
    }
    .form-control.is-invalid, .form-select.is-invalid { border-color: #ef4444; }
    .invalid-feedback { color: #ef4444; font-size: 12px; }
    textarea.form-control { resize: vertical; min-height: 90px; }

    .btn-submit {
        padding: 11px 28px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white; border: none; border-radius: var(--r-md);
        font-size: 14px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all .2s;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(200,0,94,.35); }
    .btn-cancel {
        padding: 11px 22px; background: var(--bg-card); color: var(--text-secondary);
        border: 1.5px solid var(--pink-100); border-radius: var(--r-md);
        font-size: 14px; font-weight: 600; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all .2s;
    }
    .btn-cancel:hover { background: var(--bg-card); }
</style>
@endsection

@section('content')

<div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
    <a href="{{ route('finance.master-assets.index') }}" class="btn-cancel">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h3 style="font-weight:800; margin:0; color:var(--text-primary);">Tambah Aset Baru</h3>
        <p style="color:var(--text-muted); margin:0; font-size:13px;">Isi data aset untuk ditambahkan ke data Aset Lama</p>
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

<form action="{{ route('finance.master-assets.store') }}" method="POST">
    @csrf

    {{-- Identitas Aset --}}
    <div class="form-card">
        <div class="form-card-header">
            <i class="fas fa-tag" style="color:var(--pink-500);"></i>
            <h5>Identitas Aset</h5>
        </div>
        <div class="form-card-body">
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Nama Aset <span class="req">*</span></label>
                    <input type="text" name="nama_aset" class="form-control @error('nama_aset') is-invalid @enderror"
                           value="{{ old('nama_aset') }}" placeholder="Contoh: Laptop Dell Latitude 5420" required>
                    @error('nama_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori <span class="req">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            @php
                                $name = strtolower($cat->name);
                                $dataCat = '';
                                if (str_contains($name, 'pc') || str_contains($name, 'komputer')) $dataCat = 'pc';
                                elseif (str_contains($name, 'laptop')) $dataCat = 'laptop';
                                elseif (str_contains($name, 'cloud')) $dataCat = 'cloud';
                                elseif (str_contains($name, 'server') || str_contains($name, 'on premise') || str_contains($name, 'on-premise')) $dataCat = 'server';
                            @endphp
                            <option value="{{ $cat->id }}" data-cat="{{ $dataCat }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

                {{-- Spesifikasi Per Kategori (dinamis) --}}
                <div class="form-card" id="category-specs-card" style="display:none;">
                    <div class="form-card-header">
                        <i class="fas fa-sliders-h" style="color:#06b6d4;"></i>
                        <h5>Spesifikasi Kategori</h5>
                    </div>
                    <div class="form-card-body">
                        <div class="form-grid-2" style="margin-bottom:18px;">
                            <div class="form-group">
                                <label class="form-label">Kode Aset</label>
                                <input type="text" name="kode_aset" class="form-control @error('kode_aset') is-invalid @enderror"
                                       value="{{ old('kode_aset') }}" placeholder="Contoh: PC-2026-001">
                                @error('kode_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tahun Pembelian</label>
                                <input type="number" name="tahun_pembelian" class="form-control @error('tahun_pembelian') is-invalid @enderror"
                                       value="{{ old('tahun_pembelian') }}" min="1900" max="2100" placeholder="2024">
                                @error('tahun_pembelian')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Fields for PC --}}
                        <div class="category-fields" data-cat="pc" style="display:none;">
                            <div class="form-grid-3" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Processor</label>
                                    <input type="text" name="processor" class="form-control @error('processor') is-invalid @enderror"
                                           value="{{ old('processor') }}" placeholder="Contoh: Intel Core i5">
                                    @error('processor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">RAM (GB)</label>
                                    <input type="text" name="ram" class="form-control @error('ram') is-invalid @enderror"
                                           value="{{ old('ram') }}" placeholder="Contoh: 8 GB">
                                    @error('ram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Storage</label>
                                    <input type="text" name="storage" class="form-control @error('storage') is-invalid @enderror"
                                           value="{{ old('storage') }}" placeholder="Contoh: 256GB SSD">
                                    @error('storage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-grid-2" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Biaya Maintenance (Rp)</label>
                                    <input type="number" name="biaya_maintenance" class="form-control @error('biaya_maintenance') is-invalid @enderror"
                                           value="{{ old('biaya_maintenance') }}" min="0" step="1" placeholder="0">
                                    @error('biaya_maintenance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Biaya Operasional (Rp)</label>
                                    <input type="number" name="biaya_operasional" class="form-control @error('biaya_operasional') is-invalid @enderror"
                                           value="{{ old('biaya_operasional') }}" min="0" step="1" placeholder="0">
                                    @error('biaya_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            {{-- Biaya Sebelum Investasi: PC --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:4px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Aset Lama)
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Service PC Lama (Rp/bulan)</label>
                                        <input type="number" name="biaya_service_pc_lama" class="form-control @error('biaya_service_pc_lama') is-invalid @enderror"
                                               value="{{ old('biaya_service_pc_lama') }}" min="0" step="1" placeholder="Contoh: 500000">
                                        @error('biaya_service_pc_lama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Listrik (Rp/bulan)</label>
                                        <input type="number" name="biaya_listrik_pc" class="form-control @error('biaya_listrik_pc') is-invalid @enderror"
                                               value="{{ old('biaya_listrik_pc') }}" min="0" step="1" placeholder="Contoh: 300000">
                                        @error('biaya_listrik_pc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="pc_total_sebelum_create">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="pc_total_sebelum_thn_create">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        {{-- Fields for Laptop --}}
                        <div class="category-fields" data-cat="laptop" style="display:none;">
                            <div class="form-grid-3" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Processor</label>
                                    <input type="text" name="processor" class="form-control @error('processor') is-invalid @enderror"
                                           value="{{ old('processor') }}" placeholder="Contoh: Intel Core i7">
                                    @error('processor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">RAM (GB)</label>
                                    <input type="text" name="ram" class="form-control @error('ram') is-invalid @enderror"
                                           value="{{ old('ram') }}" placeholder="Contoh: 16 GB">
                                    @error('ram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Storage</label>
                                    <input type="text" name="storage" class="form-control @error('storage') is-invalid @enderror"
                                           value="{{ old('storage') }}" placeholder="Contoh: 512GB SSD">
                                    @error('storage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-grid-2" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Kondisi Baterai</label>
                                    <select name="kondisi_baterai" class="form-select @error('kondisi_baterai') is-invalid @enderror">
                                        <option value="" {{ old('kondisi_baterai') == '' ? 'selected' : '' }}>-- Pilih --</option>
                                        <option value="baik" {{ old('kondisi_baterai') == 'baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="kurang" {{ old('kondisi_baterai') == 'kurang' ? 'selected' : '' }}>Kurang</option>
                                        <option value="rusak" {{ old('kondisi_baterai') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                    </select>
                                    @error('kondisi_baterai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            {{-- Biaya Sebelum Investasi: Laptop --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Aset Lama)
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Transport &amp; Kerja Lambat (Rp/bulan)</label>
                                    <input type="number" name="biaya_transport_kerja_lambat" class="form-control @error('biaya_transport_kerja_lambat') is-invalid @enderror"
                                           value="{{ old('biaya_transport_kerja_lambat') }}" min="0" step="1" placeholder="Contoh: 2500000">
                                    @error('biaya_transport_kerja_lambat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="laptop_total_sebelum_create">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="laptop_total_sebelum_thn_create">Rp 0</span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Fields for Server On Premise --}}
                        <div class="category-fields" data-cat="server" style="display:none;">
                            <div class="form-grid-3" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">CPU Server</label>
                                    <input type="text" name="cpu_server" class="form-control @error('cpu_server') is-invalid @enderror"
                                           value="{{ old('cpu_server') }}" placeholder="Contoh: 2x Intel Xeon">
                                    @error('cpu_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">RAM Server (GB)</label>
                                    <input type="text" name="ram_server" class="form-control @error('ram_server') is-invalid @enderror"
                                           value="{{ old('ram_server') }}" placeholder="Contoh: 64 GB">
                                    @error('ram_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Storage Server</label>
                                    <input type="text" name="storage_server" class="form-control @error('storage_server') is-invalid @enderror"
                                           value="{{ old('storage_server') }}" placeholder="Contoh: 2TB RAID">
                                    @error('storage_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-grid-3" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Biaya Listrik (Rp)</label>
                                    <input type="number" name="biaya_listrik" class="form-control @error('biaya_listrik') is-invalid @enderror"
                                           value="{{ old('biaya_listrik') }}" min="0" step="1" placeholder="0">
                                    @error('biaya_listrik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Downtime Server (jam/bulan)</label>
                                    <input type="number" name="downtime_server" class="form-control @error('downtime_server') is-invalid @enderror"
                                           value="{{ old('downtime_server') }}" min="0" step="1" placeholder="0">
                                    @error('downtime_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kondisi Server</label>
                                <select name="kondisi_server" class="form-select @error('kondisi_server') is-invalid @enderror">
                                    <option value="" {{ old('kondisi_server') == '' ? 'selected' : '' }}>-- Pilih --</option>
                                    <option value="baik" {{ old('kondisi_server') == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="kurang" {{ old('kondisi_server') == 'kurang' ? 'selected' : '' }}>Kurang</option>
                                    <option value="rusak" {{ old('kondisi_server') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                </select>
                                @error('kondisi_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            {{-- Biaya Sebelum Investasi: Server --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Server Lama)
                                </div>
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Kerugian Downtime (Rp/bulan)</label>
                                        <input type="number" name="biaya_kerugian_downtime" class="form-control @error('biaya_kerugian_downtime') is-invalid @enderror"
                                               value="{{ old('biaya_kerugian_downtime') }}" min="0" step="1" placeholder="Contoh: 5000000">
                                        @error('biaya_kerugian_downtime')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Maintenance Lama (Rp/bulan)</label>
                                        <input type="number" name="biaya_maintenance_server" class="form-control @error('biaya_maintenance_server') is-invalid @enderror"
                                               value="{{ old('biaya_maintenance_server') }}" min="0" step="1" placeholder="Contoh: 3000000">
                                        @error('biaya_maintenance_server')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="server_total_sebelum_create">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="server_total_sebelum_thn_create">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        {{-- Fields for Cloud Server --}}
                        <div class="category-fields" data-cat="cloud" style="display:none;">
                            <div class="form-grid-2" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Vendor Cloud</label>
                                    <input type="text" name="vendor_cloud" class="form-control @error('vendor_cloud') is-invalid @enderror"
                                           value="{{ old('vendor_cloud') }}" placeholder="Contoh: AWS / Azure / GCP">
                                    @error('vendor_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Paket Layanan</label>
                                    <input type="text" name="paket_layanan" class="form-control @error('paket_layanan') is-invalid @enderror"
                                           value="{{ old('paket_layanan') }}" placeholder="Contoh: t3.medium / B2ms">
                                    @error('paket_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-grid-3" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Tahun Mulai Digunakan</label>
                                    <input type="number" name="tahun_mulai_cloud" class="form-control @error('tahun_mulai_cloud') is-invalid @enderror"
                                           value="{{ old('tahun_mulai_cloud') }}" min="2000" max="2100" placeholder="2024">
                                    @error('tahun_mulai_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Biaya Subscription (Rp)</label>
                                    <input type="number" name="biaya_subscription" class="form-control @error('biaya_subscription') is-invalid @enderror"
                                           value="{{ old('biaya_subscription') }}" min="0" step="1" placeholder="0">
                                    @error('biaya_subscription')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Biaya Bandwidth (Rp)</label>
                                    <input type="number" name="biaya_bandwidth" class="form-control @error('biaya_bandwidth') is-invalid @enderror"
                                           value="{{ old('biaya_bandwidth') }}" min="0" step="1" placeholder="0">
                                    @error('biaya_bandwidth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-grid-2" style="margin-bottom:18px;">
                                <div class="form-group">
                                    <label class="form-label">Downtime (jam/bulan)</label>
                                    <input type="number" name="downtime_cloud" class="form-control @error('downtime_cloud') is-invalid @enderror"
                                           value="{{ old('downtime_cloud') }}" min="0" step="1" placeholder="0">
                                    @error('downtime_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kondisi Layanan Cloud</label>
                                <select name="kondisi_cloud" class="form-select @error('kondisi_cloud') is-invalid @enderror">
                                    <option value="" {{ old('kondisi_cloud') == '' ? 'selected' : '' }}>-- Pilih --</option>
                                    <option value="baik" {{ old('kondisi_cloud') == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="kurang" {{ old('kondisi_cloud') == 'kurang' ? 'selected' : '' }}>Kurang</option>
                                    <option value="gangguan" {{ old('kondisi_cloud') == 'gangguan' ? 'selected' : '' }}>Gangguan</option>
                                </select>
                                @error('kondisi_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            {{-- Biaya Sebelum Investasi: Cloud --}}
                            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:14px 16px;margin-top:12px;">
                                <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                                    <i class="fas fa-history"></i> Biaya Sebelum Investasi (Infrastruktur Lama)
                                </div>
                                <div class="form-grid-3">
                                    <div class="form-group">
                                        <label class="form-label">Listrik &amp; Pendingin (Rp/bulan)</label>
                                        <input type="number" name="biaya_listrik_pendingin_cloud" class="form-control @error('biaya_listrik_pendingin_cloud') is-invalid @enderror"
                                               value="{{ old('biaya_listrik_pendingin_cloud') }}" min="0" step="1" placeholder="Contoh: 12000000">
                                        @error('biaya_listrik_pendingin_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Maintenance Lama (Rp/bulan)</label>
                                        <input type="number" name="biaya_maintenance_lama_cloud" class="form-control @error('biaya_maintenance_lama_cloud') is-invalid @enderror"
                                               value="{{ old('biaya_maintenance_lama_cloud') }}" min="0" step="1" placeholder="Contoh: 5000000">
                                        @error('biaya_maintenance_lama_cloud')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Gaji Admin IT (Rp/bulan)</label>
                                        <input type="number" name="biaya_gaji_admin_it" class="form-control @error('biaya_gaji_admin_it') is-invalid @enderror"
                                               value="{{ old('biaya_gaji_admin_it') }}" min="0" step="1" placeholder="Contoh: 24000000">
                                        @error('biaya_gaji_admin_it')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div style="margin-top:10px;background:#dc2626;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Bulan</span>
                                    <span style="font-weight:900;" id="cloud_total_sebelum_create">Rp 0</span>
                                </div>
                                <div style="margin-top:6px;background:#b91c1c;color:white;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                                    <span style="font-weight:700;">Total Sebelum per Tahun</span>
                                    <span style="font-weight:900;" id="cloud_total_sebelum_thn_create">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Merek / Brand</label>
                    <input type="text" name="merk" class="form-control @error('merk') is-invalid @enderror"
                           value="{{ old('merk') }}" placeholder="Contoh: Dell, HP, Lenovo">
                    @error('merk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Model / Tipe</label>
                    <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                           value="{{ old('model') }}" placeholder="Contoh: Latitude 5420">
                    @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                           value="{{ old('serial_number') }}" placeholder="Nomor seri perangkat">
                    @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Data Perolehan --}}
    <div class="form-card">
        <div class="form-card-header">
            <i class="fas fa-coins" style="color:#f59e0b;"></i>
            <h5>Data Perolehan</h5>
        </div>
        <div class="form-card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Harga Perolehan (Rp)</label>
                    <input type="number" name="harga_perolehan" class="form-control @error('harga_perolehan') is-invalid @enderror"
                           value="{{ old('harga_perolehan') }}" min="0" step="1" placeholder="0">
                    @error('harga_perolehan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Perolehan</label>
                    <input type="date" name="tanggal_perolehan" class="form-control @error('tanggal_perolehan') is-invalid @enderror"
                           value="{{ old('tanggal_perolehan') }}">
                    @error('tanggal_perolehan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Umur Ekonomis (Tahun)</label>
                    <input type="number" name="umur_ekonomis" class="form-control @error('umur_ekonomis') is-invalid @enderror"
                           value="{{ old('umur_ekonomis', 5) }}" min="1" max="50">
                    @error('umur_ekonomis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Status & Lokasi --}}
    <div class="form-card">
        <div class="form-card-header">
            <i class="fas fa-map-marker-alt" style="color:#10b981;"></i>
            <h5>Status & Lokasi</h5>
        </div>
        <div class="form-card-body">
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Kondisi <span class="req">*</span></label>
                    <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                        <option value="baik"         {{ old('kondisi','baik') === 'baik'         ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan"  {{ old('kondisi') === 'rusak_ringan'        ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat"   {{ old('kondisi') === 'rusak_berat'         ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                    @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="aktif"       {{ old('status','aktif') === 'aktif'       ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif'         ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="dihapuskan"  {{ old('status') === 'dihapuskan'          ? 'selected' : '' }}>Dihapuskan</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:18px;">
                <div class="form-group">
                    <label class="form-label">Lokasi / Ruangan</label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror"
                           value="{{ old('lokasi') }}" placeholder="Contoh: Ruang IT Lt. 2">
                    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Pengguna / PIC</label>
                    <input type="text" name="pengguna" class="form-control @error('pengguna') is-invalid @enderror"
                           value="{{ old('pengguna') }}" placeholder="Nama pengguna aset">
                    @error('pengguna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                          rows="3" placeholder="Catatan tambahan tentang aset ini...">{{ old('keterangan') }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;align-items:center;">
        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan Aset</button>
        <a href="{{ route('finance.master-assets.index') }}" class="btn-cancel"><i class="fas fa-times"></i> Batal</a>
    </div>
</form>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const sel = document.querySelector('select[name="category_id"]');
    if (!sel) return;

    const specsCard = document.getElementById('category-specs-card');
    const groups = Array.from(document.querySelectorAll('.category-fields'));

    function fmtRp(n) {
        var abs = Math.abs(n||0), pre = n < 0 ? '-Rp' : 'Rp';
        return pre + Math.round(abs).toLocaleString('id-ID');
    }

    function getNum(name) {
        var el = document.querySelector('[name="' + name + '"]');
        return el ? (parseFloat(el.value) || 0) : 0;
    }

    function setText(id, val) {
        var el = document.getElementById(id); if (el) el.textContent = val;
    }

    function calcTotalBiaya(catType) {
        var totalCard = document.getElementById('total-biaya-card');
        var sections  = document.querySelectorAll('.total-biaya-section');
        sections.forEach(function(s){ s.style.display='none'; });

        if (!catType) { if (totalCard) totalCard.style.display='none'; return; }

        if (totalCard) totalCard.style.display='';

        var total = 0, tahunan = 0;

        if (catType === 'pc' || catType === 'laptop') {
            var service = getNum('biaya_service_pc_lama');
            var listrik = getNum('biaya_listrik_pc');
            total     = service + listrik;
            tahunan   = total * 12;
            setText('tb_maintenance',  fmtRp(service));
            setText('tb_operasional',  fmtRp(listrik));
            setText('tb_total_pc',     fmtRp(total));
            setText('tb_tahunan_pc',   fmtRp(tahunan));
            var sec = document.querySelector('.total-biaya-section[data-cat-section="pc"]');
            if (sec) sec.style.display='';

        } else if (catType === 'server') {
            var listrik = getNum('biaya_listrik');
            var maint   = getNum('biaya_maintenance_server');
            total       = listrik + maint;
            tahunan     = total * 12;
            setText('tb_listrik',             fmtRp(listrik));
            setText('tb_maintenance_server',  fmtRp(maint));
            setText('tb_total_server',        fmtRp(total));
            setText('tb_tahunan_server',      fmtRp(tahunan));
            var sec = document.querySelector('.total-biaya-section[data-cat-section="server"]');
            if (sec) sec.style.display='';

        } else if (catType === 'cloud') {
            var sub   = getNum('biaya_subscription');
            var bw    = getNum('biaya_bandwidth');
            var maint = getNum('biaya_maintenance_cloud');
            total     = sub + bw + maint;
            tahunan   = total * 12;
            setText('tb_subscription',        fmtRp(sub));
            setText('tb_bandwidth',           fmtRp(bw));
            setText('tb_maintenance_cloud',   fmtRp(maint));
            setText('tb_total_cloud',         fmtRp(total));
            setText('tb_tahunan_cloud',       fmtRp(tahunan));
            var sec = document.querySelector('.total-biaya-section[data-cat-section="cloud"]');
            if (sec) sec.style.display='';

        } else {
            if (totalCard) totalCard.style.display='none';
        }
    }

    // State kategori aktif
    var activeCatType = '';

    function setGroupEnabled(group, enabled) {
        group.querySelectorAll('input, select, textarea').forEach(function(field) {
            field.disabled = !enabled;
        });
    }

    function hideGroups() {
        groups.forEach(function(g) {
            g.style.display = 'none';
            setGroupEnabled(g, false);
        });
    }

    function showGroup(cat) {
        const el = document.querySelector('.category-fields[data-cat="' + cat + '"]');
        if (el) {
            el.style.display = '';
            setGroupEnabled(el, true);
        }
        return el;
    }

    function updateSpecs() {
        const opt = sel.options[sel.selectedIndex];
        const txt = (opt && opt.text || '').toLowerCase();
        const dataCat = opt ? (opt.dataset ? opt.dataset.cat : '') : '';

        if (!opt || !opt.value) {
            hideGroups();
            if (specsCard) specsCard.style.display = 'none';
            activeCatType = '';
            calcTotalBiaya('');
            return;
        }

        if (specsCard) specsCard.style.display = '';
        hideGroups();

        let shown = false;
        if (dataCat === 'pc' || txt.includes('pc') || txt.includes('komputer')) {
            shown = !!showGroup('pc');
            activeCatType = 'pc';
        } else if (dataCat === 'laptop' || txt.includes('laptop')) {
            shown = !!showGroup('laptop');
            activeCatType = 'laptop';
        } else if (dataCat === 'cloud' || txt.includes('cloud')) {
            shown = !!showGroup('cloud');
            activeCatType = 'cloud';
        } else if (dataCat === 'server' || txt.includes('server') || txt.includes('on premise') || txt.includes('on-premise')) {
            shown = !!showGroup('server');
            activeCatType = 'server';
        } else {
            activeCatType = '';
        }

        calcTotalBiaya(activeCatType);
        calcTotalSebelum(activeCatType);
    }

    // ── Hitung Total Sebelum Investasi ──────────────────────────
    function calcTotalSebelum(catType) {
        var total = 0, suffix = '_create';

        if (catType === 'pc') {
            var service = getNum('biaya_service_pc_lama');
            var listrik = getNum('biaya_listrik_pc');
            total = service + listrik;
            var bln = document.getElementById('pc_total_sebelum' + suffix);
            var thn = document.getElementById('pc_total_sebelum_thn' + suffix);
            if (bln) bln.textContent = fmtRp(total);
            if (thn) thn.textContent = fmtRp(total * 12);

        } else if (catType === 'laptop') {
            total = getNum('biaya_transport_kerja_lambat');
            var bln = document.getElementById('laptop_total_sebelum' + suffix);
            var thn = document.getElementById('laptop_total_sebelum_thn' + suffix);
            if (bln) bln.textContent = fmtRp(total);
            if (thn) thn.textContent = fmtRp(total * 12);

        } else if (catType === 'server') {
            var downtime = getNum('biaya_kerugian_downtime');
            var maint    = getNum('biaya_maintenance_server');
            total = downtime + maint;
            var bln = document.getElementById('server_total_sebelum' + suffix);
            var thn = document.getElementById('server_total_sebelum_thn' + suffix);
            if (bln) bln.textContent = fmtRp(total);
            if (thn) thn.textContent = fmtRp(total * 12);

        } else if (catType === 'cloud') {
            var listrik  = getNum('biaya_listrik_pendingin_cloud');
            var maintLama= getNum('biaya_maintenance_lama_cloud');
            var gaji     = getNum('biaya_gaji_admin_it');
            total = listrik + maintLama + gaji;
            var bln = document.getElementById('cloud_total_sebelum' + suffix);
            var thn = document.getElementById('cloud_total_sebelum_thn' + suffix);
            if (bln) bln.textContent = fmtRp(total);
            if (thn) thn.textContent = fmtRp(total * 12);
        }
    }

    // Listen perubahan biaya inputs
    document.addEventListener('input', function(e) {
        var biayaFields = ['biaya_maintenance','biaya_operasional','biaya_listrik',
                           'biaya_maintenance_server','biaya_subscription','biaya_bandwidth',
                           'biaya_maintenance_cloud',
                           // Biaya Sebelum
                           'biaya_service_pc_lama','biaya_listrik_pc',
                           'biaya_transport_kerja_lambat',
                           'biaya_kerugian_downtime',
                           'biaya_listrik_pendingin_cloud','biaya_maintenance_lama_cloud','biaya_gaji_admin_it'];
        if (biayaFields.indexOf(e.target.name) !== -1) {
            calcTotalBiaya(activeCatType);
            calcTotalSebelum(activeCatType);
        }
    });

    sel.addEventListener('change', updateSpecs);
    updateSpecs();
});
</script>
@endsection
