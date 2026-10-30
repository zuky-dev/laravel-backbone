@extends('layouts.dashboard')

@section('title', __('navigation.admin.dropdown.exceptions'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\ExceptionLogIndex::class)
@endsection
