<div>
    <x-ui.button variant="outline"
        onclick="window.dispatchEvent(new CustomEvent('toast', { detail: { title: 'تم الحفظ', description: 'حُفظت تغييراتك.' } }))">
        عرض الإشعار
    </x-ui.button>

    <x-ui.toast />
</div>
