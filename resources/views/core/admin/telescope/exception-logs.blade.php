@extends('layouts.dashboard')

@section('title', __('navigation.admin.dropdown.exceptions'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\ExceptionLogIndex::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'logName' => \App\Core\Constants\Admin\Logs\ActivityLogConstants::LOG_AUDIT_LOG_NAME,
        'modelClass' => \App\Core\Models\Logs\ExceptionLog::class,
    ])
@endsection
