@php
    $classes ??= ' modal-dialog-centered modal-lg';
@endphp

<div
    id="modal-container-modal-{{ $index }}"
    class="modal fade"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    tabindex="-1"
>
    <div class="modal-dialog {{ $classes }}">
        <div class="modal-content p-1">
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <h3 class="modal-title">{{ $title }}</h3>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                        wire:click="close"
                    ></button>
                </div>
                {!! $slot !!}
            </div>
        </div>
    </div>
</div>
