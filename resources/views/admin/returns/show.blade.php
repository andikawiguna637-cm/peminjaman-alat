@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Peminjam</dt>
            <dd class="col-sm-9">{{ $return->loan?->user?->name }}</dd>
            <dt class="col-sm-3">Alat</dt>
            <dd class="col-sm-9">{{ $return->loan?->tool?->name }}</dd>
            <dt class="col-sm-3">Tanggal Kembali</dt>
            <dd class="col-sm-9">{{ $return->return_date?->format('d M Y') }}</dd>
            <dt class="col-sm-3">Kondisi</dt>
            <dd class="col-sm-9 text-uppercase">{{ $return->condition }}</dd>
            <dt class="col-sm-3">Denda</dt>
            <dd class="col-sm-9">Rp {{ number_format((float) $return->fine_amount, 0, ',', '.') }}</dd>
            <dt class="col-sm-3">Status Denda</dt>
            <dd class="col-sm-9">{{ $return->fine_paid ? 'Lunas' : 'Belum Lunas' }}</dd>
            <dt class="col-sm-3">Catatan</dt>
            <dd class="col-sm-9">{{ $return->notes ?: '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
