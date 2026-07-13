@extends('layouts.app')

@section('title', 'Tambah User - Asset Management')
@section('page-title', 'Tambah User')

@section('styles')
<style>
    .form-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        max-width: 640px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 25px;
        border-bottom: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-header h3 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    .form-card-header i { color: var(--accent-orange); }

    .form-body { padding: 25px; }

    .form-group { margin-bottom: 20px; }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-size: 14px;
    }

    .form-group .required { color: #ef4444; }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--border-color);
        border-radius: var(--r-md);
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-control:focus { border-color: var(--primary-color); }
    .form-control.is-invalid { border-color: #ef4444; }

    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .form-text { font-size: 12px; color: var(--text-secondary); margin-top: 5px; }

    .form-footer {
        padding: 20px 25px;
        border-top: 1px solid var(--border-color);
        background: var(--bg-page);
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }
</style>
@endsection

@section('content')
<div class="form-card">
    <div class="form-card-header">
        <i class="fas fa-user-plus"></i>
        <h3>Form Tambah User Baru</h3>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-body">
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap" required>
                @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@perusahaan.com" required>
                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Role <span class="required">*</span></label>
                <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin"   {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staff"   {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="finance" {{ old('role') === 'finance' ? 'selected' : '' }}>Finance</option>
                    <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                </select>
                @error('role') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 6 karakter" required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password <span class="required">*</span></label>
                <input type="password" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password" required>
                <span class="form-text">Pastikan sama dengan password di atas.</span>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.users.index') }}" class="btn" style="background:var(--border);color:var(--text-primary);">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan User
            </button>
        </div>
    </form>
</div>
@endsection
