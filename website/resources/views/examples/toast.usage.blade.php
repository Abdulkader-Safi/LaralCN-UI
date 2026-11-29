{{-- One region per page, near </body>. position: bottom-right (default),
     bottom-left, bottom-center, top-right, top-left or top-center.
     max: how many show at once (default 3); the rest wait in a queue. --}}
<x-ui.toast position="top-center" :max="3" close-label="Close" />

{{-- Show one by dispatching the event. Every field but title is optional. --}}
<x-ui.button
    onclick="window.dispatchEvent(new CustomEvent('toast', { detail: {
        title: 'Saved',
        description: 'Your changes have been saved.',
        variant: 'success', // default | success | error | info | warning | loading
        duration: 4000,     // 0 or Infinity stays until dismissed
    } }))">
    Save
</x-ui.button>

<script>
    // Same id updates the toast in place and restarts its timer.
    window.dispatchEvent(new CustomEvent('toast', { detail: { id: 'export', title: 'Exporting…', variant: 'loading' } }));
    fetch('/export').then(() => window.dispatchEvent(new CustomEvent('toast', {
        detail: { id: 'export', title: 'Export ready', variant: 'success', action: { label: 'Download', href: '/exports/latest' } },
    })));

    // An action button fires a window event with the toast's detail, then closes it.
    window.dispatchEvent(new CustomEvent('toast', { detail: {
        title: 'Message archived', action: { label: 'Undo', event: 'undo-archive' },
    } }));
    window.addEventListener('undo-archive', (event) => restore(event.detail));

    // Optional helpers do the same and return the id.
    const id = toast.loading('Uploading…');
    toast.success('Uploaded', { id });
    toast.error('Upload failed', { description: 'Try again.' });
    toast.dismiss(id); // no id dismisses all
</script>

{{-- From a controller: flash it, then dispatch it from the layout.

    return back()->with('toast', ['title' => 'Saved', 'variant' => 'success']);
--}}
@if (session('toast'))
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('toast', { detail: @json(session('toast')) }));
        });
    </script>
@endif
