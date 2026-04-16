<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">MANAGEMENT</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i> Users
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags me-2"></i> Categories
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.tools*') ? 'active' : '' }}" href="{{ route('admin.tools.index') }}">
            <i class="bi bi-tools me-2"></i> Data Alat
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">LOANS & RETURNS</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.loans*') ? 'active' : '' }}" href="{{ route('admin.loans.index') }}">
            <i class="bi bi-arrow-left-right me-2"></i> Peminjaman Alat
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.returns*') ? 'active' : '' }}" href="{{ route('admin.returns.index') }}">
            <i class="bi bi-arrow-return-left me-2"></i> Pengembalian
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">MONITORING</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.activity-logs*') ? 'active' : '' }}" href="{{ route('admin.activity-logs.index') }}">
            <i class="bi bi-clock-history me-2"></i> Activity Logs
        </a>
    </li>
</ul>
