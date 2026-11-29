@php
    // In a real app these come from the controller.
    $frameworks = [
        'laravel' => 'لارافيل',
        'symfony' => 'سيمفوني',
        'rails' => 'روبي أون ريلز',
        'django' => 'جانغو',
        'phoenix' => 'فينيكس',
        'nextjs' => 'نكست جي إس',
        'sveltekit' => 'سفيلت كيت',
        'nuxt' => 'نكست',
    ];
@endphp

<div class="w-full max-w-xs space-y-2">
    <x-ui.label for="framework">إطار العمل</x-ui.label>
    <x-ui.combobox id="framework" name="framework" :options="$frameworks"
        placeholder="اختر إطار العمل..." search-placeholder="ابحث عن إطار عمل..."
        empty="لم يُعثر على إطار عمل." />
</div>
