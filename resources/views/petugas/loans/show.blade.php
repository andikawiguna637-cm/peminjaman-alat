@extends('layouts.app')

@section('title', 'Detail Loan')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Peminjam</dt>
            <dd class="col-sm-9">{{ $loan->user?->name }} ({{ $loan->user?->email }})</dd>
            <dt class="col-sm-3">Alat</dt>
            <dd class="col-sm-9">{{ $loan->tool?->name }}</dd>
            <dt class="col-sm-3">Jumlah</dt>
            <dd class="col-sm-9">{{ $loan->quantity }}</dd>
            <dt class="col-sm-3">Tanggal Pinjam</dt>
            <dd class="col-sm-9">{{ $loan->loan_date?->format('d M Y') }}</dd>
            <dt class="col-sm-3">Jatuh Tempo</dt>
            <dd class="col-sm-9">{{ $loan->due_date?->format('d M Y') }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9"><span class="badge bg-{{ $loan->getStatusColor() }}">{{ ucfirst($loan->status) }}</span></dd>
            <dt class="col-sm-3">Catatan</dt>
            <dd class="col-sm-9">{{ $loan->notes ?: '-' }}</dd>
        </dl>

        @if($loan->status === 'pending')
            <div class="d-flex gap-2 mt-3">
                <form action="{{ route('petugas.loans.approve', $loan) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">ACC Pengajuan</button>
                </form>
                <form action="{{ route('petugas.loans.reject', $loan) }}" method="POST">
                    @csrf
                    <input type="hidden" name="rejection_reason" value="Ditolak oleh petugas">
                    <button type="submit" class="btn btn-outline-warning">Tolak Pengajuan</button>
                </form>
            </div>
        @elseif($loan->status === 'approved')
            <form action="{{ route('petugas.loans.mark-borrowed', $loan) }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-primary">Tandai Sudah Diambil</button>
            </form>
        @endif
    </div>
</div>
@endsection
