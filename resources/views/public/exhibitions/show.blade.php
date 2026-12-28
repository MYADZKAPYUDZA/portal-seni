@extends('layouts.public')

@section('title', $exhibition->title)

@section('content')
    @php
        $badgeClasses = match ($exhibition->status) {
            'akan-datang' => 'border-primary/30 bg-primary-fixed/40 text-on-primary-fixed-variant',
            'berlangsung' => 'border-tertiary bg-tertiary text-on-tertiary',
            default => 'border-outline-variant bg-surface-container-high text-on-surface-variant',
        };
    @endphp

    <div class="container-site pt-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pameran', 'url' => route('exhibitions.index')],
            ['label' => \Illuminate\Support\Str::limit($exhibition->title, 50), 'url' => null],
        ]" />
    </div>

    <section class="container-site pt-4 sm:pt-6">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <figure>
                    <div class="aspect-[4/5] overflow-hidden rounded-lg border border-outline-variant/40 bg-surface-container">
                        @if ($exhibition->poster_url)
                            <img
                                src="{{ $exhibition->poster_url }}"
                                alt="{{ $exhibition->title }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="flex h-full flex-col items-center justify-center gap-3 text-on-surface-variant">
                                <x-icon name="image" class="h-12 w-12 text-outline" />
                                <span class="text-sm">Poster pameran belum tersedia</span>
                            </div>
                        @endif
                    </div>
                    <figcaption class="mt-3 text-xs text-on-surface-variant">
                        Poster Resmi Pameran &mdash; Institut Seni dan Budaya Nusantara
                    </figcaption>
                </figure>
            </div>

            <div class="lg:col-span-7">
                <span class="inline-flex max-w-full items-center rounded border px-3 py-1 text-xs font-semibold uppercase tracking-[0.06em] {{ $badgeClasses }}">
                    {{ $exhibition->status_label }}
                </span>

                <h1 class="type-headline-lg mt-5">{{ $exhibition->title }}</h1>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-outline-variant/40 bg-surface-container-low p-5">
                        <p class="flex items-center gap-2 type-label-sm text-on-surface-variant">
                            <x-icon name="calendar" class="h-4 w-4 text-primary" />
                            Tanggal Pameran
                        </p>
                        <p class="mt-3 text-base font-semibold leading-6 text-on-surface">
                            {{ $exhibition->date_range_label }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-outline-variant/40 bg-surface-container-low p-5">
                        <p class="flex items-center gap-2 type-label-sm text-on-surface-variant">
                            <x-icon name="map-pin" class="h-4 w-4 text-primary" />
                            Lokasi Galeri
                        </p>
                        <p class="mt-3 text-base font-semibold leading-6 text-on-surface">
                            {{ $exhibition->location }}
                        </p>
                    </div>
                </div>

                <div class="mt-10">
                    <h2 class="font-serif text-2xl font-medium text-on-surface">Tentang Pameran</h2>
                    <div class="mt-4 space-y-4 text-base leading-8 text-on-surface-variant sm:text-lg sm:leading-8">
                        @foreach (preg_split('/\n\s*\n/', trim($exhibition->description)) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="mt-10">
                    <a href="{{ route('exhibitions.index') }}" class="btn-secondary">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Agenda Pameran
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="container-site mt-20 border-t border-outline-variant/40 pt-14">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-label-sm text-primary">Koleksi Terpilih</p>
                <h2 class="type-headline-lg mt-2">Karya yang Dipamerkan</h2>
            </div>
            @if ($exhibition->artworks->isNotEmpty())
                <p class="text-sm text-on-surface-variant">
                    {{ $exhibition->artworks->count() }} karya dalam pameran ini
                </p>
            @endif
        </div>

        @if ($exhibition->artworks->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($exhibition->artworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Belum ada karya yang dipamerkan"
                message="Daftar karya untuk pameran ini akan tampil setelah dikaitkan oleh pengelola."
            />
        @endif
    </section>
@endsection
