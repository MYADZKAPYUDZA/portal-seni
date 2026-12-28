@extends('layouts.admin')

@section('title', 'Fasilitas Kampus')
@section('eyebrow', 'Sarana & Prasarana')

@section('header_action')
    <a href="{{ route('admin.facilities.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Fasilitas
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} fasilitas</p>
        <x-admin.search-form :action="route('admin.facilities.index')" placeholder="Cari nama fasilitas..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada fasilitas" message="Tambahkan fasilitas kampus beserta foto untuk ditampilkan ke publik." action-label="Tambah Fasilitas" :action-url="route('admin.facilities.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Foto</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Nama Fasilitas</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Deskripsi</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $facility)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4">
                                    @if ($facility->image_url)
                                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-14 w-14 rounded-lg border border-outline-variant object-cover">
                                    @else
                                        <span class="flex h-14 w-14 items-center justify-center rounded-lg border border-outline-variant bg-surface-container-low text-outline">
                                            <x-icon name="image" class="h-6 w-6" />
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">{{ $facility->name }}</td>
                                <td class="max-w-md px-6 py-4 text-sm text-on-surface-variant">{{ Str::limit($facility->description, 90) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" x-on:submit="if (! confirm('Hapus fasilitas ini?')) event.preventDefault()">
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
