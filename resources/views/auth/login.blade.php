@extends('layouts.auth')

@section('title', __('auth.form.login'))

@section('content')
    @livewire(\App\Core\Livewire\Auth\Login::class)
@endsection
