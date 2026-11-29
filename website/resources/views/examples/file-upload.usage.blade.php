{{-- Several files, checked against accept and max-size in the browser --}}
<x-ui.file-upload name="attachments[]" multiple accept=".png,.jpg,.pdf" max-size="10MB" />

{{-- One image; a new pick replaces the old one --}}
<x-ui.file-upload name="avatar" accept="image/*" max-size="2MB" />

{{-- Error state from server validation, custom copy --}}
<x-ui.file-upload name="contract" accept=".pdf" :invalid="$errors->has('contract')"
    prompt="Drop the signed contract here" hint="PDF only" />

{{-- Livewire (WithFileUploads): wire:model lands on the native input --}}
<x-ui.file-upload wire:model="photos" multiple accept="image/*" />

<script>
    // The input fires a normal change event after every drop or removal.
    const field = document.querySelector('input[name="attachments[]"]');
    field.addEventListener('change', () => console.log(field.files.length));

    // Uploading is up to you, for example:
    // fetch('/upload', { method: 'POST', body: new FormData(field.form) });
</script>
