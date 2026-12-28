@extends('layouts.admin')

@section('title', 'Profil Institusi')
@section('eyebrow', 'Identitas & Narasi')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="space-y-6">
            <div>
                <label for="sambutan" class="type-label-lg mb-2 block text-on-background">Sambutan Direktur <span class="text-error">*</span></label>
                <textarea id="sambutan" name="sambutan" rows="7" required class="input-field @error('sambutan') !border-error @enderror">{{ old('sambutan', $settings['sambutan'] ?? '') }}</textarea>
                @error('sambutan') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="visi" class="type-label-lg mb-2 block text-on-background">Visi <span class="text-error">*</span></label>
                <textarea id="visi" name="visi" rows="4" required class="input-field @error('visi') !border-error @enderror">{{ old('visi', $settings['visi'] ?? '') }}</textarea>
                @error('visi') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="misi" class="type-label-lg mb-2 block text-on-background">Misi <span class="text-error">*</span></label>
                <textarea id="misi" name="misi" rows="7" required class="input-field @error('misi') !border-error @enderror">{{ old('misi', $settings['misi'] ?? '') }}</textarea>
                @error('misi') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-6">
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>
                <button type="submit" class="btn-primary">Simpan Profil</button>
            </div>
        </div>
    </form>
@endsection
