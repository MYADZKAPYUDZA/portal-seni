<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whereIn('key', ['visi', 'misi', 'sambutan'])->pluck('value', 'key');

        $misiItems = collect(preg_split('/\r\n|\r|\n/', (string) ($settings['misi'] ?? '')))
            ->map(fn (string $line): string => trim($line))
            ->filter(fn (string $line): bool => $line !== '')
            ->values();

        return view('public.profile', [
            'visi' => $settings['visi'] ?? null,
            'sambutan' => $settings['sambutan'] ?? null,
            'misiItems' => $misiItems,
        ]);
    }
}
