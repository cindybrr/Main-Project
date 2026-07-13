@extends('layouts.app')
@section('title','Dashboard Manager')
@section('page-title','Dashboard Manager')

@section('content')

{{-- Welcome Banner --}}
<div style="background:var(--gradient-main);border-radius:14px;padding:24px 28px;color:#fff;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.75;margin-bottom:6px;">Manager Dashboard</div>
    <div style="font-size:20px;font-weight:800;margin-bottom:4px;">Selamat Datang, {{ Auth::user()->name }}</div>
    <div style="font-size:13px;opacity:.85;">Pantau dan kelola approval pengajuan aset dari tim Anda.</div>
  </div>
  <a href="{{ route('manager.approvals.index') }}" style="padding:9px 16px;background:#fff;color:var(--pink-600);border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
    <i class="fas fa-tasks"></i> Lihat Semua Approval
  </a>
</div>

{{-- Stats --}}
<div class="sr" style="margin-bottom:22px;">
  <div class="sc pink">
    <div class="sc-icon"><i class="fas fa-file-alt"></i></div>
    <div><div class="sc-label">Total Pengajuan</div><div class="sc-value">{{ $total }}</div></div>
  </div>
  <div class="sc orange">
    <div class="sc-icon"><i class="fas fa-clock"></i></div>
    <div><div class="sc-label">Menunggu Review</div><div class="sc-value">{{ $pending }}</div></div>
  </div>
  <div class="sc green">
    <div class="sc-icon"><i class="fas fa-check-circle"></i></div>
    <div><div class="sc-label">Disetujui</div><div class="sc-value">{{ $approved }}</div></div>
  </div>
  <div class="sc red">
    <div class="sc-icon"><i class="fas fa-times-circle"></i></div>
    <div><div class="sc-label">Ditolak</div><div class="sc-value">{{ $rejected }}</div></div>
  </div>
</div>

{{-- Pending Approvals --}}
@php
  $pendingList = \App\Models\AssetRequest::with(['staff','category','investmentReport'])
    ->where('status','manager_review')->latest()->take(8)->get();
@endphp
<div class="tc">
  <div class="tc-header">
    <h5>
      <i class="fas fa-tasks"></i> Menunggu Approval
      @if($pending > 0)
        <span style="background:var(--bg-card);color:var(--pink-600);padding:2px 9px;border-radius:99px;font-size:11px;font-weight:700;margin-left:4px;">{{ $pending }}</span>
      @endif
    </h5>
    <a href="{{ route('manager.approvals.index') }}" style="font-size:13px;color:var(--pink-600);font-weight:600;text-decoration:none;">Lihat Semua</a>
  </div>
  @if($pendingList->count())
  <div style="overflow-x:auto;">
    <table class="dt">
      <thead><tr><th>Kode</th><th>Aset</th><th>Staff</th><th>Kategori</th><th>Nilai</th><th>ROI</th><th>Aksi</th></tr></thead>
      <tbody>
        @foreach($pendingList as $req)
        @php
          $ir = $req->investmentReport;
          $capex = $req->estimated_price * $req->quantity;
        @endphp
        <tr>
          <td><span class="rc">{{ $req->request_code }}</span></td>
          <td style="font-weight:600;">{{ Str::limit($req->asset_name,28) }}</td>
          <td style="color:#71717a;font-size:13px;">{{ $req->staff->name ?? '-' }}</td>
          <td><span class="badge-secondary" style="font-size:11.5px;">{{ $req->category->name ?? '-' }}</span></td>
          <td style="font-weight:700;color:var(--pink-600);">Rp {{ number_format($capex,0,',','.') }}</td>
          <td>
            @if($ir)
              <div style="font-weight:700;font-size:12px;color:{{ $ir->roi_total >= 0 ? '#059669' : '#dc2626' }};">{{ number_format($ir->roi_total,1) }}% <span style="font-size:9px;font-weight:normal;color:#71717a;">MP</span></div>
              <div style="font-weight:600;font-size:11px;color:{{ $ir->roi_tahunan >= 0 ? '#10b981' : '#dc2626' }};margin-top:1px;">{{ number_format($ir->roi_tahunan,1) }}% <span style="font-size:9px;font-weight:normal;color:#71717a;">Thn</span></div>
            @else
              <span style="color:#a1a1aa;">—</span>
            @endif
          </td>
          <td>
            <a href="{{ route('manager.approvals.show',$req->id) }}" class="btn-detail"><i class="fas fa-eye"></i> Review</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="es">
    <i class="fas fa-check-double" style="color:#10b981;opacity:.4;"></i>
    <h5>Semua pengajuan sudah diproses</h5>
    <p>Tidak ada yang menunggu persetujuan saat ini.</p>
  </div>
  @endif
</div>

@endsection
