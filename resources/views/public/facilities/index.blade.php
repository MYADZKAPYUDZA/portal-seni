@extends('layouts.public')

@section('title', 'Fasilitas')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Infrastruktur &amp; Ruang Berkarya</p>
            <h1 class="type-headline-lg mt-4">Fasilitas Kampus</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Ruang studio berstandar museum, bengkel kriya, pusat arsip, dan panggung pertunjukan untuk mendukung penciptaan, riset, dan pameran publik.
            </p>
        </div>
    </section>

    <section class="container-site py-14 sm:py-16">
        @if ($facilities->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="card-surface flex flex-col overflow-hidden">
                        <div class="aspect-[4/3] overflow-hidden bg-surface-container">
                            @if ($facility->image_url)
                                <img
                                    src="{{ $facility->image_url }}"
                                    alt="{{ $facility->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full flex-col items-center justify-center gap-2 text-on-surface-variant">
                                    <x-icon name="image" class="h-10 w-10 text-outline" />
                                    <span class="text-xs">Foto fasilitas belum tersedia</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="font-serif text-xl font-medium leading-snug text-on-surface sm:text-2xl">
                                {{ $facility->name }}
                            </h2>
                            <div class="mt-3 space-y-2 text-sm leading-6 text-on-surface-variant">
                                @foreach (preg_split('/\n\s*\n/', trim($facility->description)) as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Fasilitas belum tersedia"
                message="Daftar fasilitas kampus akan tampil setelah ditambahkan oleh pengelola."
            />
        @endif
    </section>
@endsection
