@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Generate Reports')

@section('content')
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">Laporan Data</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('petugas.reports.tools') }}" class="btn btn-outline-primary">Download Laporan Alat</a>
                <a href="{{ route('petugas.reports.loans') }}" class="btn btn-outline-primary">Download Laporan Peminjaman</a>
                <a href="{{ route('petugas.reports.returns') }}" class="btn btn-outline-primary">Download Laporan Pengembalian</a>
                <a href="{{ route('petugas.reports.activities') }}" class="btn btn-outline-primary">Download Laporan Aktivitas</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">Catatan</div>
            <div class="card-body">
                <p class="mb-0 text-muted">Gunakan halaman ini untuk mengunduh laporan PDF berdasarkan data yang sudah tersimpan di sistem.</p>
            </div>
        </div>
    </div>
</div>
@endsection
