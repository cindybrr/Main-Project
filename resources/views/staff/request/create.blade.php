@extends('layouts.app')

@section('page-title', 'Buat Pengajuan Aset Baru')

@section('styles')
<style>
    .section-card {
        background-color: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
        border-left: 4px solid var(--primary-color);
    }
    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border-light);
    }
    .section-header i {
        width: 36px; height: 36px;
        background: var(--accent-50);
        color: var(--primary-color);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
        border: 1px solid var(--accent-100);
    }
    .section-header h5 {
        margin: 0; font-size: 15px; font-weight: 700;
        color: var(--text-primary); flex: 1;
    }
    .form-label { font-weight: 500; color: var(--text-dark); margin-bottom: 8px; display: block; font-size: 14px; }
    .form-label .text-danger { color: var(--danger-color); }
    .form-control, .form-select { width: 100%; padding: 10px 15px; border: 1px solid var(--border-color); border-radius: var(--r-md); font-size: 14px; transition: all 0.3s ease; background-color: #fff; }
    .form-control:focus, .form-select:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(200, 0, 94, 0.1); }
    .form-control.is-invalid { border-color: var(--danger-color); }
    .invalid-feedback { color: var(--danger-color); font-size: 12px; margin-top: 5px; display: block; }
    .mb-3 { margin-bottom: 20px; }
    .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
    .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 10px; }
    .col-md-4 { flex: 0 0 33.333%; max-width: 33.333%; padding: 0 10px; }
    .col-md-3 { flex: 0 0 25%; max-width: 25%; padding: 0 10px; }
    .col-md-5 { flex: 0 0 41.666%; max-width: 41.666%; padding: 0 10px; }
    .col-md-1 { flex: 0 0 8.333%; max-width: 8.333%; padding: 0 10px; }
    .col-md-12 { flex: 0 0 100%; max-width: 100%; padding: 0 10px; }
    .mt-3 { margin-top: 16px; }
    .mb-2 { margin-bottom: 10px; }
    textarea.form-control { resize: vertical; min-height: 100px; }
    small.text-muted { display: block; margin-top: 5px; color: var(--text-secondary); font-size: 12px; }
    .img-thumbnail { border-radius: var(--r-md); border: 2px solid var(--border-color); padding: 5px; }
    .btn { padding: 10px 20px; border-radius: var(--r-md); font-size: 14px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 8px; font-family: inherit; }
    .btn-primary { background: var(--gradient-main); color: #fff; box-shadow: 0 4px 14px rgba(236,72,153,.25); }
    .btn-primary:hover { opacity: .92; transform: translateY(-1px); }
    .btn-secondary { background: #f4f4f5; color: var(--text-primary); border: 1.5px solid var(--border); }
    .btn-secondary:hover { background: #e4e4e7; }
    .btn-sm { padding: 6px 12px; font-size: 12.5px; }
    .btn-outline-primary { background: transparent; color: var(--primary-color); border: 1.5px solid var(--primary-color); }
    .btn-outline-primary:hover { background: var(--accent-50); }
    .btn-outline-dark { background: transparent; color: var(--text-primary); border: 1.5px solid var(--border); }
    .btn-outline-dark:hover { background: #f4f4f5; }
    .btn-outline-secondary { background: transparent; color: var(--text-secondary); border: 1.5px solid var(--border); }
    .btn-outline-secondary:hover { background: #f4f4f5; color: var(--text-primary); }
    .btn-danger { background: #fff1f2; color: #dc2626; border: 1px solid #fecaca; }
    .btn-danger:hover { background: #fee2e2; }
    .spec-row, .alt-row { margin-bottom: 10px; }
    .alt-row .card { background-color: var(--bg-page); border: 1px solid var(--border-color); border-radius: var(--r-md); }
    .alt-row .card-body { padding: 15px; }
    .total-investment {
        background: var(--gradient-main);
        color: #fff; border-radius: var(--r-lg);
        padding: 28px; text-align: center;
        box-shadow: 0 6px 20px rgba(236,72,153,.25);
        margin-bottom: 20px;
    }
    .total-investment h5 { margin: 0 0 8px; font-size: 13px; font-weight: 600; opacity: .85; text-transform: uppercase; letter-spacing: .5px; }
    .total-investment h3 { margin: 0; font-size: 38px; font-weight: 800; }
    .total-investment small { display: block; margin-top: 6px; opacity: .75; font-size: 12px; }

    /* File input custom style */
    input[type="file"].form-control {
        padding: 8px 12px;
        cursor: pointer;
        background: #fafafa;
    }
    input[type="file"].form-control::-webkit-file-upload-button {
        padding: 6px 14px;
        background: var(--gradient-main);
        color: #fff;
        border: none;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        margin-right: 10px;
        font-family: inherit;
    }

    /* Action buttons */
    .action-buttons {
        display: flex; justify-content: space-between; align-items: center;
        margin-top: 24px; padding-top: 20px;
        border-top: 1px solid var(--border);
        flex-wrap: wrap; gap: 10px;
    }
    .action-buttons .left-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
    .form-control-sm { padding: 6px 12px; font-size: 13px; }
    .color-primary { border-left-color: var(--primary-color); }
    .color-info { border-left-color: var(--info-color); }
    .color-warning { border-left-color: var(--warning-color); }
    .color-dark { border-left-color: var(--text-dark); }
    .color-purple { border-left-color: var(--text-secondary); }

    /* ── Cloud Server Mode ── */
    .cloud-only { display: none; }
    .non-cloud  { display: block; }
    body.is-cloud .cloud-only { display: block; }
    body.is-cloud .non-cloud  { display: none; }
    body.is-cloud .section-card.hide-for-cloud { display: none; }

    /* ── Replaced Asset placeholder (sebelum kategori dipilih) ── */
    #replacedAssetPlaceholder {
        background: var(--bg-card);
        border: 2px dashed var(--pink-200);
        border-radius: var(--r-md);
        padding: 18px;
        text-align: center;
        color: var(--text-muted);
        font-size: 13px;
        margin-top: 4px;
    }
    #replacedAssetPlaceholder i { font-size: 22px; display: block; margin-bottom: 8px; color: var(--pink-200); }

    /* ── Replaced Asset Info Card ── */
    #replacedAssetInfo {
        margin-top: 14px;
        border-radius: var(--r-lg);
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        animation: fadeInCard 0.25s ease;
    }
    @keyframes fadeInCard {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .rai-header {
        background: var(--pink-600);
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .rai-header-icon {
        width: 40px; height: 40px; border-radius: var(--r-md);
        background: rgba(255,255,255,0.15);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .rai-header-title { flex: 1; min-width: 0; }
    .rai-header-title .rai-name {
        font-size: 15px; font-weight: 700; color: white;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .rai-header-title .rai-code {
        font-size: 11px; color: rgba(255,255,255,0.65);
        font-family: monospace; margin-top: 2px;
    }
    .rai-kondisi-badge {
        font-size: 11px; font-weight: 700; padding: 5px 12px;
        border-radius: 20px; white-space: nowrap; flex-shrink: 0;
        border: 1.5px solid rgba(255,255,255,0.4); color: white;
    }
    .rai-body {
        background: var(--bg-card);
        border: 1.5px solid var(--pink-100); border-top: none;
        padding: 18px;
        display: grid; grid-template-columns: 1fr 1fr; gap: 14px 24px;
    }
    .rai-field-label {
        font-size: 10px; font-weight: 700; color: var(--text-muted);
        text-transform: uppercase; letter-spacing: 0.5px;
        margin-bottom: 3px; display: flex; align-items: center; gap: 5px;
    }
    .rai-field-value { font-size: 13px; font-weight: 600; color: var(--text-primary); word-break: break-word; }
    .rai-field-value.muted { font-weight: 400; color: var(--text-secondary); }
    .rai-field-value.mono  { font-family: monospace; color: var(--text-secondary); }
    .rai-field-value.price { color: var(--pink-600); }
    .rai-umur-bar-wrap {
        height: 6px; background: var(--bg-page); border-radius: 99px; margin-top: 6px; overflow: hidden;
    }
    .rai-umur-bar { height: 100%; border-radius: 99px; transition: width 0.4s ease; }
    .rai-keterangan {
        background: #fefce8; border: 1.5px solid #fde68a; border-top: none;
        padding: 12px 18px; display: flex; gap: 10px; align-items: flex-start;
    }
    .rai-keterangan-icon { color: #d97706; font-size: 14px; margin-top: 1px; flex-shrink: 0; }
    .rai-keterangan-text { font-size: 13px; color: var(--text-primary); line-height: 1.55; }

    @media (max-width: 768px) {
        .col-md-6, .col-md-4, .col-md-5, .col-md-3, .col-md-1, .col-md-12 { flex: 0 0 100%; max-width: 100%; }
        .action-buttons { flex-direction: column; gap: 15px; }
        .action-buttons .left-buttons { flex-direction: column; width: 100%; }
        .action-buttons .left-buttons .btn, .action-buttons .btn { width: 100%; justify-content: center; }
        .total-investment h3 { font-size: 28px; }
        .rai-body { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="card">
    <form action="{{ route('staff.request.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ═══════════════════════════════════════════════════
             SECTION 1: INFORMASI DASAR
        ════════════════════════════════════════════════════ -->
        <div class="section-card color-primary">
            <div class="section-header">
                <i class="fas fa-info-circle"></i>
                <h5>Informasi Dasar Aset</h5>
            </div>
            <div class="row">
                <div class="col-md-6">

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ═══ ASET YANG AKAN DIGANTI — selalu tampil ═══ --}}
                    <div class="mb-3">
                        <label for="replaced_asset_id" class="form-label">
                            <i class="fas fa-exchange-alt" style="color:#f59e0b;margin-right:5px;"></i>
                            Aset yang Akan Diganti
                            <span id="replacedAssetLabelStatus" class="text-danger">*</span>
                        </label>

                        {{-- Placeholder sebelum kategori dipilih --}}
                        <div id="replacedAssetPlaceholder" style="display:block;">
                            <i class="fas fa-arrow-up"></i>
                            Pilih <strong>Jenis Aset</strong> terlebih dahulu untuk melihat daftar aset yang dapat diganti.
                        </div>

                        {{-- Dropdown — muncul setelah kategori dipilih --}}
                        <div id="replacedAssetDropdownWrap" style="display:none;">
                            <select name="replaced_asset_id" id="replaced_asset_id"
                                    class="form-select @error('replaced_asset_id') is-invalid @enderror">
                                <option value="">— Pilih Aset Lama —</option>
                            </select>
                            <small id="replacedAssetHelpText" style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block;">
                                <i class="fas fa-info-circle"></i>
                                Pilih aset lama dari data Aset Lama Finance. Wajib diisi jika tujuan pengadaan adalah penggantian aset lama.
                            </small>
                            @error('replaced_asset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- INFO CARD aset terpilih --}}
                        <div id="replacedAssetInfo" style="display:none;">

                            {{-- Header --}}
                            <div class="rai-header">
                                <div class="rai-header-icon">
                                    <i class="fas fa-box-open" style="color:white;font-size:17px;"></i>
                                </div>
                                <div class="rai-header-title">
                                    <div class="rai-name" id="raiNama"></div>
                                    <div class="rai-code" id="raiKode"></div>
                                </div>
                                <span class="rai-kondisi-badge" id="raiKondisiBadge"></span>
                            </div>

                            {{-- Body grid --}}
                            <div class="rai-body">
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-tag"></i> Merek / Model</div>
                                    <div class="rai-field-value" id="raiMerk">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-barcode"></i> Serial Number</div>
                                    <div class="rai-field-value mono" id="raiSerial">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-layer-group"></i> Kategori</div>
                                    <div class="rai-field-value muted" id="raiKategori">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-map-marker-alt"></i> Lokasi</div>
                                    <div class="rai-field-value muted" id="raiLokasi">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-user"></i> Pengguna / PIC</div>
                                    <div class="rai-field-value muted" id="raiPengguna">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-calendar-alt"></i> Tahun Perolehan</div>
                                    <div class="rai-field-value muted" id="raiTahun">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-money-bill-wave"></i> Harga Perolehan</div>
                                    <div class="rai-field-value price" id="raiHarga">-</div>
                                </div>
                                <div>
                                    <div class="rai-field-label"><i class="fas fa-hourglass-half"></i> Usia Aset</div>
                                    <div class="rai-field-value muted" id="raiUsia">-</div>
                                </div>
                                {{-- Umur ekonomis + bar (full width) --}}
                                <div style="grid-column: 1 / -1;">
                                    <div class="rai-field-label"><i class="fas fa-clock"></i> Umur Ekonomis &amp; Sisa Masa Pakai</div>
                                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                                        <div class="rai-field-value muted" id="raiUmur" style="white-space:nowrap;">-</div>
                                        <div style="flex:1;min-width:120px;">
                                            <div class="rai-umur-bar-wrap">
                                                <div class="rai-umur-bar" id="raiUmurBar" style="width:0%;"></div>
                                            </div>
                                            <div id="raiSisaUmur" style="font-size:11px;color:var(--text-muted);margin-top:4px;"></div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Kondisi pill (full width) --}}
                                <div style="grid-column: 1 / -1;">
                                    <div class="rai-field-label"><i class="fas fa-heartbeat"></i> Kondisi Saat Ini</div>
                                    <span id="raiKondisiPill"
                                          style="display:inline-flex;align-items:center;gap:6px;
                                                 font-size:13px;font-weight:700;padding:5px 14px;border-radius:20px;">
                                        <i class="fas fa-circle" style="font-size:8px;"></i>
                                        <span id="raiKondisiText">-</span>
                                    </span>
                                </div>
                            </div>

                            {{-- Keterangan (conditional) --}}
                            <div class="rai-keterangan" id="raiKeteranganWrap" style="display:none;">
                                <i class="fas fa-sticky-note rai-keterangan-icon"></i>
                                <div class="rai-keterangan-text" id="raiKeterangan"></div>
                            </div>

                        </div>{{-- /replacedAssetInfo --}}

                        {{-- Tabel lengkap data aset lama (opsional) --}}
                        <div id="replacedAssetTable" style="display:none;margin-top:12px;overflow:auto;">
                            <div style="background:#fff7ed;color:#9a3412;border:1px solid #fed7aa;border-bottom:none;border-radius:10px 10px 0 0;padding:10px 12px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;">
                                Spesifikasi Aset Lama
                            </div>
                            <table class="table" style="width:100%;border-collapse:collapse;font-size:13px;">
                                <tbody id="replacedAssetTableBody"></tbody>
                            </table>
                        </div>
                    </div>{{-- /mb-3 replaced asset --}}

                </div>

                <div class="col-md-6">
                    {{-- Nama Aset --}}
                    <div class="mb-3">
                        <label for="asset_name" class="form-label">Nama Aset <span class="text-danger">*</span></label>
                        <input type="text" name="asset_name" id="asset_name"
                               class="form-control @error('asset_name') is-invalid @enderror"
                               value="{{ old('asset_name') }}"
                               placeholder="Contoh: Laptop Dell Latitude 5420" required>
                        @error('asset_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Deskripsi detail tentang aset yang diajukan">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 1) }}" min="1" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="estimated_price" class="form-label" id="estimatedPriceLabel">
                                Harga Investasi (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="estimated_price" id="estimated_price"
                                   class="form-control @error('estimated_price') is-invalid @enderror"
                                   value="{{ old('estimated_price') }}"
                                   min="0" step="0.01" placeholder="0" required>
                            @error('estimated_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3 non-cloud">
                            <label for="economic_life" class="form-label">Umur Ekonomis <span class="text-danger">*</span></label>
                            <input type="number" name="economic_life" id="economic_life"
                                   class="form-control @error('economic_life') is-invalid @enderror"
                                   value="{{ old('economic_life', 5) }}"
                                   min="1" max="50" placeholder="5">
                            <small class="text-muted">Tahun</small>
                            @error('economic_life')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3 cloud-only">
                            <label for="duration_months" class="form-label">Durasi Langganan <span class="text-danger">*</span></label>
                            <input type="number" name="duration_months" id="duration_months"
                                   class="form-control @error('duration_months') is-invalid @enderror"
                                   value="{{ old('duration_months', 12) }}"
                                   min="1" max="120" placeholder="12">
                            <small class="text-muted">Bulan</small>
                            @error('duration_months')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="needed_date" class="form-label">Tanggal Dibutuhkan</label>
                        <input type="date" name="needed_date" id="needed_date"
                               class="form-control @error('needed_date') is-invalid @enderror"
                               value="{{ old('needed_date') }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @error('needed_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════
             SECTION 2: VENDOR
        ════════════════════════════════════════════════════ -->
        <div class="section-card color-purple hide-for-cloud">
            <div class="section-header">
                <i class="fas fa-store"></i>
                <h5>Informasi Vendor</h5>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vendor_name" class="form-label">Nama Vendor / Toko <span class="text-danger">*</span></label>
                        <input type="text" name="vendor_name" id="vendor_name"
                               class="form-control @error('vendor_name') is-invalid @enderror"
                               value="{{ old('vendor_name') }}"
                               placeholder="Contoh: PT. Maju Bersama / Tokopedia Official Store" required>
                        @error('vendor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="vendor_contact" class="form-label">Kontak Vendor <span class="text-danger">*</span></label>
                        <input type="text" name="vendor_contact" id="vendor_contact"
                               class="form-control @error('vendor_contact') is-invalid @enderror"
                               value="{{ old('vendor_contact') }}"
                               placeholder="Nomor telepon atau email vendor" required>
                        @error('vendor_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vendor_address" class="form-label">Alamat Vendor <span class="text-danger">*</span></label>
                        <textarea name="vendor_address" id="vendor_address"
                                  class="form-control @error('vendor_address') is-invalid @enderror"
                                  rows="3" placeholder="Alamat lengkap vendor" required>{{ old('vendor_address') }}</textarea>
                        @error('vendor_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════
             SECTION 3: PRODUCT LINKS & MEDIA
        ════════════════════════════════════════════════════ -->
        <div class="section-card color-info hide-for-cloud">
            <div class="section-header">
                <i class="fas fa-link"></i>
                <h5>Link & Media Produk</h5>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="survey_link" class="form-label">Link Survei Harga <span class="text-danger">*</span></label>
                        <input type="url" name="survey_link" id="survey_link"
                               class="form-control @error('survey_link') is-invalid @enderror"
                               value="{{ old('survey_link') }}"
                               placeholder="https://example.com/price-survey" required>
                        <small class="text-muted">Link hasil survei harga dari berbagai toko</small>
                        @error('survey_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="purchase_link" class="form-label">Link Tempat Pembelian <span class="text-danger">*</span></label>
                        <input type="url" name="purchase_link" id="purchase_link"
                               class="form-control @error('purchase_link') is-invalid @enderror"
                               value="{{ old('purchase_link') }}"
                               placeholder="https://tokopedia.com/product-example" required>
                        <small class="text-muted">Link produk dari Tokopedia, Shopee, atau toko online lainnya</small>
                        @error('purchase_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="product_image" class="form-label">Foto Produk Utama <span class="text-danger">*</span></label>
                        <input type="file" name="product_image" id="product_image"
                               class="form-control @error('product_image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" required>
                        <small class="text-muted">Format: JPG, PNG, GIF, WEBP (Max: 2MB)</small>
                        @error('product_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div id="imagePreview" style="display:none;margin-top:16px;">
                            <img id="preview" src="" alt="Preview" class="img-thumbnail"
                                 style="max-width: 100%; max-height: 300px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════
             SECTION 4: SPECIFICATIONS
        ════════════════════════════════════════════════════ -->
        <div class="section-card color-warning hide-for-cloud">
            <div class="section-header">
                <i class="fas fa-cogs"></i>
                <h5>Spesifikasi Detail Aset</h5>
            </div>
            <div id="specifications-container"></div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addSpecification">
                <i class="fas fa-plus"></i> Tambah Spesifikasi
            </button>
        </div>



        <!-- ═══════════════════════════════════════════════════
             SECTION 6: ALASAN PENGAJUAN
        ════════════════════════════════════════════════════ -->
        <div class="section-card" style="border-left-color:var(--pink-500);">
            <div class="section-header">
                <i class="fas fa-clipboard-list" style="background:#fff0f6;color:var(--pink-500);border-color:var(--pink-200);"></i>
                <h5>Alasan Pengajuan</h5>
            </div>
            <p style="color:var(--text-secondary);font-size:13px;margin-bottom:22px;">
                Informasi ini membantu Finance memahami kebutuhan pengajuan aset Anda.
            </p>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="operational_impact" class="form-label">Dampak Operasional <span class="text-danger">*</span></label>
                        <select name="operational_impact" id="operational_impact"
                                class="form-select @error('operational_impact') is-invalid @enderror" required>
                            <option value="">— Pilih Dampak —</option>
                            <option value="produktivitas_menurun"       {{ old('operational_impact') == 'produktivitas_menurun'       ? 'selected' : '' }}>Produktivitas menurun</option>
                            <option value="pekerjaan_terlambat"         {{ old('operational_impact') == 'pekerjaan_terlambat'         ? 'selected' : '' }}>Pekerjaan terlambat</option>
                            <option value="operasional_terganggu"       {{ old('operational_impact') == 'operasional_terganggu'       ? 'selected' : '' }}>Operasional terganggu</option>
                            <option value="risiko_kehilangan_data"      {{ old('operational_impact') == 'risiko_kehilangan_data'      ? 'selected' : '' }}>Risiko kehilangan data</option>
                            <option value="biaya_operasional_meningkat" {{ old('operational_impact') == 'biaya_operasional_meningkat' ? 'selected' : '' }}>Biaya operasional meningkat</option>
                        </select>
                        @error('operational_impact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Kendala Operasional --}}
            <div class="mb-3">
                <label class="form-label">
                    Kendala Operasional Saat Ini <span class="text-danger">*</span>
                    <small style="color:var(--text-muted);font-weight:400;"> (pilih minimal 1)</small>
                </label>
                @error('operational_issues')<div style="color:#ef4444;font-size:12px;margin-bottom:8px;">{{ $message }}</div>@enderror
                @php
                    $oldIssues    = old('operational_issues', []);
                    $issueOptions = [
                        'perangkat_lambat'               => 'Perangkat lambat',
                        'sering_error'                   => 'Sering error',
                        'downtime_tinggi'                => 'Downtime tinggi',
                        'maintenance_mahal'              => 'Maintenance mahal',
                        'kapasitas_penyimpanan_penuh'    => 'Kapasitas penyimpanan penuh',
                        'tidak_support_software_terbaru' => 'Tidak mendukung software terbaru',
                        'proses_kerja_terhambat'         => 'Proses kerja terhambat',
                        'konsumsi_listrik_tinggi'        => 'Konsumsi listrik tinggi',
                        'risiko_kehilangan_data'         => 'Risiko kehilangan data',
                    ];
                @endphp
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px;
                            background:var(--bg-card);border:1.5px solid var(--pink-100);border-radius:10px;padding:16px;">
                    @foreach($issueOptions as $val => $label)
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:8px 12px;
                                  border-radius:8px;border:1.5px solid var(--pink-100);background:white;
                                  transition:all .15s;user-select:none;" class="checkbox-item"
                           onmouseover="this.style.borderColor='#f0197d';this.style.background='#fff0f6'"
                           onmouseout="if(!this.querySelector('input').checked){this.style.borderColor='#ffe0ee';this.style.background='white'}">
                        <input type="checkbox" name="operational_issues[]" value="{{ $val }}"
                               {{ in_array($val, $oldIssues) ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:var(--pink-500);cursor:pointer;flex-shrink:0;"
                               onchange="updateCheckboxStyle(this)">
                        <span style="font-size:13px;font-weight:500;color:var(--text-primary);">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Tingkat Prioritas --}}
            <div class="mb-3">
                <label class="form-label">Tingkat Prioritas <span class="text-danger">*</span></label>
                @error('request_priority')<div style="color:#ef4444;font-size:12px;margin-bottom:8px;">{{ $message }}</div>@enderror
                <div style="display:flex;gap:14px;flex-wrap:wrap;">
                    <label style="flex:1;min-width:140px;cursor:pointer;" class="priority-label">
                        <input type="radio" name="request_priority" value="tinggi"
                               {{ old('request_priority') == 'tinggi' ? 'checked' : '' }}
                               style="display:none;" class="priority-radio" required>
                        <div class="priority-card" data-color="#fee2e2" data-border="#fca5a5" data-text="#991b1b"
                             style="border:2px solid var(--pink-100);border-radius:10px;padding:14px 16px;text-align:center;transition:all .2s;background:white;">
                            <div style="font-size:18px;margin-bottom:6px;"><i class="fas fa-circle" style="color:#ef4444;font-size:18px;"></i></div>
                            <div style="font-size:14px;font-weight:700;color:var(--text-primary);">Tinggi</div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Segera dibutuhkan</div>
                        </div>
                    </label>
                    <label style="flex:1;min-width:140px;cursor:pointer;" class="priority-label">
                        <input type="radio" name="request_priority" value="sedang"
                               {{ old('request_priority','sedang') == 'sedang' ? 'checked' : '' }}
                               style="display:none;" class="priority-radio">
                        <div class="priority-card" data-color="#fef3c7" data-border="#fde68a" data-text="#92400e"
                             style="border:2px solid var(--pink-100);border-radius:10px;padding:14px 16px;text-align:center;transition:all .2s;background:white;">
                            <div style="font-size:18px;margin-bottom:6px;"><i class="fas fa-circle" style="color:#f59e0b;font-size:18px;"></i></div>
                            <div style="font-size:14px;font-weight:700;color:var(--text-primary);">Sedang</div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Dalam waktu dekat</div>
                        </div>
                    </label>
                    <label style="flex:1;min-width:140px;cursor:pointer;" class="priority-label">
                        <input type="radio" name="request_priority" value="rendah"
                               {{ old('request_priority') == 'rendah' ? 'checked' : '' }}
                               style="display:none;" class="priority-radio">
                        <div class="priority-card" data-color="#d1fae5" data-border="#6ee7b7" data-text="#065f46"
                             style="border:2px solid var(--pink-100);border-radius:10px;padding:14px 16px;text-align:center;transition:all .2s;background:white;">
                            <div style="font-size:18px;margin-bottom:6px;"><i class="fas fa-circle" style="color:#10b981;font-size:18px;"></i></div>
                            <div style="font-size:14px;font-weight:700;color:var(--text-primary);">Rendah</div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Bisa dijadwalkan</div>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        <!-- ═══════════════════════════════════════════════════
             SECTION 7: RENCANA METODE PEMBAYARAN
        ════════════════════════════════════════════════════ -->
        <div class="section-card" style="border-left-color:#10b981;">
            <div class="section-header">
                <i class="fas fa-credit-card" style="background:#ecfdf5;color:#059669;border-color:#a7f3d0;"></i>
                <h5>Rencana Metode Pembayaran</h5>
            </div>
            <p style="color:var(--text-secondary);font-size:13px;margin-bottom:18px;">
                Informasi ini akan diteruskan ke Finance untuk mempercepat proses pencairan dana.
            </p>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="preferred_payment_method" class="form-label">
                            Metode Pembayaran yang Direncanakan <span class="text-danger">*</span>
                        </label>
                        <select name="preferred_payment_method" id="preferred_payment_method"
                                class="form-select @error('preferred_payment_method') is-invalid @enderror"
                                onchange="toggleBankFields()" required>
                            <option value="">— Pilih Metode —</option>
                            <option value="transfer" {{ old('preferred_payment_method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cash"     {{ old('preferred_payment_method') == 'cash'     ? 'selected' : '' }}>Tunai</option>
                        </select>
                        @error('preferred_payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div id="bankFields" style="display:none;">
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:18px;margin-top:4px;">
                    <div style="font-size:12px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;display:flex;align-items:center;gap:7px;">
                        <i class="fas fa-university"></i> Detail Rekening Tujuan Transfer
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="bank_name" class="form-label">Nama Bank <span class="text-danger">*</span></label>
                                <input type="text" name="bank_name" id="bank_name"
                                       class="form-control @error('bank_name') is-invalid @enderror"
                                       value="{{ old('bank_name') }}" placeholder="Contoh: BCA, Mandiri, BNI">
                                @error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="bank_account_number" class="form-label">Nomor Rekening <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_number" id="bank_account_number"
                                       class="form-control @error('bank_account_number') is-invalid @enderror"
                                       value="{{ old('bank_account_number') }}" placeholder="Contoh: 1234567890" inputmode="numeric">
                                @error('bank_account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="bank_account_name" class="form-label">Atas Nama <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_name" id="bank_account_name"
                                       class="form-control @error('bank_account_name') is-invalid @enderror"
                                       value="{{ old('bank_account_name') }}" placeholder="Nama pemilik rekening">
                                @error('bank_account_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:6px;">
                        <i class="fas fa-info-circle" style="color:#10b981;"></i>
                        Data rekening ini akan diteruskan ke Finance untuk verifikasi sebelum transfer dilakukan.
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Investment -->
        <div class="total-investment">
            <h5><i class="fas fa-calculator"></i> Estimasi Total Investasi</h5>
            <h3>Rp <span id="totalInvestment">0</span></h3>
            <small>Harga × Jumlah</small>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <div class="left-buttons">
                <button type="submit" name="save_as_draft" value="1" class="btn btn-secondary">
                    <i class="fas fa-save"></i> Simpan sebagai Draft
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                </button>
            </div>
            <a href="{{ route('staff.request.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
// ─────────────────────────────────────────────────────────
// UTILITIES
// ─────────────────────────────────────────────────────────
function calculateTotal() {
    var qty   = parseFloat(document.getElementById('quantity').value)        || 0;
    var price = parseFloat(document.getElementById('estimated_price').value) || 0;
    document.getElementById('totalInvestment').textContent =
        (qty * price).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
}
document.getElementById('quantity').addEventListener('input', calculateTotal);
document.getElementById('estimated_price').addEventListener('input', calculateTotal);
calculateTotal();

// ── Image preview ─────────────────────────────────────────
document.getElementById('product_image').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});

// ── Specifications ────────────────────────────────────────
document.getElementById('addSpecification').addEventListener('click', function() {
    var container = document.getElementById('specifications-container');
    var row = document.createElement('div');
    row.className = 'row mb-2 spec-row';
    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="spec_key[]" class="form-control form-control-sm" placeholder="Contoh: Processor, RAM, Storage">
        </div>
        <div class="col-md-6">
            <input type="text" name="spec_value[]" class="form-control form-control-sm" placeholder="Contoh: Intel Core i7 Gen 11, 16GB DDR4">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-danger remove-spec"><i class="fas fa-trash"></i></button>
        </div>`;
    container.appendChild(row);
    row.querySelector('.remove-spec').addEventListener('click', function() { row.remove(); });
});

function addDefaultSpec(key, placeholder) {
    var container = document.getElementById('specifications-container');
    var row = document.createElement('div');
    row.className = 'row mb-2 spec-row';
    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="spec_key[]" class="form-control form-control-sm" value="${key}">
        </div>
        <div class="col-md-6">
            <input type="text" name="spec_value[]" class="form-control form-control-sm" placeholder="${placeholder}">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-danger remove-spec"><i class="fas fa-trash"></i></button>
        </div>`;
    container.appendChild(row);
    row.querySelector('.remove-spec').addEventListener('click', function() { row.remove(); });
}



// ── Checkbox style ────────────────────────────────────────
function updateCheckboxStyle(input) {
    var label = input.closest('label');
    if (input.checked) { label.style.borderColor = '#f0197d'; label.style.background = '#fff0f6'; }
    else               { label.style.borderColor = '#ffe0ee'; label.style.background = 'white'; }
}

// ── Priority radio cards ──────────────────────────────────
function updatePriorityCards() {
    document.querySelectorAll('.priority-radio').forEach(function(radio) {
        var card = radio.closest('label').querySelector('.priority-card');
        if (radio.checked) {
            card.style.borderColor = card.dataset.border;
            card.style.background  = card.dataset.color;
            card.querySelector('div:nth-child(2)').style.color = card.dataset.text;
        } else {
            card.style.borderColor = '#ffe0ee';
            card.style.background  = 'white';
            card.querySelector('div:nth-child(2)').style.color = '#374151';
        }
    });
}
document.querySelectorAll('.priority-radio').forEach(function(radio) {
    radio.addEventListener('change', updatePriorityCards);
});

// ── Bank fields ───────────────────────────────────────────
function toggleBankFields() {
    var isTransfer = document.getElementById('preferred_payment_method').value === 'transfer';
    document.getElementById('bankFields').style.display = isTransfer ? 'block' : 'none';
    ['bank_name','bank_account_number','bank_account_name'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) isTransfer ? el.setAttribute('required','required') : el.removeAttribute('required');
    });
}

document.getElementById('preferred_payment_method').addEventListener('change', toggleBankFields);

// Set initial form state when the page is loaded with old values.
toggleBankFields();
updateReplacedAssetRequirement();

function updateReplacedAssetRequirement() {
    var select  = document.getElementById('replaced_asset_id');
    var note    = document.getElementById('replacedAssetHelpText');

    if (select) {
        select.removeAttribute('required');
    }

    if (note) {
        note.innerHTML = '<i class="fas fa-info-circle"></i> Pilih aset lama dari data Aset Lama Finance jika tersedia.';
    }
}

// ─────────────────────────────────────────────────────────
// REPLACED ASSET — selalu tampil, filter by kategori
// ─────────────────────────────────────────────────────────
var REPLACED_ASSET_API = '{{ route('staff.master-assets.api') }}';
var OLD_REPLACED_ID    = '{{ old('replaced_asset_id') }}';
var masterAssetCache   = {};
var assetLookup        = {};

function hideAssetInfo() {
    var el = document.getElementById('replacedAssetInfo');
    if (el) el.style.display = 'none';
    var tbl = document.getElementById('replacedAssetTable');
    if (tbl) tbl.style.display = 'none';
}

function showAssetInfo(asset) {
    var info = document.getElementById('replacedAssetInfo');
    if (!info) return;

    // Header
    document.getElementById('raiNama').textContent = asset.nama_aset || '-';
    document.getElementById('raiKode').textContent = asset.kode_aset || '-';

    var badge = document.getElementById('raiKondisiBadge');
    badge.textContent       = asset.kondisi_label || '-';
    badge.style.background  = (asset.kondisi_color || '#a85677') + '33';
    badge.style.borderColor = asset.kondisi_color  || '#a85677';

    // Grid
    var merk = [asset.merk, asset.model].filter(Boolean).join(' / ');
    document.getElementById('raiMerk').textContent     = merk                  || '-';
    document.getElementById('raiSerial').textContent   = asset.serial_number   || '-';
    document.getElementById('raiKategori').textContent = asset.category ? asset.category.name : '-';
    document.getElementById('raiLokasi').textContent   = asset.lokasi          || '-';
    document.getElementById('raiPengguna').textContent = asset.pengguna        || '-';
    document.getElementById('raiTahun').textContent    = asset.tahun_perolehan || '-';
    document.getElementById('raiHarga').textContent    = asset.harga_label     || '-';
    document.getElementById('raiUsia').textContent     = asset.usia_aset       || '-';

    // Progress bar umur ekonomis
    document.getElementById('raiUmur').textContent = asset.umur_ekonomis ? asset.umur_ekonomis + ' tahun' : '-';
    var bar    = document.getElementById('raiUmurBar');
    var sisaEl = document.getElementById('raiSisaUmur');
    if (asset.umur_ekonomis && asset.usia_aset) {
        var usiaAngka = parseInt(asset.usia_aset) || 0;
        var persen    = Math.min(Math.round((usiaAngka / asset.umur_ekonomis) * 100), 100);
        var barColor  = persen >= 100 ? '#dc2626' : persen >= 75 ? '#d97706' : '#16a34a';
        bar.style.width      = persen + '%';
        bar.style.background = barColor;
        sisaEl.textContent   = asset.sisa_umur
            ? 'Sisa: ' + asset.sisa_umur + ' (' + (100 - persen) + '%)'
            : persen + '% masa pakai terpakai';
    } else {
        bar.style.width    = '0%';
        sisaEl.textContent = asset.sisa_umur || '-';
    }

    // Kondisi pill
    var pill = document.getElementById('raiKondisiPill');
    document.getElementById('raiKondisiText').textContent = asset.kondisi_label || '-';
    pill.style.background  = asset.kondisi_bg    || '#fff0f6';
    pill.style.color       = asset.kondisi_color  || '#a85677';
    pill.style.border      = '1.5px solid ' + (asset.kondisi_color || '#ffe0ee');

    // Keterangan
    var ketWrap = document.getElementById('raiKeteranganWrap');
    if (asset.keterangan) {
        document.getElementById('raiKeterangan').textContent = asset.keterangan;
        ketWrap.style.display = 'flex';
    } else {
        ketWrap.style.display = 'none';
    }

    info.style.display = 'block';

    // Build a simple table of key fields for quick reference
    var tableWrap = document.getElementById('replacedAssetTable');
    var tbody = document.getElementById('replacedAssetTableBody');
    if (tbody) tbody.innerHTML = '';
    if (tableWrap && tbody) {
        var rows = [
            ['Nama Aset', asset.nama_aset || '-'],
            ['Kode Aset', asset.kode_aset || '-'],
            ['Kategori', asset.category ? asset.category.name : '-'],
            ['Tahun Perolehan', asset.tahun_perolehan || '-'],
            ['Harga Perolehan', asset.harga_label || '-'],
            ['Processor', asset.processor || asset.cpu_server || '-'],
            ['RAM', asset.ram || asset.ram_server || '-'],
            ['Storage', asset.storage || asset.storage_server || '-'],
            ['Kondisi', asset.kondisi_label || '-'],
            ['Biaya Maintenance', asset.biaya_maintenance || asset.biaya_maintenance_server || asset.biaya_maintenance_cloud || '-'],
            ['Biaya Operasional / Subscription', asset.biaya_operasional || asset.biaya_subscription || '-'],
            ['Downtime (jam/bulan)', asset.downtime_server || asset.downtime_cloud || '-'],
            ['Lokasi', asset.lokasi || '-'],
            ['Pengguna / PIC', asset.pengguna || '-']
        ];

        rows.forEach(function(r){
            var tr = document.createElement('tr');
            tr.innerHTML = '<td style="padding:8px;border-top:1px solid #e6edf3;font-weight:600;width:35%;">'+r[0]+'</td>' +
                           '<td style="padding:8px;border-top:1px solid #e6edf3;">'+(r[1]===null?'-':r[1])+'</td>';
            tbody.appendChild(tr);
        });

        tableWrap.style.display = 'block';
    }
}

function loadMasterAssets(categoryId) {
    var sel         = document.getElementById('replaced_asset_id');
    var placeholder = document.getElementById('replacedAssetPlaceholder');
    var dropWrap    = document.getElementById('replacedAssetDropdownWrap');

    if (!sel || !placeholder || !dropWrap) return;

    if (!categoryId) {
        placeholder.style.display = 'block';
        dropWrap.style.display    = 'none';
        hideAssetInfo();
        return;
    }

    // Tampilkan dropdown, sembunyikan placeholder
    placeholder.style.display = 'none';
    dropWrap.style.display    = 'block';

    // Pakai cache jika ada
    if (masterAssetCache[categoryId]) {
        populateAssetDropdown(sel, masterAssetCache[categoryId]);
        return;
    }

    sel.innerHTML = '<option value="">Memuat data aset...</option>';
    sel.disabled  = true;
    hideAssetInfo();

    fetch(REPLACED_ASSET_API + '?category_id=' + encodeURIComponent(categoryId), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(function(data) {
        data = Array.isArray(data) ? data : (data.data || []);
        masterAssetCache[categoryId] = data;
        sel.disabled = false;
        populateAssetDropdown(sel, data);
    })
    .catch(function(err) {
        sel.disabled  = false;
        sel.innerHTML = '<option value="">— Gagal memuat data —</option>';
        console.error('[loadMasterAssets] error:', err);
    });
}

function populateAssetDropdown(sel, data) {
    data = Array.isArray(data) ? data : [];
    assetLookup   = {};
    sel.innerHTML = '<option value="">— Pilih Aset Lama —</option>';

    if (data.length === 0) {
        var opt = document.createElement('option');
        opt.disabled = true;
        opt.textContent = '— Tidak ada aset lama untuk kategori ini —';
        sel.appendChild(opt);
    }

    data.forEach(function(a) {
        assetLookup[a.id] = a;
        var catName  = (a.category && a.category.name) ? ' (' + a.category.name + ')' : '';
        var merkInfo = a.merk  ? ' · ' + a.merk  : '';
        var modInfo  = a.model ? ' '   + a.model  : '';
        var opt = document.createElement('option');
        opt.value       = a.id;
        opt.textContent = '[' + a.kode_aset + '] ' + a.nama_aset + merkInfo + modInfo + catName;
        if (OLD_REPLACED_ID && OLD_REPLACED_ID == a.id) opt.selected = true;
        sel.appendChild(opt);
    });

    // Restore info card dari old() value
    if (OLD_REPLACED_ID && assetLookup[OLD_REPLACED_ID]) {
        showAssetInfo(assetLookup[OLD_REPLACED_ID]);
    }
}

var replacedAssetSelect = document.getElementById('replaced_asset_id');
if (replacedAssetSelect) {
    replacedAssetSelect.addEventListener('change', function() {
        if (this.value && assetLookup[this.value]) {
            showAssetInfo(assetLookup[this.value]);
        } else {
            hideAssetInfo();
        }
    });
}

var categorySelect = document.getElementById('category_id');

// ─────────────────────────────────────────────────────────
// CATEGORY CHANGE — cloud mode + spec defaults + load aset
// ─────────────────────────────────────────────────────────
function handleCategoryChange() {
    var categoryName = this.options[this.selectedIndex].text.toLowerCase();
    var isCloud      = categoryName.includes('cloud');
    var catId        = this.value;

    // Selalu load aset lama sesuai kategori yang dipilih
    loadMasterAssets(catId);

    // Toggle cloud mode
    if (isCloud) {
        document.body.classList.add('is-cloud');
        document.getElementById('economic_life').removeAttribute('required');
        document.getElementById('duration_months').setAttribute('required','required');
        ['vendor_name','vendor_contact','vendor_address','survey_link','purchase_link','product_image']
            .forEach(function(id) { var el = document.getElementById(id); if (el) el.removeAttribute('required'); });
    } else {
        document.body.classList.remove('is-cloud');
        document.getElementById('economic_life').setAttribute('required','required');
        document.getElementById('duration_months').removeAttribute('required');
        ['vendor_name','vendor_contact','vendor_address','survey_link','purchase_link','product_image']
            .forEach(function(id) { var el = document.getElementById(id); if (el) el.setAttribute('required','required'); });
    }

    // Spec defaults
    document.getElementById('specifications-container').innerHTML = '';
    if (categoryName.includes('laptop') || categoryName.includes('pc')) {
        addDefaultSpec('Processor', 'Contoh: Intel Core i7 Gen 11');
        addDefaultSpec('RAM',       'Contoh: 16GB DDR4');
        addDefaultSpec('Storage',   'Contoh: 512GB SSD');
    } else if (categoryName.includes('server')) {
        addDefaultSpec('CPU',       'Contoh: 2x Intel Xeon');
        addDefaultSpec('RAM',       'Contoh: 64GB ECC');
        addDefaultSpec('Storage',   'Contoh: 4TB RAID');
        addDefaultSpec('Downtime',  'Contoh: 2 jam/bulan');
    } else if (categoryName.includes('cloud')) {
        addDefaultSpec('Nama Cloud Server', 'Contoh: AWS EC2 t3.large');
        addDefaultSpec('Vendor',              'Contoh: AWS, GCP, Azure');
        addDefaultSpec('Paket Layanan',        'Contoh: Business');
        addDefaultSpec('Biaya Subscription',   'Contoh: 4,500,000');
    } else {
        addDefaultSpec('Spesifikasi', 'Contoh: Processor, RAM, Storage, dll.');
    }
}

if (categorySelect) {
    categorySelect.addEventListener('change', handleCategoryChange);
    if (categorySelect.value) {
        handleCategoryChange.call(categorySelect);
    } else {
        loadMasterAssets('');
    }
}
</script>
@endsection
