@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-hero {
        background: linear-gradient(135deg, #0b5ed7 0%, #2b8cf0 100%);
        color: #fff;
        border-radius: 0.9rem;
        padding: 1.2rem 1.3rem;
    }
    .admin-hero .meta {
        opacity: 0.9;
        font-size: 0.9rem;
    }
    .stat-card {
        border: 1px solid #e9eef6;
        border-radius: 0.9rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.6rem 1.2rem rgba(13, 36, 80, 0.12);
    }
    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 0.7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .quick-actions .btn {
        border-radius: 999px;
    }
    .dashboard-table th {
        background-color: #f8fbff;
        font-size: 0.85rem;
        white-space: nowrap;
    }
    .dashboard-table td {
        vertical-align: middle;
        font-size: 0.92rem;
    }
</style>
@endpush

@section('content')
@php
    $totalLoanStatus = array_sum($loanStatusData);
@endphp

<div class="admin-hero mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-1">Ringkasan Sistem Peminjaman</h5>
            <div class="meta">Pantau pengguna, alat, peminjaman aktif, dan keterlambatan dari satu dashboard.</div>
        </div>
        <div class="meta">{{ now()->format('d M Y, H:i') }}</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Total Pengguna</div>
                        <div class="h3 mb-0">{{ $stats['total_users'] }}</div>
                    </div>
                    <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Total Alat</div>
                        <div class="h3 mb-0">{{ $stats['total_tools'] }}</div>
                    </div>
                    <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-tools"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Pending Peminjaman</div>
                        <div class="h3 mb-0">{{ $stats['pending_loans'] }}</div>
                    </div>
                    <span class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small mb-1">Terlambat</div>
                        <div class="h3 mb-0 text-danger">{{ $stats['overdue_loans'] }}</div>
                    </div>
                    <span class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Akses Cepat Admin</span>
        <small class="text-muted">Menu yang paling sering dipakai</small>
    </div>
    <div class="card-body quick-actions d-flex flex-wrap gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary"><i class="bi bi-people me-1"></i> Users</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary"><i class="bi bi-tags me-1"></i> Categories</a>
        <a href="{{ route('admin.tools.index') }}" class="btn btn-outline-primary"><i class="bi bi-tools me-1"></i> Tools</a>
        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left-right me-1"></i> Loans</a>
        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-return-left me-1"></i> Returns</a>
        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history me-1"></i> Activity Logs</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">Aktivitas Terbaru</div>
            <div class="card-body">
                @if($stats['recent_activities']->count() > 0)
                    <div class="table-responsive">
                        <table class="table dashboard-table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Deskripsi</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_activities'] as $activity)
                                    <tr>
                                        <td>{{ $activity->user?->name ?: 'System' }}</td>
                                        <td><span class="badge text-bg-secondary">{{ $activity->action }}</span></td>
                                        <td>{{ $activity->description }}</td>
                                        <td>{{ $activity->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-muted">Belum ada aktivitas terbaru.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Ringkasan Status Peminjaman</div>
            <div class="card-body">
                @forelse($loanStatusData as $status => $count)
                    @php
                        $statusColor = match($status) {
                            'pending' => 'warning',
                            'approved' => 'info',
                            'borrowed' => 'primary',
                            'rejected' => 'danger',
                            'returned' => 'success',
                            default => 'secondary',
                        };
                        $percent = $totalLoanStatus > 0 ? ($count / $totalLoanStatus) * 100 : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-capitalize">{{ $status }}</span>
                            <span class="badge text-bg-{{ $statusColor }}">{{ $count }}</span>
                        </div>
                        <div class="progress" style="height: 7px;">
                            <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">Belum ada data status peminjaman.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">Kondisi Alat</div>
            <div class="card-body">
                @forelse($toolConditionData as $condition => $count)
                    @php
                        $conditionColor = match($condition) {
                            'good' => 'success',
                            'fair' => 'warning',
                            'poor' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-capitalize">{{ $condition }}</span>
                        <span class="badge text-bg-{{ $conditionColor }}">{{ $count }}</span>
                    </div>
                @empty
                    <div class="text-muted">Belum ada data kondisi alat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
