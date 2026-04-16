@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('page-actions')
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Edit User</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $user->name }}</dd>
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>
            <dt class="col-sm-3">Role</dt>
            <dd class="col-sm-9 text-uppercase">{{ $user->role }}</dd>
            <dt class="col-sm-3">Telepon</dt>
            <dd class="col-sm-9">{{ $user->phone ?: '-' }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $user->address ?: '-' }}</dd>
            <dt class="col-sm-3">Dibuat</dt>
            <dd class="col-sm-9">{{ $user->created_at?->format('d M Y H:i') }}</dd>
        </dl>
    </div>
</div>
@endsection
