@props(['items' => []])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-on-surface-variant sm:text-sm']) }}>
    @foreach ($items as $item)
        @if (! $loop->first)
            <x-icon name="chevron-right" class="h-3.5 w-3.5 shrink-0 text-outline" />
        @endif

        @if (! empty($item['url']) && ! $loop->last)
            <a href="{{ $item['url'] }}" class="transition-colors hover:text-primary">{{ $item['label'] }}</a>
        @else
            <span @if ($loop->last) aria-current="page" @endif class="text-on-surface">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
