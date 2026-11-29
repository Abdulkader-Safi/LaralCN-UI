<x-ui.dialog title="هل أنت متأكد؟" description="لا يمكن التراجع عن هذا الإجراء.">
    <x-slot:trigger>
        <x-ui.button variant="outline">فتح النافذة</x-ui.button>
    </x-slot:trigger>

    <p class="text-sm text-muted-foreground">
        سيُحذف المشروع وكل بياناته نهائيًا.
    </p>

    <x-slot:footer>
        <x-ui.button variant="outline"
            data-ui-dialog-close>إلغاء</x-ui.button>
        <x-ui.button variant="destructive">حذف</x-ui.button>
    </x-slot:footer>
</x-ui.dialog>
