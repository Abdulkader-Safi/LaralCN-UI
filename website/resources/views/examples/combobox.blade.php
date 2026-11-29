@php
    // In a real app these come from the controller.
    $frameworks = [
        'laravel' => 'Laravel',
        'symfony' => 'Symfony',
        'rails' => 'Ruby on Rails',
        'django' => 'Django',
        'phoenix' => 'Phoenix',
        'nextjs' => 'Next.js',
        'sveltekit' => 'SvelteKit',
        'nuxt' => 'Nuxt',
    ];
@endphp

<div class="w-full max-w-xs space-y-2">
    <x-ui.label for="framework">Framework</x-ui.label>
    <x-ui.combobox id="framework" name="framework" :options="$frameworks"
        placeholder="Select framework..." search-placeholder="Search framework..."
        empty="No framework found." />
</div>
