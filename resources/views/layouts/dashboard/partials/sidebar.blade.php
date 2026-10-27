{{-- @persist('sidebar') --}}
    <nav id="sidebar" class="sidebar js-sidebar">
        <div class="sidebar-content js-simplebar">
            <a
                class="sidebar-brand d-flex justify-content-center align-items-center"
                href="{{ route('admin.home') }}"
                wire:navigate
            >
                <img
                    alt="Logo"
                    height="24" class="me-2"
                    src="{{ Vite::asset('resources/images/logo.png') }}"
                >
                <span>
                    {{ config('app.name') }}
                </span>
            </a>

            <x-sidebar.sidebar/>
        </div>
    </nav>
{{-- @endpersist --}}
