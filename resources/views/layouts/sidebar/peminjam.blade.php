<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}" href="{{ route('peminjam.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">TOOLS</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('peminjam.tools*') ? 'active' : '' }}" href="{{ route('peminjam.tools.index') }}">
            <i class="bi bi-tools me-2"></i> Daftar Alat
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('peminjam.loans*') ? 'active' : '' }}" href="{{ route('peminjam.loans.index') }}">
            <i class="bi bi-box-seam me-2"></i> Peminjaman Alat
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">PENGEMBALIAN</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('peminjam.returns.history') ? 'active' : '' }}" href="{{ route('peminjam.returns.history') }}">
            <i class="bi bi-arrow-return-left me-2"></i> Ajukan Pengembalian
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('peminjam.returns.history') ? 'active' : '' }}" href="{{ route('peminjam.returns.history') }}">
            <i class="bi bi-clock-history me-2"></i> Riwayat Pengembalian
        </a>
    </li>
</ul>
