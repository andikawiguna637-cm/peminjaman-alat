@extends('layouts.app')

@section('title', 'Riwayat Pengembalian')
@section('page-title', 'Riwayat Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Tanggal Kembali</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Diproses Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $item)
                        <tr>
                            <td>{{ $item->loan?->tool?->name }}</td>
                            <td>{{ $item->return_date?->format('d M Y') }}</td>
                            <td>{{ ucfirst($item->condition) }}</td>
                            <td>Rp{{ number_format((float) $item->fine_amount, 0, ',', '.') }}</td>
                            <td>{{ $item->processedBy?->name ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $returns->links() }}
    </div>
</div>
@endsection
