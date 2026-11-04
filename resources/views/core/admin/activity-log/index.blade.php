@extends('layouts.dashboard')

@section('title', __('admin/logs.activity-logs.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogIndex::class)
@endsection
