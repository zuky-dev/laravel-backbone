<div>
    <label class="form-label">{{ $title }}</label>

    <select
        class="form-select form-select-sm"
        multiple
        x-model="filter['{{ $key }}'].value"
    >
        <option value="">NOTHING</option>
        @foreach ($mapping as $value => $name)
            <option value="{{ $value }}">{{ $name }}</option>
        @endforeach
    </select>
</div>
