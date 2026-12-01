<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
    dir="{{ config('docs.locales.' . app()->getLocale() . '.dir', 'ltr') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — LaralCN-UI Blocks</title>
    <meta name="description"
        content="{{ $title }} block built from LaralCN-UI components.">
    @include('partials.og', ['ogTitle' => $title . ', LaralCN-UI Blocks', 'ogDescription' => $title . ' block built from LaralCN-UI components.'])
    @include('partials.icons')
    @include('partials.prefs')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-foreground antialiased">
    {!! Illuminate\Support\Facades\Blade::render($source) !!}
</body>

</html>
