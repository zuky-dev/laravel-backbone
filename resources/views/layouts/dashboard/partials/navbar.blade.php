<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">
                <a
                    class="nav-icon dropdown-toggle d-inline-block d-sm-none"
                    href="#"
                    data-bs-toggle="dropdown"
                >
                    <i class="bi bi-gear align-middle"></i>
                </a>

                <a
                    class="nav-link dropdown-toggle d-none d-sm-inline-block"
                    href="#"
                    data-bs-toggle="dropdown"
                >
                    @livewire(\App\Core\Livewire\Navbar\UserDisplay::class)
                </a>

                <div class="dropdown-menu dropdown-menu-end">
                    {{-- <a
                        class="dropdown-item"
                        href="{{ route('admin.user.profile') }}"
                        wire:navigate
                    >
                        <i class="bi bi-person-gear me-1 align-middle"></i>
                        <span>{{ __('dashboard.navbar.profile') }}</span>
                    </a> --}}
                    <div class="dropdown-divider"></div>
                    @livewire(\App\Auth\Livewire\Logout::class)
                </div>
            </li>
        </ul>
    </div>
</nav>
