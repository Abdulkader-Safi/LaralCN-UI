@php
    $componentDeps = $entry['dependencies']['components'] ?? [];
    $jsDeps = $entry['dependencies']['js'] ?? [];
    $composerDeps = $entry['dependencies']['composer'] ?? [];
    $hasDeps = $componentDeps || $jsDeps || $composerDeps;
@endphp

<x-layouts.app :all="$all" :entry="$entry" :title="$entry['name']" :md-url="route('docs.show.md', $entry['name'])">
    {{-- Header --}}
    <div class="mb-8">
        <p class="text-sm text-muted-foreground">{{ __($entry['category']) }}</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight">{{ $entry['name'] }}
        </h1>
        <p class="mt-2 text-muted-foreground">{{ __($entry['description']) }}</p>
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

        <div role="tabpanel" id="panel-preview" aria-labelledby="tab-preview" data-site-panel="preview"
            class="flex min-h-[180px] items-center justify-center rounded-lg border border-border bg-card p-6 sm:p-8">
            @if ($hasDemo)
                @include($demoView)
            @else
                <span class="text-sm text-muted-foreground">
                    {{ __('No interactive preview. See the source below.') }}
                </span>
            @endif
        </div>

        <div role="tabpanel" id="panel-code" aria-labelledby="tab-code" data-site-panel="code" class="hidden">
            @if ($demoSource !== null)
                <x-code-block :code="$demoSource" class="min-h-[180px]" />
            @else
                <p class="text-sm text-muted-foreground">
                    {{ __('No example source available.') }}
                </p>
            @endif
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
        </div>

        <div role="tabpanel" id="panel-manual" aria-labelledby="tab-manual" data-site-panel="manual" class="hidden space-y-6">
            <div>
                <p class="mb-2 text-sm font-medium">
                    <span class="text-muted-foreground">1.</span>
                    {{ __('Install dependencies') }}
                </p>
                @if ($hasDeps)
                    <ul class="space-y-1 text-sm text-muted-foreground">
                        @foreach ($composerDeps as $dep)
                            <li>composer: <code
                                    class="text-foreground">{{ $dep }}</code>
                            </li>
                        @endforeach
                        @foreach ($jsDeps as $dep)
                            <li>npm: <code
                                    class="text-foreground">{{ $dep }}</code>
                            </li>
                        @endforeach
                        @foreach ($componentDeps as $dep)
                            <li>
                                {{ __('component') }}:
                                <a class="text-foreground underline"
                                    href="{{ route('docs.show', $dep) }}">{{ $dep }}</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-muted-foreground">
                        {{ __('This component has no dependencies.') }}
                    </p>
                @endif
            </div>

            <div class="space-y-6">
                <p class="text-sm font-medium">
                    <span class="text-muted-foreground">2.</span>
                    {{ count($files) > 1 ? __('Copy each file into') : __('Copy the source into') }}
                    <code class="text-foreground">resources/views/components/ui/</code>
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

    {{-- Usage --}}
    @if ($usageSource !== null)
        <section class="mb-10">
            <h2 class="mb-3 text-xl font-semibold tracking-tight">{{ __('Usage') }}</h2>
            <x-code-block :code="$usageSource" />
            @if (!empty($entry['tailwind']['notes']))
                <p class="mt-3 text-sm text-muted-foreground">
                    {{-- `code` spans become <code dir="ltr"> so they keep their order inside Arabic text. --}}
                    {!! preg_replace('/`([^`]+)`/', '<code dir="ltr" class="text-foreground">$1</code>', e(__($entry['tailwind']['notes']))) !!}
                </p>
            @endif
        </section>
    @endif

    {{-- Props, read straight out of the component source --}}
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
