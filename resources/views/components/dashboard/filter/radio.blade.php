<div>
    <label class="form-label">{{ $title }}</label>

    <div class="form-check">
        <input class="form-check-input" type="radio" x-model="filter['{{ $key }}'].value[0]" value="">
        <label class="form-check-label">
            NOTHING
        </label>
    </div>
    @foreach ($mapping as $value => $name)
        <div class="form-check">
            <input class="form-check-input" type="radio" x-model="filter['{{ $key }}'].value[0]" value="{{$value}}">
            <label class="form-check-label">
                {{ $name }}
            </label>
        </div>
    @endforeach
</div>