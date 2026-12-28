@props([
    'title' => 'Data belum tersedia',
    'message' => 'Belum ada data untuk ditampilkan saat ini.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-dashed border-outline-variant bg-surface-container-low/60 px-6 py-12 text-center sm:px-12']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-primary">
        <x-icon name="museum" class="h-6 w-6" />
    </div>
    <h3 class="mt-4 font-serif text-xl font-medium text-on-surface">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-on-surface-variant">{{ $message }}</p>

    @if ($actionLabel && $actionUrl)
        <div class="mt-6">
            <a href="{{ $actionUrl }}" class="btn-secondary">{{ $actionLabel }}</a>
        </div>
    @endif
</div>
