@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Akademik &amp; Kurikulum</p>
            <h1 class="type-headline-lg mt-4">Program Studi</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Program pendidikan seni yang dirancang untuk membentuk praktisi seni, pemikir budaya, dan inovator kreatif Nusantara.
            </p>
        </div>
    </section>

    <section class="container-site py-14 sm:py-16">
        @if ($programs->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <article class="card-surface group flex flex-col p-6 transition-colors hover:border-primary/40 sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="chip">{{ $program->degree }}</span>
                            <span class="font-serif text-lg font-medium text-outline">{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h2 class="mt-6 font-serif text-2xl font-medium leading-snug text-on-surface">
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="transition-colors hover:text-primary">
                                {{ $program->name }}
                            </a>
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-on-surface-variant">
                            {{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::of($program->description)->squish(), 160) }}
                        </p>

                        <div class="mt-auto pt-6">
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="link-editorial">
                                Lihat Detail Program
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state
                title="Program studi belum tersedia"
                message="Informasi program studi akan tampil setelah ditambahkan oleh pengelola."
            />
        @endif
    </section>
@endsection
