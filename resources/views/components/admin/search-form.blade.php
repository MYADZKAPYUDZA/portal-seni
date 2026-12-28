@props(['action', 'placeholder' => 'Cari data...'])

<form method="GET" action="{{ $action }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
    <div class="relative min-w-0 flex-1 sm:w-64 sm:flex-none">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-outline" />
        <input
            type="search"
            name="q"
            value="{{ request()->string('q') }}"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $placeholder }}"
            class="input-field py-2.5 pl-9 text-sm"
        >
    </div>
    <button type="submit" class="btn-secondary !px-4 !py-2.5 !text-sm">Cari</button>
    @if (request()->filled('q'))
        <a href="{{ $action }}" class="text-sm font-medium text-on-surface-variant hover:text-primary">Reset</a>
    @endif
</form>
