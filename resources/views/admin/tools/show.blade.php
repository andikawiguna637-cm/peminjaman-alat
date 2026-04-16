@extends('layouts.app')

@section('title', 'Detail Alat')
@section('page-title', 'Detail Alat')

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $tool->name }}</dd>
            <dt class="col-sm-3">Kode</dt>
            <dd class="col-sm-9">{{ $tool->code }}</dd>
            <dt class="col-sm-3">Kategori</dt>
            <dd class="col-sm-9">{{ $tool->category?->name }}</dd>
            <dt class="col-sm-3">Stok</dt>
            <dd class="col-sm-9">{{ $tool->stock }}</dd>
            <dt class="col-sm-3">Tersedia</dt>
            <dd class="col-sm-9">{{ $tool->available }}</dd>
            <dt class="col-sm-3">Kondisi</dt>
            <dd class="col-sm-9 text-uppercase">{{ $tool->condition }}</dd>
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $tool->description ?: '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
