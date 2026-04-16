@extends('layouts.app')

@section('title', 'Detail Log')
@section('page-title', 'Detail Log Aktivitas')

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">User</dt>
            <dd class="col-sm-9">{{ $activityLog->user?->name ?: 'System' }}</dd>
            <dt class="col-sm-3">Aksi</dt>
            <dd class="col-sm-9">{{ $activityLog->action }}</dd>
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $activityLog->description ?: '-' }}</dd>
            <dt class="col-sm-3">Model</dt>
            <dd class="col-sm-9">{{ $activityLog->model_type ?: '-' }} {{ $activityLog->model_id ? '#' . $activityLog->model_id : '' }}</dd>
            <dt class="col-sm-3">IP Address</dt>
            <dd class="col-sm-9">{{ $activityLog->ip_address ?: '-' }}</dd>
            <dt class="col-sm-3">User Agent</dt>
            <dd class="col-sm-9">{{ $activityLog->user_agent ?: '-' }}</dd>
            <dt class="col-sm-3">Data Lama</dt>
            <dd class="col-sm-9"><pre class="mb-0">{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre></dd>
            <dt class="col-sm-3">Data Baru</dt>
            <dd class="col-sm-9"><pre class="mb-0">{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre></dd>
        </dl>
    </div>
</div>
@endsection
