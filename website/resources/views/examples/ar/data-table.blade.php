@php
    // In a real app these come from the controller.
    $columns = [
        'status' => 'الحالة',
        'email' => 'البريد الإلكتروني',
        'amount' => [
            'label' => 'المبلغ',
            'align' => 'end',
            'format' => fn ($cents) => '$' . number_format($cents / 100, 2),
        ],
    ];

    $payments = [
        ['id' => 'm5gr84i9', 'status' => 'ناجحة', 'email' => 'ken99@example.com', 'amount' => 31600],
        ['id' => '3u1reuv4', 'status' => 'ناجحة', 'email' => 'abe45@example.com', 'amount' => 24200],
        ['id' => 'derv1ws0', 'status' => 'قيد المعالجة', 'email' => 'monserrat44@example.com', 'amount' => 83700],
        ['id' => '5kma53ae', 'status' => 'ناجحة', 'email' => 'silas22@example.com', 'amount' => 87400],
        ['id' => 'bhqecj4p', 'status' => 'فاشلة', 'email' => 'carmella@example.com', 'amount' => 72100],
        ['id' => 'p0r8sd2k', 'status' => 'معلقة', 'email' => 'lina.haddad@example.com', 'amount' => 4500],
        ['id' => 'x7c2lm9q', 'status' => 'ناجحة', 'email' => 'omar.k@example.com', 'amount' => 129900],
        ['id' => 'h3n6tz1w', 'status' => 'قيد المعالجة', 'email' => 'jules@example.com', 'amount' => 15000],
    ];
@endphp

<x-ui.data-table :columns="$columns" :rows="$payments" sortable selectable searchable :per-page="5"
    class="w-full max-w-2xl"
    empty="لا توجد نتائج."
    search-placeholder="تصفية..."
    search-label="تصفية الصفوف"
    select-all-label="تحديد كل الصفوف"
    select-row-label="تحديد الصف"
    selected-label="تم تحديد :selected من :total صف."
    previous-label="السابق"
    next-label="التالي"
    page-label="الصفحة :page من :pages" />
