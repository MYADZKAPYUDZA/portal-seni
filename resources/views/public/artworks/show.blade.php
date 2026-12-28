@extends('layouts.public')

@section('title', $artwork->title)

@section('content')
    <div class="container-site pt-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri Karya', 'url' => route('artworks.index')],
            ['label' => $artwork->title, 'url' => null],
        ]" />
    </div>

    <section class="container-site pt-4 sm:pt-6">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <div class="aspect-[4/5] overflow-hidden rounded-lg border border-outline-variant/40 bg-surface-container p-4 sm:p-8">
                    @if ($artwork->image_url)
                        <img
                            src="{{ $artwork->image_url }}"
                            alt="{{ $artwork->title }}"
                            class="h-full w-full object-contain"
                        >
                    @else
                        <div class="flex h-full flex-col items-center justify-center gap-3 text-on-surface-variant">
                            <x-icon name="image" class="h-12 w-12 text-outline" />
                            <span class="text-sm">Foto karya belum tersedia</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                <span class="chip">{{ $artwork->category }}</span>
                <h1 class="type-headline-lg mt-5">{{ $artwork->title }}</h1>
                <p class="mt-3 text-lg text-on-surface-variant">{{ $artwork->artist_name }}, {{ $artwork->year }}</p>

                <dl class="mt-8 border-t border-outline-variant/50 text-sm">
                    <div class="flex items-start justify-between gap-4 border-b border-outline-variant/40 py-3.5">
                        <dt class="text-on-surface-variant">Seniman</dt>
                        <dd class="text-right font-semibold text-on-surface">{{ $artwork->artist_name }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-outline-variant/40 py-3.5">
                        <dt class="text-on-surface-variant">Kategori</dt>
                        <dd class="text-right font-semibold text-on-surface">{{ $artwork->category }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-outline-variant/40 py-3.5">
                        <dt class="text-on-surface-variant">Tahun Pembuatan</dt>
                        <dd class="text-right font-semibold text-on-surface">{{ $artwork->year }}</dd>
                    </div>
                </dl>

                <div class="mt-10">
                    <h2 class="font-serif text-2xl font-medium text-on-surface">Catatan Kuratorial</h2>
                    <div class="mt-4 space-y-4 text-base leading-8 text-on-surface-variant">
                        @foreach (preg_split('/\n\s*\n/', trim($artwork->description)) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="mt-10">
                    <a href="{{ route('artworks.index') }}" class="btn-secondary">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Galeri
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($relatedArtworks->isNotEmpty())
        <section class="container-site mt-20 border-t border-outline-variant/40 pt-14">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="type-label-sm text-primary">Koleksi Serupa</p>
                    <h2 class="type-headline-md mt-2">Karya Terkait Lainnya</h2>
                </div>
                <a href="{{ route('artworks.index') }}" class="link-editorial">
                    Lihat Semua Galeri
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedArtworks as $related)
                    <x-artwork-card :artwork="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
