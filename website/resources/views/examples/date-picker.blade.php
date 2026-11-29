@php
    // In a real app these come from the controller.
    $dueAt = now()->addDays(3)->format('Y-m-d');
    $earliest = now()->format('Y-m-d');
@endphp

<form class="grid w-full max-w-xs gap-6" onsubmit="event.preventDefault()">
    <div class="grid gap-2">
        <x-ui.label for="due_at">Due date</x-ui.label>
        <x-ui.date-picker id="due_at" name="due_at" :value="$dueAt" />
    </div>

    <div class="grid gap-2">
        <x-ui.label for="stay">Stay</x-ui.label>
        <x-ui.date-picker id="stay" name="stay" mode="range" :min="$earliest"
            placeholder="Check-in and check-out"
            onchange="this.closest('form').querySelector('output').value = this.value" />
        <p class="text-sm text-muted-foreground">
            Submitted value: <output class="font-mono">none yet</output>
        </p>
    </div>
</form>
