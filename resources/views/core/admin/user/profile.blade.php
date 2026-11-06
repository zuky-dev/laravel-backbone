@extends('layouts.dashboard')

@section('title', __('dashboard.navbar.profile'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\User\UserProfileCard::class)
    @livewire(\App\Core\Livewire\Admin\Logs\ActivityLogGlance::class, [
        'modelClass' => \App\Core\Models\User::class,
        'modelId' => \Auth::user()->id,
    ])
@endsection
