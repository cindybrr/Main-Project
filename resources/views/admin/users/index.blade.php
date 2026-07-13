@extends('layouts.app')

@section('title', 'Manajemen User - Asset Management')
@section('page-title', 'Manajemen User')

@section('styles')
<style>
    .page-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-form input,
    .filter-form select {
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 14px;
        outline: none;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: var(--primary-color);
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        background: var(--bg-card);
        border-radius: var(--r-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .users-table thead { background: var(--bg-page); }

    .users-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .users-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        vertical-align: middle;
    }

    .users-table tbody tr:hover { background-color: #fafafa; }
    .users-table tbody tr:last-child td { border-bottom: none; }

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

    .user-avatar-sm {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: var(--pink-600);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-right: 10px;
    }

    .action-btns { display: flex; gap: 8px; }

    .btn-sm {
        padding: 7px 12px;
        border-radius: var(--r-sm);
        font-size: 13px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit { background: #f59e0b; color: #fff; }
    .btn-edit:hover { background: #d97706; color: #fff; }
    .btn-view { background: #0ea5e9; color: #fff; }
    .btn-view:hover { background: #0284c7; color: #fff; }
    .btn-delete { background: #ef4444; color: #fff; }
    .btn-delete:hover { background: #dc2626; color: #fff; }

    .empty-state { text-align: center; padding: 50px 20px; }
    .empty-state-icon { font-size: 70px; color: var(--border); margin-bottom: 15px; }
    .empty-state h5 { color: var(--text-secondary); font-weight: 600; margin-bottom: 8px; }
    .empty-state p { color: var(--text-muted); }

    .pagination-wrap { margin-top: 20px; }
</style>
@endsection

@section('content')
<div class="page-actions">
    <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email...">
        <select name="role" onchange="this.form.submit()">
            <option value="">Semua Role</option>
            <option value="admin"   {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff"   {{ request('role') === 'staff' ? 'selected' : '' }}>Staff</option>
            <option value="finance" {{ request('role') === 'finance' ? 'selected' : '' }}>Finance</option>
            <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Manager</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
        @if(request('search') || request('role'))
            <a href="{{ route('admin.users.index') }}" class="btn" style="background:var(--border);color:var(--text-primary);">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Tambah User
    </a>
</div>

@if($users->count())
<div style="overflow-x:auto;">
    <table class="users-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Terdaftar</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <span class="user-avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <strong>{{ $user->name }}</strong>
                </td>
                <td>{{ $user->email }}</td>
                <td><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></td>
                <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                <td>
                    <div class="action-btns" style="justify-content:center;">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn-sm btn-view" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-sm btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?');" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-sm btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination-wrap">
    {{ $users->links() }}
</div>
@else
<div class="empty-state">
    <div class="empty-state-icon"><i class="fas fa-users-slash"></i></div>
    <h5>Tidak Ada User</h5>
    <p>Belum ada user yang cocok dengan filter. Tambahkan user baru untuk memulai.</p>
</div>
@endif
@endsection
