@extends('layouts.admin')

@section('title', 'Tambah Pameran')
@section('eyebrow', 'Agenda Kuratorial')

@section('content')
    <form method="POST" action="{{ route('admin.exhibitions.store') }}" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="type-label-lg mb-2 block text-on-background">Judul Pameran <span class="text-error">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required class="input-field @error('title') !border-error @enderror">
                @error('title') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="start_date" class="type-label-lg mb-2 block text-on-background">Tanggal Mulai <span class="text-error">*</span></label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" required class="input-field @error('start_date') !border-error @enderror">
                @error('start_date') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="end_date" class="type-label-lg mb-2 block text-on-background">Tanggal Selesai <span class="text-error">*</span></label>
                <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}" required class="input-field @error('end_date') !border-error @enderror">
                @error('end_date') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="location" class="type-label-lg mb-2 block text-on-background">Lokasi Galeri <span class="text-error">*</span></label>
                <input id="location" name="location" type="text" value="{{ old('location') }}" required class="input-field @error('location') !border-error @enderror" placeholder="Contoh: Galeri Utama ISBN">
                @error('location') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="poster" class="type-label-lg mb-2 block text-on-background">Poster Pameran</label>
                <label for="poster" class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-outline bg-surface-container-low px-4 py-4 text-center hover:border-primary">
                    <x-icon name="upload-file" class="h-6 w-6 text-primary" />
                    <span class="text-sm font-medium text-on-background">Pilih berkas poster</span>
                    <span class="text-xs text-on-surface-variant">JPG, PNG, atau WEBP, maks. 2 MB</span>
                    <input id="poster" name="poster" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                @error('poster') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="type-label-lg mb-2 block text-on-background">Deskripsi Pameran <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="6" required class="input-field @error('description') !border-error @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="artworks" class="type-label-lg mb-2 block text-on-background">Karya yang Dipamerkan</label>
                <select id="artworks" name="artworks[]" multiple class="input-field min-h-[160px] @error('artworks') !border-error @enderror">
                    @foreach ($artworks as $option)
                        <option value="{{ $option->id }}" @selected(in_array($option->id, old('artworks', [])))>
                            {{ $option->title }} — {{ $option->artist_name }} ({{ $option->category }})
                        </option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-on-surface-variant">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa karya.</p>
                @error('artworks') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <x-admin.form-actions :cancel-url="route('admin.exhibitions.index')" label="Simpan Pameran" />
            </div>
        </div>
    </form>
@endsection
