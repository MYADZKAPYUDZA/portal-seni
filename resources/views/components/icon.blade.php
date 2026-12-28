@props(['name' => 'museum', 'class' => 'h-5 w-5'])

<svg
    {{ $attributes->merge([
        'class' => $class,
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.75',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
    ]) }}
>
    @switch($name)
        @case('arrow-right')
            <path d="M5 12h14" />
            <path d="m13 6 6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19 12H5" />
            <path d="m11 18-6-6 6-6" />
            @break
        @case('menu')
            <path d="M4 7h16" />
            <path d="M4 12h16" />
            <path d="M4 17h16" />
            @break
        @case('close')
            <path d="m6 6 12 12" />
            <path d="M18 6 6 18" />
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="1" />
            <path d="M16 3v4M8 3v4M3 11h18" />
            @break
        @case('map-pin')
            <path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
            @break
        @case('image')
            <rect x="3" y="4" width="18" height="16" rx="1" />
            <circle cx="9" cy="9" r="2" />
            <path d="m21 15-5-5L6 20" />
            <path d="m3 17 4-4 4 4" />
            @break
        @case('chevron-right')
            <path d="m9 6 6 6-6 6" />
            @break
        @case('chevron-left')
            <path d="m15 6-6 6 6 6" />
            @break
        @default
            <path d="M3 21h18" />
            <path d="M4 18h16" />
            <path d="M6 18v-7M10 18v-7M14 18v-7M18 18v-7" />
            <path d="m3 11 9-7 9 7Z" />
    @endswitch
</svg>
