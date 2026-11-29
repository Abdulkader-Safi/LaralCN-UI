{{-- Social preview tags, shared by every page with its own <head>.
     asset() rather than url(): url() gains the /ar prefix on Arabic pages and
     would point at a file that does not exist. Bump ?v= when the image changes,
     so crawlers that cache by URL fetch the new one. --}}
@php
    $ogImage = asset('og-image.png') . '?v=2';
    $ogLocale = app()->getLocale() === 'ar' ? 'ar_AR' : 'en_US';
@endphp
<meta property="og:type" content="website">
<meta property="og:site_name" content="LaralCN-UI">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ __('Plate II: the 41 LaralCN-UI components drawn as numbered specimens.') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
