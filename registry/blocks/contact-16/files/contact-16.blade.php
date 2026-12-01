{{--
    Centred locations section: one card per office with a map, city, address
    and a directions link. Every piece of content is a prop. A location is
    ['name' => ..., 'address' => ...] plus optional 'href' (the directions
    link, which defaults to a Google Maps search for the address) and 'map',
    an embed URL. No map is embedded by default: each card shows a
    placeholder until you pass 'map', which renders as a lazy-loaded iframe
    titled with the location name.

    <x-ui.blocks.contact-16
        tagline="Offices"
        heading="Where to find us"
        description="Two studios, one team."
        :locations="[
            ['name' => 'Sydney', 'address' => '1 Market St, Sydney NSW 2000', 'map' => 'https://www.openstreetmap.org/export/embed.html?bbox=151.20,-33.87,151.21,-33.86'],
            ['name' => 'Auckland', 'address' => '2 Queen St, Auckland 1010'],
        ]"
        directions-label="Get directions"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Locations',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'locations' => [
        ['name' => 'Sydney', 'address' => '123 Sample St, Sydney NSW 2000 AU'],
        ['name' => 'New York', 'address' => '123 Sample St, New York NY 10000 USA'],
    ],
    'directionsLabel' => 'Get Directions',
])

<section {{ $attributes->merge(['class' => 'w-full bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto flex max-w-7xl flex-col items-center gap-12 md:gap-20">
        <div class="flex w-full max-w-3xl flex-col items-center gap-3 text-center md:gap-4">
            @if ($tagline)
                <p class="font-semibold">{{ $tagline }}</p>
            @endif
            <div class="flex flex-col gap-5 md:gap-6">
                <h2 class="text-4xl font-bold leading-[1.2] md:text-5xl">{{ $heading }}</h2>
                @if ($description)
                    <p class="md:text-lg">{{ $description }}</p>
                @endif
            </div>
        </div>

        <div class="grid w-full grid-cols-1 gap-12 md:grid-cols-2 md:gap-16">
            @foreach ($locations as $location)
                @php
                    $name = $location['name'] ?? '';
                    $address = $location['address'] ?? '';
                    $href = $location['href'] ?? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address);
                @endphp
                <div class="flex flex-col items-center gap-6 md:gap-8">
                    <div class="aspect-[335/320] w-full overflow-hidden bg-muted md:aspect-[3/2]">
                        @if (!empty($location['map']))
                            <iframe src="{{ $location['map'] }}" title="{{ $location['mapTitle'] ?? $name }}"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                class="size-full border-0"></iframe>
                        @else
                            <div class="flex size-full items-center justify-center text-muted-foreground" role="img"
                                aria-label="{{ $location['mapTitle'] ?? $name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="size-12 md:size-20" aria-hidden="true">
                                    <path
                                        d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col items-center gap-5 text-center md:gap-6">
                        <div class="flex flex-col gap-3 md:gap-4">
                            <h3 class="text-2xl font-bold leading-[1.3] md:text-[2rem]">{{ $name }}</h3>
                            <address class="not-italic">{{ $address }}</address>
                        </div>
                        @if ($directionsLabel)
                            <x-ui.button variant="link" href="{{ $href }}"
                                class="h-auto p-0 text-base font-normal text-foreground has-[>svg]:px-0">
                                {{ $directionsLabel }}
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="size-5 rtl:rotate-180" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </x-ui.button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
