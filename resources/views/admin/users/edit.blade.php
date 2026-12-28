@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('eyebrow', 'Akses & Peran')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $item) }}" class="rounded-lg border border-outline-variant bg-surface-container-lowest p-6 sm:p-8">
        @csrf
        @method('PUT')
        <x-admin.form-errors />

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="type-label-lg mb-2 block text-on-background">Nama Lengkap <span class="text-error">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}" required class="input-field @error('name') !border-error @enderror">
                @error('name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="type-label-lg mb-2 block text-on-background">Alamat Email <span class="text-error">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $item->email) }}" required class="input-field @error('email') !border-error @enderror">
                @error('email') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="role" class="type-label-lg mb-2 block text-on-background">Peran <span class="text-error">*</span></label>
                <select id="role" name="role" required class="input-field @error('role') !border-error @enderror">
                    <option value="editor" @selected(old('role', $item->role) === 'editor')>Editor</option>
                    <option value="admin" @selected(old('role', $item->role) === 'admin')>Admin</option>
                </select>
                @error('role') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="type-label-lg mb-2 block text-on-background">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="input-field @error('password') !border-error @enderror">
                <p class="mt-1.5 text-xs text-on-surface-variant">Kosongkan jika tidak ingin mengubah kata sandi (min. 8 karakter).</p>
                @error('password') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="password_confirmation" class="type-label-lg mb-2 block text-on-background">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input-field">
            </div>

            <div class="sm:col-span-2">
                <x-admin.form-actions :cancel-url="route('admin.users.index')" label="Simpan Perubahan" />
            </div>
        </div>
    </form>
@endsection
