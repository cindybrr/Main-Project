@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div style="background:var(--gradient-main);border-radius:14px;padding:24px 28px;color:#fff;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.75;margin-bottom:6px;">Staff Portal</div>
    <div style="font-size:20px;font-weight:800;margin-bottom:4px;">Halo, {{ Auth::user()->name }}!</div>
    <div style="font-size:13px;opacity:.85;">Pantau status pengajuan aset dan upload bukti pembelian dari sini.</div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="{{ route('staff.request.create') }}" style="padding:9px 16px;background:#fff;color:var(--pink-600);border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
      <i class="fas fa-plus"></i> Ajukan Aset Baru
    </a>
    <a href="{{ route('staff.request.index') }}" style="padding:9px 16px;background:rgba(255,255,255,.2);color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid rgba(255,255,255,.3);">
      <i class="fas fa-list"></i> Lihat Semua
    </a>
  </div>
</div>

{{-- Notifications --}}
@php
  $disbursedCount = \App\Models\AssetRequest::where('staff_id',Auth::id())
    ->whereIn('status',['disbursed','funded'])
    ->whereDoesntHave('evidences',fn($q)=>$q->whereIn('status',['pending','approved']))
    ->count();
  $waitingVerifCount = \App\Models\AssetEvidence::whereHas('assetRequest',fn($q)=>$q->where('staff_id',Auth::id()))
    ->where('status','pending')->count();
@endphp
@if($disbursedCount > 0)
<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #f59e0b;border-radius:10px;padding:13px 18px;display:flex;align-items:center;gap:12px;margin-bottom:14px;">
  <i class="fas fa-exclamation-triangle" style="color:#d97706;flex-shrink:0;"></i>
  <div style="flex:1;font-size:13.5px;font-weight:600;color:#92400e;">{{ $disbursedCount }} aset menunggu upload bukti pembelian</div>
  <a href="{{ route('staff.evidence.create') }}" style="padding:7px 14px;background:#f59e0b;color:#fff;border-radius:7px;font-size:12.5px;font-weight:700;text-decoration:none;white-space:nowrap;">Upload Sekarang</a>
</div>
@endif
@if($waitingVerifCount > 0)
<div style="background:#eff6ff;border:1px solid #bfdbfe;border-left:4px solid #3b82f6;border-radius:10px;padding:13px 18px;display:flex;align-items:center;gap:12px;margin-bottom:14px;">
  <i class="fas fa-hourglass-half" style="color:#2563eb;flex-shrink:0;"></i>
  <div style="flex:1;font-size:13.5px;font-weight:600;color:#1e40af;">{{ $waitingVerifCount }} bukti sedang diverifikasi tim Finance</div>
  <a href="{{ route('staff.evidence.index') }}" style="padding:7px 14px;background:#3b82f6;color:#fff;border-radius:7px;font-size:12.5px;font-weight:700;text-decoration:none;white-space:nowrap;">Lihat Status</a>
</div>
@endif

{{-- Stats --}}
<div class="sr" style="margin-bottom:22px;">
  <div class="sc pink">
    <div class="sc-icon"><i class="fas fa-file-alt"></i></div>
    <div><div class="sc-label">Total Pengajuan</div><div class="sc-value">{{ $total }}</div></div>
  </div>
  <div class="sc orange">
    <div class="sc-icon"><i class="fas fa-clock"></i></div>
    <div><div class="sc-label">Menunggu</div><div class="sc-value">{{ $pending }}</div></div>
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

{{-- Recent Requests --}}
@php
  $recentRequests = \App\Models\AssetRequest::where('staff_id',Auth::id())
    ->with('category')->latest()->take(8)->get();
@endphp
<div class="tc">
  <div class="tc-header">
    <h5><i class="fas fa-history"></i> Pengajuan Terbaru</h5>
    <a href="{{ route('staff.request.index') }}" style="font-size:13px;color:var(--pink-600);font-weight:600;text-decoration:none;">Lihat Semua</a>
  </div>
  @if($recentRequests->count())
  <div style="overflow-x:auto;">
    <table class="dt">
      <thead><tr><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
      <tbody>
        @foreach($recentRequests as $req)
        @php
          $smap = [
            'submitted'       => ['bg:#fffbeb;color:#d97706','Diajukan'],
            'finance_review'  => ['bg:#eff6ff;color:#2563eb','Review Finance'],
            'manager_review'  => ['bg:#fdf4ff;color:#a21caf','Review Manager'],
            'revision_required'=>['bg:#fff0f6;color:var(--accent-600)','Perlu Revisi'],
            'approved'        => ['bg:#ecfdf5;color:#059669','Disetujui'],
            'rejected'        => ['bg:#fff1f2;color:#dc2626','Ditolak'],
            'disbursed'       => ['bg:#ecfeff;color:#0e7490','Dana Cair'],
            'asset_created'   => ['bg:#eff6ff;color:#2563eb','Menunggu Verifikasi'],
            'completed'       => ['bg:#ecfdf5;color:#059669','Selesai'],
          ];
          $s = $smap[$req->status] ?? ['bg:#f4f4f5;color:#71717a',ucfirst($req->status)];
        @endphp
        <tr>
          <td><span class="rc">{{ $req->request_code }}</span></td>
          <td style="font-weight:600;">{{ Str::limit($req->asset_name,28) }}</td>
          <td style="color:#71717a;font-size:13px;">{{ $req->category->name ?? '-' }}</td>
          <td style="font-weight:700;color:var(--pink-600);">Rp {{ number_format($req->estimated_price*$req->quantity,0,',','.') }}</td>
          <td><span style="display:inline-flex;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600;{{ $s[0] }}">{{ $s[1] }}</span></td>
          <td style="color:#71717a;font-size:12.5px;">{{ $req->created_at->format('d M Y') }}</td>
          <td><a href="{{ route('staff.request.show',$req->id) }}" class="btn-detail"><i class="fas fa-eye"></i> Detail</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="es">
    <i class="fas fa-inbox"></i>
    <h5>Belum ada pengajuan</h5>
    <p>Mulai dengan mengajukan aset baru.</p>
    <a href="{{ route('staff.request.create') }}" class="btn-add"><i class="fas fa-plus"></i> Ajukan Sekarang</a>
  </div>
  @endif
</div>

@endsection
