<x-ui.alert-dialog title="حذف هذا المشروع؟"
    description="سيُحذف المشروع وكل ما فيه. لا يمكن التراجع عن ذلك.">
    <x-slot:trigger>
        <x-ui.button variant="destructive">حذف المشروع</x-ui.button>
    </x-slot:trigger>

    <x-slot:footer>
        <x-ui.button variant="outline" data-ui-alert-dialog-close>إلغاء</x-ui.button>
        <x-ui.button variant="destructive" data-ui-alert-dialog-close>حذف</x-ui.button>
    </x-slot:footer>
</x-ui.alert-dialog>
