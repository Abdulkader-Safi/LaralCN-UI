<x-ui.tooltip text="Add to library">
    <x-ui.button variant="outline">Hover me</x-ui.button>
</x-ui.tooltip>

{{-- side: top (default), bottom, start or end. start and end follow
     dir="rtl"; left and right stay physical. --}}
<x-ui.tooltip text="Deletes the project for everyone" side="end">
    <x-ui.button variant="destructive">Delete</x-ui.button>
</x-ui.tooltip>
