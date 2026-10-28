<div>
    @if (session()->has('register'))
        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >
            {{ session('register') }}
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
        </div>
    @endif
    <form wire:submit.prevent="register">
        <x-dashboard.form.input
            id="regName"
            :label="__('auth.form.account')"
            wire="account"
        />
        <x-dashboard.form.input
            id="regEmail"
            :label="__('auth.form.email')"
            wire="email"
        />
        <x-dashboard.form.input
            id="regPassword"
            type="password"
            :label="__('auth.form.password')"
            wire="password"
            wireOption="live"
        />
        <x-dashboard.form.input
            id="regPasswordConfirm"
            type="password"
            :label="__('auth.form.passwordConfirm')"
            wire="passwordConfirm"
            wireOption="live"
        />
        <div class="d-grid mt-5">
            <button
                type="submit"
                class="btn btn-lg btn-primary"
            >
                {{ __('auth.form.registerButton') }}
            </button>
        </div>
    </form>
</div>
