<div>
    @foreach ($modals as $modal)
        {{-- @livewire($modal['component'], array_merge($modal['params'], ['index' => $modal['index']]), $modal['index']) --}}
        @livewire($modal['component'], array_merge($modal['params'], ['index' => $modal['index']]))
    @endforeach
</div>
