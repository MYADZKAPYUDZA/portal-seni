@extends('layouts.public')

@section('title', 'Galeri Karya')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Arsip Kuratorial &amp; Koleksi</p>
            <h1 class="type-headline-lg mt-4">Galeri Karya</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Kumpulan karya terpilih mahasiswa dan dosen Institut Seni dan Budaya Nusantara yang merekam dialog antara tradisi, eksplorasi material, dan gagasan seni kontemporer.
            </p>
        </div>
    </section>

    <section class="container-site py-12 sm:py-16">
        <form method="GET" action="{{ route('artworks.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            @if ($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif

            <label for="search" class="sr-only">Cari judul karya atau seniman</label>
            <div class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-outline" />
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari judul karya atau seniman..."
                    class="input-field pl-11"
                >
            </div>

            <div class="flex flex-wrap gap-2.5">
                <button type="submit" class="btn-primary">Cari</button>
                @if ($search !== '' || $category !== '')
                    <a href="{{ route('artworks.index') }}" class="btn-secondary">Reset Filter</a>
                @endif
            </div>
        </form>

        @if ($categories->isNotEmpty())
            <div class="mt-5 flex flex-wrap items-center gap-2" aria-label="Filter kategori karya">
                <a
                    href="{{ route('artworks.index', array_filter(['search' => $search !== '' ? $search : null])) }}"
                    @class([
                        'rounded border px-3.5 py-2 text-xs font-semibold uppercase tracking-[0.06em] transition-colors',
                        'border-primary bg-primary text-on-primary' => $category === '',
                        'border-outline-variant/60 bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary' => $category !== '',
                    ])
                    @if ($category === '') aria-current="true" @endif
                >Semua</a>

                @foreach ($categories as $cat)
                    <a
                        href="{{ route('artworks.index', array_filter(['category' => $cat, 'search' => $search !== '' ? $search : null])) }}"
                        @class([
                            'rounded border px-3.5 py-2 text-xs font-semibold uppercase tracking-[0.06em] transition-colors',
                            'border-primary bg-primary text-on-primary' => $category === $cat,
                            'border-outline-variant/60 bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary' => $category !== $cat,
                        ])
                        @if ($category === $cat) aria-current="true" @endif
                    >{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        <div class="mb-6 mt-8 flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant/40 pt-5 text-xs text-on-surface-variant sm:text-sm">
            <p>Menampilkan <span class="font-semibold text-on-surface">{{ $artworks->total() }}</span> karya</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                @if ($category !== '')
                    <span>Kategori: <strong class="font-semibold text-on-surface">{{ $category }}</strong></span>
                @endif
                @if ($search !== '')
                    <span>Pencarian: <strong class="font-semibold text-on-surface">&ldquo;{{ $search }}&rdquo;</strong></span>
                @endif
            </div>
        </div>

        @if ($artworks->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($artworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $artworks])
        @elseif ($search !== '' || $category !== '')
            <x-empty-state
                title="Karya tidak ditemukan"
                message="Coba gunakan kata kunci lain atau pilih kategori yang berbeda."
                action-label="Tampilkan Semua Karya"
                :action-url="route('artworks.index')"
            />
        @else
            <x-empty-state
                title="Galeri belum memiliki karya"
                message="Karya dari koleksi seni akan tampil di halaman ini setelah ditambahkan."
            />
        @endif
    </section>
@endsection
