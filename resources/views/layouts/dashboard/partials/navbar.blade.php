<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle bi bi-gear"></i>
                </a>

                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    <livewire:dashboard.navbar.user/>
                </a>

                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('admin.user.profile') }}" wire:navigate>
                        <i class="align-middle me-1 bi bi-person-gear"></i>
                        <span>{{ __('dashboard.navbar.profile') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <livewire:auth.logout/>
                </div>
            </li>
        </ul>
    </div>
</nav>
