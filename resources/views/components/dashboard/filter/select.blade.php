<div>
    <label class="form-label">{{ $title }}</label>

    <select
        class="form-select form-select-sm"
        x-model="filter['{{ $key }}'].value[0]"
    >
        <option value="">NOTHING</option>
        @foreach ($mapping as $value => $name)
            <option value="{{ $value }}">{{ $name }}</option>
        @endforeach
    </select>
</div>
