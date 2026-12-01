{{--
    Two-column FAQ: title, text and a contact button beside questions in
    bordered accordion cards. Every piece of content is a prop.
    Each item is ['question' => ..., 'answer' => ...]. Set :schema="true" to
    print FAQPage JSON-LD for search engines.

    <x-ui.blocks.faq-05
        heading="Frequently asked questions"
        description="Everything you need to know about billing and accounts."
        :items="[
            ['question' => 'Can I cancel at any time?', 'answer' => 'Yes. Cancel from your billing page and you keep access until the period ends.'],
            ['question' => 'Do you offer refunds?', 'answer' => 'We refund any payment made in the last 14 days.'],
        ]"
        cta-label="Contact us"
        cta-href="/contact"
        :schema="true"
    />
--}}
@props([
    'heading' => 'FAQs',
    'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.',
    'items' => array_fill(0, 5, [
        'question' => 'Question text goes here',
        'answer' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. Nunc ut sem vitae risus tristique posuere.',
    ]),
    'ctaLabel' => 'Contact',
    'ctaHref' => '#',
    'schema' => false,
])

<section {{ $attributes->merge(['class' => 'w-full bg-background px-[5%] py-16 text-foreground md:py-24 lg:py-28']) }}>
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-y-12 md:grid-cols-[.75fr_1fr] md:gap-x-12 lg:gap-x-20">
            <div class="flex flex-col items-start gap-5 md:gap-6">
                <h2 class="text-4xl font-bold leading-[1.2] md:text-5xl">{{ $heading }}</h2>
                <p class="md:text-lg">{{ $description }}</p>
                <x-ui.button variant="outline" :href="$ctaHref" class="mt-1 md:mt-2">{{ $ctaLabel }}</x-ui.button>
            </div>
            <x-ui.accordion :items="array_column($items, 'question')"
                class="flex w-full flex-col gap-4 [&>div]:border [&>div]:border-border [&>div]:bg-card [&>div:last-child]:border-b [&>div]:px-5 md:[&>div]:px-6 [&_[data-ui-accordion-trigger]]:py-4 [&_[data-ui-accordion-trigger]]:text-base [&_[data-ui-accordion-trigger]]:font-bold md:[&_[data-ui-accordion-trigger]]:py-5 md:[&_[data-ui-accordion-trigger]]:text-lg [&_[data-ui-accordion-content]]:pb-5 [&_[data-ui-accordion-content]]:text-base md:[&_[data-ui-accordion-content]]:pb-6">
                @foreach ($items as $i => $item)
                    <x-slot :name="'item_' . $i">{{ $item['answer'] ?? '' }}</x-slot>
                @endforeach
            </x-ui.accordion>
    </div>

    @if ($schema)
        @php
            // Built in a php block: Blade would read the '@context' key below as a directive anywhere else.
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['question'] ?? '',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer'] ?? ''],
                ], array_values($items)),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
</section>
