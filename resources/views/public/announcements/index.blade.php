@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Informasi Akademik</p>
            <h1 class="type-headline-lg mt-4">Pengumuman Resmi</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Pemberitahuan resmi dari Biro Akademik dan Kuratorial mengenai pendaftaran mahasiswa baru, program beasiswa, serta kegiatan kampus.
            </p>
        </div>
    </section>

    <section class="container-site py-14 sm:py-16">
        @if ($announcements->isNotEmpty())
            <div class="space-y-4">
                @foreach ($announcements as $announcement)
                    <article class="card-surface flex flex-col gap-4 p-5 transition-colors hover:border-primary/40 sm:flex-row sm:items-start sm:gap-8 sm:p-6">
                        <div class="shrink-0 border-b border-outline-variant/40 pb-3 sm:w-40 sm:border-b-0 sm:pb-0">
                            <p class="text-sm font-semibold text-primary">
                                {{ $announcement->published_at?->translatedFormat('d F Y') }}
                            </p>
                            <span class="mt-1 inline-block text-[11px] font-semibold uppercase tracking-[0.06em] text-on-surface-variant">
                                Pengumuman
                            </span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="font-serif text-xl font-medium leading-snug text-on-surface sm:text-2xl">
                                <a href="{{ route('announcements.show', $announcement->slug) }}" class="transition-colors hover:text-primary">
                                    {{ $announcement->title }}
                                </a>
                            </h2>
                            <p class="mt-2.5 text-sm leading-6 text-on-surface-variant">{{ $announcement->excerpt }}</p>
                            <div class="mt-4">
                                <a href="{{ route('announcements.show', $announcement->slug) }}" class="link-editorial">
                                    Baca Detail
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $announcements])
        @else
            <x-empty-state
                title="Belum ada pengumuman"
                message="Pengumuman resmi yang telah diterbitkan akan tampil di halaman ini."
            />
        @endif
    </section>
@endsection
