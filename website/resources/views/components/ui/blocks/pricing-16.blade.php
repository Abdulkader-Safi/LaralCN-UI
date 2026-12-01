{{--
    Every piece of content is a prop, so you can drive this section from a CMS.
    Each plan carries a monthly price (price + period) and a yearly one
    (yearlyPrice + yearlyPeriod); the Monthly / Yearly tabs swap between them.
    A comparison row is ['label' => ..., 'values' => [...]] with one value per
    plan, in plan order: true draws a check, false or null leaves the cell
    empty, and a string ('10', 'Unlimited') is printed as-is.

    <x-ui.blocks.pricing-16
        tagline="Pricing"
        heading="Compare plans"
        description="Every plan includes SSL and daily backups."
        :plans="[
            ['name' => 'Starter', 'price' => '$9', 'period' => 'Per month', 'yearlyPrice' => '$90', 'yearlyPeriod' => 'Per year', 'description' => 'For side projects', 'buttonLabel' => 'Start free', 'buttonHref' => '/register'],
            ['name' => 'Team', 'price' => '$29', 'period' => 'Per month', 'yearlyPrice' => '$290', 'yearlyPeriod' => 'Per year', 'description' => 'For growing teams', 'buttonLabel' => 'Choose Team', 'buttonHref' => '/register?plan=team'],
        ]"
        :categories="[
            ['title' => 'Usage', 'features' => [
                ['label' => 'Projects', 'values' => ['3', 'Unlimited']],
                ['label' => 'Custom domains', 'values' => [false, true]],
            ]],
        ]"
    />
--}}
@props([
    'tagline' => 'Tagline',
    'heading' => 'Pricing plan',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
    'monthlyLabel' => 'Monthly',
    'yearlyLabel' => 'Yearly',
    'includedLabel' => 'Included',
    'notIncludedLabel' => 'Not included',
    'plans' => [
        [
            'name' => 'Basic',
            'price' => '$19',
            'period' => 'Per month',
            'yearlyPrice' => '$199',
            'yearlyPeriod' => 'Per year',
            'description' => 'Lorem ipsum dolor sit amet',
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Business',
            'price' => '$29',
            'period' => 'Per month',
            'yearlyPrice' => '$299',
            'yearlyPeriod' => 'Per year',
            'description' => 'Lorem ipsum dolor sit amet',
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
        [
            'name' => 'Enterprise',
            'price' => '$49',
            'period' => 'Per month',
            'yearlyPrice' => '$499',
            'yearlyPeriod' => 'Per year',
            'description' => 'Lorem ipsum dolor sit amet',
            'buttonLabel' => 'Get started',
            'buttonHref' => null,
        ],
    ],
    'categories' => array_fill(0, 3, [
        'title' => 'Feature Category',
        'features' => [
            ['label' => 'Feature text goes here', 'values' => ['10', '25', 'Unlimited']],
            ['label' => 'Feature text goes here', 'values' => [true, true, true]],
            ['label' => 'Feature text goes here', 'values' => [true, true, true]],
            ['label' => 'Feature text goes here', 'values' => [false, true, true]],
            ['label' => 'Feature text goes here', 'values' => [false, false, true]],
        ],
    ]),
])

<section {{ $attributes->merge(['class' => 'w-full bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto mb-12 flex max-w-3xl flex-col items-center gap-3 text-center md:mb-20 md:gap-4">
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

        <x-ui.tabs :tabs="['monthly' => $monthlyLabel, 'yearly' => $yearlyLabel]" class="mb-6 self-center md:mb-10">
            @foreach (['monthly', 'yearly'] as $billing)
                <x-slot :name="'tab_' . $billing">
                    {{-- On mobile the feature label gets a row of its own above
                         the values, so the plan columns keep the full width. --}}
                    <x-ui.table class="table-fixed">
                        <thead>
                            <tr class="border-b border-border">
                                <td class="hidden md:table-cell md:w-1/3"></td>
                                @foreach ($plans as $plan)
                                    <th scope="col"
                                        class="border-s border-border px-2 pb-4 text-start align-top font-normal first-of-type:border-s-0 md:px-6 md:pt-6 md:pb-6 md:first-of-type:border-s">
                                        <div class="flex h-full flex-col">
                                            <span class="text-sm font-bold md:text-xl">{{ $plan['name'] ?? '' }}</span>
                                            <span class="mt-1 text-lg font-bold leading-[1.2] md:mt-2 md:text-[3.5rem]">
                                                {{ $billing === 'yearly' ? $plan['yearlyPrice'] ?? '' : $plan['price'] ?? '' }}</span>
                                            <span class="text-xs font-semibold md:text-base">
                                                {{ $billing === 'yearly' ? $plan['yearlyPeriod'] ?? '' : $plan['period'] ?? '' }}</span>
                                            @if (!empty($plan['description']))
                                                <span class="mt-2 text-xs text-muted-foreground md:mt-4 md:text-base">
                                                    {{ $plan['description'] }}</span>
                                            @endif
                                            <x-ui.button :href="$plan['buttonHref'] ?? null"
                                                class="mt-4 w-full px-2 md:mt-6 md:h-10 md:px-6">
                                                {{ $plan['buttonLabel'] ?? 'Get started' }}</x-ui.button>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        @foreach ($categories as $category)
                            <tbody>
                                <tr class="border-b border-border">
                                    <th colspan="{{ count($plans) }}" scope="colgroup"
                                        class="pt-6 pb-4 text-start text-base font-bold md:text-xl">
                                        {{ $category['title'] ?? '' }}</th>
                                    {{-- Keeps the row as wide as the table on desktop without adding a
                                         phantom column on mobile, where the label column is hidden. --}}
                                    <td class="hidden md:table-cell"></td>
                                </tr>
                                @foreach ($category['features'] ?? [] as $feature)
                                    <tr class="border-b border-border md:hidden">
                                        <td colspan="{{ count($plans) }}" class="px-2 py-4">{{ $feature['label'] ?? '' }}</td>
                                    </tr>
                                    <tr class="border-b border-border">
                                        <th scope="row" class="hidden py-4 pe-6 text-start font-normal md:table-cell">
                                            {{ $feature['label'] ?? '' }}</th>
                                        @foreach ($plans as $i => $plan)
                                            @php($value = $feature['values'][$i] ?? null)
                                            <td
                                                class="border-s border-border px-2 py-4 text-center font-semibold first-of-type:border-s-0 md:px-6 md:first-of-type:border-s">
                                                @if ($value === true)
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        class="mx-auto size-5 md:size-6" aria-hidden="true">
                                                        <path d="M20 6 9 17l-5-5" />
                                                    </svg>
                                                    <span class="sr-only">{{ $includedLabel }}</span>
                                                @elseif ($value === false || $value === null)
                                                    <span class="sr-only">{{ $notIncludedLabel }}</span>
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        @endforeach
                    </x-ui.table>
                </x-slot>
            @endforeach
        </x-ui.tabs>
    </div>
</section>
