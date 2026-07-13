<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'AssetReq') — AssetReq</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- App CSS -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
  <link rel="stylesheet" href="{{ asset('css/forms.css') }}">

  @yield('styles')
</head>
<body>

<div class="app-shell">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
      <div class="sidebar-brand-logo">
        <img src="{{ asset('images/Logo1.png') }}" alt="ASETRA Logo" style="width:42px;height:42px;object-fit:contain;">
      </div>
      <div>
        <div class="sidebar-brand-title">ASETRA</div>
        <div class="sidebar-brand-sub">Asset Submission, Evaluation,<br>Tracking &amp; Reporting App</div>
      </div>
    </div>

    <!-- User Card -->
    <!-- Navigation -->
    <nav class="sidebar-nav">
      @if(Auth::check())

        {{-- STAFF --}}
        @if(Auth::user()->role === 'staff')
          <a href="{{ route('staff.dashboard') }}" class="nav-item {{ Request::routeIs('staff.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Dashboard</span>
          </a>
          <div class="nav-section-label">Pengajuan</div>
          <a href="{{ route('staff.request.index') }}" class="nav-item {{ Request::routeIs('staff.request.index','staff.request.show') ? 'active' : '' }}">
            <i class="fas fa-list-alt"></i><span>Monitoring Aset</span>
          </a>
          <a href="{{ route('staff.request.create') }}" class="nav-item {{ Request::routeIs('staff.request.create') ? 'active' : '' }}">
            <i class="fas fa-plus-circle"></i><span>Ajukan Aset Baru</span>
          </a>
          <div class="nav-section-label">Bukti Pembelian</div>
          <a href="{{ route('staff.evidence.create') }}" class="nav-item {{ Request::routeIs('staff.evidence.create') ? 'active' : '' }}">
            <i class="fas fa-cloud-upload-alt"></i><span>Upload Bukti</span>
          </a>
          <a href="{{ route('staff.evidence.index') }}" class="nav-item {{ Request::routeIs('staff.evidence.index','staff.evidence.show') ? 'active' : '' }}">
            <i class="fas fa-receipt"></i><span>Daftar Bukti</span>
          </a>

        {{-- FINANCE --}}
        @elseif(Auth::user()->role === 'finance')
          <a href="{{ route('finance.dashboard') }}" class="nav-item {{ Request::routeIs('finance.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Dashboard</span>
          </a>
          <div class="nav-section-label">Transaksi</div>
          <a href="{{ route('finance.requests.index') }}" class="nav-item {{ Request::routeIs('finance.requests.*') && !Request::routeIs('finance.requests.cba') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i><span>Review Pengajuan</span>
          </a>
          <a href="{{ route('finance.payment.index') }}" class="nav-item {{ Request::routeIs('finance.payment.*') ? 'active' : '' }}">
            <i class="fas fa-money-bill-wave"></i><span>Pembayaran Aset</span>
          </a>
          <a href="{{ route('finance.evidence.index') }}" class="nav-item {{ Request::routeIs('finance.evidence.*') ? 'active' : '' }}">
            <i class="fas fa-check-circle"></i><span>Verifikasi Bukti</span>
          </a>
          <div class="nav-section-label">Master Data</div>
          <a href="{{ route('finance.categories.index') }}" class="nav-item {{ Request::routeIs('finance.categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i><span>Kategori Aset</span>
          </a>
          <a href="{{ route('finance.master-assets.index') }}" class="nav-item {{ Request::routeIs('finance.master-assets.*') ? 'active' : '' }}">
            <i class="fas fa-database"></i><span>Aset Lama</span>
          </a>
          <a href="{{ route('finance.coa.index') }}" class="nav-item {{ Request::routeIs('finance.coa.*') ? 'active' : '' }}">
            <i class="fas fa-list-ol"></i><span>COA</span>
          </a>
          <div class="nav-section-label">Laporan</div>
          <a href="{{ route('finance.reports.index') }}" class="nav-item {{ Request::routeIs('finance.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i><span>Laporan Investasi</span>
          </a>
          <a href="{{ route('finance.jurnal-umum.index') }}" class="nav-item {{ Request::routeIs('finance.jurnal-umum.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i><span>Jurnal Umum</span>
          </a>
          <a href="{{ route('finance.buku-besar.index') }}" class="nav-item {{ Request::routeIs('finance.buku-besar.*') ? 'active' : '' }}">
            <i class="fas fa-book-open"></i><span>Buku Besar</span>
          </a>

        {{-- MANAGER --}}
        @elseif(Auth::user()->role === 'manager')
          <a href="{{ route('manager.dashboard') }}" class="nav-item {{ Request::routeIs('manager.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Dashboard</span>
          </a>
          <div class="nav-section-label">Approval</div>
          <a href="{{ route('manager.approvals.index') }}" class="nav-item {{ Request::routeIs('manager.approvals.*') ? 'active' : '' }}">
            <i class="fas fa-tasks"></i><span>Approval Pengajuan</span>
          </a>
          <a href="{{ route('manager.monitor') }}" class="nav-item {{ Request::routeIs('manager.monitor') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i><span>Monitor Tim</span>
          </a>
          <div class="nav-section-label">Aset & Laporan</div>
          <a href="{{ route('manager.assets.index') }}" class="nav-item {{ Request::routeIs('manager.assets.*') ? 'active' : '' }}">
            <i class="fas fa-boxes-stacked"></i><span>Aset Perusahaan</span>
          </a>
          <a href="{{ route('manager.reports.index') }}" class="nav-item {{ Request::routeIs('manager.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i><span>Laporan Investasi</span>
          </a>

        {{-- ADMIN --}}
        @elseif(Auth::user()->role === 'admin')
          <a href="{{ route('admin.dashboard') }}" class="nav-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Dashboard</span>
          </a>
          <div class="nav-section-label">Manajemen</div>
          <a href="{{ route('admin.users.index') }}" class="nav-item {{ Request::routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i><span>Manajemen User</span>
          </a>
          <a href="{{ route('admin.reports.index') }}" class="nav-item {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i><span>Laporan Sistem</span>
          </a>
          <a href="{{ route('admin.settings') }}" class="nav-item {{ Request::routeIs('admin.settings') ? 'active' : '' }}">
            <i class="fas fa-cog"></i><span>Pengaturan</span>
          </a>
        @endif

      @endif
    </nav>

    <!-- Footer / Logout -->
    <div class="sidebar-footer">
      <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?');">
        @csrf
        <button type="submit" class="btn-logout">
          <i class="fas fa-sign-out-alt"></i>
          <span>Keluar</span>
        </button>
      </form>

      <!-- User Card — di bawah logout -->
      <div class="sidebar-user">
        <div class="sidebar-user-avatar">
          {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
        </div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name">{{ Auth::user()->name ?? 'User' }}</div>
          <span class="sidebar-user-role">{{ strtoupper(Auth::user()->role ?? 'staff') }}</span>
        </div>
      </div>
    </div>

  </aside>
  <!-- /SIDEBAR -->

  <!-- MAIN WRAPPER -->
  <div class="main-wrapper">

    <!-- HEADER -->
    <header class="app-header">
      <button class="header-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
        <i class="fas fa-bars"></i>
      </button>

      <div class="header-title">
        @yield('page-title', 'Dashboard')
        @hasSection('page-subtitle')
          <span>@yield('page-subtitle')</span>
        @endif
      </div>

      <div class="header-actions">
        <a href="mailto:" class="header-action-btn" title="Pesan">
          <i class="fas fa-envelope"></i>
        </a>
        <a href="{{ route('dashboard') }}" class="header-action-btn" title="Beranda">
          <i class="fas fa-home"></i>
        </a>
        <!-- User info pill (like reference) -->
        <div class="header-user-pill">
          <div class="header-user-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
          </div>
          <div class="header-user-info">
            <div class="header-user-name">{{ Auth::user()->name ?? 'User' }}</div>
            <div class="header-user-email">{{ Str::limit(Auth::user()->email ?? '', 22) }}</div>
          </div>
        </div>
      </div>
    </header>
    <!-- /HEADER -->

    <!-- CONTENT -->
    <main class="app-content">

      @if(session('success'))
        <div class="flash-message flash-success" id="flashMsg">
          <i class="fas fa-check-circle"></i>
          <div>{{ session('success') }}</div>
        </div>
      @endif
      @if(session('error'))
        <div class="flash-message flash-error" id="flashMsg">
          <i class="fas fa-exclamation-circle"></i>
          <div>{{ session('error') }}</div>
        </div>
      @endif
      @if(session('warning'))
        <div class="flash-message flash-warning" id="flashMsg">
          <i class="fas fa-exclamation-triangle"></i>
          <div>{{ session('warning') }}</div>
        </div>
      @endif
      @if(session('info'))
        <div class="flash-message flash-info" id="flashMsg">
          <i class="fas fa-info-circle"></i>
          <div>{{ session('info') }}</div>
        </div>
      @endif

      @yield('content')

    </main>
    <!-- /CONTENT -->

    <!-- FOOTER -->
    <footer class="app-footer">
      <span>&copy; {{ date('Y') }} <a href="#">AssetReq</a> — Asset Submission, Evaluation,
Tracking & Reporting App</span>
      <span>v1.0.0</span>
    </footer>
    <!-- /FOOTER -->

  </div>
  <!-- /MAIN WRAPPER -->

</div><!-- /app-shell -->

<!-- Sidebar overlay (mobile) -->
<div id="sidebarOverlay" onclick="toggleSidebar()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;"></div>

<script>
  function toggleSidebar() {
    var sb = document.getElementById('sidebar');
    var ov = document.getElementById('sidebarOverlay');
    var open = sb.classList.toggle('open');
    ov.style.display = open ? 'block' : 'none';
  }

  var flash = document.getElementById('flashMsg');
  if (flash) {
    setTimeout(function() {
      flash.style.transition = 'opacity .4s';
      flash.style.opacity = '0';
      setTimeout(function() { if(flash) flash.remove(); }, 400);
    }, 5000);
  }
</script>

@yield('scripts')
</body>
</html>
