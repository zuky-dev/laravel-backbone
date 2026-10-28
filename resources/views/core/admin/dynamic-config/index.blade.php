@extends('layouts.dashboard')

@section('title', __('admin/developer.dynamic-config.index.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\DynamicConfig\DynamicConfigIndex::class)
@endsection
