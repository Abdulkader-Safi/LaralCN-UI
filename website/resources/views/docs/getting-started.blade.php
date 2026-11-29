<x-layouts.app :all="$all" :title="__('Getting started')">
    <div class="mb-10">
        <p class="text-sm text-muted-foreground">{{ __('Guide') }}</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight">{{ __('Getting started') }}</h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">
            {{ __('LaralCN-UI is copy-and-own: there is no runtime library. You install a small dev CLI, then pull plain Blade components into your own source tree. Here is the path from zero to your first component.') }}
        </p>
        <p class="mt-3 max-w-2xl text-sm text-muted-foreground">
            {{ __('Requires Laravel with Tailwind CSS v4.') }}
        </p>
    </div>

    {{-- Step 1 --}}
    <section class="mb-10">
        <h2 class="text-lg font-semibold tracking-tight">
            <span class="text-muted-foreground">1.</span> {{ __('Install the CLI') }}
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ __('Require the package as a dev dependency. It ships only an Artisan CLI, nothing is added to your production runtime.') }}
        </p>
        <div class="mt-3"><x-code-block code="composer require --dev safi/laralcn-ui" language="bash" /></div>
    </section>

    {{-- Step 2 --}}
    <section class="mb-10">
        <h2 class="text-lg font-semibold tracking-tight">
            <span class="text-muted-foreground">2.</span> {{ __('Initialise your app') }}
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            {!! __('<code class="rounded bg-muted px-1 py-0.5">ui:init</code> is idempotent: it injects the theme tokens into your CSS and creates the components directory. Safe to re-run anytime.') !!}
        </p>
        <div class="mt-3"><x-code-block code="php artisan ui:init" language="bash" /></div>
    </section>

    {{-- Step 3 --}}
    <section class="mb-10">
        <h2 class="text-lg font-semibold tracking-tight">
            <span class="text-muted-foreground">3.</span> {{ __('Add your first component:') }} <code class="rounded bg-muted px-1 py-0.5">button</code>
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ __('This copies the Blade file into your app and resolves any dependencies (here, the tailwind-merge package).') }}
        </p>
        <div class="mt-3"><x-code-block :code="$command" language="bash" /></div>

        @if ($hasDemo)
            <p
                class="mt-6 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                {{ __('What you get') }}
            </p>
            <div
                class="mt-2 flex min-h-[140px] items-center justify-center rounded-lg border border-border bg-card p-10">
                @include($demoView)
            </div>
        @endif
    </section>

    {{-- Step 4 --}}
    <section class="mb-10">
        <h2 class="text-lg font-semibold tracking-tight">
            <span class="text-muted-foreground">4.</span> {{ __('Use it in a view') }}
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ __('The component now lives in your source tree, edit it freely.') }}
        </p>
        {{-- Split so Blade's component compiler never sees a literal tag here. --}}
        <div class="mt-3"><x-code-block :code="'<' . 'x-ui.button>Click me</' . 'x-ui.button>'" /></div>

        @if ($source !== '')
            <div class="mt-6">
                <div class="mb-3 flex items-center justify-between">
                    <h3
                        class="text-sm font-semibold uppercase tracking-wide text-muted-foreground">
                        {{ __('button source') }}
                    </h3>
                </div>
                <x-code-block :code="$source" />
            </div>
        @endif
    </section>

    {{-- Step 5 --}}
    <section class="mb-10">
        <h2 class="text-lg font-semibold tracking-tight">
            <span class="text-muted-foreground">5.</span> {{ __('Add a block') }}
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ __('Blocks are ready-made sections: navbars, footers, and a full app sidebar. One command copies the block and every component it uses.') }}
        </p>
        <div class="mt-3"><x-code-block code="php artisan ui:add-block navbar-01" language="bash" /></div>
    </section>

    {{-- Next --}}
    <section class="border-t border-border pt-8">
        <h2 class="text-lg font-semibold tracking-tight">{{ __('Next steps') }}</h2>
        <div class="mt-4 flex flex-wrap gap-3 text-sm">
            <x-ui.button variant="outline" href="{{ route('docs.index') }}">{{ __('Browse all components') }}</x-ui.button>
            <x-ui.button variant="outline" href="{{ route('blocks.index') }}">{{ __('Browse blocks') }}</x-ui.button>
            <x-ui.button variant="outline" href="{{ route('docs.theming') }}">{{ __('Theming') }}</x-ui.button>
            <x-ui.button variant="outline" href="{{ route('docs.plain-blade') }}">{{ __('Plain Blade') }}</x-ui.button>
        </div>
    </section>
</x-layouts.app>
