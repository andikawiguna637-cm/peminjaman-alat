@extends('layouts.app')

@section('title', 'Edit Alat')
@section('page-title', 'Edit Alat')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.tools.update', $tool) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.tools.partials.form', ['tool' => $tool, 'categories' => $categories])
    </form>
</div></div>
@endsection
