@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan Administrasi')

@section('content')
    <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        @foreach ($stats as $stat)
            <x-admin.stat-card :label="$stat['label']" :value="$stat['value']" :note="$stat['note']" :icon="$stat['icon']" />
        @endforeach
    </section>

    <section class="mt-8 overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest" aria-label="Daftar Karya Terbaru">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant px-6 py-5">
            <h2 class="type-headline-sm text-on-background">Daftar Karya Terbaru</h2>
            <a href="{{ route('admin.artworks.index') }}" class="link-editorial">
                Kelola Karya
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($artworks->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada karya" message="Tambahkan karya pertama untuk mengisi arsip kuratorial." action-label="Tambah Karya" :action-url="route('admin.artworks.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul Karya</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Seniman</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Kategori</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tahun</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($artworks as $artwork)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">
                                    <a href="{{ route('admin.artworks.edit', $artwork) }}" class="hover:text-primary hover:underline">{{ $artwork->title }}</a>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $artwork->artist_name }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $artwork->category }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $artwork->year }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($artwork->is_featured)
                                        <span class="chip !border-primary/30 !bg-primary-fixed/40 !text-on-primary-fixed-variant">Unggulan</span>
                                    @else
                                        <span class="chip">Arsip</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-8 overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest" aria-label="Daftar Pameran">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant px-6 py-5">
            <h2 class="type-headline-sm text-on-background">Pameran Terbaru</h2>
            <a href="{{ route('admin.exhibitions.index') }}" class="link-editorial">
                Kelola Pameran
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        @if ($exhibitions->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada pameran" message="Buat agenda pameran untuk menampilkan karya yang terkurasi." action-label="Tambah Pameran" :action-url="route('admin.exhibitions.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul Pameran</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tanggal</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Lokasi</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($exhibitions as $exhibition)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">
                                    <a href="{{ route('admin.exhibitions.edit', $exhibition) }}" class="hover:text-primary hover:underline">{{ $exhibition->title }}</a>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $exhibition->date_range_label }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $exhibition->location }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $exhibition->status_label }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
