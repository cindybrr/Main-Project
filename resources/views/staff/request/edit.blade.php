@extends('layouts.app')

@section('page-title', 'Edit Pengajuan Aset')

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
    .btn-outline-secondary { background: transparent; color: var(--text-secondary); border: 1.5px solid var(--border); }
    .btn-outline-secondary:hover { background: #f4f4f5; color: var(--text-primary); }
    .btn-danger { background: #fff1f2; color: #dc2626; border: 1px solid #fecaca; }
    .btn-danger:hover { background: #fee2e2; }
    .spec-row { margin-bottom: 10px; }
    .total-investment { background: var(--gradient-main); color: #fff; border-radius: var(--r-lg); padding: 28px; text-align: center; box-shadow: 0 6px 20px rgba(236,72,153,.25); margin-bottom: 20px; }
    .total-investment h5 { margin: 0 0 8px; font-size: 13px; font-weight: 600; opacity: .85; text-transform: uppercase; letter-spacing: .5px; }
    .total-investment h3 { margin: 0; font-size: 38px; font-weight: 800; }
    .action-buttons { display: flex; justify-content: space-between; align-items: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border); flex-wrap: wrap; gap: 10px; }
    .action-buttons .left-buttons { display: flex; gap: 10px; }
    .form-control-sm { padding: 6px 12px; font-size: 13px; }
    .color-primary { border-left-color: var(--primary-color); }
    .color-info { border-left-color: var(--info-color); }
    .color-warning { border-left-color: var(--warning-color); }
    .color-dark { border-left-color: var(--text-dark); }
    .color-purple { border-left-color: var(--text-secondary); }
    @media (max-width: 768px) {
        .col-md-6, .col-md-4, .col-md-5, .col-md-3, .col-md-1, .col-md-12 { flex: 0 0 100%; max-width: 100%; }
        .action-buttons { flex-direction: column; gap: 15px; }
        .action-buttons .left-buttons { flex-direction: column; width: 100%; }
        .action-buttons .left-buttons .btn, .action-buttons .btn { width: 100%; justify-content: center; }
    }
</style>
@endsection

@section('content')
<div class="card">
    <form action="{{ route('staff.request.update', $request->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- SECTION 1: INFORMASI DASAR -->
        <div class="section-card color-primary">
            <div class="section-header">
                <i class="fas fa-info-circle"></i>
                <h5>Informasi Dasar Aset</h5>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $request->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="asset_name" class="form-label">Nama Aset <span class="text-danger">*</span></label>
                        <input type="text" name="asset_name" id="asset_name"
                               class="form-control @error('asset_name') is-invalid @enderror"
                               value="{{ old('asset_name', $request->asset_name) }}" required>
                        @error('asset_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $request->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', $request->quantity) }}" min="1" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="estimated_price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="estimated_price" id="estimated_price"
                                   class="form-control @error('estimated_price') is-invalid @enderror"
                                   value="{{ old('estimated_price', $request->estimated_price) }}"
                                   min="0" step="0.01" required>
                            @error('estimated_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="economic_life" class="form-label">Umur Ekonomis <span class="text-danger">*</span></label>
                            <input type="number" name="economic_life" id="economic_life"
                                   class="form-control @error('economic_life') is-invalid @enderror"
                                   value="{{ old('economic_life', $request->economic_life) }}"
                                   min="1" max="50" required>
                            <small class="text-muted">Tahun</small>
                            @error('economic_life')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="priority" class="form-label">Prioritas</label>
                            <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror">
                                <option value="low" {{ old('priority', $request->priority) == 'low' ? 'selected' : '' }}>Rendah</option>
                                <option value="medium" {{ old('priority', $request->priority) == 'medium' ? 'selected' : '' }}>Sedang</option>
                                <option value="high" {{ old('priority', $request->priority) == 'high' ? 'selected' : '' }}>Tinggi</option>
                                <option value="critical" {{ old('priority', $request->priority) == 'critical' ? 'selected' : '' }}>Kritis</option>
                            </select>
                            @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="needed_date" class="form-label">Tanggal Dibutuhkan</label>
                        <input type="date" name="needed_date" id="needed_date"
                               class="form-control @error('needed_date') is-invalid @enderror"
                               value="{{ old('needed_date', $request->needed_date ? $request->needed_date->format('Y-m-d') : '') }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @error('needed_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: VENDOR -->
        <div class="section-card color-purple">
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
                               value="{{ old('vendor_name', $request->vendor_name) }}"
                               placeholder="Contoh: PT. Maju Bersama / Tokopedia Official Store"
                               required>
                        @error('vendor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="vendor_contact" class="form-label">Kontak Vendor <span class="text-danger">*</span></label>
                        <input type="text" name="vendor_contact" id="vendor_contact"
                               class="form-control @error('vendor_contact') is-invalid @enderror"
                               value="{{ old('vendor_contact', $request->vendor_contact) }}"
                               placeholder="Nomor telepon atau email vendor"
                               required>
                        @error('vendor_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vendor_address" class="form-label">Alamat Vendor <span class="text-danger">*</span></label>
                        <textarea name="vendor_address" id="vendor_address"
                                  class="form-control @error('vendor_address') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Alamat lengkap vendor"
                                  required>{{ old('vendor_address', $request->vendor_address) }}</textarea>
                        @error('vendor_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: PRODUCT LINKS & MEDIA -->
        <div class="section-card color-info">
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
                               value="{{ old('survey_link', $request->survey_link) }}"
                               placeholder="https://example.com/price-survey"
                               required>
                        <small class="text-muted">Link hasil survei harga dari berbagai toko</small>
                        @error('survey_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="purchase_link" class="form-label">Link Tempat Pembelian <span class="text-danger">*</span></label>
                        <input type="url" name="purchase_link" id="purchase_link"
                               class="form-control @error('purchase_link') is-invalid @enderror"
                               value="{{ old('purchase_link', $request->purchase_link) }}"
                               placeholder="https://tokopedia.com/product-example"
                               required>
                        <small class="text-muted">Link produk dari Tokopedia, Shopee, atau toko online lainnya</small>
                        @error('purchase_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="product_image" class="form-label">Foto Produk Utama <span class="text-danger">*</span></label>

                        @if($request->product_image)
                            <div class="mb-3">
                                <img src="{{ $request->product_image_url }}" alt="Current Image"
                                     class="img-thumbnail" style="max-width: 200px; display: block; margin-bottom: 10px;">
                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteImage({{ $request->id }})">
                                    <i class="fas fa-trash"></i> Hapus Gambar
                                </button>
                            </div>
                        @endif

                        <input type="file" name="product_image" id="product_image"
                               class="form-control @error('product_image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                               {{ !$request->product_image ? 'required' : '' }}>
                        <small class="text-muted">Format: JPG, PNG, GIF, WEBP (Max: 2MB)</small>
                        @error('product_image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        <div id="imagePreview" style="display:none;margin-top:16px;">
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 300px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: SPECIFICATIONS -->
        <div class="section-card color-warning">
            <div class="section-header">
                <i class="fas fa-cogs"></i>
                <h5>Spesifikasi Detail Aset</h5>
            </div>
            <div id="specifications-container">
                @php
                    $specs = $request->specifications;
                    if (is_string($specs)) { $specs = json_decode($specs, true); }
                    $specs = is_array($specs) ? $specs : [];
                @endphp
                @if(!empty($specs))
                    @foreach($specs as $key => $value)
                        @php
                            if (is_array($value)) {
                                $specName = $value['key'] ?? $value['name'] ?? (is_string($key) ? $key : '');
                                $specVal  = $value['value'] ?? '';
                            } else {
                                $specName = is_string($key) ? str_replace('_', ' ', $key) : '';
                                $specVal  = $value;
                            }
                        @endphp
                        <div class="row mb-2 spec-row">
                            <div class="col-md-5">
                                <input type="text" name="spec_key[]" class="form-control form-control-sm"
                                       value="{{ ucwords($specName) }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="spec_value[]" class="form-control form-control-sm"
                                       value="{{ $specVal }}">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-danger remove-spec">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addSpecification">
                <i class="fas fa-plus"></i> Tambah Spesifikasi
            </button>
        </div>

        <!-- SECTION 5: RENCANA METODE PEMBAYARAN -->
        <div class="section-card" style="border-left-color:#10b981;">
            <div class="section-header">
                <i class="fas fa-credit-card" style="color:#10b981;"></i>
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
                            <option value="transfer" {{ old('preferred_payment_method', $request->preferred_payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cash"     {{ old('preferred_payment_method', $request->preferred_payment_method) == 'cash'     ? 'selected' : '' }}>Tunai</option>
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
                                       value="{{ old('bank_name', $request->bank_name) }}"
                                       placeholder="Contoh: BCA, Mandiri, BNI">
                                @error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="bank_account_number" class="form-label">Nomor Rekening <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_number" id="bank_account_number"
                                       class="form-control @error('bank_account_number') is-invalid @enderror"
                                       value="{{ old('bank_account_number', $request->bank_account_number) }}"
                                       placeholder="Contoh: 1234567890"
                                       inputmode="numeric">
                                @error('bank_account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="bank_account_name" class="form-label">Atas Nama <span class="text-danger">*</span></label>
                                <input type="text" name="bank_account_name" id="bank_account_name"
                                       class="form-control @error('bank_account_name') is-invalid @enderror"
                                       value="{{ old('bank_account_name', $request->bank_account_name) }}"
                                       placeholder="Nama pemilik rekening">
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
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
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
function calculateTotal() {
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const price = parseFloat(document.getElementById('estimated_price').value) || 0;
    const total = quantity * price;
    document.getElementById('totalInvestment').textContent = total.toLocaleString('id-ID', {
        minimumFractionDigits: 0, maximumFractionDigits: 0
    });
}

document.getElementById('product_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});

document.getElementById('addSpecification').addEventListener('click', function() {
    const container = document.getElementById('specifications-container');
    const specRow = document.createElement('div');
    specRow.className = 'row mb-2 spec-row';
    specRow.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="spec_key[]" class="form-control form-control-sm" placeholder="Contoh: Processor, RAM, Storage">
        </div>
        <div class="col-md-6">
            <input type="text" name="spec_value[]" class="form-control form-control-sm" placeholder="Contoh: Intel Core i7 Gen 11">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-danger remove-spec"><i class="fas fa-trash"></i></button>
        </div>
    `;
    container.appendChild(specRow);
    specRow.querySelector('.remove-spec').addEventListener('click', function() { specRow.remove(); });
});

document.querySelectorAll('.remove-spec').forEach(btn => {
    btn.addEventListener('click', function() { this.closest('.spec-row').remove(); });
});

function deleteImage(requestId) {
    if (!confirm('Yakin ingin menghapus gambar?')) return;
    fetch(`/staff/request/${requestId}/delete-image`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.message || 'Gagal menghapus gambar');
    })
    .catch(() => alert('Terjadi kesalahan saat menghapus gambar'));
}

document.getElementById('quantity').addEventListener('input', calculateTotal);
document.getElementById('estimated_price').addEventListener('input', calculateTotal);
calculateTotal();

function toggleBankFields() {
    var method     = document.getElementById('preferred_payment_method').value;
    var bankFields = document.getElementById('bankFields');
    var isTransfer = (method === 'transfer');
    bankFields.style.display = isTransfer ? 'block' : 'none';
    ['bank_name', 'bank_account_number', 'bank_account_name'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) {
            if (isTransfer) el.setAttribute('required', 'required');
            else el.removeAttribute('required');
        }
    });
}
document.addEventListener('DOMContentLoaded', function() { toggleBankFields(); });
</script>
@endsection
