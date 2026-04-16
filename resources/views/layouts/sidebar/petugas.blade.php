<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">LOAN MANAGEMENT</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.loans*') ? 'active' : '' }}" href="{{ route('petugas.loans.index') }}">
            <i class="bi bi-arrow-left-right me-2"></i> All Loans
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.loans.pending') ? 'active' : '' }}" href="{{ route('petugas.loans.pending') }}">
            <i class="bi bi-clock me-2"></i> Pending Loans
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.loans.overdue') ? 'active' : '' }}" href="{{ route('petugas.loans.overdue') }}">
            <i class="bi bi-exclamation-triangle me-2"></i> Overdue Loans
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">RETURN MANAGEMENT</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.returns*') ? 'active' : '' }}" href="{{ route('petugas.returns.index') }}">
            <i class="bi bi-arrow-return-left me-2"></i> Returns
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.returns.monitor') ? 'active' : '' }}" href="{{ route('petugas.returns.monitor') }}">
            <i class="bi bi-eye me-2"></i> Monitor Returns
        </a>
    </li>
    
    <li class="nav-item">
        <h6 class="text-white-50 small px-3 pt-3">REPORTS</h6>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('petugas.reports*') ? 'active' : '' }}" href="{{ route('petugas.reports.index') }}">
            <i class="bi bi-file-earmark-text me-2"></i> Generate Reports
        </a>
    </li>
</ul>
