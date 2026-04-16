@extends('layouts.app')

@section('title', 'Daftar Alat')
@section('page-title', 'Daftar Alat Tersedia')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('peminjam.tools.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama/kode/deskripsi alat">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="condition" class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Good</option>
                    <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                    <option value="poor" {{ request('condition') === 'poor' ? 'selected' : '' }}>Poor</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse($tools as $tool)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $tool->name }}</h5>
                    <div class="small text-muted mb-2">{{ $tool->code }}</div>
                    <div class="mb-2"><span class="badge bg-light text-dark">{{ $tool->category?->name }}</span></div>
                    <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($tool->description, 90) }}</p>
                    <div class="mb-3">Stok tersedia: <strong>{{ $tool->available }}</strong></div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('peminjam.tools.show', $tool) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        @if($tool->available > 0)
                            <a href="{{ route('peminjam.loans.create', $tool) }}" class="btn btn-primary btn-sm">Pinjam</a>
                        @else
                            <button class="btn btn-secondary btn-sm" type="button" disabled>Stok Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border">Tidak ada alat ditemukan.</div>
        </div>
    @endforelse
</div>

{{ $tools->links() }}
@endsection
