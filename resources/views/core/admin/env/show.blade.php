@extends('layouts.dashboard')

@section('title', __('admin/developer.env.show.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Env\EnvShow::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'logName' => \App\Core\Constants\Admin\Logs\ActivityLogConstants::LOG_AUDIT_LOG_NAME,
        'logEvent' => \App\Core\Constants\Admin\Logs\ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT,
    ])
@endsection
