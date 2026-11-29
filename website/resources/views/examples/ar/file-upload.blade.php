<form class="w-full max-w-md" onsubmit="event.preventDefault()">
    <x-ui.file-upload name="attachments[]" multiple accept=".png,.jpg,.jpeg,.pdf" max-size="10MB"
        prompt="اسحب الملفات إلى هنا أو انقر للاستعراض"
        up-to="حتى :size"
        remove-label="إزالة :name"
        type-error="نوع الملف غير مسموح به."
        size-error="حجم الملف أكبر من :size." />
</form>
