@php
    $componentDeps = $entry['dependencies']['components'] ?? [];
    $jsDeps = $entry['dependencies']['js'] ?? [];
    $composerDeps = $entry['dependencies']['composer'] ?? [];
@endphp

<x-layouts.app :all="$all" :entry="$entry" :title="$entry['name']" :md-url="route('blocks.show.md', $entry['name'])">
    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm text-muted-foreground">{{ __($entry['category']) }}</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">
                {{ $entry['name'] }}
            </h1>
            <p class="mt-2 max-w-2xl text-muted-foreground">
                {{ __($entry['description']) }}
            </p>
        </div>
        <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer"
            class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-md border border-border px-4 text-sm font-medium hover:bg-accent hover:text-accent-foreground">
            {{ __('Open full screen') }} <span class="inline-block rtl:-scale-x-100" aria-hidden="true">&rarr;</span>
        </a>
    </div>

    {{-- Preview / Code --}}
    <section class="mb-10" data-site-tabs>
        <div role="tablist" class="mb-3 flex items-center gap-1 border-b border-border text-sm">
            <button type="button" role="tab" id="tab-preview" aria-controls="panel-preview" data-site-tab="preview" aria-selected="true"
                class="-mb-px border-b-2 px-3 py-2 font-medium transition-colors border-transparent text-muted-foreground hover:text-foreground aria-selected:border-foreground aria-selected:text-foreground">
                {{ __('Preview') }}
            </button>
            <button type="button" role="tab" id="tab-code" aria-controls="panel-code" data-site-tab="code" aria-selected="false"
                class="-mb-px border-b-2 px-3 py-2 font-medium transition-colors border-transparent text-muted-foreground hover:text-foreground aria-selected:border-foreground aria-selected:text-foreground">
                {{ __('Code') }}
            </button>
        </div>

        {{-- Preview is rendered at a 1280px desktop viewport and scaled to fit
             the content column, so the block's desktop layout is always shown
             (the column is narrower than the lg breakpoint). --}}
        <div role="tabpanel" id="panel-preview" aria-labelledby="tab-preview" data-site-panel="preview" data-preview data-preview-width="1280"
            data-preview-min-height="200" data-preview-max-height="800"
            class="overflow-hidden rounded-lg border border-border bg-background">
            <iframe src="{{ $previewUrl }}" class="block border-0"
                title="{{ $entry['name'] }} preview" loading="lazy"></iframe>
        </div>

        <div role="tabpanel" id="panel-code" aria-labelledby="tab-code" data-site-panel="code" class="hidden">
            <x-code-block :code="$source" />
        </div>
    </section>

    {{-- Installation --}}
    <section class="mb-10" data-site-tabs>
        <h2 class="mb-3 text-xl font-semibold tracking-tight">{{ __('Installation') }}</h2>

        <div
            role="tablist" class="mb-3 flex items-center gap-1 border-b border-border text-sm">
            <button type="button" role="tab" id="tab-command" aria-controls="panel-command" data-site-tab="command" aria-selected="true"
                class="-mb-px border-b-2 px-3 py-2 font-medium transition-colors border-transparent text-muted-foreground hover:text-foreground aria-selected:border-foreground aria-selected:text-foreground">
                {{ __('Command') }}
            </button>
            <button type="button" role="tab" id="tab-manual" aria-controls="panel-manual" data-site-tab="manual" aria-selected="false"
                class="-mb-px border-b-2 px-3 py-2 font-medium transition-colors border-transparent text-muted-foreground hover:text-foreground aria-selected:border-foreground aria-selected:text-foreground">
                {{ __('Manual') }}
            </button>
        </div>

        <div role="tabpanel" id="panel-command" aria-labelledby="tab-command" data-site-panel="command">
            <x-code-block :code="$command" language="bash" />
            <p class="mt-3 text-sm text-muted-foreground">
                {!! __("A single command installs the block's Blade file <strong>and every component it depends on</strong>. Render it in your own layout as") !!}
                <code
                    class="text-foreground">&lt;x-ui.blocks.{{ $entry['name'] }}
                    /&gt;</code>.
            </p>

            @if (!empty($componentDeps))
                <div class="mt-4">
                    <p class="mb-2 text-sm font-medium">{{ __('Components it includes') }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($componentDeps as $dep)
                            <a href="{{ route('docs.show', $dep) }}"
                                class="rounded-full border border-border px-2.5 py-0.5 text-xs text-muted-foreground hover:text-foreground">
                                {{ $dep }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div role="tabpanel" id="panel-manual" aria-labelledby="tab-manual" data-site-panel="manual" class="hidden space-y-6">
            <div>
                <p class="mb-2 text-sm font-medium">
                    <span class="text-muted-foreground">1.</span>
                    {{ __('Install component dependencies') }}
                </p>
                @if (!empty($componentDeps))
                    <x-code-block :code="'php artisan ui:add ' .
                        implode(' ', $componentDeps)" language="bash" />
                @else
                    <p class="text-sm text-muted-foreground">
                        {{ __('This block has no component dependencies.') }}
                    </p>
                @endif
            </div>

            @if ($composerDeps || $jsDeps)
                <div>
                    <p class="mb-2 text-sm font-medium">
                        <span class="text-muted-foreground">2.</span>
                        {{ __('External packages') }}
                    </p>
                    <ul class="space-y-1 text-sm text-muted-foreground">
                        @foreach ($composerDeps as $dep)
                            <li>composer:
                                <code
                                    class="text-foreground">{{ $dep }}</code>
                            </li>
                        @endforeach
                        @foreach ($jsDeps as $dep)
                            <li>npm:
                                <code
                                    class="text-foreground">{{ $dep }}</code>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-6">
                <p class="text-sm font-medium">
                    <span
                        class="text-muted-foreground">{{ $composerDeps || $jsDeps ? '3' : '2' }}.</span>
                    {{ __('Copy the block source into') }}
                    <code
                        class="text-foreground">resources/views/components/ui/</code>
                </p>
                @foreach ($files as $file)
                    <div>
                        <p class="mb-2 text-xs text-muted-foreground">
                            <code
                                class="text-foreground">resources/views/components/ui/{{ $file['path'] }}</code>
                        </p>
                        <x-code-block :code="$file['code']" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Usage + props, read straight out of the block source --}}
    @if ($usageSource !== null)
        <section class="mb-10">
            <h2 class="mb-3 text-xl font-semibold tracking-tight">{{ __('Usage') }}</h2>
            @if ($usageNotes !== null)
                <p
                    class="mb-3 whitespace-pre-line text-sm text-muted-foreground">
                    {{ $usageNotes }}</p>
            @endif
            <x-code-block :code="$usageSource" />
        </section>
    @endif

    @if ($propsSource !== null)
        <section class="mb-10">
            <h2 class="mb-3 text-xl font-semibold tracking-tight">{{ __('Props') }}</h2>
            <p class="mb-3 text-sm text-muted-foreground">
                {!! __('Every prop with its default. Pass any of them as attributes, using <code class="text-foreground">:</code> to bind a PHP value.') !!}
            </p>
            <x-code-block :code="$propsSource" />
        </section>
    @endif
</x-layouts.app>
