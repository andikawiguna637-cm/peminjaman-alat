@extends('layouts.app')

@section('title', 'Returns')
@section('page-title', 'Data Pengembalian')

@section('page-actions')
    <a href="{{ route('admin.returns.create') }}" class="btn btn-primary">Proses Pengembalian</a>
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
                                <a href="{{ route('admin.returns.show', $return) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.returns.edit', $return) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.returns.destroy', $return) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data pengembalian ini?')">Hapus</button>
                                </form>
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
