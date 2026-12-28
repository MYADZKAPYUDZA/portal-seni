@extends('layouts.admin')

@section('title', 'Ubah Berita')
@section('eyebrow', 'Formulir Editorial')

@section('content')
    <form method="POST" action="{{ route('admin.posts.update', $item) }}" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="type-label-lg mb-2 block text-on-background">Judul Berita <span class="text-error">*</span></label>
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
                <label for="image" class="type-label-lg mb-2 block text-on-background">Ganti Foto Berita</label>
                <label for="image" class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-outline bg-surface-container-low px-4 py-5 text-center hover:border-primary">
                    <x-icon name="upload-file" class="h-7 w-7 text-primary" />
                    <span class="text-sm font-medium text-on-background">Pilih berkas gambar</span>
                    <span class="text-xs text-on-surface-variant">JPG, PNG, atau WEBP, maks. 2 MB</span>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                @if ($item->image_url)
                    <div class="mt-3">
                        <img src="{{ $item->image_url }}" alt="Foto berita saat ini" class="max-h-36 rounded border border-outline-variant object-cover">
                        <p class="mt-1 text-xs text-on-surface-variant">Gambar saat ini akan diganti bila berkas baru diunggah.</p>
                    </div>
                @endif
                @error('image') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="body" class="type-label-lg mb-2 block text-on-background">Isi Berita <span class="text-error">*</span></label>
                <textarea id="body" name="body" rows="10" required class="input-field @error('body') !border-error @enderror">{{ old('body', $item->body) }}</textarea>
                @error('body') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <x-admin.form-actions :cancel-url="route('admin.posts.index')" label="Simpan Perubahan" />
            </div>
        </div>
    </form>
@endsection
