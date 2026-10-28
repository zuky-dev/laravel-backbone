<div class="row">
    <div class="col-12 col-lg-6 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-body d-flex flex-column justify-content-start">
                <div class="d-flex justify-content-center">
                    @if (false)
                        <img
                            src="..."
                            class="rounded"
                            alt="..."
                        >
                    @else
                        <i
                            class="bi bi-person-fill align-middle"
                            style="font-size:150px;"
                        ></i>
                    @endif
                </div>
                @if (!$showForm)
                    <div class="d-flex justify-content-center align-items-center">
                        @if ($user->getRoleNames()[0] != \App\Auth\Constants\AuthConstants::ROLE_USER)
                            <span class="badge text-bg-info me-2">
                                {{ __('auth.roles.' . $user->getRoleNames()[0]) }}
                            </span>
                        @endif
                        <span>{{ $user->displayName }}</span>
                        <button
                            type="button"
                            class="btn btn-sm ms-2"
                            wire:click="showEdit(true)"
                        >
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </div>
                @else
                    <form wire:submit.prevent="updateProfile">
                        <div class="row">
                            <div class="col-6">
                                <x-dashboard.form.input
                                    id="titleBefore"
                                    :label="__('admin/user.profile.titleBefore')"
                                    wire="titleBefore"
                                />
                            </div>
                            <div class="col-6">
                                <x-dashboard.form.input
                                    id="titleAfter"
                                    :label="__('admin/user.profile.titleAfter')"
                                    wire="titleAfter"
                                />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <x-dashboard.form.input
                                    id="firstName"
                                    :label="__('admin/user.profile.firstName')"
                                    wire="firstName"
                                />
                            </div>
                            <div class="col-6">
                                <x-dashboard.form.input
                                    id="lastName"
                                    :label="__('admin/user.profile.lastName')"
                                    wire="lastName"
                                />
                            </div>
                        </div>
                        <x-dashboard.form.input
                            id="email"
                            :label="__('auth.form.email')"
                            wire="email"
                            wireOption="change"
                        />
                        @if ($showPassword)
                            <hr>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span>{{ __('admin/user.profile.alerts.emailPassword') }}</span>
                            </div>
                            <x-dashboard.form.input
                                id="passwordProfile"
                                type="password"
                                :label="__('auth.form.password')"
                                wire="password"
                            />
                        @endif
                        <div class="flex-fill d-flex justify-content-end">
                            <div class="d-flex align-items-end">
                                <div class="btn-group">
                                    <button
                                        type="submit"
                                        class="btn btn-success"
                                    >
                                        {{ __('dashboard.forms.save') }}
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-danger"
                                        wire:click="showEdit(false)"
                                    >
                                        {{ __('dashboard.forms.back') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="row">
            <div class="col-12">
                @livewire(\App\Core\Livewire\Admin\User\Profile\UserSessions::class)
            </div>
            <div class="col-12">
                @livewire(\App\Core\Livewire\Admin\User\Profile\UserPassword::class)
            </div>
        </div>
    </div>
</div>
