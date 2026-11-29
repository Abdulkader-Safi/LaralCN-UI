@php
    // Normally comes from the controller, e.g. the checkout step stored in the session.
    $steps = [
        ['title' => 'Account', 'description' => 'Your details', 'href' => '#account'],
        ['title' => 'Shipping', 'description' => 'Where it goes', 'href' => '#shipping'],
        ['title' => 'Payment', 'description' => 'Card or transfer'],
        ['title' => 'Confirm', 'description' => 'Review and place'],
    ];
@endphp

<div class="flex w-full max-w-2xl flex-col gap-10">
    <x-ui.stepper :steps="$steps" :current="3" />

    <div class="grid gap-10 sm:grid-cols-2">
        <x-ui.stepper :steps="['Upload', 'Validate', 'Import']" :current="2" :error="2"
            orientation="vertical" />

        <x-ui.stepper :steps="['Order placed', 'Packed', 'Shipped', 'Delivered']" :current="5"
            orientation="vertical" />
    </div>
</div>
