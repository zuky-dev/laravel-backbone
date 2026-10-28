<x-dashboard.form.input
    :id="$id"
    :label="$label"
    :wire="$wire ?? null"
    :wireOption="$wireOption ?? null"
    :attr="array_merge($attr ?? [], [
        'x-init' => '$dispatch(\'reinitFlatpickr\')',
    ])"
    :value="$value ?? null"
    :inputClasses="($inputClasses ?? '') . ' flatpickr-datetime'"
/>
