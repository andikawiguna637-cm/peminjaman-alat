@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Pending Loans</div>
                <div class="h4 mb-0">{{ $stats['pending_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Active Loans</div>
                <div class="h4 mb-0">{{ $stats['active_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Overdue Loans</div>
                <div class="h4 mb-0">{{ $stats['overdue_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Returns Today</div>
                <div class="h4 mb-0">{{ $stats['returns_today'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Akses Cepat</div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('petugas.loans.index') }}" class="btn btn-outline-primary">All Loans</a>
        <a href="{{ route('petugas.loans.pending') }}" class="btn btn-outline-primary">Pending Loans</a>
        <a href="{{ route('petugas.loans.overdue') }}" class="btn btn-outline-primary">Overdue Loans</a>
        <a href="{{ route('petugas.returns.index') }}" class="btn btn-outline-primary">Returns</a>
        <a href="{{ route('petugas.returns.monitor') }}" class="btn btn-outline-primary">Monitor Returns</a>
        <a href="{{ route('petugas.reports.index') }}" class="btn btn-outline-primary">Reports</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">Pending Loans</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingLoans as $loan)
                                <tr>
                                    <td>{{ $loan->user?->name }}</td>
                                    <td>{{ $loan->tool?->name }}</td>
                                    <td><span class="badge bg-warning">{{ ucfirst($loan->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">Overdue Loans</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jatuh Tempo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($overdueLoans as $loan)
                                <tr>
                                    <td>{{ $loan->user?->name }}</td>
                                    <td>{{ $loan->tool?->name }}</td>
                                    <td>{{ $loan->due_date?->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
