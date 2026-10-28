@extends('layouts.dashboard')

@section('title', __('admin/developer.env.show.title'))

@section('content')
    @livewire(\App\Core\Livewire\Admin\Env\EnvShow::class)
@endsection
