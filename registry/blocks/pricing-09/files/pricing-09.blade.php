{{--
    Every piece of content is a prop, so you can drive this section from a CMS.
    periods labels the switch (key => label), and plans holds one list of
    plans per period key. A plan is ['name', 'price', 'period', 'features',
    'buttonLabel', 'buttonHref']. The switch is the tabs component.

    <x-ui.blocks.pricing-09
        heading="Simple pricing"
        :periods="['monthly' => 'Monthly', 'yearly' => 'Yearly (save 20%)']"
        :plans="[
            'monthly' => [
                ['name' => 'Solo', 'price' => '$9', 'period' => '/mo', 'features' => ['1 seat'], 'buttonHref' => '/register'],
                ['name' => 'Team', 'price' => '$29', 'period' => '/mo', 'features' => ['20 seats', 'SSO'], 'buttonHref' => '/register?plan=team'],
            ],
            'yearly' => [
                ['name' => 'Solo', 'price' => '$86', 'period' => '/yr', 'features' => ['1 seat'], 'buttonHref' => '/register?yearly=1'],
                ['name' => 'Team', 'price' => '$278', 'period' => '/yr', 'features' => ['20 seats', 'SSO'], 'buttonHref' => '/register?plan=team&yearly=1'],
            ],
        ]"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Pricing plan',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'periods' => ['monthly' => 'Monthly', 'yearly' => 'Yearly'],
    'plans' => [
        'monthly' => [
            [
                'name' => 'Basic plan',
                'price' => '$19',
                'period' => '/mo',
                'features' => ['Feature text goes here', 'Feature text goes here', 'Feature text goes here'],
                'buttonLabel' => 'Get started',
                'buttonHref' => null,
            ],
            [
                'name' => 'Business plan',
                'price' => '$29',
                'period' => '/mo',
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
        'yearly' => [
            [
                'name' => 'Basic plan',
                'price' => '$190',
                'period' => '/yr',
                'features' => ['Feature text goes here', 'Feature text goes here', 'Feature text goes here'],
                'buttonLabel' => 'Get started',
                'buttonHref' => null,
            ],
            [
                'name' => 'Business plan',
                'price' => '$290',
                'period' => '/yr',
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
    ],
])

<section {{ $attributes->merge(['class' => 'bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto mb-8 max-w-3xl text-center md:mb-10">
            <p class="mb-3 font-semibold md:mb-4">{{ $tagline }}</p>
            <h2 class="mb-5 text-4xl font-bold leading-[1.2] md:mb-6 md:text-5xl">{{ $heading }}</h2>
            <p class="md:text-lg">{{ $description }}</p>
        </div>

        <x-ui.tabs :tabs="$periods" class="mx-auto">
            @foreach ($periods as $period => $label)
                <x-slot :name="'tab_' . $period">
                    <div class="mt-10 grid grid-cols-1 gap-8 md:mt-12 md:grid-cols-2">
                        @foreach ($plans[$period] ?? [] as $plan)
                            <x-ui.card class="justify-between gap-8 py-6 md:py-8 md:[&>div]:px-8">
                                <div class="flex flex-col gap-6 md:gap-8">
                                    <div class="flex flex-col gap-2 text-center">
                                        <h3 class="text-lg font-bold leading-[1.4] md:text-xl">{{ $plan['name'] ?? '' }}</h3>
                                        <p class="font-bold">
                                            <span class="text-5xl leading-[1.2]">{{ $plan['price'] ?? '' }}</span><span
                                                class="text-2xl leading-[1.4]">{{ $plan['period'] ?? '' }}</span>
                                        </p>
                                    </div>

                                    <ul class="flex flex-col gap-4 py-2">
                                        @foreach ($plan['features'] ?? [] as $feature)
                                            <li class="flex items-start gap-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="size-6 shrink-0" aria-hidden="true">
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
                </x-slot>
            @endforeach
        </x-ui.tabs>
    </div>
</section>
