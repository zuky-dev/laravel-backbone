@extends('layouts.dashboard')

@section('title', __('admin/user.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'modelClass' => \App\Core\Models\User::class,
    ])
@endsection
