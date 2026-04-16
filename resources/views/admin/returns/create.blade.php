@extends('layouts.app')

@section('title', 'Tambah Pengembalian')
@section('page-title', 'Proses Pengembalian')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.returns.store') }}" method="POST">
        @csrf
        @include('admin.returns.partials.form', ['return' => null, 'loans' => $loans])
    </form>
</div></div>
@endsection
