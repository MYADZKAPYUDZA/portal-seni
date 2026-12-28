@extends('layouts.public')

@section('title', $post->title)

@section('content')
    <div class="container-site pt-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('posts.index')],
            ['label' => \Illuminate\Support\Str::limit($post->title, 60), 'url' => null],
        ]" />
    </div>

    <article class="container-site pt-4 sm:pt-6">
        <div class="max-w-3xl">
            <p class="type-label-sm text-primary">{{ $post->published_at?->translatedFormat('d F Y') }}</p>
            <h1 class="type-headline-lg mt-4">{{ $post->title }}</h1>
        </div>

        @if ($post->image_url)
            <figure class="mt-8 max-w-4xl overflow-hidden rounded-lg border border-outline-variant/40 bg-surface-container">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="max-h-[520px] w-full object-cover">
            </figure>
        @endif

        <div class="mt-10 max-w-3xl space-y-5 text-base leading-8 text-on-surface sm:text-lg sm:leading-8">
            @foreach (preg_split('/\n\s*\n/', trim($post->body)) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                @endif
            @endforeach
        </div>

        <div class="mt-12">
            <a href="{{ route('posts.index') }}" class="btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke Berita
            </a>
        </div>
    </article>

    @if ($otherPosts->isNotEmpty())
        <section class="container-site mt-16 border-t border-outline-variant/40 pt-14">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="type-label-sm text-primary">Warta Kampus</p>
                    <h2 class="type-headline-md mt-2">Berita Lainnya</h2>
                </div>
                <a href="{{ route('posts.index') }}" class="link-editorial">
                    Lihat Semua Berita
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($otherPosts as $otherPost)
                    <x-post-card :post="$otherPost" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
