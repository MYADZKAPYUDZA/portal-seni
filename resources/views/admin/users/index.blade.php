@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('eyebrow', 'Akses & Peran')

@section('header_action')
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Tambah Pengguna
    </a>
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant">Total {{ $items->total() }} akun</p>
        <x-admin.search-form :action="route('admin.users.index')" placeholder="Cari nama atau email..." />
    </div>

    <section class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state title="Belum ada pengguna" message="Tambahkan akun admin atau editor untuk mengelola konten." action-label="Tambah Pengguna" :action-url="route('admin.users.create')" />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Nama</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Email</th>
                            <th class="type-label-sm px-6 py-3.5 uppercase text-on-surface-variant">Peran</th>
                            <th class="type-label-sm px-6 py-3.5 text-right uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @foreach ($items as $user)
                            <tr class="hover:bg-surface-container-low/60">
                                <td class="px-6 py-4 text-sm font-semibold text-on-background">
                                    {{ $user->name }}
                                    @if ($user->is($currentUser))
                                        <span class="ml-2 text-xs font-normal text-on-surface-variant">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="chip @class(['!border-primary/30 !bg-tertiary-container/10 !text-tertiary' => $user->isAdmin()])">{{ $user->isAdmin() ? 'Admin' : 'Editor' }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-sm font-medium text-primary hover:underline">Ubah</a>
                                        @unless ($user->is($currentUser))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" x-on:submit="if (! confirm('Hapus akun ini?')) event.preventDefault()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-medium text-error hover:underline">Hapus</button>
                                            </form>
                                        @endunless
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
