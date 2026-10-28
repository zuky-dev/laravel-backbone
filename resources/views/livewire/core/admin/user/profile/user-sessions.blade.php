<div class="card">
    <div class="card-body">
        <h1 class="card-title">{{ __('admin/user.profile.sessions.title') }}</h1>
        <table class="table-hover table-responsive table">
            <tbody>
                @foreach ($sessions as $session)
                    <tr>
                        <td>
                            <i class="fs-4 bi-{{ $session->device['icons']['system'] }}"></i>
                            <i class="fs-4 bi-{{ $session->device['icons']['device'] }}"></i>
                            <i class="fs-4 bi-{{ $session->device['icons']['browser'] }}"></i>
                        </td>
                        <td>{{ $session->ip_address }}</td>
                        <td>{{ $session->last_active }}</td>
                        <td>
                            @if ($session->is_current_device)
                                <span class="badge text-bg-success">
                                    <i class="fs-4 bi-activity"></i>
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if (!$showForm)
            <div class="d-flex justify-content-end">
                <button
                    type="button"
                    class="btn btn-danger"
                    wire:click="showPassword(true)"
                >
                    {{ __('admin/user.profile.sessions.form.show') }}
                </button>
            </div>
        @else
            <form wire:submit.prevent="logoutSessions">
                <x-dashboard.form.input
                    id="passwordSessions"
                    type="password"
                    :label="__('auth.form.password')"
                    wire="password"
                />
                <div class="d-flex justify-content-end">
                    <div class="btn-group">
                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            {{ __('admin/user.profile.sessions.form.confirm') }}
                        </button>
                        <button
                            type="button"
                            class="btn btn-success"
                            wire:click="showPassword(false)"
                        >
                            {{ __('dashboard.forms.back') }}
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
