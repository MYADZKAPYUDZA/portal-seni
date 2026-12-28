@extends('layouts.public')

@section('content')
    @php
        $heroArtwork = $featuredArtworks->first(fn ($artwork) => ! empty($artwork->image_url));
    @endphp

    <section class="container-site py-12 sm:py-16 lg:py-20">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="{{ $heroArtwork ? 'lg:col-span-7' : 'lg:col-span-10' }}">
                <p class="type-label-sm text-primary">Koleksi &amp; Ruang Kuratorial</p>
                <h1 class="type-display mt-5 max-w-2xl text-on-surface">
                    Merawat Tradisi, Merayakan Seni Kontemporer.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                    Ruang kuratorial dan akademik yang mempertemukan warisan visual Nusantara dengan gagasan seni rupa kontemporer lintas generasi.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="{{ route('artworks.index') }}" class="btn-primary">
                        Jelajahi Galeri
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('exhibitions.index') }}" class="btn-secondary">
                        Agenda Pameran
                    </a>
                </div>
            </div>

            @if ($heroArtwork)
                <div class="lg:col-span-5">
                    <figure>
                        <div class="aspect-[4/5] overflow-hidden rounded-lg border border-outline-variant/40 bg-surface-container">
                            <img
                                src="{{ $heroArtwork->image_url }}"
                                alt="{{ $heroArtwork->title }}"
                                class="h-full w-full object-cover"
                            >
                        </div>
                        <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-on-surface-variant">
                            <span class="min-w-0">Karya: &ldquo;{{ $heroArtwork->title }}&rdquo; &mdash; {{ $heroArtwork->artist_name }}</span>
                            <span class="shrink-0 font-semibold uppercase tracking-[0.06em] text-primary">Koleksi Terkurasi</span>
                        </figcaption>
                    </figure>
                </div>
            @endif
        </div>
    </section>

    <section id="sambutan" class="scroll-mt-24 border-y border-outline-variant/40 bg-surface-container-low/70 py-16 sm:py-20">
        <div class="container-site grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-3">
                <p class="type-label-sm text-primary">Sambutan</p>
                <p class="mt-3 font-serif text-lg italic leading-relaxed text-on-surface-variant">
                    Institut Seni dan Budaya Nusantara
                </p>
            </div>

            <div class="lg:col-span-9">
                @if ($sambutan)
                    @php
                        $sambutanParagraphs = collect(preg_split('/\n\s*\n/', trim($sambutan)))
                            ->map(fn (string $part): string => trim($part))
                            ->filter()
                            ->values();
                    @endphp
                    <div class="space-y-5 text-base leading-8 text-on-surface-variant sm:text-lg sm:leading-8">
                        @foreach ($sambutanParagraphs as $paragraph)
                            <p class="{{ $loop->first ? 'font-serif text-xl leading-relaxed text-on-surface sm:text-2xl sm:leading-9' : '' }}">{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        title="Sambutan belum tersedia"
                        message="Konten sambutan institusi belum diisi oleh pengelola."
                    />
                @endif

                <div class="mt-8">
                    <a href="{{ route('profile') }}" class="link-editorial">
                        Profil Institusi
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="container-site py-16 sm:py-20">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-label-sm text-primary">Warta Kampus</p>
                <h2 class="type-headline-lg mt-2">Berita Terbaru</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="link-editorial">
                Lihat Semua Berita
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($latestPosts->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($latestPosts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Belum ada berita"
                message="Berita terbaru dari kampus akan tampil di sini setelah diterbitkan."
            />
        @endif
    </section>

    <section class="border-y border-outline-variant/40 bg-surface-container-low/60 py-16 sm:py-20">
        <div class="container-site">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="type-label-sm text-primary">Informasi Resmi</p>
                    <h2 class="type-headline-lg mt-2">Pengumuman Terbaru</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="link-editorial">
                    Arsip Pengumuman
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($latestAnnouncements->isNotEmpty())
                <div class="card-surface divide-y divide-outline-variant/40 overflow-hidden">
                    @foreach ($latestAnnouncements as $announcement)
                        <a href="{{ route('announcements.show', $announcement->slug) }}" class="group flex flex-col gap-3 p-5 transition-colors hover:bg-surface-container-low sm:flex-row sm:items-center sm:gap-8 sm:p-6">
                            <span class="shrink-0 text-xs font-semibold uppercase tracking-[0.06em] text-primary sm:w-40">
                                {{ $announcement->published_at?->translatedFormat('d F Y') }}
                            </span>
                            <h3 class="min-w-0 flex-1 font-serif text-lg font-medium leading-snug text-on-surface transition-colors group-hover:text-primary sm:text-xl">
                                {{ $announcement->title }}
                            </h3>
                            <x-icon name="arrow-right" class="hidden h-5 w-5 shrink-0 text-outline transition-colors group-hover:text-primary sm:block" />
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    title="Belum ada pengumuman"
                    message="Pengumuman resmi dari institusi akan tampil di sini setelah diterbitkan."
                />
            @endif
        </div>
    </section>

    <section class="container-site py-16 sm:py-20">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-label-sm text-primary">Kurasi Koleksi</p>
                <h2 class="type-headline-lg mt-2">Karya Pilihan</h2>
            </div>
            <a href="{{ route('artworks.index') }}" class="link-editorial">
                Lihat Seluruh Koleksi
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($featuredArtworks->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredArtworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Belum ada karya pilihan"
                message="Karya yang dikurasi sebagai karya pilihan akan tampil di bagian ini."
            />
        @endif
    </section>

    <section class="container-site pb-4">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-label-sm text-primary">Agenda Kuratorial</p>
                <h2 class="type-headline-lg mt-2">Pameran Mendatang</h2>
            </div>
            <a href="{{ route('exhibitions.index') }}" class="link-editorial">
                Semua Agenda Pameran
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($upcomingExhibitions->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($upcomingExhibitions as $exhibition)
                    <x-exhibition-card :exhibition="$exhibition" />
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Belum ada pameran mendatang"
                message="Agenda pameran yang akan datang akan diinformasikan pada bagian ini."
            />
        @endif
    </section>
@endsection
