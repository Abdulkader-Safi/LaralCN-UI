<x-ui.combobox name="framework" :options="$frameworks"
    placeholder="Select framework..." />

{{-- Preselected value, translated copy, disabled --}}
<x-ui.combobox name="country" :options="$countries" value="ae"
    search-placeholder="Search country..." empty="No country found." />
<x-ui.combobox name="plan" :options="$plans" disabled />

{{-- Livewire / Alpine: the attribute lands on the hidden input --}}
<x-ui.combobox wire:model.live="framework" :options="$frameworks" />

{{-- React to the value: change bubbles from the hidden input --}}
<x-ui.combobox name="framework" :options="$frameworks"
    onchange="console.log('Picked', event.target.value)" />
