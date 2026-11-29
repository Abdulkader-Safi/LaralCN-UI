<x-ui.sheet title="تعديل الملف الشخصي"
    description="عدّل ملفك الشخصي هنا. انقر حفظ عند الانتهاء.">
    <x-slot:trigger>
        <x-ui.button variant="outline">فتح</x-ui.button>
    </x-slot:trigger>

    <div class="grid gap-4 px-4">
        <div class="grid gap-2">
            <x-ui.label for="sheet-name">الاسم</x-ui.label>
            <x-ui.input id="sheet-name" value="سامي خالد" />
        </div>
        <div class="grid gap-2">
            <x-ui.label for="sheet-username">اسم المستخدم</x-ui.label>
            <x-ui.input id="sheet-username" value="@peduarte" />
        </div>
    </div>

    <x-slot:footer>
        <x-ui.button>حفظ التغييرات</x-ui.button>
    </x-slot:footer>
</x-ui.sheet>
