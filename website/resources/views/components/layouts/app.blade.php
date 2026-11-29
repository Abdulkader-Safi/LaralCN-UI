<!DOCTYPE html>
@php
    $locales = config('docs.locales');
    $locale = app()->getLocale();
    $tagline = __('A shadcn-style copy-and-own Blade component system for Laravel.');
@endphp
<html lang="{{ $locale }}" dir="{{ $locales[$locale]['dir'] ?? 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'LaralCN-UI' }}, LaralCN-UI</title>
    <meta name="description" content="{{ $tagline }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LaralCN-UI">
    <meta property="og:title" content="{{ $title ?? 'LaralCN-UI' }}, LaralCN-UI">
    <meta property="og:description" content="{{ $tagline }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt"
        content="Plate I: the 35 LaralCN-UI components drawn as specimens.">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'LaralCN-UI' }}, LaralCN-UI">
    <meta name="twitter:description" content="{{ $tagline }}">
    <meta name="twitter:image" content="{{ url('og-image.png') }}">

    @include('partials.prefs')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://u.abdulkadersafi.com/script.js"
        data-website-id="759e2030-fd85-4a3c-91c7-59f411fa5698"></script>
</head>

<body class="bg-background text-foreground antialiased">
    <a href="#content"
        class="sr-only z-50 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('Skip to content') }}</a>
    @php
        $navLinks = [
            [
                'route' => 'docs.getting-started',
                'label' => __('Getting started'),
                'match' => 'docs.getting-started',
            ],
            [
                'route' => 'docs.index',
                'label' => __('Components'),
                'match' => 'docs.index',
            ],
            [
                'route' => 'blocks.index',
                'label' => __('Blocks'),
                'match' => 'blocks.*',
            ],
            [
                'route' => 'docs.theming',
                'label' => __('Theming'),
                'match' => 'docs.theming',
            ],
            [
                'route' => 'docs.plain-blade',
                'label' => __('Plain Blade'),
                'match' => 'docs.plain-blade',
            ],

        ];
    @endphp

    <x-ui.sidebar.provider>
        <x-ui.sidebar collapsible="offcanvas">
            {{-- Brand --}}
            <x-ui.sidebar.header>
                <x-ui.sidebar.menu>
                    <x-ui.sidebar.menu-item>
                        <x-ui.sidebar.menu-button size="lg"
                            href="{{ route('home') }}">
                            <div
                                class="flex aspect-square size-8 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round" class="size-5"
                                    aria-hidden="true">
                                    <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                                    <path d="m2 17 10 5 10-5" />
                                    <path d="m2 12 10 5 10-5" />
                                </svg>
                            </div>
                            <div
                                class="grid flex-1 text-start text-sm leading-tight">
                                <span
                                    class="truncate font-semibold">LaralCN-UI</span>
                                <span
                                    class="truncate text-xs text-muted-foreground">
                                    {{ __('copy-and-own') }}
                                </span>
                            </div>
                        </x-ui.sidebar.menu-button>
                    </x-ui.sidebar.menu-item>
                </x-ui.sidebar.menu>
            </x-ui.sidebar.header>

            <x-ui.sidebar.content>
                {{-- Guides --}}
                <x-ui.sidebar.group>
                    <x-ui.sidebar.group-label>{{ __('Guides') }}</x-ui.sidebar.group-label>
                    <x-ui.sidebar.menu>
                        @foreach ($navLinks as $link)
                            <x-ui.sidebar.menu-item>
                                <x-ui.sidebar.menu-button :href="route($link['route'])"
                                    :tooltip="$link['label']" :is-active="request()->routeIs(
                                        $link['match'],
                                    )">
                                    <span>{{ $link['label'] }}</span>
                                </x-ui.sidebar.menu-button>
                            </x-ui.sidebar.menu-item>
                        @endforeach
                    </x-ui.sidebar.menu>
                </x-ui.sidebar.group>

                {{-- Components by category --}}
                @foreach ($all ?? [] as $category => $items)
                    <x-ui.sidebar.group>
                        <x-ui.sidebar.group-label>{{ __($category) }}</x-ui.sidebar.group-label>
                        <x-ui.sidebar.menu>
                            @foreach ($items as $item)
                                <x-ui.sidebar.menu-item>
                                    <x-ui.sidebar.menu-button :href="route(
                                        'docs.show',
                                        $item['name'],
                                    )"
                                        :tooltip="$item['name']" :is-active="isset($entry) &&
                                            ($entry['type'] ?? null) !== 'block' &&
                                            $entry['name'] === $item['name']">
                                        <span>{{ $item['name'] }}</span>
                                    </x-ui.sidebar.menu-button>
                                </x-ui.sidebar.menu-item>
                            @endforeach
                        </x-ui.sidebar.menu>
                    </x-ui.sidebar.group>
                @endforeach
            </x-ui.sidebar.content>

            {{-- Footer --}}
            <x-ui.sidebar.footer>
                {{-- Language and theme. Each language is a URL prefix (/ar/...),
                     listed in config/docs.php; the same page is linked in each.
                     The theme is remembered by app.js. --}}
                @php
                    // The middleware has already stripped any prefix, so this is
                    // the page's path in the default language.
                    $page = request()->getRequestUri();
                    $default = array_key_first($locales);
                @endphp
                <div class="flex items-center gap-2 px-2 pb-1">
                    <nav aria-label="{{ __('Language') }}"
                        class="flex items-center rounded-md shadow-xs">
                        @foreach ($locales as $code => $meta)
                            <a href="{{ request()->getSchemeAndHttpHost() . ($code === $default ? $page : '/' . $code . rtrim($page, '/')) }}"
                                hreflang="{{ $code }}" lang="{{ $code }}"
                                title="{{ $meta['name'] }}"
                                @if ($code === $locale) aria-current="true" @endif
                                class="-ms-px inline-flex h-8 min-w-8 items-center justify-center border border-input px-1.5 text-xs font-medium transition-colors first:ms-0 first:rounded-s-md last:rounded-e-md hover:bg-muted hover:text-muted-foreground aria-[current]:z-10 aria-[current]:bg-accent aria-[current]:text-accent-foreground">
                                <span aria-hidden="true">{{ $meta['label'] }}</span>
                                <span class="sr-only">{{ $meta['name'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    <x-ui.button variant="outline" size="icon" data-theme-toggle
                        title="{{ __('Toggle theme') }}" aria-label="{{ __('Toggle theme') }}"
                        class="size-8 shrink-0 text-muted-foreground">
                        {{-- reicon outline moon and sun --}}
                        <svg class="size-4 dark:hidden" viewBox="0 0 24 24"
                            fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M11.0174 2.80157C6.37072 3.29221 2.75 7.22328 2.75 12C2.75 17.1086 6.89137 21.25 12 21.25C16.7767 21.25 20.7078 17.6293 21.1984 12.9826C19.8717 14.6669 17.8126 15.75 15.5 15.75C11.4959 15.75 8.25 12.5041 8.25 8.5C8.25 6.18738 9.33315 4.1283 11.0174 2.80157ZM1.25 12C1.25 6.06294 6.06294 1.25 12 1.25C12.7166 1.25 13.0754 1.82126 13.1368 2.27627C13.196 2.71398 13.0342 3.27065 12.531 3.57467C10.8627 4.5828 9.75 6.41182 9.75 8.5C9.75 11.6756 12.3244 14.25 15.5 14.25C17.5882 14.25 19.4172 13.1373 20.4253 11.469C20.7293 10.9658 21.286 10.804 21.7237 10.8632C22.1787 10.9246 22.75 11.2834 22.75 12C22.75 17.9371 17.9371 22.75 12 22.75C6.06294 22.75 1.25 17.9371 1.25 12Z" />
                        </svg>
                        <svg class="hidden size-4 dark:block" viewBox="0 0 24 24"
                            fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12 1.25C12.4142 1.25 12.75 1.58579 12.75 2V3C12.75 3.41421 12.4142 3.75 12 3.75C11.5858 3.75 11.25 3.41421 11.25 3V2C11.25 1.58579 11.5858 1.25 12 1.25ZM4.39861 4.39861C4.6915 4.10572 5.16638 4.10572 5.45927 4.39861L5.85211 4.79145C6.145 5.08434 6.145 5.55921 5.85211 5.85211C5.55921 6.145 5.08434 6.145 4.79145 5.85211L4.39861 5.45927C4.10572 5.16638 4.10572 4.6915 4.39861 4.39861ZM19.6011 4.39887C19.894 4.69176 19.894 5.16664 19.6011 5.45953L19.2083 5.85237C18.9154 6.14526 18.4405 6.14526 18.1476 5.85237C17.8547 5.55947 17.8547 5.0846 18.1476 4.79171L18.5405 4.39887C18.8334 4.10598 19.3082 4.10598 19.6011 4.39887ZM12 6.75C9.1005 6.75 6.75 9.1005 6.75 12C6.75 14.8995 9.1005 17.25 12 17.25C14.8995 17.25 17.25 14.8995 17.25 12C17.25 9.1005 14.8995 6.75 12 6.75ZM5.25 12C5.25 8.27208 8.27208 5.25 12 5.25C15.7279 5.25 18.75 8.27208 18.75 12C18.75 15.7279 15.7279 18.75 12 18.75C8.27208 18.75 5.25 15.7279 5.25 12ZM1.25 12C1.25 11.5858 1.58579 11.25 2 11.25H3C3.41421 11.25 3.75 11.5858 3.75 12C3.75 12.4142 3.41421 12.75 3 12.75H2C1.58579 12.75 1.25 12.4142 1.25 12ZM20.25 12C20.25 11.5858 20.5858 11.25 21 11.25H22C22.4142 11.25 22.75 11.5858 22.75 12C22.75 12.4142 22.4142 12.75 22 12.75H21C20.5858 12.75 20.25 12.4142 20.25 12ZM18.1476 18.1476C18.4405 17.8547 18.9154 17.8547 19.2083 18.1476L19.6011 18.5405C19.894 18.8334 19.894 19.3082 19.6011 19.6011C19.3082 19.894 18.8334 19.894 18.5405 19.6011L18.1476 19.2083C17.8547 18.9154 17.8547 18.4405 18.1476 18.1476ZM5.85211 18.1479C6.145 18.4408 6.145 18.9157 5.85211 19.2086L5.45927 19.6014C5.16638 19.8943 4.6915 19.8943 4.39861 19.6014C4.10572 19.3085 4.10572 18.8336 4.39861 18.5407L4.79145 18.1479C5.08434 17.855 5.55921 17.855 5.85211 18.1479ZM12 20.25C12.4142 20.25 12.75 20.5858 12.75 21V22C12.75 22.4142 12.4142 22.75 12 22.75C11.5858 22.75 11.25 22.4142 11.25 22V21C11.25 20.5858 11.5858 20.25 12 20.25Z" />
                        </svg>
                    </x-ui.button>
                </div>

                <x-ui.sidebar.menu>
                    <x-ui.sidebar.menu-item>
                        <x-ui.sidebar.menu-button tooltip="GitHub"
                            href="https://github.com/Abdulkader-Safi/LaralCN-UI">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.523 2 12 2Z" />
                            </svg>
                            <span>GitHub</span>
                        </x-ui.sidebar.menu-button>
                    </x-ui.sidebar.menu-item>
                </x-ui.sidebar.menu>
            </x-ui.sidebar.footer>

            <x-ui.sidebar.rail />
        </x-ui.sidebar>

        <x-ui.sidebar.inset>
            {{-- Top bar --}}
            <header
                class="sticky top-0 z-30 flex h-14 shrink-0 items-center gap-2 border-b border-border bg-background/95 px-4 backdrop-blur">
                <x-ui.sidebar.trigger class="-ms-1" />
                <x-ui.separator orientation="vertical" class="me-2 h-4" />
                <x-ui.breadcrumb>
                    <x-ui.breadcrumb.list>
                        <x-ui.breadcrumb.item class="hidden md:block">
                            <x-ui.breadcrumb.link href="{{ route('home') }}">
                                LaralCN-UI
                            </x-ui.breadcrumb.link>
                        </x-ui.breadcrumb.item>
                        <x-ui.breadcrumb.separator class="hidden md:block" />
                        <x-ui.breadcrumb.item>
                            <x-ui.breadcrumb.page>{{ $title ?? __('Docs') }}</x-ui.breadcrumb.page>
                        </x-ui.breadcrumb.item>
                    </x-ui.breadcrumb.list>
                </x-ui.breadcrumb>

                <div class="ms-auto flex items-center gap-1.5">
                    {{-- Hand this page to an agent: same content, as Markdown. --}}
                    @isset($mdUrl)
                        <x-ui.button variant="outline" size="sm"
                            data-copy-url="{{ $mdUrl }}" class="group">
                            <svg class="size-3.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect width="14" height="14" x="8" y="8"
                                    rx="2" ry="2" />
                                <path
                                    d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                            </svg>
                            <span class="group-data-[copied]:hidden">{{ __('Copy page') }}</span>
                            <span
                                class="hidden group-data-[copied]:inline">{{ __('Copied!') }}</span>
                        </x-ui.button>
                        <x-ui.button variant="outline" size="sm"
                            :href="$mdUrl" target="_blank"
                            rel="noopener noreferrer" title="{{ __('View as Markdown') }}">
                            .md
                        </x-ui.button>
                    @endisset

                </div>
            </header>

            {{-- Page content --}}
            <div id="content" tabindex="-1"
                class="mx-auto w-full max-w-5xl flex-1 px-6 py-10 outline-none">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            <footer class="border-t border-border">
                <div
                    class="mx-auto max-w-5xl px-6 py-8 text-center text-sm text-muted-foreground">
                    {{ __('Created with love and coffee by') }}
                    <a href="https://abdulkadersafi.com" target="_blank"
                        rel="noopener noreferrer"
                        class="font-medium text-foreground underline underline-offset-4 hover:text-foreground/80">
                        {{ __('Abdulkader Safi') }}
                    </a>
                    <p class="mt-2">
                        {{ __('Need a Laravel site built with these components?') }}
                        <a href="https://cal.com/abdulkader-safi/book-a-call"
                            target="_blank" rel="noopener noreferrer"
                            class="font-medium text-foreground underline underline-offset-4 hover:text-foreground/80">{{ __('Book a call') }}</a>.
                    </p>
                    <p class="mt-2 text-xs">
                        {{ __('Working with an AI agent? Hand it') }}
                        <a href="{{ route('llms') }}"
                            class="underline underline-offset-4 hover:text-foreground">llms.txt</a>
                        {{ __('or') }}
                        <a href="{{ route('llms.full') }}"
                            class="underline underline-offset-4 hover:text-foreground">llms-full.txt</a>.
                    </p>
                </div>
            </footer>
        </x-ui.sidebar.inset>
    </x-ui.sidebar.provider>
</body>

</html>
