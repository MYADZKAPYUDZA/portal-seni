@extends('layouts.admin')

@section('title', 'Manajemen Pameran')
@section('eyebrow', 'Agenda Kuratorial')

@section('header_action')
    <a href="{{ route('admin.exhibitions.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Pameran
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} pameran</p>
        <x-admin.search-form :action="route('admin.exhibitions.index')" placeholder="Cari judul pameran..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada pameran" message="Tambahkan agenda pameran dan kaitkan karya yang akan ditampilkan." action-label="Tambah Pameran" :action-url="route('admin.exhibitions.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul Pameran</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tanggal</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Karya</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $exhibition)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="max-w-md px-6 py-4">
                                    <p class="text-sm font-semibold text-on-background">{{ $exhibition->title }}</p>
                                    <p class="mt-0.5 text-xs text-on-surface-variant">{{ $exhibition->location }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $exhibition->date_range_label }}</td>
                                <td class="px-6 py-4"><span class="chip">{{ $exhibition->status_label }}</span></td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $exhibition->artworks_count }} karya</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.exhibitions.edit', $exhibition) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.exhibitions.destroy', $exhibition) }}" x-on:submit="if (! confirm('Hapus pameran ini?')) event.preventDefault()">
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
