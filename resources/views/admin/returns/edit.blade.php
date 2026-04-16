@extends('layouts.app')

@section('title', 'Edit Pengembalian')
@section('page-title', 'Edit Pengembalian')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.returns.update', $return) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.returns.partials.form', ['return' => $return, 'loans' => collect()])
    </form>
</div></div>
@endsection
