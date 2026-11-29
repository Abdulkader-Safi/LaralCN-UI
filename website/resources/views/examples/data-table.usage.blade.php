{{-- Plain columns, nothing interactive --}}
<x-ui.data-table :columns="['email' => 'Email', 'amount' => 'Amount']" :rows="$payments" />

{{-- Every feature on. `format` changes what a cell shows; the raw value still sorts. --}}
<x-ui.data-table
    :columns="[
        'email' => 'Email',
        'amount' => ['label' => 'Amount', 'align' => 'end', 'format' => fn ($cents) => '$' . number_format($cents / 100, 2)],
    ]"
    :rows="$payments" sortable selectable searchable :per-page="10" />

{{-- Inside a form the checked rows submit as ids[] --}}
<form method="POST" action="/payments/bulk-refund">
    @csrf
    <x-ui.data-table :columns="$columns" :rows="$payments" selectable select-name="ids" row-key="id" />
    <x-ui.button type="submit">Refund selected</x-ui.button>
</form>

{{-- Large data: paginate on the server and render the pagination component below --}}
<x-ui.data-table :columns="$columns" :rows="$payments->items()" sortable />

<script>
    document.addEventListener('data-table-select', (event) => {
        console.log(event.detail.selected); // ['m5gr84i9', ...]
    });
</script>
