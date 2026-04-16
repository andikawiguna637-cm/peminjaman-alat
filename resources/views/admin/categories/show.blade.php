@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $category->name }}</dd>
            <dt class="col-sm-3">Kode</dt>
            <dd class="col-sm-9">{{ $category->code }}</dd>
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $category->description ?: '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
