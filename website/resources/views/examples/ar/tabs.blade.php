<x-ui.tabs :tabs="['account' => 'الحساب', 'password' => 'كلمة المرور']" default="account" class="w-full max-w-md">
    <x-slot:tab_account>
        <div
            class="rounded-md border border-border p-4 text-sm text-muted-foreground">
            عدّل بيانات حسابك هنا.
        </div>
    </x-slot:tab_account>
    <x-slot:tab_password>
        <div
            class="rounded-md border border-border p-4 text-sm text-muted-foreground">
            غيّر كلمة المرور هنا.
        </div>
    </x-slot:tab_password>
</x-ui.tabs>
