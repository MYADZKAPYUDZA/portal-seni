@extends('layouts.admin')

@section('title', 'Ubah Fasilitas')
@section('eyebrow', 'Sarana & Prasarana')

@section('content')
    <form method="POST" action="{{ route('admin.facilities.update', $item) }}" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-12">
            <div class="sm:col-span-8">
                <label for="name" class="type-label-lg mb-2 block text-on-background">Nama Fasilitas <span class="text-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" required class="input-field @error('name') !border-error @enderror">
                @error('name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-4">
                <label for="image" class="type-label-lg mb-2 block text-on-background">Ganti Foto Fasilitas</label>
                <label for="image" class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-outline bg-surface-container-low px-4 py-4 text-center hover:border-primary">
                    <x-icon name="upload-file" class="h-6 w-6 text-primary" />
                    <span class="text-sm font-medium text-on-background">Pilih berkas gambar</span>
                    <span class="text-xs text-on-surface-variant">JPG, PNG, atau WEBP, maks. 2 MB</span>
                    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="Foto fasilitas saat ini" class="mt-3 max-h-36 rounded border border-outline-variant object-cover">
                @endif
                @error('image') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-12">
                <label for="description" class="type-label-lg mb-2 block text-on-background">Deskripsi <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="7" required class="input-field @error('description') !border-error @enderror">{{ old('description', $item->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-12">
                <x-admin.form-actions :cancel-url="route('admin.facilities.index')" label="Simpan Perubahan" />
            </div>
        </div>
    </form>
@endsection
