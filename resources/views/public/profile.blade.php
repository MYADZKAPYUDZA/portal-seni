@extends('layouts.public')

@section('title', 'Profil')

@section('content')
    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Profil Institusi</p>
            <h1 class="type-headline-lg mt-4 max-w-3xl">
                Merawat Tradisi, Merintis Ekspresi Kontemporer Nusantara.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Lembaga pendidikan tinggi seni yang memadukan riset akademis, praktik studio mendalam, dan pelestarian warisan budaya kepulauan.
            </p>
        </div>
    </section>

    <section class="container-site py-14 sm:py-20">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <p class="type-label-sm text-primary">Arah dan Tujuan</p>
                <h2 class="type-headline-md mt-3">Visi Institusi</h2>

                @if ($visi)
                    <div class="card-surface mt-8 border-l-4 border-l-primary p-6 sm:p-8">
                        <blockquote class="font-serif text-xl leading-9 text-on-surface sm:text-2xl sm:leading-10">
                            &ldquo;{{ $visi }}&rdquo;
                        </blockquote>
                    </div>
                @else
                    <div class="mt-8">
                        <x-empty-state
                            title="Visi belum tersedia"
                            message="Rumusan visi institusi belum diisi oleh pengelola."
                        />
                    </div>
                @endif

                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('study-programs.index') }}" class="btn-secondary">Program Studi</a>
                    <a href="{{ route('facilities.index') }}" class="btn-secondary">Fasilitas</a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="type-label-sm text-primary">Misi Strategis</p>
                <h2 class="type-headline-md mt-3">Misi</h2>

                @if ($misiItems->isNotEmpty())
                    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @foreach ($misiItems as $item)
                            <div class="card-surface flex flex-col p-6">
                                <span class="font-serif text-3xl font-medium leading-none text-primary/40">
                                    {{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="mt-4 text-base leading-7 text-on-surface">{{ $item }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-8">
                        <x-empty-state
                            title="Misi belum tersedia"
                            message="Daftar misi institusi belum diisi oleh pengelola."
                        />
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
