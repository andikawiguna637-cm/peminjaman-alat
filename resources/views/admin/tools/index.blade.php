@extends('layouts.app')

@section('title', 'Tools')
@section('page-title', 'Manajemen Alat')

@section('page-actions')
    <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">Tambah Alat</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Tersedia</th>
                        <th>Kondisi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tools as $tool)
                        <tr>
                            <td>{{ $tool->name }}</td>
                            <td>{{ $tool->code }}</td>
                            <td>{{ $tool->category?->name }}</td>
                            <td>{{ $tool->available }}</td>
                            <td>{{ $tool->available }}</td>
                            <td><span class="badge bg-secondary text-uppercase">{{ $tool->condition }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.tools.show', $tool) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus alat ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada alat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $tools->links() }}
    </div>
</div>
@endsection
