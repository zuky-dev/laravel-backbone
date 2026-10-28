@extends('layouts.dashboard')

@section('title', __('dashboard.navbar.profile'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\User\UserProfileCard::class)
@endsection
