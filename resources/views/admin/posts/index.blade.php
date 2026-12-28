@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('eyebrow', 'Jurnal & Rilis')

@section('header_action')
    <a href="{{ route('admin.posts.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Berita
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} berita</p>
        <x-admin.search-form :action="route('admin.posts.index')" placeholder="Cari judul berita..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada berita" message="Tambahkan berita baru untuk dipublikasikan di portal." action-label="Tambah Berita" :action-url="route('admin.posts.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Judul</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Penulis</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Tanggal Terbit</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Status</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $post)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="max-w-md px-6 py-4 text-sm font-semibold text-on-background">{{ $post->title }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $post->user?->name ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $post->published_at?->translatedFormat('d F Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="chip {{ $post->published_at ? '!border-tertiary/40 !bg-tertiary-container/10 !text-tertiary' : '' }}">
                                        {{ $post->published_at ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" x-on:submit="if (! confirm('Hapus berita ini?')) event.preventDefault()">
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
