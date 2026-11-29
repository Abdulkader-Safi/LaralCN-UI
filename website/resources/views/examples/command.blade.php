@php
    // In a real app these come from the controller.
    $commands = [
        'Suggestions' => [
            ['label' => 'Calendar', 'value' => 'calendar'],
            ['label' => 'Search emoji', 'value' => 'emoji'],
            ['label' => 'Calculator', 'value' => 'calculator'],
        ],
        'Settings' => [
            ['label' => 'Profile', 'value' => 'profile', 'shortcut' => '⌘P'],
            ['label' => 'Billing', 'value' => 'billing', 'shortcut' => '⌘B'],
            ['label' => 'Settings', 'value' => 'settings', 'shortcut' => '⌘S'],
        ],
        'Pages' => [
            ['label' => 'Components', 'href' => '/components'],
        ],
    ];
@endphp

<div class="flex w-full flex-col items-center gap-3">
    <x-ui.command :groups="$commands" />
    <p class="text-sm text-muted-foreground" data-command-demo-output>
        Press ⌘K or click the button.</p>
</div>

<script>
    window.addEventListener('command-select', function(event) {
        document.querySelector('[data-command-demo-output]').textContent =
            'Selected: ' + event.detail.label + ' (' + event.detail.value + ')';
    });
</script>
