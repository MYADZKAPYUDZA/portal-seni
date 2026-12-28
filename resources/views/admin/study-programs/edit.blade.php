@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('eyebrow', 'Akademik Institut')

@section('content')
    <form method="POST" action="{{ route('admin.study-programs.update', $item) }}" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="type-label-lg mb-2 block text-on-background">Nama Program Studi <span class="text-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" required class="input-field @error('name') !border-error @enderror">
                @error('name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="degree" class="type-label-lg mb-2 block text-on-background">Gelar <span class="text-error">*</span></label>
                <input id="degree" name="degree" type="text" value="{{ old('degree', $item->degree) }}" required class="input-field @error('degree') !border-error @enderror">
                @error('degree') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="type-label-lg mb-2 block text-on-background">Deskripsi <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="7" required class="input-field @error('description') !border-error @enderror">{{ old('description', $item->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <x-admin.form-actions :cancel-url="route('admin.study-programs.index')" label="Simpan Perubahan" />
            </div>
        </div>
    </form>
@endsection
