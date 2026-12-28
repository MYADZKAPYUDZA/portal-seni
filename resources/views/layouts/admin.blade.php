<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Admin ISBN | Institut Seni dan Budaya Nusantara</title>
    {{ app(Illuminate\Foundation\Vite::class)->fonts(['playfair-display', 'plus-jakarta-sans']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-background font-sans text-on-background antialiased"
    x-data="{ mobileMenuOpen: false }"
    :class="{ 'overflow-hidden': mobileMenuOpen }"
    x-on:keydown.escape.window="mobileMenuOpen = false"
    x-on:resize.window="if (window.innerWidth >= 1024) mobileMenuOpen = false"
>
    @php
        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $navItems = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Berita', 'url' => route('admin.posts.index'), 'icon' => 'article', 'active' => request()->routeIs('admin.posts.*')],
            ['label' => 'Pengumuman', 'url' => route('admin.announcements.index'), 'icon' => 'info', 'active' => request()->routeIs('admin.announcements.*')],
            ['label' => 'Data Karya', 'url' => route('admin.artworks.index'), 'icon' => 'palette', 'active' => request()->routeIs('admin.artworks.*')],
            ['label' => 'Pameran', 'url' => route('admin.exhibitions.index'), 'icon' => 'museum', 'active' => request()->routeIs('admin.exhibitions.*')],
            ...($isAdmin ? [
                ['label' => 'Program Studi', 'url' => route('admin.study-programs.index'), 'icon' => 'school', 'active' => request()->routeIs('admin.study-programs.*')],
                ['label' => 'Fasilitas', 'url' => route('admin.facilities.index'), 'icon' => 'apartment', 'active' => request()->routeIs('admin.facilities.*')],
                ['label' => 'Profil', 'url' => route('admin.profile.index'), 'icon' => 'info', 'active' => request()->routeIs('admin.profile.*')],
                ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'icon' => 'group', 'active' => request()->routeIs('admin.users.*')],
            ] : []),
        ];
    @endphp

    <div class="mx-auto flex min-h-screen w-full max-w-[1366px] bg-background">
        <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col justify-between border-r border-outline-variant bg-surface-container-low px-5 py-6 lg:flex">
            <div class="flex flex-col gap-6">
                <div class="flex items-center gap-3 border-b border-outline-variant pb-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-primary text-on-primary">
                        <x-icon name="museum" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-semibold leading-tight text-on-surface">Admin ISBN</p>
                        <p class="type-label-sm mt-1 text-on-surface-variant">Panel Kuratorial</p>
                    </div>
                </div>

                <div class="rounded-lg border border-outline-variant/60 bg-surface-container-lowest px-3.5 py-3">
                    <p class="truncate text-sm font-semibold text-on-surface">{{ auth()->user()->name }}</p>
                    <p class="type-label-sm mt-1 text-primary">{{ $isAdmin ? 'Administrator' : 'Editor' }}</p>
                </div>

                <nav class="flex flex-col gap-1" aria-label="Navigasi Admin">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['url'] }}"
                            @class([
                                'flex items-center gap-3 rounded py-2.5 pl-3 text-sm transition-colors',
                                'border-l-2 border-primary bg-primary-fixed/30 font-semibold text-primary' => $item['active'],
                                'border-l-2 border-transparent font-medium text-on-surface-variant hover:text-primary' => ! $item['active'],
                            ])
                            @if ($item['active']) aria-current="page" @endif
                        >
                            <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <a href="{{ route('admin.artworks.create') }}" class="btn-primary w-full">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Karya
                </a>
            </div>

            <div class="border-t border-outline-variant pt-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded py-2 pl-3 text-sm font-medium text-on-surface-variant hover:text-primary">
                    <x-icon name="arrow-left" class="h-5 w-5" />
                    Lihat Situs Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded py-2 pl-3 text-left text-sm font-medium text-on-surface-variant hover:text-primary">
                        <x-icon name="logout" class="h-5 w-5" />
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex items-center justify-between gap-3 border-b border-outline-variant bg-surface-container-low px-5 py-3 lg:hidden">
                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface"
                        x-on:click="mobileMenuOpen = true"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="admin-mobile-drawer"
                        aria-label="Buka menu admin"
                    >
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <span class="font-semibold leading-tight text-on-surface">Admin ISBN</span>
                </div>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Situs</a>
            </div>

            <main class="min-w-0 flex-1 px-5 py-8 sm:px-8 lg:px-10 xl:px-12">
                @if (session('status'))
                    <div class="mb-6 flex items-center gap-2 rounded-lg border border-primary/30 bg-primary-fixed/40 px-4 py-3 text-sm text-on-primary-fixed-variant" role="status">
                        <x-icon name="info" class="h-4 w-4 shrink-0" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-center gap-2 rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container" role="alert">
                        <x-icon name="info" class="h-4 w-4 shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <header class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-outline-variant pb-6">
                    <div class="flex flex-col gap-1.5">
                        <p class="type-label-sm text-primary tracking-[0.12em]">@yield('eyebrow', 'Arsip & Koleksi Kuratorial')</p>
                        <h1 class="type-headline-lg text-on-background">@yield('title')</h1>
                    </div>
                    @yield('header_action')
                </header>

                @yield('content')
            </main>
        </div>
    </div>

    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-40 bg-on-surface/40 lg:hidden"
        x-on:click="mobileMenuOpen = false"
        aria-hidden="true"
    ></div>

    <aside
        id="admin-mobile-drawer"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 flex w-[86vw] max-w-xs flex-col border-l border-outline-variant bg-surface-container-low shadow-xl lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi admin"
    >
        <div class="flex items-center justify-between border-b border-outline-variant px-5 py-4">
            <span class="type-label-sm text-on-surface-variant">Menu Admin</span>
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant" x-on:click="mobileMenuOpen = false" aria-label="Tutup menu admin">
                <x-icon name="close" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 divide-y divide-outline-variant/60 overflow-y-auto px-5" aria-label="Navigasi Admin Seluler">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @class([
                        'flex items-center gap-3 py-3.5 text-sm',
                        'font-semibold text-primary' => $item['active'],
                        'font-medium text-on-surface' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >
                    <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-outline-variant p-5">
            <a href="{{ route('admin.artworks.create') }}" class="btn-primary w-full">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Karya
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn-secondary w-full">
                    <x-icon name="logout" class="h-4 w-4" />
                    Keluar
                </button>
            </form>
        </div>
    </aside>
</body>
</html>
