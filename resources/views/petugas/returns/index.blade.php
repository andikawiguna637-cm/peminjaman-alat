@extends('layouts.app')

@section('title', 'Returns')
@section('page-title', 'Data Pengembalian')

@section('page-actions')
    <a href="{{ route('petugas.returns.create') }}" class="btn btn-primary">Proses Pengembalian</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tanggal Kembali</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                        <tr>
                            <td>{{ $return->loan?->user?->name }}</td>
                            <td>{{ $return->loan?->tool?->name }}</td>
                            <td>{{ $return->return_date?->format('d M Y') }}</td>
                            <td><span class="badge bg-{{ $return->getConditionColor() }}">{{ strtoupper($return->condition) }}</span></td>
                            <td>Rp {{ number_format((float) $return->fine_amount, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('petugas.returns.show', $return) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $returns->links() }}
    </div>
</div>
@endsection
