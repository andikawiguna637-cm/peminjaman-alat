@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        @include('admin.categories.partials.form', ['category' => null])
    </form>
</div></div>
@endsection
