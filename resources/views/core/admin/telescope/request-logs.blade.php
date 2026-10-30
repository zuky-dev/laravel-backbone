@extends('layouts.dashboard')

@section('title', __('admin/logs.access-logs.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\RequestLogIndex::class)
@endsection
