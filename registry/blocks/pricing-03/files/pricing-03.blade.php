{{--
    Every piece of content is a prop, so you can drive this section from a CMS.
    A plan is ['name', 'price', 'period', 'note', 'features', 'buttonLabel',
    'buttonHref', 'icon']. icon is an optional '<svg ...>' string; leave it
    out and the card shows the library mark.

    <x-ui.blocks.pricing-03
        heading="Pick a plan"
        includes-label="Everything in the plan:"
        :plans="[
            [
                'name' => 'Starter',
                'price' => '$9',
                'period' => '/mo',
                'note' => 'or $90 yearly',
                'features' => ['3 seats', 'Email support'],
                'buttonHref' => '/register',
            ],
            [
                'name' => 'Team',
                'price' => '$29',
                'period' => '/mo',
                'note' => 'or $290 yearly',
                'features' => ['20 seats', 'Priority support', 'SSO'],
                'buttonHref' => '/register?plan=team',
            ],
        ]"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Pricing plan',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'includesLabel' => 'Includes:',
    'plans' => [
        [
            'name' => 'Free plan',
            'price' => '$0',
            'period' => '/mo',
            'note' => 'or $0 yearly',
            'features' => ['Feature text goes here', 'Feature text goes here', 'Feature text goes here'],
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Basic plan',
            'price' => '$19',
            'period' => '/mo',
            'note' => 'or $199 yearly',
            'features' => ['Feature text goes here', 'Feature text goes here', 'Feature text goes here'],
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Business plan',
            'price' => '$29',
            'period' => '/mo',
            'note' => 'or $299 yearly',
            'features' => [
                'Feature text goes here',
                'Feature text goes here',
                'Feature text goes here',
                'Feature text goes here',
            ],
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Enterprise plan',
            'price' => '$49',
            'period' => '/mo',
            'note' => 'or $499 yearly',
            'features' => [
                'Feature text goes here',
                'Feature text goes here',
                'Feature text goes here',
                'Feature text goes here',
                'Feature text goes here',
            ],
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
    ],
])

<section {{ $attributes->merge(['class' => 'bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto mb-12 max-w-3xl text-center md:mb-20">
            <p class="mb-3 font-semibold md:mb-4">{{ $tagline }}</p>
            <h2 class="mb-5 text-4xl font-bold leading-[1.2] md:mb-6 md:text-5xl">{{ $heading }}</h2>
            <p class="md:text-lg">{{ $description }}</p>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-6 lg:grid-cols-4">
            @foreach ($plans as $plan)
                <x-ui.card class="justify-between gap-8">
                    <div class="flex flex-col">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-bold leading-[1.4] md:text-lg">{{ $plan['name'] ?? '' }}</h3>
                                <p class="font-bold">
                                    <span class="text-4xl leading-[1.2] md:text-5xl">{{ $plan['price'] ?? '' }}</span><span
                                        class="text-xl leading-[1.4] md:text-2xl">{{ $plan['period'] ?? '' }}</span>
                                </p>
                                @if (!empty($plan['note']))
                                    <p class="text-sm">{{ $plan['note'] }}</p>
                                @endif
                            </div>
                            @if (!empty($plan['icon']))
                                {!! $plan['icon'] !!}
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="size-8 shrink-0" aria-hidden="true">
                                    <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                                    <path d="m2 17 10 5 10-5" />
                                    <path d="m2 12 10 5 10-5" />
                                </svg>
                            @endif
                        </div>

                        <x-ui.separator class="my-6 md:my-8" />

                        <p class="text-sm">{{ $includesLabel }}</p>
                        <ul class="mt-4 flex flex-col gap-4 py-2">
                            @foreach ($plan['features'] ?? [] as $feature)
                                <li class="flex items-start gap-4 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="size-5 shrink-0" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <x-slot:footer>
                        <x-ui.button :href="$plan['buttonHref'] ?? null" size="lg"
                            class="w-full">{{ $plan['buttonLabel'] ?? 'Get started' }}</x-ui.button>
                    </x-slot:footer>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</section>
