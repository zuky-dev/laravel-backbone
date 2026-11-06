@php
    // $subject_type;
    // $attribute_changes;
    // $event;

    $changes = [];

    if (
        !is_null($attribute_changes) &&
        $attribute_changes->isNotEmpty() &&
        !in_array($event, \App\Core\Constants\Admin\Logs\ActivityLogConstants::IGNORE_CHANGES_DISPLAY_ON_EVENTS)
    ) {
        if (isset($attribute_changes['old'])) {
            foreach ($attribute_changes['old'] as $key => $value) {
                $changes[$key] = [
                    'from' => $value,
                    'to' => $attribute_changes['attributes'][$key] ?? null,
                ];
            }
        } elseif (isset($attribute_changes['attributes'])) {
            foreach ($attribute_changes['attributes'] as $key => $value) {
                $changes[$key] = [
                    'from' => $attribute_changes['old'][$key] ?? null,
                    'to' => $value,
                ];
            }
        }
    }

    $collapseId = 'collapseAttributeChanges-' . $id;
@endphp

@if (!empty($changes))
    <div class="d-block">
        <button
            class="btn btn-primary"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#{{ $collapseId }}"
            aria-expanded="false"
            aria-controls="collapseExample"
        >
            <i class="bi bi-eye"></i>
        </button>
        <div
            class="collapse"
            id="{{ $collapseId }}"
        >
            <ul class="list-group list-group-flush">
                @foreach ($changes as $key => $value)
                    <li class="list-group-item">
                        {{ __('admin/activity-log.models.' . $subject_type . '.values.' . $key) }}:
                        {!! \App\Core\Helpers\StrHelper::htmlParseValue($value['from']) !!} →
                        {!! \App\Core\Helpers\StrHelper::htmlParseValue($value['to']) !!}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
