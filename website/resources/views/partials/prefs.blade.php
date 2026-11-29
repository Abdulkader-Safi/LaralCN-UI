{{-- Runs before first paint, so a saved theme never flashes. Block preview
     iframes include this too, so they follow the same choice. Direction comes
     from the language in the URL, not from here. --}}
<script>
    (function() {
        var root = document.documentElement;
        try {
            if (localStorage.getItem('theme') === 'dark') root.classList.add('dark');
        } catch (e) {
            // Storage blocked (private mode, sandboxed frame): use the defaults.
        }
    })();
</script>
