@extends('layouts.public')

@section('title', 'Berita')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Arsip Warta &amp; Jurnalistik</p>
            <h1 class="type-headline-lg mt-4">Berita</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Kabar terbaru seputar kegiatan kuratorial, simposium seni rupa, pencapaian akademik, serta riset di Institut Seni dan Budaya Nusantara.
            </p>
        </div>
    </section>

    <section class="container-site py-14 sm:py-16">
        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $posts])
        @else
            <x-empty-state
                title="Belum ada berita"
                message="Berita yang telah diterbitkan akan tampil di halaman ini."
            />
        @endif
    </section>
@endsection
