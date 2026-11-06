@extends('layouts.dashboard')

@section('title', __('admin/developer.dynamic-config.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\DynamicConfig\DynamicConfigIndex::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'modelClass' => \App\Core\Models\DynamicConfig::class,
    ])
@endsection
