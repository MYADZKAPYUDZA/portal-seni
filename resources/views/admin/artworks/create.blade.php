@extends('layouts.admin')

@section('title', 'Tambah Karya Baru')
@section('eyebrow', 'Formulir Kuratorial')

@section('content')
    @php
        $categoryOptions = $categories->merge(['Seni Lukis', 'Seni Patung', 'Kriya & Tekstil', 'Fotografi', 'Media Baru'])
            ->push(old('category'))
            ->filter()
            ->unique()
            ->values();
    @endphp

    <form method="POST" action="{{ route('admin.artworks.store') }}" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <label for="title" class="type-label-lg mb-2 block text-on-background">Judul Karya <span class="text-error">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required class="input-field @error('title') !border-error @enderror" placeholder="Contoh: Gema Nusantara II">
                @error('title') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-6">
                <label for="artist_name" class="type-label-lg mb-2 block text-on-background">Nama Seniman <span class="text-error">*</span></label>
                <input id="artist_name" name="artist_name" type="text" value="{{ old('artist_name') }}" required class="input-field @error('artist_name') !border-error @enderror" placeholder="Contoh: Raden Saleh Pratama">
                @error('artist_name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-4">
                <label for="year" class="type-label-lg mb-2 block text-on-background">Tahun <span class="text-error">*</span></label>
                <input id="year" name="year" type="number" min="1800" max="2100" value="{{ old('year', date('Y')) }}" required class="input-field @error('year') !border-error @enderror" placeholder="2025">
                @error('year') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-8">
                <label for="category" class="type-label-lg mb-2 block text-on-background">Kategori <span class="text-error">*</span></label>
                <input id="category" name="category" type="text" list="artwork-category-options" value="{{ old('category') }}" required class="input-field @error('category') !border-error @enderror" placeholder="Pilih atau ketik kategori">
                <datalist id="artwork-category-options">
                    @foreach ($categoryOptions as $option)
                        <option value="{{ $option }}"></option>
                    @endforeach
                </datalist>
                @error('category') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-8">
                <label for="description" class="type-label-lg mb-2 block text-on-background">Deskripsi Kuratorial <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="6" required class="input-field @error('description') !border-error @enderror" placeholder="Tuliskan catatan kuratorial, konteks, dan gagasan karya...">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-4">
                <label for="image" class="type-label-lg mb-2 block text-on-background">Unggah Foto Karya</label>
                <label for="image" class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-outline bg-surface-container-low px-4 py-6 text-center hover:border-primary">
                    <x-icon name="upload-file" class="h-7 w-7 text-primary" />
                    <span class="text-sm font-medium text-on-background">Pilih berkas gambar</span>
                    <span class="text-xs text-on-surface-variant">JPG, PNG, atau WEBP, maks. 2 MB</span>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                @error('image') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-12">
                <label class="inline-flex items-center gap-3 text-sm text-on-surface">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured')) class="h-4 w-4 rounded border-outline text-primary focus:ring-primary">
                    Tampilkan sebagai karya pilihan di beranda
                </label>
            </div>

            <div class="sm:col-span-12">
                <x-admin.form-actions :cancel-url="route('admin.artworks.index')" label="Simpan Karya" />
            </div>
        </div>
    </form>
@endsection
