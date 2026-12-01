{{--
    Every piece of content is a prop, so you can drive this section from a CMS.
    'note' sits under the price (for example the yearly equivalent).

    <x-ui.blocks.pricing-15
        tagline="Pricing"
        heading="Plans for every stage"
        description="Switch or cancel at any time."
        :plans="[
            [
                'name' => 'Starter',
                'price' => '$9',
                'period' => '/mo',
                'note' => 'or $90 yearly',
                'features' => ['3 projects', 'Email support'],
                'buttonLabel' => 'Start free',
                'buttonHref' => '/register',
            ],
        ]"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Pricing plan',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.',
    'plans' => [
        [
            'name' => 'Free plan',
            'price' => '$0',
            'period' => '/mo',
            'note' => 'or $0 yearly',
            'features' => array_fill(0, 3, 'Feature text goes here'),
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Basic plan',
            'price' => '$19',
            'period' => '/mo',
            'note' => 'or $199 yearly',
            'features' => array_fill(0, 3, 'Feature text goes here'),
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Business plan',
            'price' => '$29',
            'period' => '/mo',
            'note' => 'or $299 yearly',
            'features' => array_fill(0, 4, 'Feature text goes here'),
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Enterprise plan',
            'price' => '$49',
            'period' => '/mo',
            'note' => 'or $499 yearly',
            'features' => array_fill(0, 5, 'Feature text goes here'),
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
    ],
])

<section {{ $attributes->merge(['class' => 'w-full bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto max-w-7xl">
        <div class="mb-12 flex max-w-3xl flex-col gap-3 md:mb-18 md:gap-4 lg:mb-20">
            @if ($tagline)
                <p class="font-semibold">{{ $tagline }}</p>
            @endif
            <div class="flex flex-col gap-5 md:gap-6">
                <h2 class="text-4xl font-bold leading-[1.2] md:text-5xl">{{ $heading }}</h2>
                @if ($description)
                    <p class="text-muted-foreground md:text-lg">{{ $description }}</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($plans as $plan)
                <x-ui.card class="justify-between gap-8 rounded-lg py-8 shadow-none">
                    <div class="flex flex-col gap-8">
                        <div class="flex flex-col items-center text-center">
                            <h3 class="text-lg font-bold leading-[1.4] md:text-xl">{{ $plan['name'] ?? '' }}</h3>
                            <p class="my-2 whitespace-nowrap font-bold">
                                <span dir="ltr"><span class="text-[2.5rem] leading-[1.2] md:text-5xl">{{ $plan['price'] ?? '' }}</span><span
                                    class="text-xl leading-[1.4] md:text-2xl">{{ $plan['period'] ?? '' }}</span></span>
                            </p>
                            @if (!empty($plan['note']))
                                <p class="text-muted-foreground">{{ $plan['note'] }}</p>
                            @endif
                        </div>

                        <ul class="flex flex-col gap-4 py-2">
                            @foreach ($plan['features'] ?? [] as $feature)
                                <li class="flex items-start gap-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="size-6 shrink-0" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <x-slot:footer>
                        <x-ui.button :href="$plan['buttonHref'] ?? null" size="lg" class="w-full">
                            {{ $plan['buttonLabel'] ?? 'Get started' }}</x-ui.button>
                    </x-slot:footer>
                </x-ui.card>
            @endforeach
        </div>
    </div>
</section>
