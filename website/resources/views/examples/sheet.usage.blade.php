{{-- side: end (default), start, top or bottom. start and end follow
     dir="rtl"; left and right stay physical. --}}
<x-ui.sheet side="end" title="Edit profile" description="Update your details.">
    <x-slot:trigger>
        <x-ui.button variant="outline">Open</x-ui.button>
    </x-slot:trigger>

    <div class="px-4">Body content…</div>

    <x-slot:footer>
        <x-ui.button>Save changes</x-ui.button>
    </x-slot:footer>
</x-ui.sheet>
