@extends('layouts.app')

@section('title', 'Tambah Alat')
@section('page-title', 'Tambah Alat')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.tools.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.tools.partials.form', ['tool' => null, 'categories' => $categories])
    </form>
</div></div>
@endsection
