@extends('layouts.app')

@section('title', 'All Loans')
@section('page-title', 'Semua Peminjaman')

@section('content')
@include('petugas.loans.partials.table', ['loans' => $loans, 'showActions' => true])
@endsection
