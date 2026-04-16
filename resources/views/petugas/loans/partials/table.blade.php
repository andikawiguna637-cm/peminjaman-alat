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
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $loan->borrower_name ?? $loan->user?->name }}</div>
                                <small class="text-muted">{{ $loan->borrower_phone ?? $loan->user?->phone }}</small>
                                @if($loan->borrower_institution)
                                    <div class="text-muted small">{{ $loan->borrower_institution }}</div>
                                @endif
                            </td>
                            <td>{{ $loan->tool?->name }}</td>
                            <td>{{ $loan->quantity }}</td>
                            <td>{{ $loan->due_date?->format('d M Y') }}</td>
                            <td><span class="badge bg-{{ $loan->getStatusColor() }}">{{ ucfirst($loan->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('petugas.loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                @if($showActions && $loan->status === 'pending')
                                    <form action="{{ route('petugas.loans.approve', $loan) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">ACC</button>
                                    </form>
                                    <form action="{{ route('petugas.loans.reject', $loan) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="rejection_reason" value="Ditolak oleh petugas">
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Tolak</button>
                                    </form>
                                @elseif($showActions && $loan->status === 'approved')
                                    <form action="{{ route('petugas.loans.mark-borrowed', $loan) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Mark Borrowed</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $loans->links() }}
    </div>
</div>
