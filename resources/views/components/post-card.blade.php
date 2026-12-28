@props(['post'])

<article {{ $attributes->merge(['class' => 'group card-surface flex h-full flex-col overflow-hidden transition-colors duration-300 hover:border-primary/40']) }}>
    <a href="{{ route('posts.show', $post->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-container">
        @if ($post->image_url)
            <img
                src="{{ $post->image_url }}"
                alt="{{ $post->title }}"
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
        <p class="type-label-sm text-on-surface-variant">
            {{ $post->published_at?->translatedFormat('d F Y') }}
        </p>

        <h3 class="mt-2 font-serif text-xl font-medium leading-snug text-on-surface">
            <a href="{{ route('posts.show', $post->slug) }}" class="transition-colors hover:text-primary">
                {{ $post->title }}
            </a>
        </h3>

        <p class="mt-3 text-sm leading-6 text-on-surface-variant">{{ $post->excerpt }}</p>

        <div class="mt-auto pt-5">
            <a href="{{ route('posts.show', $post->slug) }}" class="link-editorial no-underline hover:underline">
                Baca Selengkapnya
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" />
            </a>
        </div>
    </div>
</article>
