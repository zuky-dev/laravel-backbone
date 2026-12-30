<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta
        http-equiv="X-UA-Compatible"
        content="ie=edge"
    >
    <link
        rel="icon"
        type="image/x-icon"
        href="{{ Vite::asset('resources/images/favicon.png') }}"
    >
    <title>
        @hasSection('title')
            @yield('title') | {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>
    @vite(['resources/sass/dashboard/app.scss', 'resources/js/dashboard/app.js'])
    @livewireStyles
    @stack('scripts')
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >
</head>

<body>
    <div class="wrapper">
        @include('layouts.dashboard.partials.sidebar')

        <div class="main">
            @include('layouts.dashboard.partials.navbar')

            <main class="content">
                <div class="container-fluid row p-0">
                    <div class="col-12">
                        @include('flash::message')
                    </div>
                    @yield('content')
                </div>
            </main>

            @include('layouts.dashboard.partials.footer')
        </div>

        @include('layouts.dashboard.partials.pageloader')
        @livewire(\App\Core\Livewire\Admin\Dashboard\ModalContainer::class)
    </div>
    @php
        // \Log::info('info');
        // \Log::debug('debug');
        // \Log::warning('warning');
        // \Log::alert('alert');
        // \Log::error('error');
        // \Log::critical('critical');
    @endphp
    @livewireScriptConfig
    @stack('alpine')
</body>

</html>
