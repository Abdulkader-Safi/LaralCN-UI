<x-ui.accordion :items="[
    'a' => 'هل هو متاح لذوي الاحتياجات؟',
    'b' => 'هل هو منسّق؟',
    'c' => 'هل هو متحرك؟',
]" class="w-full max-w-md">
    <x-slot:item_a>نعم. يتبع نمط الإفصاح في WAI-ARIA.</x-slot:item_a>
    <x-slot:item_b>نعم. يستخدم رموز السمة لديك مباشرة.</x-slot:item_b>
    <x-slot:item_c>نعم. ينفتح بانزلاق عبر السكربت المرفق مع المكوّن.</x-slot:item_c>
</x-ui.accordion>
