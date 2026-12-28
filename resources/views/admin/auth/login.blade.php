<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Institut Seni dan Budaya Nusantara</title>
    {{ app(Illuminate\Foundation\Vite::class)->fonts(['playfair-display', 'plus-jakarta-sans']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-on-surface antialiased selection:bg-primary-fixed selection:text-on-primary-fixed">
    <main class="flex flex-1 items-center justify-center px-5 py-12 sm:px-8">
        <div class="w-full max-w-[460px]">
            <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-8 shadow-[0_12px_32px_rgba(31,29,26,0.06)] sm:p-10">
                <div class="border-b border-outline-variant pb-8 text-center">
                    <div class="mx-auto mb-5 inline-flex h-12 w-12 items-center justify-center rounded-lg border border-outline-variant bg-surface-container-low">
                        <x-icon name="museum" class="h-6 w-6 text-primary" />
                    </div>
                    <h1 class="type-headline-sm text-on-surface">Institut Seni dan Budaya Nusantara</h1>
                    <p class="type-label-sm mt-2 text-on-surface-variant tracking-[0.12em]">Portal Administrasi Kuratorial</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6" x-data="{ showPassword: false }">
                    @csrf

                    <div>
                        <label for="identity" class="type-label-lg mb-2 block text-on-surface">Email / Nama Pengguna</label>
                        <input
                            id="identity"
                            name="identity"
                            type="text"
                            value="{{ old('identity') }}"
                            autocomplete="username"
                            placeholder="kurator@isbn.ac.id"
                            required
                            autofocus
                            class="input-field @error('identity') !border-error @enderror"
                        >
                        @error('identity')
                            <p class="mt-2 text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="type-label-lg mb-2 block text-on-surface">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                required
                                class="input-field pr-12 @error('password') !border-error @enderror"
                            >
                            <button
                                type="button"
                                x-on:click="showPassword = ! showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-on-surface-variant transition-colors hover:text-primary"
                            >
                                <x-icon name="eye" class="h-5 w-5" x-show="! showPassword" />
                                <x-icon name="eye-off" class="h-5 w-5" x-show="showPassword" x-cloak />
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($errors->any())
                        <div class="rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container" role="alert">
                            <p>Mohon periksa kembali data login Anda.</p>
                        </div>
                    @endif

                    <div class="pt-2">
                        <button type="submit" class="btn-primary w-full">
                            <span>Masuk ke Dashboard</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </form>

                <div class="mt-8 border-t border-outline-variant pt-6 text-center">
                    <a href="{{ route('home') }}" class="link-editorial">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            <p class="type-label-sm mt-6 text-center text-outline">Akses terbatas untuk kurator dan administrator resmi.</p>
        </div>
    </main>
</body>
</html>
