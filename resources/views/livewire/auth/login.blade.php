<div>
    <div class="d-flex justify-content-center mb-5">
        <img
            alt="Logo"
            style="height:100px"
            class="img-fluid"
            src="{{ Vite::asset('resources/images/logo.png') }}"
        >
    </div>
    <div
        class="nav nav-pills nav-fill"
        role="tablist"
    >
        <div
            class="btn-group btn-group-lg w-100 mb-4"
            role="group"
        >
            <button
                type="button"
                class="btn btn-outline-secondary active fs-3"
                data-bs-toggle="tab"
                data-bs-target="#login-tab-pane"
                role="tab"
                wire:ignore
            >
                {{ __('auth.form.login') }}
            </button>
            @if ($showRegister)
                <button
                    type="button"
                    class="btn btn-outline-secondary fs-3"
                    data-bs-toggle="tab"
                    data-bs-target="#register-tab-pane"
                    role="tab"
                    wire:ignore
                >
                    {{ __('auth.form.register') }}
                </button>
            @endif
        </div>
    </div>
    <div class="tab-content">
        <div
            class="tab-pane fade show active"
            id="login-tab-pane"
            role="tabpanel"
            wire:ignore.self
        >
            @error('login')
                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >
                    {{ $message }}
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>
                </div>
            @enderror
            <form wire:submit.prevent="login">
                <x-dashboard.form.input
                    id="email"
                    :label="__('auth.form.email')"
                    wire="email"
                />
                <x-dashboard.form.input
                    id="password"
                    type="password"
                    :label="__('auth.form.password')"
                    wire="password"
                />
                <x-dashboard.form.check
                    id="remember"
                    :boxes="[
                        __('auth.form.remember') => true,
                    ]"
                    wire="remember"
                />
                <div class="d-grid mt-5">
                    <button
                        type="submit"
                        class="btn btn-lg btn-primary"
                    >{{ __('auth.form.loginButton') }}</button>
                </div>
            </form>
        </div>
        @if ($showRegister)
            <div
                class="tab-pane fade"
                id="register-tab-pane"
                role="tabpanel"
                wire:ignore.self
            >
                @livewire(\App\Auth\Livewire\Register::class)
            </div>
        @endif
    </div>
</div>
