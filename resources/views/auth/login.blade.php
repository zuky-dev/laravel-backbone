@extends('layouts.auth')

@section('title', __('auth.form.login'))

@section('content')
    @livewire(\App\Auth\Livewire\Login::class)
@endsection
