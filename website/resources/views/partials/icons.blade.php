{{-- The sidebar's layered-stack logo. The SVG switches its tile to the dark
     theme's blue under prefers-color-scheme; the .ico and the touch icon are
     fallbacks for browsers without SVG favicons. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
