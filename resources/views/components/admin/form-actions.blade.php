@props(['cancelUrl', 'label' => 'Simpan Data'])

<div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-6">
    <a href="{{ $cancelUrl }}" class="btn-secondary">Batal</a>
    <button type="submit" class="btn-primary">{{ $label }}</button>
</div>
