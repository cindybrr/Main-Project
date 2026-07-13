@extends('layouts.app')

@section('title', 'Edit Kategori - Finance')
@section('page-title', 'Edit Kategori Aset')

@section('styles')
<style>
    .page-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 30px;
    }

    .page-header h4 {
        font-size: 24px;
        font-weight: 600;
        margin: 0 0 8px 0;
        color: var(--text-dark);
    }

    .page-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
    }

    .card-header {
        padding: 24px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card);
    }

    .card-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .card-body {
        padding: 28px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .form-group .required {
        color: var(--danger-color);
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 11px 14px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        background: var(--bg-card);
        outline: none;
        font-family: inherit;
        color: var(--text-dark);
        transition: all 0.2s ease;
        resize: vertical;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(200, 0, 94, 0.1);
    }

    .form-group textarea {
        min-height: 100px;
    }

    .form-hint {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 6px;
    }

    .error-msg {
        font-size: 12px;
        color: var(--danger-color);
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 32px;
        border-top: 1px solid var(--border-light);
        padding-top: 24px;
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid var(--border);
        color: var(--text-secondary);
        padding: 10px 22px;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-secondary:hover {
        background: var(--bg-page);
        border-color: var(--border);
    }

    .btn-primary {
        background: var(--pink-600);
        color: white;
        padding: 10px 28px;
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

    .btn-primary:hover {
        box-shadow: var(--shadow-sm);
        transform: translateY(-1px);
    }

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .breadcrumb {
        margin-bottom: 24px;
        display: flex;
        gap: 8px;
        font-size: 13px;
    }

    .breadcrumb a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.2s;
    }

    .breadcrumb a:hover {
        color: var(--secondary-color);
    }

    .breadcrumb .separator {
        color: var(--pink-200);
    }
</style>
@endsection

@section('content')

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('finance.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('finance.categories.index') }}">Master Data Kategori</a>
    <span class="separator">/</span>
    <span>Edit Kategori</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <h4><i class="fas fa-edit" style="color: var(--info-color);"></i> Edit Kategori Aset</h4>
    <p>Perbarui informasi kategori aset</p>
</div>

<!-- Form Card -->
<div class="page-container">
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-pencil-alt"></i> Edit Kategori: <strong>{{ $category->name }}</strong></h5>
        </div>
        <form method="POST" action="{{ route('finance.categories.update', $category->id) }}" class="card-body">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div class="form-group">
                <label for="name">
                    Nama Kategori <span class="required">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       placeholder="Contoh: Komputer, Elektronik, Furniture, etc."
                       maxlength="255" required />
                @error('name')
                    <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="form-hint">Masukkan nama kategori yang unik dan mudah dikenali</div>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label for="description">
                    Deskripsi <span style="color: var(--text-muted); font-weight: 400;">(Opsional)</span>
                </label>
                <textarea id="description" name="description" placeholder="Jelaskan detail atau contoh item dalam kategori ini...">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="form-hint">Deskripsi membantu staff memahami penggunaan kategori ini</div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('finance.categories.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
