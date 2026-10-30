<div class="d-inline">
    @if (false)
        <img
            src="..."
            class="rounded align-middle"
        >
    @else
        <i class="bi bi-person-fill align-middle"></i>
    @endif
    <span class="text-dark">
        {{ auth()->user()->displayName }}
    </span>
</div>
