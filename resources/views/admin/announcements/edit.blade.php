@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')
@section('eyebrow', 'Papan Informasi Resmi')

@section('content')
    <form method="POST" action="{{ route('admin.announcements.update', $item) }}" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="title" class="type-label-lg mb-2 block text-on-background">Judul Pengumuman <span class="text-error">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $item->title) }}" required class="input-field @error('title') !border-error @enderror">
                @error('title') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="published_at" class="type-label-lg mb-2 block text-on-background">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $item->published_at?->format('Y-m-d\TH:i')) }}" class="input-field @error('published_at') !border-error @enderror">
                <p class="mt-1.5 text-xs text-on-surface-variant">Kosongkan untuk menyimpan sebagai draf.</p>
                @error('published_at') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="body" class="type-label-lg mb-2 block text-on-background">Isi Pengumuman <span class="text-error">*</span></label>
                <textarea id="body" name="body" rows="10" required class="input-field @error('body') !border-error @enderror">{{ old('body', $item->body) }}</textarea>
                @error('body') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <x-admin.form-actions :cancel-url="route('admin.announcements.index')" label="Simpan Perubahan" />
        </div>
    </form>
@endsection
