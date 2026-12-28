<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak (403) — Institut Seni dan Budaya Nusantara</title>
    {{ app(Illuminate\Foundation\Vite::class)->fonts(['playfair-display', 'plus-jakarta-sans']) }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-on-surface antialiased">
    <main class="flex flex-1 items-center justify-center px-5 py-12 sm:px-8">
        <div class="w-full max-w-[460px] rounded-lg border border-outline-variant bg-surface-container-lowest p-8 text-center shadow-[0_12px_32px_rgba(31,29,26,0.06)] sm:p-10">
            <div class="mx-auto mb-5 inline-flex h-12 w-12 items-center justify-center rounded-lg border border-outline-variant bg-surface-container-low">
                <x-icon name="museum" class="h-6 w-6 text-primary" />
            </div>
            <p class="type-label-sm text-primary tracking-[0.12em]">Kode 403</p>
            <h1 class="type-headline-md mt-2 text-on-surface">Akses Ditolak</h1>
            <p class="mt-4 text-sm leading-6 text-on-surface-variant">
                Anda tidak memiliki izin untuk mengakses halaman ini. Hubungi administrator jika akses diperlukan.
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="btn-primary">Kembali ke Dashboard</a>
                <a href="{{ route('home') }}" class="btn-secondary">Kembali ke Beranda</a>
            </div>
        </div>
    </main>
</body>
</html>
