@php
    // In a real app these come from the controller.
    $commands = [
        'اقتراحات' => [
            ['label' => 'التقويم', 'value' => 'calendar'],
            ['label' => 'البحث عن رمز تعبيري', 'value' => 'emoji'],
            ['label' => 'الآلة الحاسبة', 'value' => 'calculator'],
        ],
        'الإعدادات' => [
            ['label' => 'الملف الشخصي', 'value' => 'profile', 'shortcut' => '⌘P'],
            ['label' => 'الفوترة', 'value' => 'billing', 'shortcut' => '⌘B'],
            ['label' => 'الإعدادات', 'value' => 'settings', 'shortcut' => '⌘S'],
        ],
        'الصفحات' => [
            ['label' => 'المكونات', 'href' => '/ar/components'],
        ],
    ];
@endphp

<div class="flex w-full flex-col items-center gap-3">
    <x-ui.command :groups="$commands" placeholder="بحث..."
        search-placeholder="اكتب أمرًا أو ابحث..." empty="لا توجد نتائج."
        label="لوحة الأوامر" />
    <p class="text-sm text-muted-foreground" data-command-demo-output>
        اضغط ⌘K أو انقر على الزر.</p>
</div>

<script>
    window.addEventListener('command-select', function(event) {
        document.querySelector('[data-command-demo-output]').textContent =
            'تم اختيار: ' + event.detail.label + ' (' + event.detail.value + ')';
    });
</script>
