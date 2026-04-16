@extends('layouts.app')

@section('title', 'Overdue Loans')
@section('page-title', 'Peminjaman Terlambat')

@section('content')
@include('petugas.loans.partials.table', ['loans' => $loans, 'showActions' => false])
@endsection
