@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-2"><strong>Alat:</strong> {{ $loan->tool?->name }}</div>
            <div class="col-md-6 mb-2"><strong>Status:</strong> {{ ucfirst($loan->status) }}</div>
            <div class="col-md-6 mb-2"><strong>Jumlah:</strong> {{ $loan->quantity }}</div>
            <div class="col-md-6 mb-2"><strong>Tanggal Pinjam:</strong> {{ $loan->loan_date?->format('d M Y') }}</div>
            <div class="col-md-6 mb-2"><strong>Jatuh Tempo:</strong> {{ $loan->due_date?->format('d M Y') }}</div>
            <div class="col-md-6 mb-2"><strong>Disetujui Oleh:</strong> {{ $loan->approvedBy?->name ?: '-' }}</div>
            <div class="col-12 mb-2"><strong>Catatan:</strong> {{ $loan->notes ?: '-' }}</div>
        </div>
        <a href="{{ route('peminjam.loans.index') }}" class="btn btn-outline-secondary mt-2">Kembali</a>
    </div>
</div>
@endsection
