@props(['exhibition', 'showStatus' => true])

@php
    $statusBadgeClasses = match ($exhibition->status) {
        'akan-datang' => 'border-primary/20 bg-surface/95 text-primary',
        'berlangsung' => 'border-tertiary bg-tertiary text-on-tertiary',
        default => 'border-outline-variant/60 bg-surface-container-high text-on-surface-variant',
    };
@endphp

<article {{ $attributes->merge(['class' => 'group card-surface flex h-full flex-col overflow-hidden transition-colors duration-300 hover:border-primary/40']) }}>
    <a href="{{ route('exhibitions.show', $exhibition->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-container">
        @if ($exhibition->poster_url)
            <img
                src="{{ $exhibition->poster_url }}"
                alt="{{ $exhibition->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
        @else
            <div class="flex h-full flex-col items-center justify-center gap-2 px-4 text-center text-on-surface-variant">
                <x-icon name="image" class="h-9 w-9 text-outline" />
                <span class="text-xs">Poster belum tersedia</span>
            </div>
        @endif

        @if ($showStatus)
            <span class="absolute left-3 top-3 rounded border px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.06em] {{ $statusBadgeClasses }}">
                {{ $exhibition->status_label }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <p class="flex items-start gap-2 text-xs font-medium leading-5 text-on-surface-variant">
            <x-icon name="calendar" class="mt-0.5 h-4 w-4 shrink-0 text-primary" />
            <span>{{ $exhibition->date_range_label }}</span>
        </p>

        <h3 class="mt-3 font-serif text-xl font-medium leading-snug text-on-surface sm:text-[22px]">
            <a href="{{ route('exhibitions.show', $exhibition->slug) }}" class="transition-colors hover:text-primary">
                {{ $exhibition->title }}
            </a>
        </h3>

        <p class="mt-2.5 flex items-start gap-1.5 text-sm leading-5 text-on-surface-variant">
            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-outline" />
            <span>{{ $exhibition->location }}</span>
        </p>

        <div class="mt-auto pt-5">
            <a href="{{ route('exhibitions.show', $exhibition->slug) }}" class="link-editorial no-underline hover:underline">
                Lihat Detail
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
