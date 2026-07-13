@extends('layouts.app')
@section('title','Dashboard Finance')
@section('page-title','Dashboard Finance')

@section('content')

{{-- Welcome Banner --}}
<div style="background:var(--gradient-main);border-radius:14px;padding:24px 28px;color:#fff;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div>
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.75;margin-bottom:6px;">Finance Dashboard</div>
    <div style="font-size:20px;font-weight:800;margin-bottom:4px;">Selamat Datang, {{ Auth::user()->name }}</div>
    <div style="font-size:13px;opacity:.85;">Kelola review pengajuan, pencairan dana, dan verifikasi bukti pembelian.</div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="{{ route('finance.requests.index') }}" style="padding:9px 16px;background:rgba(255,255,255,.2);color:#fff;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid rgba(255,255,255,.3);">
      <i class="fas fa-list-check"></i> Review Pengajuan
    </a>
    <a href="{{ route('finance.payment.index') }}" style="padding:9px 16px;background:#fff;color:var(--pink-600);border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
      <i class="fas fa-money-bill-wave"></i> Pembayaran
    </a>
  </div>
</div>

{{-- Stats --}}
<div class="sr" style="margin-bottom:22px;">
  <div class="sc orange">
    <div class="sc-icon"><i class="fas fa-clock"></i></div>
    <div>
      <div class="sc-label">Perlu Review</div>
      <div class="sc-value">{{ \App\Models\AssetRequest::whereIn('status',['submitted','finance_review'])->count() }}</div>
    </div>
  </div>
  <div class="sc purple">
    <div class="sc-icon"><i class="fas fa-user-tie"></i></div>
    <div>
      <div class="sc-label">Di Manager</div>
      <div class="sc-value">{{ \App\Models\AssetRequest::where('status','manager_review')->count() }}</div>
    </div>
  </div>
  <div class="sc green">
    <div class="sc-icon"><i class="fas fa-check-double"></i></div>
    <div>
      <div class="sc-label">Dana Dicairkan</div>
      <div class="sc-value">{{ $funded }}</div>
    </div>
  </div>
  <div class="sc pink">
    <div class="sc-icon"><i class="fas fa-receipt"></i></div>
    <div>
      <div class="sc-label">Bukti Pending</div>
      <div class="sc-value">{{ \App\Models\AssetEvidence::where('status','pending')->count() }}</div>
    </div>
  </div>
</div>

{{-- Quick Actions --}}
<div style="background:#fff;border-radius:12px;border:1px solid var(--border);padding:16px 20px;margin-bottom:22px;box-shadow:var(--shadow-sm);">
  <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#71717a;margin-bottom:12px;">Akses Cepat</div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a href="{{ route('finance.requests.index') }}" style="flex:1;min-width:160px;padding:14px 16px;border:1px solid var(--border);border-radius:10px;text-decoration:none;color:#18181b;display:flex;align-items:center;gap:10px;transition:var(--t);" onmouseover="this.style.boxShadow='0 6px 15px rgba(240,25,125,0.08)', this.style.borderColor='var(--pink-200)'" onmouseout="this.style.boxShadow='none', this.style.borderColor='var(--border)'">
      <span style="width:36px;height:36px;background:var(--bg-card);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--pink-600);font-size:16px;flex-shrink:0;border:1px solid var(--border);"><i class="fas fa-file-invoice-dollar"></i></span>
      <div><div style="font-size:13px;font-weight:700;">Review Pengajuan</div><div style="font-size:11.5px;color:#71717a;">Analisis & approve</div></div>
    </a>
    <a href="{{ route('finance.payment.index') }}" style="flex:1;min-width:160px;padding:14px 16px;border:1px solid var(--border);border-radius:10px;text-decoration:none;color:#18181b;display:flex;align-items:center;gap:10px;transition:var(--t);" onmouseover="this.style.boxShadow='0 6px 15px rgba(240,25,125,0.08)', this.style.borderColor='var(--pink-200)'" onmouseout="this.style.boxShadow='none', this.style.borderColor='var(--border)'">
      <span style="width:36px;height:36px;background:#ecfdf5;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#059669;font-size:16px;flex-shrink:0;border:1px solid #d1fae5;"><i class="fas fa-money-bill-wave"></i></span>
      <div><div style="font-size:13px;font-weight:700;">Pencairan Dana</div><div style="font-size:11.5px;color:#71717a;">Proses disbursement</div></div>
    </a>
    <a href="{{ route('finance.evidence.index') }}" style="flex:1;min-width:160px;padding:14px 16px;border:1px solid var(--border);border-radius:10px;text-decoration:none;color:#18181b;display:flex;align-items:center;gap:10px;transition:var(--t);" onmouseover="this.style.boxShadow='0 6px 15px rgba(240,25,125,0.08)', this.style.borderColor='var(--pink-200)'" onmouseout="this.style.boxShadow='none', this.style.borderColor='var(--border)'">
      <span style="width:36px;height:36px;background:#fffbeb;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#d97706;font-size:16px;flex-shrink:0;border:1px solid #fde68a;"><i class="fas fa-check-circle"></i></span>
      <div><div style="font-size:13px;font-weight:700;">Verifikasi Bukti</div><div style="font-size:11.5px;color:#71717a;">Review bukti pembelian</div></div>
    </a>
    <a href="{{ route('finance.reports.index') }}" style="flex:1;min-width:160px;padding:14px 16px;border:1px solid var(--border);border-radius:10px;text-decoration:none;color:#18181b;display:flex;align-items:center;gap:10px;transition:var(--t);" onmouseover="this.style.boxShadow='0 6px 15px rgba(240,25,125,0.08)', this.style.borderColor='var(--pink-200)'" onmouseout="this.style.boxShadow='none', this.style.borderColor='var(--border)'">
      <span style="width:36px;height:36px;background:#eff6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#2563eb;font-size:16px;flex-shrink:0;border:1px solid #bfdbfe;"><i class="fas fa-chart-line"></i></span>
      <div><div style="font-size:13px;font-weight:700;">Laporan Investasi</div><div style="font-size:11.5px;color:#71717a;">Analisis ROI & BCR</div></div>
    </a>
  </div>
