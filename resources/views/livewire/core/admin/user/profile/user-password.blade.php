<div class="card">
    <div class="card-body">
        <h1 class="card-title">{{ __('admin/user.profile.passwords.title') }}</h1>
        <form wire:submit.prevent="changePassword">
            <x-dashboard.form.input
                id="passwordChangeOld"
                type="password"
                :label="__('admin/user.profile.passwords.form.old')"
                wire="passwordOld"
            />
            <hr>
            <x-dashboard.form.input
                id="passwordChangeNew"
                type="password"
                :label="__('admin/user.profile.passwords.form.new')"
                wire="password"
                wireOption="live"
            />
            <x-dashboard.form.input
                id="passwordChangeNewConfirm"
                type="password"
                :label="__('admin/user.profile.passwords.form.newConfirm')"
                wire="passwordConfirm"
                wireOption="live"
            />
            <div class="d-flex justify-content-end">
                <button
                    type="submit"
                    class="btn btn-success"
                >
                    {{ __('admin/user.profile.passwords.form.confirm') }}
                </button>
            </div>
        </form>
    </div>
</div>
