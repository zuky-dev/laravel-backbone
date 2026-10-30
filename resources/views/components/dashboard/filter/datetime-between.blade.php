<div>
    <label class="form-label">{{ $title }}</label>
    <div class="input-group input-group-sm">
        <input
            type="text"
            x-model="filter['{{ $key }}'].value[0]"
            class="form-control flatpickr-datetime"
        >
        <span class="input-group-text">-</span>
        <input
            type="text"
            x-model="filter['{{ $key }}'].value[1]"
            class="form-control flatpickr-datetime"
        >
        <input
            type="hidden"
            x-model="filter['{{ $key }}'].clause"
        >
    </div>
</div>
