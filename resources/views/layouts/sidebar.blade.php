<div class="bg-light border" style="width:250px; min-height:90vh; padding:15px;">
    <h5>Menu</h5>

    @if(auth()->check() && auth()->user()->role == 'admin')
        <a href="/admin/asset" class="d-block">Manage Asset</a>
        <a href="/admin/user" class="d-block">Manage User</a>

    @elseif(auth()->check() && auth()->user()->role == 'staff')
        <a href="/staff/request" class="d-block">Pengajuan Saya</a>
        <a href="/staff/request/create" class="d-block">Ajukan Asset</a>

    @elseif(auth()->check() && auth()->user()->role == 'manager')
        <a href="/manager/approval" class="d-block">Approval Request</a>

    @elseif(auth()->check() && auth()->user()->role == 'finance')
        <a href="/finance/payment" class="d-block">Konfirmasi Pembayaran</a>
        <a href="/finance/report" class="d-block">Laporan Analisis Investasi</a>
    @endif
</div>