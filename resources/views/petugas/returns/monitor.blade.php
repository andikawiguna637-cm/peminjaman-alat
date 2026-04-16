@extends('layouts.app')

@section('title', 'Monitor Returns')
@section('page-title', 'Monitoring Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeLoans as $loan)
                        <tr>
                            <td>{{ $loan->user?->name }}</td>
                            <td>{{ $loan->tool?->name }}</td>
                            <td>{{ $loan->quantity }}</td>
                            <td>{{ $loan->due_date?->format('d M Y') }}</td>
                            <td><span class="badge bg-{{ $loan->isOverdue() ? 'danger' : 'primary' }}">{{ $loan->isOverdue() ? 'Overdue' : 'Borrowed' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pinjaman aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $activeLoans->links() }}
    </div>
</div>
@endsection
