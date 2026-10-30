@extends('layouts.dashboard')

@section('title', __('navigation.admin.dropdown.info-logs'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\InfoLogIndex::class)
@endsection
