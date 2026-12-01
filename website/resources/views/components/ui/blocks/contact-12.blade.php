{{--
    Heading and intro beside a compact contact list, with a full-width map
    underneath. Every piece of content is a prop. No map is embedded by
    default: the block shows a placeholder until you pass `map`, an embed
    URL, which renders as a lazy-loaded iframe titled `map-title`. Set any of
    email, phone or address to null to hide that row.

    <x-ui.blocks.contact-12
        tagline="Visit us"
        heading="Contact"
        description="Drop in, call or write. We answer within a day."
        email="hello@acme.test"
        phone="+61 2 5550 0000"
        address="1 Market St, Sydney NSW 2000"
        map="https://www.openstreetmap.org/export/embed.html?bbox=151.20,-33.87,151.21,-33.86"
        map-title="Map of our Sydney office"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Contact us',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.',
    'emailTitle' => 'Email',
    'email' => 'email@example.com',
    'phoneTitle' => 'Phone',
    'phone' => '+1 (555) 000-0000',
    'addressTitle' => 'Office',
    'address' => '123 Sample St, Sydney NSW 2000 AU',
    'map' => null,
    'mapTitle' => 'Map',
])

@php
    $tel = $phone ? 'tel:' . preg_replace('/[^\d+]/', '', $phone) : null;
@endphp

<section {{ $attributes->merge(['class' => 'w-full bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto flex max-w-7xl flex-col gap-12 md:gap-20">
        <div class="flex flex-col gap-12 md:flex-row md:gap-20">
            <div class="flex flex-col gap-4 md:flex-1">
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

            <div class="flex w-full flex-col gap-6 py-2 md:w-[40%] md:max-w-[500px]">
                @if ($email)
                    <div class="flex items-start gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-6 shrink-0"
                            aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-bold leading-[1.4] md:text-xl">{{ $emailTitle }}</h3>
                            <a href="mailto:{{ $email }}" class="self-start underline underline-offset-4">{{ $email }}</a>
                        </div>
                    </div>
                @endif
                @if ($phone)
                    <div class="flex items-start gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-6 shrink-0"
                            aria-hidden="true">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-bold leading-[1.4] md:text-xl">{{ $phoneTitle }}</h3>
                            <a href="{{ $tel }}" class="self-start underline underline-offset-4" dir="ltr">{{ $phone }}</a>
                        </div>
                    </div>
                @endif
                @if ($address)
                    <div class="flex items-start gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-6 shrink-0"
                            aria-hidden="true">
                            <path
                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-bold leading-[1.4] md:text-xl">{{ $addressTitle }}</h3>
                            <address class="not-italic">{{ $address }}</address>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="aspect-[335/400] w-full overflow-hidden bg-muted md:aspect-video">
            @if ($map)
                <iframe src="{{ $map }}" title="{{ $mapTitle }}" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" class="size-full border-0"></iframe>
            @else
                <div class="flex size-full items-center justify-center text-muted-foreground" role="img"
                    aria-label="{{ $mapTitle }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-16 md:size-24"
                        aria-hidden="true">
                        <path
                            d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
            @endif
        </div>
    </div>
</section>
