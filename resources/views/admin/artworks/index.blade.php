@extends('layouts.admin')

@section('title', 'Manajemen Data Karya')
@section('eyebrow', 'Arsip & Koleksi Kuratorial')

@section('header_action')
    <a href="{{ route('admin.artworks.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Karya
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} karya</p>
        <x-admin.search-form :action="route('admin.artworks.index')" placeholder="Cari judul atau seniman..." />
    </div>

    <section aria-label="Daftar Karya Koleksi" class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada karya" message="Tambahkan karya baru untuk membangun koleksi galeri." action-label="Tambah Karya" :action-url="route('admin.artworks.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Thumbnail</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul Karya</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Seniman</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Kategori</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tahun</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $artwork)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4">
                                    @if ($artwork->image_url)
                                        <img src="{{ $artwork->image_url }}" alt="{{ $artwork->title }}" class="h-14 w-14 rounded-lg border border-outline-variant object-cover">
                                    @else
                                        <span class="flex h-14 w-14 items-center justify-center rounded-lg border border-outline-variant bg-surface-container-low text-outline">
                                            <x-icon name="image" class="h-6 w-6" />
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">{{ $artwork->title }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $artwork->artist_name }}</td>
                                <td class="px-6 py-4"><span class="chip">{{ $artwork->category }}</span></td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $artwork->year }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        @if ($artwork->exhibitions_count > 0)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-tertiary">
                                                <span class="h-2 w-2 rounded-full bg-tertiary"></span>
                                                Dipamerkan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-on-surface-variant">
                                                <span class="h-2 w-2 rounded-full bg-outline"></span>
                                                Arsip
                                            </span>
                                        @endif
                                        @if ($artwork->is_featured)
                                            <span class="text-[11px] font-semibold uppercase tracking-wider text-primary">Unggulan</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.artworks.edit', $artwork) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.artworks.destroy', $artwork) }}" x-on:submit="if (! confirm('Hapus karya ini?')) event.preventDefault()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-error hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @include('partials.pagination', ['paginator' => $items])
@endsection
