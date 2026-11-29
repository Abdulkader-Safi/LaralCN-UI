@php
    // In a real app these come from the controller.
    $columns = [
        'status' => 'Status',
        'email' => 'Email',
        'amount' => [
            'label' => 'Amount',
            'align' => 'end',
            'format' => fn ($cents) => '$' . number_format($cents / 100, 2),
        ],
    ];

    $payments = [
        ['id' => 'm5gr84i9', 'status' => 'Success', 'email' => 'ken99@example.com', 'amount' => 31600],
        ['id' => '3u1reuv4', 'status' => 'Success', 'email' => 'abe45@example.com', 'amount' => 24200],
        ['id' => 'derv1ws0', 'status' => 'Processing', 'email' => 'monserrat44@example.com', 'amount' => 83700],
        ['id' => '5kma53ae', 'status' => 'Success', 'email' => 'silas22@example.com', 'amount' => 87400],
        ['id' => 'bhqecj4p', 'status' => 'Failed', 'email' => 'carmella@example.com', 'amount' => 72100],
        ['id' => 'p0r8sd2k', 'status' => 'Pending', 'email' => 'lina.haddad@example.com', 'amount' => 4500],
        ['id' => 'x7c2lm9q', 'status' => 'Success', 'email' => 'omar.k@example.com', 'amount' => 129900],
        ['id' => 'h3n6tz1w', 'status' => 'Processing', 'email' => 'jules@example.com', 'amount' => 15000],
    ];
@endphp

<x-ui.data-table :columns="$columns" :rows="$payments" sortable selectable searchable :per-page="5"
    class="w-full max-w-2xl" />
