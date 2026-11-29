<x-ui.date-picker name="due_at" placeholder="Pick a date" />

{{-- Initial value, limits, Monday as the first day of the week --}}
<x-ui.date-picker name="due_at" value="2026-12-01" min="2026-11-01"
    max="2027-01-31" week-starts-on="1" />

{{-- Range: submits one value, "2026-12-01,2026-12-07" --}}
<x-ui.date-picker name="stay" mode="range" />

{{-- wire:model and x-model go to the hidden input --}}
<x-ui.date-picker wire:model="dueAt" />

<script>
    document.querySelector('[name="due_at"]').addEventListener('change', (event) => {
        console.log(event.target.value); // "2026-12-01"
    });
</script>
