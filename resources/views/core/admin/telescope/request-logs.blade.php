@extends('layouts.dashboard')

@section('title', __('admin/logs.access-logs.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\RequestLogIndex::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'logName' => \App\Core\Constants\Admin\Logs\ActivityLogConstants::LOG_AUDIT_LOG_NAME,
        'modelClass' => \App\Core\Models\Logs\RequestLog::class,
    ])
@endsection
