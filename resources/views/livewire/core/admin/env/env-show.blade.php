<div>
    <div class="card">
        <div class="card-body">
            <h1>{{ __('admin/developer.env.show.title') }}</h1>
            @switch(true)
                @case($lockedOut)
                    <div>
                        <div class="fs-3 text-danger fw-bold">
                            {{ __('admin/developer.env.show.locked-out') }}
                        </div>
                        <div>
                            <span>
                                {{ __('admin/developer.env.show.locked-out-till') }}
                            </span>
                            <x-dashboard.general.timer
                                format="hh:mm:ss"
                                :to="$lockedOutUntilTimestamp"
                                :on-expire="'() => $wire.dispatch(\'resetEnvViewer\')'"
                            />
                        </div>
                    </div>
                @break

                @case($unlocked)
                    <div class="d-flex justify-content-end fs-3 mb-3">
                        <span>{{ __('admin/developer.env.show.unlock-till-text') }}</span>
                        <span>&nbsp;</span>
                        <strong class="text-danger">
                            <x-dashboard.general.timer
                                format="mm:ss"
                                :to="$expiresAtTimestamp"
                                :on-expire="'() => $wire.dispatch(\'resetEnvViewer\')'"
                            />
                        </strong>
                    </div>
                    <div class="font-monospace">
                        @php
                            $env = \App\Core\Services\EnvService::getEnv();
                        @endphp
                        @foreach ($env as $key => $value)
                            {{ $key }}="{{ $value }}"<br>
                        @endforeach
                    </div>
                @break

                @default
                    <form wire:submit="unlockAttempt()">
                        <x-dashboard.form.input
                            id="password"
                            label="{{ __('auth.form.password') }}"
                            type="password"
                            :attr="[
                                'wire:model' => 'password',
                            ]"
                        />
                        <button
                            type="submit"
                            class="btn btn-success"
                        >
                            {{ __('admin/developer.env.show.unlock') }}
                        </button>
                    </form>
            @endswitch
        </div>
    </div>
</div>
