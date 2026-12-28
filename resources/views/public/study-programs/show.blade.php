@extends('layouts.public')

@section('title', $program->name)

@section('content')
    <div class="container-site pt-8">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program Studi', 'url' => route('study-programs.index')],
            ['label' => $program->name, 'url' => null],
        ]" />
    </div>

    <section class="container-site py-8 sm:py-12">
        <div class="max-w-3xl">
            <span class="chip">{{ $program->degree }}</span>
            <h1 class="type-headline-lg mt-5">{{ $program->name }}</h1>
        </div>

        <div class="mt-10 max-w-3xl space-y-5 border-t border-outline-variant/40 pt-8 text-base leading-8 text-on-surface sm:text-lg sm:leading-8">
            @foreach (preg_split('/\n\s*\n/', trim($program->description)) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                @endif
            @endforeach
        </div>

        <div class="mt-12 flex flex-wrap items-center gap-4">
            <a href="{{ route('study-programs.index') }}" class="btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Semua Program Studi
            </a>
            <a href="{{ route('facilities.index') }}" class="btn-primary">
                Lihat Fasilitas Kampus
            </a>
        </div>
    </section>

    @if ($otherPrograms->isNotEmpty())
        <section class="container-site mt-8 border-t border-outline-variant/40 pt-14">
            <p class="type-label-sm text-primary">Akademik</p>
            <h2 class="type-headline-md mt-3">Program Studi Lainnya</h2>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($otherPrograms as $other)
                    <a href="{{ route('study-programs.show', $other->slug) }}" class="card-surface group flex flex-col p-5 transition-colors hover:border-primary/40">
                        <span class="text-xs font-semibold uppercase tracking-[0.06em] text-primary">{{ $other->degree }}</span>
                        <span class="mt-3 font-serif text-lg font-medium leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $other->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