</div>

{{-- Pending Requests Table --}}
@php
  $activeRequests = \App\Models\AssetRequest::with(['category','staff'])
    ->whereIn('status',['submitted','finance_review'])->latest()->limit(8)->get();
@endphp
<div class="tc">
  <div class="tc-header">
    <h5><i class="fas fa-clock"></i> Perlu Ditindaklanjuti</h5>
    @if($activeRequests->count())
      <span class="tc-count">{{ $activeRequests->count() }} pengajuan</span>
    @endif
  </div>
  @if($activeRequests->count())
  <div style="overflow-x:auto;">
    <table class="dt">
      <thead><tr>
        <th>Kode</th><th>Aset</th><th>Staff</th><th>Kategori</th><th>Nilai</th><th>Tanggal</th><th>Aksi</th>
      </tr></thead>
      <tbody>
        @foreach($activeRequests as $req)
        <tr>
          <td><span class="rc">{{ $req->request_code }}</span></td>
          <td><span style="font-weight:600;color:#18181b;">{{ Str::limit($req->asset_name,30) }}</span></td>
          <td style="color:#71717a;font-size:13px;">{{ $req->staff->name ?? '-' }}</td>
          <td><span class="badge-secondary">{{ $req->category->name ?? '-' }}</span></td>
          <td style="font-weight:700;color:var(--pink-600);">Rp {{ number_format($req->estimated_price*$req->quantity,0,',','.') }}</td>
          <td style="color:#71717a;font-size:12.5px;">{{ $req->created_at->format('d M Y') }}</td>
          <td>
            <a href="{{ route('finance.requests.show',$req->id) }}" class="btn-detail"><i class="fas fa-eye"></i> Review</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="es"><i class="fas fa-check-double" style="color:#10b981;opacity:.4;"></i><h5>Semua sudah ditindaklanjuti</h5><p>Tidak ada pengajuan menunggu review.</p></div>
  @endif
</div>

{{-- Recent History --}}
@php
  $history = \App\Models\AssetRequest::with(['category','staff'])
    ->whereIn('status',['manager_review','approved','rejected','disbursed','asset_created'])
    ->latest('finance_approved_at')->limit(6)->get();
@endphp
<div class="tc">
  <div class="tc-header">
    <h5><i class="fas fa-history"></i> Aktivitas Terbaru</h5>
    <a href="{{ route('finance.requests.index') }}" style="font-size:13px;color:var(--pink-600);font-weight:600;text-decoration:none;">Lihat Semua</a>
  </div>
  @if($history->count())
  <div style="overflow-x:auto;">
    <table class="dt">
      <thead><tr>
        <th>Kode</th><th>Aset</th><th>Staff</th><th>Nilai</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
      </tr></thead>
      <tbody>
        @foreach($history as $req)
        @php
          $badge = match($req->status){
            'manager_review' => ['bg:#fff0f6;color:var(--accent-600)','Di Manager'],
            'approved'       => ['bg:#ecfdf5;color:#059669','Disetujui'],
            'rejected'       => ['bg:#fff1f2;color:#dc2626','Ditolak'],
            'disbursed'      => ['bg:#ecfeff;color:#0e7490','Dicairkan'],
            default          => ['bg:#f4f4f5;color:#71717a', ucfirst($req->status)],
          };
        @endphp
        <tr>
          <td><span class="rc">{{ $req->request_code }}</span></td>
          <td style="font-weight:600;">{{ Str::limit($req->asset_name,28) }}</td>
          <td style="color:#71717a;font-size:13px;">{{ $req->staff->name ?? '-' }}</td>
          <td style="font-weight:700;color:var(--pink-600);">Rp {{ number_format($req->estimated_price*$req->quantity,0,',','.') }}</td>
          <td><span style="display:inline-flex;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600;{{ $badge[0] }}">{{ $badge[1] }}</span></td>
          <td style="color:#71717a;font-size:12.5px;">{{ $req->finance_approved_at?->format('d M Y') ?? '-' }}</td>
          <td><a href="{{ route('finance.requests.show',$req->id) }}" class="btn-detail"><i class="fas fa-eye"></i> Detail</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="es"><i class="fas fa-inbox"></i><p>Belum ada aktivitas.</p></div>
  @endif
</div>

@endsection
