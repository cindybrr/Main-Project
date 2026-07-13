@extends('layouts.app')

@section('title', 'Detail User - Asset Management')
@section('page-title', 'Detail User')

@section('styles')
<style>
    .detail-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        max-width: 640px;
        overflow: hidden;
    }

    .detail-hero {
        background: var(--pink-600);
        color: #fff;
        padding: 30px 25px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .detail-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
    }

    .detail-hero h3 { margin: 0; font-size: 22px; }
    .detail-hero p { margin: 4px 0 0; opacity: 0.9; }

    .detail-body { padding: 10px 25px; }

    .detail-row {
        display: flex;
        padding: 16px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .detail-row:last-child { border-bottom: none; }
    .detail-label { width: 180px; font-weight: 600; color: var(--text-secondary); }
    .detail-value { flex: 1; color: var(--text-dark); }

    .role-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .role-admin   { background-color: var(--bg-page); color: var(--pink-600); }
    .role-staff   { background-color: var(--bg-page); color: var(--text-secondary); }
    .role-finance { background-color: #d1fae5; color: #065f46; }
    .role-manager { background-color: #fef3c7; color: #92400e; }

    .detail-footer {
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
<div class="detail-card">
    <div class="detail-hero">
        <div class="detail-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <div class="detail-body">
        <div class="detail-row">
            <div class="detail-label">ID</div>
            <div class="detail-value">#{{ $user->id }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nama Lengkap</div>
            <div class="detail-value">{{ $user->name }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Email</div>
            <div class="detail-value">{{ $user->email }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Role</div>
            <div class="detail-value"><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Terdaftar</div>
            <div class="detail-value">{{ $user->created_at?->format('d M Y, H:i') ?? '-' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Terakhir Diperbarui</div>
            <div class="detail-value">{{ $user->updated_at?->format('d M Y, H:i') ?? '-' }}</div>
        </div>
    </div>

    <div class="detail-footer">
        <a href="{{ route('admin.users.index') }}" class="btn" style="background:var(--border);color:var(--text-primary);">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>
@endsection
