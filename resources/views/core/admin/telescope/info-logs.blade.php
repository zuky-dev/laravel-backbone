@extends('layouts.dashboard')

@section('title', __('navigation.admin.dropdown.info-logs'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\InfoLogIndex::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'logName' => \App\Core\Constants\Admin\Logs\ActivityLogConstants::LOG_AUDIT_LOG_NAME,
        'modelClass' => \App\Core\Models\Logs\InfoLog::class,
    ])
@endsection
