@extends('layouts.app')

@section('title', 'Dashboard Peminjam')
@section('page-title', 'Dashboard Peminjam')

@section('content')
<div class="row">
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pinjam</div>
                <div class="h4 mb-0">{{ $stats['total_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Pending</div>
                <div class="h4 mb-0">{{ $stats['pending_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Dipinjam</div>
                <div class="h4 mb-0">{{ $stats['active_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Dikembalikan</div>
                <div class="h4 mb-0">{{ $stats['returned_loans'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Terlambat</div>
                <div class="h4 mb-0 text-danger">{{ $stats['overdue_loans'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Akses Cepat</div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('peminjam.tools.index') }}" class="btn btn-outline-primary">Cari Alat</a>
        <a href="{{ route('peminjam.loans.index') }}" class="btn btn-outline-primary">Peminjaman Saya</a>
        <a href="{{ route('peminjam.returns.history') }}" class="btn btn-outline-primary">Riwayat Pengembalian</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header">Peminjaman Terbaru</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLoans as $loan)
                                <tr>
                                    <td>{{ $loan->tool?->name }}</td>
                                    <td>{{ $loan->loan_date?->format('d M Y') }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data peminjaman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header">Alat Tersedia</div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($availableTools as $tool)
                        <a href="{{ route('peminjam.tools.show', $tool) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span>{{ $tool->name }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $tool->available }}</span>
                        </a>
                    @empty
                        <div class="text-muted">Tidak ada alat tersedia saat ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
