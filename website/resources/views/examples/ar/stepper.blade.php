@php
    // Normally comes from the controller, e.g. the checkout step stored in the session.
    $steps = [
        ['title' => 'الحساب', 'description' => 'بياناتك', 'href' => '#account'],
        ['title' => 'الشحن', 'description' => 'عنوان التوصيل', 'href' => '#shipping'],
        ['title' => 'الدفع', 'description' => 'بطاقة أو تحويل'],
        ['title' => 'التأكيد', 'description' => 'المراجعة وإتمام الطلب'],
    ];
    $labels = ['complete' => 'مكتملة', 'current' => 'الخطوة الحالية', 'upcoming' => 'قادمة', 'error' => 'خطأ'];
@endphp

<div class="flex w-full max-w-2xl flex-col gap-10">
    <x-ui.stepper :steps="$steps" :current="3" label="التقدم" :labels="$labels" />

    <div class="grid gap-10 sm:grid-cols-2">
        <x-ui.stepper :steps="['الرفع', 'التحقق', 'الاستيراد']" :current="2" :error="2"
            orientation="vertical" label="التقدم" :labels="$labels" />

        <x-ui.stepper :steps="['تم الطلب', 'تم التغليف', 'تم الشحن', 'تم التسليم']" :current="5"
            orientation="vertical" label="التقدم" :labels="$labels" />
    </div>
</div>
