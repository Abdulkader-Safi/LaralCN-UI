@php
    $commands = [
        'Pages' => [
            ['label' => 'Profile', 'href' => '/profile', 'shortcut' => '⌘P'],
            ['label' => 'Billing', 'href' => '/billing'],
        ],
        'Actions' => [
            ['label' => 'New invoice', 'value' => 'new-invoice'],
            ['label' => 'Log out', 'value' => 'logout'],
        ],
    ];
@endphp

<x-ui.command :groups="$commands" />

{{-- Your own trigger, a different shortcut (empty disables it) --}}
<x-ui.command :groups="$commands" shortcut="j">
    <x-slot:trigger>
        <x-ui.button variant="outline">Open palette</x-ui.button>
    </x-slot:trigger>
</x-ui.command>

<script>
    // Items with a value dispatch command-select; it bubbles to window.
    window.addEventListener('command-select', (event) => {
        const { value, label } = event.detail;
        if (value === 'new-invoice') location.href = '/invoices/create';
    });
</script>

{{-- Livewire: listen with Alpine and call the component,
     e.g. x-on:command-select.window="$wire.run($event.detail.value)"
     on any element, or in a script block:
     window.addEventListener('command-select', e => $wire.run(e.detail.value)) --}}
