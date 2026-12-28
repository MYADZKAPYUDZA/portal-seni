@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <div class="container-site pt-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pengumuman', 'url' => route('announcements.index')],
            ['label' => \Illuminate\Support\Str::limit($announcement->title, 50), 'url' => null],
        ]" />
    </div>

    <section class="container-site pt-4 sm:pt-6">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <article class="lg:col-span-8">
                <span class="chip">Pengumuman</span>
                <p class="mt-5 type-label-sm text-primary">{{ $announcement->published_at?->translatedFormat('d F Y') }}</p>
                <h1 class="type-headline-lg mt-3">{{ $announcement->title }}</h1>

                <div class="mt-8 space-y-5 border-t border-outline-variant/40 pt-8 text-base leading-8 text-on-surface sm:text-lg sm:leading-8">
                    @foreach (preg_split('/\n\s*\n/', trim($announcement->body)) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-12">
                    <a href="{{ route('announcements.index') }}" class="btn-secondary">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Pengumuman
                    </a>
                </div>
            </article>

            @if ($otherAnnouncements->isNotEmpty())
                <aside class="lg:col-span-4">
                    <div class="card-surface p-6">
                        <p class="type-label-sm text-primary">Arsip Terbaru</p>
                        <h2 class="mt-2 font-serif text-xl font-medium">Pengumuman Lainnya</h2>

                        <ul class="mt-5 divide-y divide-outline-variant/40">
                            @foreach ($otherAnnouncements as $other)
                                <li class="py-4 first:pt-0 last:pb-0">
                                    <p class="text-xs font-medium text-on-surface-variant">
                                        {{ $other->published_at?->translatedFormat('d F Y') }}
                                    </p>
                                    <a href="{{ route('announcements.show', $other->slug) }}" class="mt-1.5 block font-serif text-base font-medium leading-snug text-on-surface transition-colors hover:text-primary">
                                        {{ $other->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            @endif
        </div>
    </section>
@endsection
