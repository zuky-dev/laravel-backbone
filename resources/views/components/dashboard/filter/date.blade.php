@php
    $clauseText = '';

    if ($clause != \App\Core\Constants\Model\FilterConstants::TYPE_EQUALS) {
        $clauseText = __('datatable/filter.clause.' . $clause);
    }
@endphp

<div>
    <label class="form-label">{{ $title }} {{ $clauseText }}</label>
    <div class="input-group input-group-sm">
        <input
            type="text"
            x-model="filter['{{ $key }}'].value[0]"
            class="form-control flatpickr-date"
        >
        <input
            type="hidden"
            x-model="filter['{{ $key }}'].clause"
        >
    </div>
</div>
