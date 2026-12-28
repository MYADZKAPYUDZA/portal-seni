@extends('layouts.public')

@section('title', 'Agenda Pameran')

@section('content')
    @php
        $tabs = [
            \App\Models\Exhibition::STATUS_UPCOMING => 'Akan Datang',
            \App\Models\Exhibition::STATUS_ONGOING => 'Berlangsung',
            \App\Models\Exhibition::STATUS_FINISHED => 'Selesai',
        ];

        $emptyMessages = [
            \App\Models\Exhibition::STATUS_UPCOMING => ['Belum ada pameran yang akan datang', 'Agenda pameran mendatang akan diumumkan di halaman ini.'],
            \App\Models\Exhibition::STATUS_ONGOING => ['Belum ada pameran yang sedang berlangsung', 'Saat ini tidak ada pameran aktif. Silakan periksa agenda pameran mendatang.'],
            \App\Models\Exhibition::STATUS_FINISHED => ['Belum ada arsip pameran selesai', 'Pameran yang telah berakhir akan tercatat di halaman ini.'],
        ];
    @endphp

    <section class="border-b border-outline-variant/40">
        <div class="container-site py-12 sm:py-16">
            <p class="type-label-sm text-primary">Kalender Kuratorial</p>
            <h1 class="type-headline-lg mt-4">Agenda Pameran</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-on-surface-variant sm:text-lg sm:leading-8">
                Rangkaian pameran seni rupa, arsip budaya, dan instalasi kontemporer yang diselenggarakan di berbagai ruang galeri Institut Seni dan Budaya Nusantara.
            </p>
        </div>
    </section>

    <section class="container-site py-12 sm:py-16">
        <div class="flex flex-wrap items-center gap-2.5" role="group" aria-label="Filter status pameran">
            @foreach ($tabs as $value => $label)
                <a
                    href="{{ route('exhibitions.index', ['status' => $value]) }}"
                    @class([
                        'rounded border px-4 py-2.5 text-sm font-medium transition-colors',
                        'border-primary bg-primary text-on-primary' => $status === $value,
                        'border-outline-variant/60 bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary' => $status !== $value,
                    ])
                    @if ($status === $value) aria-current="true" @endif
                >{{ $label }}</a>
            @endforeach
        </div>

        <p class="mb-6 mt-8 border-t border-outline-variant/40 pt-5 text-xs text-on-surface-variant sm:text-sm">
            Menampilkan <span class="font-semibold text-on-surface">{{ $exhibitions->total() }}</span> pameran
            <span class="text-primary">&mdash; {{ $tabs[$status] }}</span>
        </p>

        @if ($exhibitions->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($exhibitions as $exhibition)
                    <x-exhibition-card :exhibition="$exhibition" />
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $exhibitions])
        @else
            <x-empty-state
                :title="$emptyMessages[$status][0]"
                :message="$emptyMessages[$status][1]"
                :action-label="$status !== \App\Models\Exhibition::STATUS_UPCOMING ? 'Lihat Pameran Akan Datang' : null"
                :action-url="$status !== \App\Models\Exhibition::STATUS_UPCOMING ? route('exhibitions.index', ['status' => \App\Models\Exhibition::STATUS_UPCOMING]) : null"
            />
        @endif
    </section>
@endsection
