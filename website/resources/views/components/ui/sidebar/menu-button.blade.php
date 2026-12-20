@props([
    'variant' => 'default',
    'size' => 'default',
    'isActive' => false,
    'href' => null,
    'tooltip' => null,
])

@php
    $base =
        'peer/menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-start text-sm outline-none ring-sidebar-ring transition-[width,height,padding] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 active:bg-sidebar-accent active:text-sidebar-accent-foreground disabled:pointer-events-none disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50 data-[active=true]:bg-sidebar-accent data-[active=true]:font-medium data-[active=true]:text-sidebar-accent-foreground group-data-[collapsible=icon]:size-8! group-data-[collapsible=icon]:p-2 [&>span:last-child]:truncate [&>svg]:size-4 [&>svg]:shrink-0';

    $variants = match ($variant) {
        'outline'
            => 'bg-background shadow-[0_0_0_1px_var(--sidebar-border)] hover:shadow-[0_0_0_1px_var(--sidebar-accent)]',
        default => '',
    };

    $sizes = match ($size) {
        'sm' => 'h-7 text-xs',
        'lg' => 'h-12 text-sm group-data-[collapsible=icon]:p-0!',
        default => 'h-8 text-sm',
    };

    $classes = \TailwindMerge\Laravel\Facades\TailwindMerge::merge(
        $base,
        $variants,
        $sizes,
        $attributes->get('class'),
    );

    $tag = $href ? 'a' : 'button';
@endphp

{{-- The button and tooltip stay SIBLINGS (no wrapper) so menu-badge/menu-action
     keep their `peer/menu-button` relationship. The tooltip is pure CSS: shown
     only when the sidebar is collapsed to icons and the button is hovered. It
     opens toward the page, so it reads data-side off the sidebar. --}}
<{{ $tag }} data-sidebar="menu-button" data-size="{{ $size }}"
    data-active="{{ $isActive ? 'true' : 'false' }}"
    @if ($href) href="{{ $href }}" @else type="button" @endif
    {{ $attributes->except('class')->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>
@if ($tooltip)
    <span role="tooltip"
        class="pointer-events-none absolute start-full top-1/2 z-50 ms-2 hidden group-data-[side=end]:start-auto group-data-[side=end]:end-full group-data-[side=end]:ms-0 group-data-[side=end]:me-2 group-data-[side=left]:rtl:start-auto group-data-[side=left]:rtl:end-full group-data-[side=left]:rtl:ms-0 group-data-[side=left]:rtl:me-2 group-data-[side=right]:ltr:start-auto group-data-[side=right]:ltr:end-full group-data-[side=right]:ltr:ms-0 group-data-[side=right]:ltr:me-2 w-fit -translate-y-1/2 whitespace-nowrap rounded-md bg-primary px-3 py-1.5 text-xs text-primary-foreground group-data-[collapsible=icon]:peer-hover/menu-button:block">
        {{ $tooltip }}
    </span>
@endif
