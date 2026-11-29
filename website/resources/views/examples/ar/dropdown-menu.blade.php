<x-ui.dropdown-menu>
    <x-slot:trigger>
        <x-ui.button variant="outline">فتح القائمة</x-ui.button>
    </x-slot:trigger>

    <button role="menuitem"
        class="block w-full rounded-sm px-3 py-1.5 text-start text-sm hover:bg-accent hover:text-accent-foreground">
        الملف الشخصي
    </button>
    <button role="menuitem"
        class="block w-full rounded-sm px-3 py-1.5 text-start text-sm hover:bg-accent hover:text-accent-foreground">
        الإعدادات
    </button>
    <x-ui.separator class="my-1" />
    <button role="menuitem"
        class="block w-full rounded-sm px-3 py-1.5 text-start text-sm text-destructive hover:bg-accent">
        تسجيل الخروج
    </button>
</x-ui.dropdown-menu>
