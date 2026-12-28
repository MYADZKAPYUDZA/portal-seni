<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ trim($__env->yieldContent('title')) !== '' ? trim($__env->yieldContent('title')).' — Institut Seni dan Budaya Nusantara' : 'Institut Seni dan Budaya Nusantara' }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Institut Seni dan Budaya Nusantara: informasi profil, program studi, fasilitas, berita, pengumuman, galeri karya, dan agenda pameran.')">
    {{ app(Illuminate\Foundation\Vite::class)->fonts(['playfair-display', 'plus-jakarta-sans']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="flex min-h-screen flex-col bg-surface font-sans text-on-surface"
    x-data="{ mobileMenuOpen: false }"
    :class="{ 'overflow-hidden': mobileMenuOpen }"
    x-on:keydown.escape.window="mobileMenuOpen = false"
    x-on:resize.window="if (window.innerWidth >= 1280) mobileMenuOpen = false"
>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-outline-variant/40 bg-surface/95 backdrop-blur">
        <div class="container-site flex items-center justify-between gap-3 py-3.5 sm:py-4">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2.5 sm:gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                    <x-icon name="museum" class="h-5 w-5" />
                </span>
                <span class="max-w-[200px] font-serif text-[15px] font-semibold leading-tight text-on-surface transition-colors group-hover:text-primary sm:max-w-[270px] sm:text-lg xl:max-w-[230px]">
                    Institut Seni dan Budaya Nusantara
                </span>
            </a>

            <nav class="hidden items-center gap-5 xl:flex" aria-label="Navigasi utama">
                @php
                    $navItems = [
                        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
                        ['label' => 'Program Studi', 'url' => route('study-programs.index'), 'active' => request()->routeIs('study-programs.*')],
                        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
                        ['label' => 'Galeri Karya', 'url' => route('artworks.index'), 'active' => request()->routeIs('artworks.*')],
                        ['label' => 'Pameran', 'url' => route('exhibitions.index'), 'active' => request()->routeIs('exhibitions.*')],
                        ['label' => 'Berita', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
                        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @class([
                            'border-b-2 py-2 text-[13px] transition-colors',
                            'border-primary font-semibold text-primary' => $item['active'],
                            'border-transparent font-medium text-on-surface-variant hover:text-primary' => ! $item['active'],
                        ])
                        @if ($item['active']) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <a
                    href="{{ Route::has('login') ? route('login') : url('/login') }}"
                    class="hidden items-center rounded border border-on-surface px-4 py-2 text-[13px] font-medium text-on-surface transition-colors hover:bg-surface-container-low xl:inline-flex"
                >Login Admin</a>

                <button
                    type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded border border-outline-variant/60 text-on-surface transition-colors hover:bg-surface-container-low xl:hidden"
                    x-on:click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen"
                    aria-controls="mobile-drawer"
                    aria-label="Buka menu navigasi"
                >
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
            </div>
        </div>
    </header>

    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 bg-on-surface/40 xl:hidden"
        x-on:click="mobileMenuOpen = false"
        aria-hidden="true"
    ></div>

    <aside
        id="mobile-drawer"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 flex w-[86vw] max-w-xs flex-col border-l border-outline-variant/50 bg-surface shadow-xl xl:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi"
    >
        <div class="flex items-center justify-between border-b border-outline-variant/40 px-5 py-4">
            <span class="type-label-sm text-on-surface-variant">Menu Navigasi</span>
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant/60 text-on-surface hover:bg-surface-container-low"
                x-on:click="mobileMenuOpen = false"
                aria-label="Tutup menu navigasi"
            >
                <x-icon name="close" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 divide-y divide-outline-variant/40 overflow-y-auto px-5" aria-label="Navigasi seluler">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @class([
                        'flex items-center justify-between py-3.5 text-[15px]',
                        'font-semibold text-primary' => $item['active'],
                        'font-medium text-on-surface hover:text-primary' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >
                    <span>{{ $item['label'] }}</span>
                    <x-icon name="chevron-right" class="h-4 w-4 shrink-0 opacity-60" />
                </a>
            @endforeach
        </nav>

        <div class="border-t border-outline-variant/40 p-5">
            <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn-secondary w-full">
                Login Admin
            </a>
        </div>
    </aside>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-outline-variant/50 bg-surface-container-low">
        <div class="container-site grid grid-cols-1 gap-10 py-14 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                        <x-icon name="museum" class="h-5 w-5" />
                    </span>
                    <h2 class="font-serif text-xl font-semibold leading-snug">Institut Seni dan Budaya Nusantara</h2>
                </div>
                <p class="mt-4 max-w-md text-sm leading-6 text-on-surface-variant">
                    Pusat pendidikan tinggi seni, penelitian budaya, dan ruang kuratorial kontemporer yang berakar pada kekayaan tradisi Nusantara.
                </p>
                <p class="mt-5 type-label-sm text-primary">Arsip &amp; Galeri Kuratorial</p>
            </div>

            <div class="lg:col-span-3">
                <p class="type-label-sm text-on-surface">Navigasi</p>
                <ul class="mt-4 grid grid-cols-1 gap-x-6 gap-y-2.5 text-sm text-on-surface-variant sm:grid-cols-2 lg:grid-cols-1">
                    <li><a href="{{ route('profile') }}" class="transition-colors hover:text-primary">Profil</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="transition-colors hover:text-primary">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="transition-colors hover:text-primary">Fasilitas</a></li>
                    <li><a href="{{ route('artworks.index') }}" class="transition-colors hover:text-primary">Galeri Karya</a></li>
                    <li><a href="{{ route('exhibitions.index') }}" class="transition-colors hover:text-primary">Pameran</a></li>
                    <li><a href="{{ route('posts.index') }}" class="transition-colors hover:text-primary">Berita</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="transition-colors hover:text-primary">Pengumuman</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <p class="type-label-sm text-on-surface">Kontak Kampus</p>
                <address class="mt-4 space-y-2 not-italic text-sm leading-6 text-on-surface-variant">
                    <p>Jl. Kebudayaan No. 18, Yogyakarta 55281</p>
                    <p class="break-words">sekretariat@isbn.ac.id</p>
                    <p>(0274) 551-8900</p>
                </address>
            </div>
        </div>

        <div class="border-t border-outline-variant/40 py-6">
            <div class="container-site flex flex-col gap-2 text-xs text-on-surface-variant sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Institut Seni dan Budaya Nusantara. Seluruh hak cipta dilindungi.</p>
                <p>Pusat Kajian, Pelestarian, dan Pengembangan Seni Budaya Indonesia</p>
            </div>
        </div>
    </footer>
</body>
</html>
