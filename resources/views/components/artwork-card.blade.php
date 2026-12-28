@props(['artwork'])

<article {{ $attributes->merge(['class' => 'group card-surface flex h-full flex-col overflow-hidden transition-colors duration-300 hover:border-primary/40']) }}>
    <a href="{{ route('artworks.show', $artwork->slug) }}" class="relative block aspect-[4/5] overflow-hidden bg-surface-container">
        @if ($artwork->image_url)
            <img
                src="{{ $artwork->image_url }}"
                alt="{{ $artwork->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
        @else
            <div class="flex h-full flex-col items-center justify-center gap-2 px-4 text-center text-on-surface-variant">
                <x-icon name="image" class="h-9 w-9 text-outline" />
                <span class="text-xs">Foto belum tersedia</span>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-xs">
            <span class="font-semibold uppercase tracking-[0.06em] text-primary">{{ $artwork->category }}</span>
            <span class="text-on-surface-variant">{{ $artwork->year }}</span>
        </div>

        <h3 class="font-serif text-xl font-medium leading-snug text-on-surface">
            <a href="{{ route('artworks.show', $artwork->slug) }}" class="transition-colors hover:text-primary">
                {{ $artwork->title }}
            </a>
        </h3>

        <p class="mt-1.5 text-sm leading-6 text-on-surface-variant">{{ $artwork->artist_name }}</p>
    </div>
</article>
