@extends('layouts.app')

@section('title', 'Peminjaman Saya')
@section('page-title', 'Peminjaman Saya')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Qty</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>{{ $loan->tool?->name }}</td>
                            <td>{{ $loan->quantity }}</td>
                            <td>{{ $loan->loan_date?->format('d M Y') }}</td>
                            <td>{{ $loan->due_date?->format('d M Y') }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span></td>
                            <td class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('peminjam.loans.show', $loan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                @if($loan->status === 'pending')
                                    <form method="POST" action="{{ route('peminjam.loans.cancel', $loan) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Batal</button>
                                    </form>
                                @endif
                                @if($loan->status === 'borrowed')
                                    <a href="{{ route('peminjam.returns.create', $loan) }}" class="btn btn-sm btn-outline-success">Ajukan Kembali</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $loans->links() }}
    </div>
</div>
@endsection
