@extends('layouts.app')

@section('title', 'Kategori - Asset Management')
@section('page-title', 'Kategori')

@section('styles')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-header h4 {
        margin: 0;
        color: var(--text-dark);
        font-size: 20px;
        font-weight: 600;
    }

    .page-header p {
        margin: 5px 0 0 0;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--accent-orange) 0%, #d97706 100%);
        color: white;
        border: none;
        border-radius: var(--r-md);
        padding: 12px 22px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.5);
        color: white;
    }

    /* Stats */
    .stat-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 20px 25px;
        box-shadow: var(--shadow-sm);
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
    }

    /* Search */
    .search-section {
        background: var(--bg-card);
        padding: 20px 25px;
        border-radius: var(--r-lg);
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }

    .search-section form {
        display: flex;
        gap: 10px;
    }

    .search-section input {
        flex: 1;
        padding: 11px 16px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        background: var(--bg-card);
        outline: none;
        transition: all 0.2s ease;
        color: var(--text-dark);
    }

    .search-section input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200, 0, 94, 0.1);
    }

    .btn-search {
        padding: 11px 22px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-search:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    /* Table */
    .table-responsive {
        overflow-x: auto;
        border-radius: var(--r-md);
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background-color: var(--bg-card);
        font-size: 14px;
    }

    .data-table thead {
        background: var(--bg-page);
        color: var(--text-secondary);
    }

    .data-table th {
        padding: 14px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr:hover {
        background-color: #fafafa;
    }

    .id-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        background: var(--bg-card);
        border-radius: 50%;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .desc-text {
        color: var(--text-secondary);
        font-size: 13px;
        max-width: 260px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    .date-text {
        color: var(--text-secondary);
        font-size: 13px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        padding: 6px 14px;
        border: 1px solid #b8d4f4;
        border-radius: var(--r-sm);
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        color: #185fa5;
        background: #e6f1fb;
        transition: all 0.2s ease;
    }

    .btn-edit:hover {
        background: #b5d4f4;
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.3;
        display: block;
    }

    /* Modal */
    .modal-bg {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1050;
        align-items: center;
        justify-content: center;
    }

    .modal-bg.open { display: flex; }

    .modal-box {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 30px;
        width: 100%;
        max-width: 460px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    .modal-box h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        background: var(--bg-card);
        outline: none;
        font-family: inherit;
        color: var(--text-dark);
        transition: all 0.2s ease;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200, 0, 94, 0.1);
    }

    .form-group textarea { min-height: 90px; }

    .error-msg {
        font-size: 12px;
        color: var(--danger-color);
        margin-top: 5px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-cancel {
        background: transparent;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        padding: 9px 18px;
        font-size: 13px;
        cursor: pointer;
        color: var(--text-secondary);
        transition: all 0.2s ease;
    }

    .btn-cancel:hover { background: var(--bg-page); }

    .btn-save {
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        padding: 9px 22px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-save:hover {
        box-shadow: var(--shadow-sm);
    }

    /* Confirm Modal */
    .confirm-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1100;
        align-items: center;
        justify-content: center;
    }

    .confirm-modal.open { display: flex; }

    .confirm-box {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        padding: 28px;
        width: 360px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    .confirm-box h4 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .confirm-box p {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 20px;
    }

    .confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-confirm-del {
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: var(--r-md);
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-confirm-del:hover { background: #dc2626; }

    @media (max-width: 768px) {
        .stat-row { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: stretch; }
        .btn-add { justify-content: center; }
    }
</style>
@endsection

@section('content')

<!-- Page Header -->
<div class="page-header">
    <div>
        <h4><i class="fas fa-tags"></i> Kategori</h4>
        <p>Kelola data kategori aset</p>
    </div>
    <button class="btn-add" onclick="openAdd()">
        <i class="fas fa-plus-circle"></i> Tambah Kategori
    </button>
</div>

<!-- Stats -->
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-label"><i class="fas fa-layer-group"></i> Total Kategori</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label"><i class="fas fa-align-left"></i> Dengan Deskripsi</div>
        <div class="stat-value">{{ $stats['with_desc'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label"><i class="fas fa-calendar-day"></i> Ditambah Hari Ini</div>
        <div class="stat-value">{{ $stats['today'] }}</div>
    </div>
</div>

<!-- Search -->
<div class="search-section">
    <form method="GET" action="{{ route('staff.categories.index') }}">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kategori berdasarkan nama atau deskripsi..." />
        <button type="submit" class="btn-search">
            <i class="fas fa-search"></i> Cari
        </button>
    </form>
</div>

<!-- Flash Messages -->
@if(session('toast'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('toast') }}
    </div>
@endif

<!-- Table -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 56px">#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Dibuat</th>
                        <th>Diperbarui</th>
                        <th style="width: 140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $i => $category)
                        <tr>
                            <td><span class="id-badge">{{ $categories->firstItem() + $i }}</span></td>
                            <td style="font-weight: 600;">{{ $category->name }}</td>
                            <td><span class="desc-text">{{ $category->description ?? '—' }}</span></td>
                            <td><span class="date-text">{{ $category->created_at->format('d M Y') }}</span></td>
                            <td><span class="date-text">{{ $category->updated_at->format('d M Y') }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit"
                                        onclick="openEdit({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description) }}')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-tags"></i>
                                    Tidak ada kategori ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div style="padding: 20px;">
            {{ $categories->withQueryString()->links() }}
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Modal Tambah/Edit -->
<div class="modal-bg" id="form-modal">
    <div class="modal-box">
        <h3 id="modal-title">Tambah Kategori</h3>

        {{-- Form Tambah --}}
        <form id="form-add" action="{{ route('staff.categories.store') }}" method="POST" style="display:none">
            @csrf
            <div class="form-group">
                <label>Nama Kategori <span style="color: var(--danger-color)">*</span></label>
                <input type="text" name="name" id="add-name" placeholder="Contoh: Elektronik" />
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Deskripsi <span style="color: var(--text-muted); font-weight: 400;">(Opsional)</span></label>
                <textarea name="description" id="add-desc" placeholder="Deskripsi singkat kategori..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>

        {{-- Form Edit --}}
        <form id="form-edit" method="POST" style="display:none">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Kategori <span style="color: var(--danger-color)">*</span></label>
                <input type="text" name="name" id="edit-name" placeholder="Contoh: Elektronik" />
            </div>
            <div class="form-group">
                <label>Deskripsi <span style="color: var(--text-muted); font-weight: 400;">(Opsional)</span></label>
                <textarea name="description" id="edit-desc" placeholder="Deskripsi singkat kategori..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus dihapus — aksi delete tidak tersedia -->

<script>
    function openAdd() {
        document.getElementById('modal-title').textContent = 'Tambah Kategori';
        document.getElementById('form-add').style.display = 'block';
        document.getElementById('form-edit').style.display = 'none';
        document.getElementById('add-name').value = '';
        document.getElementById('add-desc').value = '';
        document.getElementById('form-modal').classList.add('open');
        setTimeout(() => document.getElementById('add-name').focus(), 50);
    }

    function openEdit(id, name, desc) {
        document.getElementById('modal-title').textContent = 'Edit Kategori';
        document.getElementById('form-add').style.display = 'none';
        document.getElementById('form-edit').style.display = 'block';
        document.getElementById('form-edit').action = `/staff/categories/${id}`;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-desc').value = (desc && desc !== 'null') ? desc : '';
        document.getElementById('form-modal').classList.add('open');
        setTimeout(() => document.getElementById('edit-name').focus(), 50);
    }

    function closeModal() {
        document.getElementById('form-modal').classList.remove('open');
    }

    // Tutup modal saat klik di luar
    document.getElementById('form-modal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Buka modal add jika ada error validasi
    @if($errors->any())
        openAdd();
    @endif
</script>
@endsection