@extends('layouts.app')

@section('title', 'Pending Loans')
@section('page-title', 'Peminjaman Pending')

@section('content')
@include('petugas.loans.partials.table', ['loans' => $loans, 'showActions' => true])
@endsection
