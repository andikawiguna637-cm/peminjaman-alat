@extends('layouts.app')

@section('title', 'Detail Alat')
@section('page-title', 'Detail Alat')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h4 class="mb-1">{{ $tool->name }}</h4>
                <div class="text-muted">{{ $tool->code }}</div>
            </div>
            <a href="{{ route('peminjam.loans.create', $tool) }}" class="btn btn-primary">Ajukan Peminjaman</a>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 mb-2"><strong>Kategori:</strong> {{ $tool->category?->name }}</div>
            <div class="col-md-4 mb-2"><strong>Kondisi:</strong> {{ ucfirst($tool->condition) }}</div>
            <div class="col-md-4 mb-2"><strong>Tersedia:</strong> {{ $tool->available }}</div>
        </div>
        <div class="mt-2">
            <strong>Deskripsi:</strong>
            <p class="mb-0 text-muted">{{ $tool->description ?: '-' }}</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Alat Serupa</div>
    <div class="card-body">
        <div class="row">
            @forelse($relatedTools as $item)
                <div class="col-md-6 col-xl-3 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="fw-semibold">{{ $item->name }}</div>
                        <div class="small text-muted mb-2">{{ $item->code }}</div>
                        <a href="{{ route('peminjam.tools.show', $item) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted">Tidak ada alat serupa.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
