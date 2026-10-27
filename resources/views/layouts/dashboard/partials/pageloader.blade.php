<div
    x-data="{ loading: false }"
    x-show.important="loading"
    x-transition
    @loading.window="loading = $event.detail.loading"
    class="toast-container position-fixed bottom-0 w-100 p-3 d-flex justify-content-center"
>
    <div role="status" aria-live="polite" aria-live="assertive" aria-atomic="true"
        class="toast show text-bg-light border-primary opacity-75"
        data-bs-autohide="false"
    >
        <div class="toast-body d-flex justify-content-center align-items-center">
            <div class="spinner-border text-primary me-3" role="status"></div>
            <span>{{ __('dashboard.spinner') }}</span>
        </div>
    </div>
</div>