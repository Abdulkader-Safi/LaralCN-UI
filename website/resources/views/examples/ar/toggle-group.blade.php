<div class="flex flex-col items-center gap-6">
    <x-ui.toggle-group name="align" variant="outline">
        <x-ui.toggle-group.item value="left" :pressed="true">يسار</x-ui.toggle-group.item>
        <x-ui.toggle-group.item value="center">وسط</x-ui.toggle-group.item>
        <x-ui.toggle-group.item value="right">يمين</x-ui.toggle-group.item>
    </x-ui.toggle-group>

    <x-ui.toggle-group name="style" :multiple="true">
        <x-ui.toggle-group.item value="bold" :pressed="true">عريض</x-ui.toggle-group.item>
        <x-ui.toggle-group.item value="italic">مائل</x-ui.toggle-group.item>
        <x-ui.toggle-group.item value="underline">تسطير</x-ui.toggle-group.item>
    </x-ui.toggle-group>
</div>
