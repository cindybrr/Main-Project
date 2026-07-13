<nav class="navbar navbar-dark bg-primary px-3">
    <a class="navbar-brand">Asset Submission</a>

    @if(auth()->check())
        <span class="text-white">Login sebagai: {{ auth()->user()->role }}</span>
    @else
        <span class="text-white">Belum login</span>
    @endif
</nav>
