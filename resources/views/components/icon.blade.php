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
        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('eye-off')
            <path d="M10.6 5.2A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.7 17.7 0 0 1-3.1 4" />
            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4.5-1" />
            <path d="m3 3 18 18" />
            @break
        @case('dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1" />
            <rect x="14" y="3" width="7" height="5" rx="1" />
            <rect x="14" y="12" width="7" height="9" rx="1" />
            <rect x="3" y="16" width="7" height="5" rx="1" />
            @break
        @case('palette')
            <path d="M12 3a9 9 0 1 0 0 18h1.5a2 2 0 0 0 1.6-3.2 1.8 1.8 0 0 1 1.4-2.8H18a3 3 0 0 0 3-3A9 9 0 0 0 12 3Z" />
            <circle cx="7.5" cy="11" r="1" />
            <circle cx="10" cy="7.5" r="1" />
            <circle cx="14.5" cy="7.5" r="1" />
            <circle cx="17" cy="11" r="1" />
            @break
        @case('article')
            <rect x="4" y="3" width="16" height="18" rx="1" />
            <path d="M8 8h8M8 12h8M8 16h5" />
            @break
        @case('school')
            <path d="m2 9 10-5 10 5-10 5L2 9Z" />
            <path d="M6 11v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
            <path d="M22 9v6" />
            @break
        @case('apartment')
            <path d="M3 21h18" />
            <path d="M5 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16" />
            <path d="M15 21V10h4v11" />
            <path d="M9 7h2M9 11h2M9 15h2" />
            @break
        @case('group')
            <circle cx="9" cy="8" r="3" />
            <path d="M3 20v-1a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v1" />
            <path d="M16 5.5a3 3 0 0 1 0 5.5" />
            <path d="M18 14a5 5 0 0 1 3 5v1" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5M12 8h.01" />
            @break
        @case('upload-file')
            <path d="M12 16V4" />
            <path d="m7 9 5-5 5 5" />
            <path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3" />
            @break
        @case('logout')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="m16 17 5-5-5-5" />
            <path d="M21 12H9" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('edit')
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z" />
            @break
        @case('trash')
            <path d="M3 6h18" />
            <path d="M8 6V4h8v2" />
            <path d="M5 6l1 14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-14" />
            <path d="M10 11v6M14 11v6" />
            @break
        @default
            <path d="M3 21h18" />
            <path d="M4 18h16" />
            <path d="M6 18v-7M10 18v-7M14 18v-7M18 18v-7" />
            <path d="m3 11 9-7 9 7Z" />
    @endswitch
</svg>
