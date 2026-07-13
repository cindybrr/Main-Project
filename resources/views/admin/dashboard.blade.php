@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Dashboard Admin')

@section('content')

{{-- Welcome Banner --}}
<div style="background:var(--gradient-main);border-radius:14px;padding:24px 28px;color:#fff;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.75;margin-bottom:6px;">Admin Dashboard</div>
    <div style="font-size:20px;font-weight:800;margin-bottom:4px;">Selamat Datang, {{ Auth::user()->name }}</div>
    <div style="font-size:13px;opacity:.85;">Kelola pengguna, pantau sistem, dan konfigurasi aplikasi.</div>
  </div>
  <a href="{{ route('admin.users.index') }}" style="padding:9px 16px;background:#fff;color:var(--pink-600);border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
    <i class="fas fa-users"></i> Manajemen User
  </a>
</div>

{{-- Main Stats --}}
<div class="sr" style="margin-bottom:16px;">
  <div class="sc pink">
    <div class="sc-icon"><i class="fas fa-users"></i></div>
    <div><div class="sc-label">Total User</div><div class="sc-value">{{ $stats['total_users'] }}</div></div>
  </div>
  <div class="sc purple">
    <div class="sc-icon"><i class="fas fa-boxes"></i></div>
    <div><div class="sc-label">Total Aset</div><div class="sc-value">{{ $stats['total_assets'] }}</div></div>
  </div>
  <div class="sc green">
    <div class="sc-icon"><i class="fas fa-file-invoice"></i></div>
    <div><div class="sc-label">Total Pengajuan</div><div class="sc-value">{{ $stats['total_requests'] }}</div></div>
  </div>
  <div class="sc orange">
    <div class="sc-icon"><i class="fas fa-tags"></i></div>
    <div><div class="sc-label">Kategori</div><div class="sc-value">{{ $stats['total_categories'] }}</div></div>
  </div>
</div>

{{-- Role Stats --}}
<div class="sr" style="margin-bottom:22px;">
  <div class="sc blue">
    <div class="sc-icon"><i class="fas fa-user-shield"></i></div>
    <div><div class="sc-label">Admin</div><div class="sc-value">{{ $stats['admin'] }}</div></div>
  </div>
  <div class="sc pink">
    <div class="sc-icon"><i class="fas fa-user"></i></div>
    <div><div class="sc-label">Staff</div><div class="sc-value">{{ $stats['staff'] }}</div></div>
  </div>
  <div class="sc green">
    <div class="sc-icon"><i class="fas fa-coins"></i></div>
    <div><div class="sc-label">Finance</div><div class="sc-value">{{ $stats['finance'] }}</div></div>
  </div>
  <div class="sc purple">
    <div class="sc-icon"><i class="fas fa-user-tie"></i></div>
    <div><div class="sc-label">Manager</div><div class="sc-value">{{ $stats['manager'] }}</div></div>
  </div>
</div>

{{-- Recent Users --}}
<div class="tc">
  <div class="tc-header">
    <h5><i class="fas fa-user-plus"></i> Pengguna Terbaru</h5>
    <a href="{{ route('admin.users.index') }}" style="font-size:13px;color:var(--pink-600);font-weight:600;text-decoration:none;">Lihat Semua</a>
  </div>
  @if($recentUsers->count())
  <div style="overflow-x:auto;">
    <table class="dt">
      <thead>
        <tr><th>Nama</th><th>Email</th><th>Role</th><th>Bergabung</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($recentUsers as $user)
        @php
          $roleStyle = match($user->role){
            'admin'   => 'bg:#eff6ff;color:#2563eb',
            'finance' => 'bg:#ecfdf5;color:#059669',
            'manager' => 'bg:#fdf4ff;color:#a21caf',
            default   => 'bg:#fff0f6;color:var(--accent-600)',
          };
        @endphp
        <tr>
          <td style="font-weight:600;">{{ $user->name }}</td>
          <td style="color:#71717a;font-size:13px;">{{ $user->email }}</td>
          <td>
            <span style="display:inline-flex;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:700;text-transform:uppercase;{{ $roleStyle }}">
              {{ $user->role }}
            </span>
          </td>
          <td style="color:#71717a;font-size:12.5px;">{{ $user->created_at->format('d M Y') }}</td>
          <td>
            <a href="{{ route('admin.users.edit',$user->id) }}" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="es"><i class="fas fa-users"></i><h5>Belum ada pengguna</h5></div>
  @endif
</div>

@endsection
