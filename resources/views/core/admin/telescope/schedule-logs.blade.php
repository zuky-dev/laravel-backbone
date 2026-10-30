@extends('layouts.dashboard')

@section('title', __('navigation.admin.dropdown.schedule-logs'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Logs\ScheduleLogIndex::class)
@endsection
