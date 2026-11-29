<div class="flex flex-wrap items-center justify-center gap-2">
    <x-ui.button variant="outline"
        onclick="window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'تم الحفظ', description: 'حُفظت تغييراتك.' } }))">
        افتراضي
    </x-ui.button>
    <x-ui.button variant="outline" onclick="toast.success('حُدّث الملف الشخصي')">نجاح</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.error('فشل الدفع', { description: 'رُفضت بطاقتك.' })">خطأ</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.info('يتوفر إصدار جديد', { description: 'أعد تحميل الصفحة للتحديث.' })">معلومة</x-ui.button>
    <x-ui.button variant="outline"
        onclick="toast.warning('المساحة شبه ممتلئة', { duration: 0 })">تحذير (ثابت)</x-ui.button>

    {{-- Loading, then the same id turns it into a success. --}}
    <x-ui.button variant="outline"
        onclick="const id = toast.loading('جارٍ رفع report.pdf'); setTimeout(() => toast.success('اكتمل الرفع', { id, description: 'الملف report.pdf جاهز.' }), 2000)">
        وعد (Promise)
    </x-ui.button>

    {{-- The action fires a window event named 'undo-archive'. --}}
    <x-ui.button variant="outline"
        onclick="toast('أُرشفت الرسالة', { action: { label: 'تراجع', event: 'undo-archive' } })">
        إجراء التراجع
    </x-ui.button>

    <script>
        window.addEventListener('undo-archive', () => toast.info('استُعيدت الرسالة'));
    </script>

    <x-ui.toast position="bottom-left" label="الإشعارات" close-label="إغلاق" />
</div>
