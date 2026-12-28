@extends('layouts.admin')

@section('title', 'Program Studi')
@section('eyebrow', 'Akademik Institut')

@section('header_action')
    <a href="{{ route('admin.study-programs.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Program Studi
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} program studi</p>
        <x-admin.search-form :action="route('admin.study-programs.index')" placeholder="Cari nama atau gelar..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada program studi" message="Tambahkan program studi untuk ditampilkan di halaman akademik." action-label="Tambah Program Studi" :action-url="route('admin.study-programs.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Nama Program Studi</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Gelar</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Deskripsi</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $studyProgram)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">{{ $studyProgram->name }}</td>
                                <td class="px-6 py-4"><span class="chip">{{ $studyProgram->degree }}</span></td>
                                <td class="max-w-md px-6 py-4 text-sm text-on-surface-variant">{{ Str::limit($studyProgram->description, 90) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.study-programs.edit', $studyProgram) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.study-programs.destroy', $studyProgram) }}" x-on:submit="if (! confirm('Hapus program studi ini?')) event.preventDefault()">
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
