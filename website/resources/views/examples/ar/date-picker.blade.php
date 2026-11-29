@php
    // In a real app these come from the controller.
    $dueAt = now()->addDays(3)->format('Y-m-d');
    $earliest = now()->format('Y-m-d');
@endphp

<form class="grid w-full max-w-xs gap-6" onsubmit="event.preventDefault()">
    <div class="grid gap-2">
        <x-ui.label for="due_at">تاريخ الاستحقاق</x-ui.label>
        <x-ui.date-picker id="due_at" name="due_at" :value="$dueAt"
            placeholder="اختر تاريخًا" previous-label="الشهر السابق"
            next-label="الشهر التالي" week-starts-on="6" />
    </div>

    <div class="grid gap-2">
        <x-ui.label for="stay">مدة الإقامة</x-ui.label>
        <x-ui.date-picker id="stay" name="stay" mode="range" :min="$earliest"
            placeholder="تاريخ الوصول والمغادرة" previous-label="الشهر السابق"
            next-label="الشهر التالي" week-starts-on="6"
            onchange="this.closest('form').querySelector('output').value = this.value" />
        <p class="text-sm text-muted-foreground">
            القيمة المرسلة: <output class="font-mono" dir="ltr">لا شيء بعد</output>
        </p>
    </div>
</form>
