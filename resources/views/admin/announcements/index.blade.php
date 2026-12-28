@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')
@section('eyebrow', 'Papan Informasi Resmi')

@section('header_action')
    <a href="{{ route('admin.announcements.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Pengumuman
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} pengumuman</p>
        <x-admin.search-form :action="route('admin.announcements.index')" placeholder="Cari judul pengumuman..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada pengumuman" message="Tambahkan pengumuman resmi untuk sivitas akademika dan publik." action-label="Tambah Pengumuman" :action-url="route('admin.announcements.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tanggal Terbit</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $announcement)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="max-w-lg px-6 py-4 text-sm font-semibold text-on-background">{{ $announcement->title }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $announcement->published_at?->translatedFormat('d F Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="chip {{ $announcement->published_at ? '!border-tertiary/40 !bg-tertiary-container/10 !text-tertiary' : '' }}">
                                        {{ $announcement->published_at ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" x-on:submit="if (! confirm('Hapus pengumuman ini?')) event.preventDefault()">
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
