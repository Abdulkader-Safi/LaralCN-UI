<div class="flex flex-wrap items-center justify-center gap-2">
    <x-ui.button variant="outline"
        onclick="window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'Saved', description: 'Your changes have been saved.' } }))">
        Default
    </x-ui.button>
    <x-ui.button variant="outline" onclick="toast.success('Profile updated')">Success</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.error('Payment failed', { description: 'Your card was declined.' })">Error</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.info('New version available', { description: 'Reload to update.' })">Info</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.warning('Storage almost full', { duration: 0 })">Warning (sticky)</x-ui.button>

    {{-- Loading, then the same id turns it into a success. --}}
    <x-ui.button variant="outline"
        onclick="const id = toast.loading('Uploading report.pdf'); setTimeout(() => toast.success('Uploaded', { id, description: 'report.pdf is ready.' }), 2000)">
        Promise
    </x-ui.button>

    {{-- The action fires a window event named 'undo-archive'. --}}
    <x-ui.button variant="outline"
        onclick="toast('Message archived', { action: { label: 'Undo', event: 'undo-archive' } })">
        Undo action
    </x-ui.button>

    <script>
        window.addEventListener('undo-archive', () => toast.info('Message restored'));
    </script>

    <x-ui.toast />
</div>
