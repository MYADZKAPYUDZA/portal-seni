<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()
            ->whereIn('key', ['sambutan', 'visi', 'misi'])
            ->pluck('value', 'key')
            ->all();

        return view('admin.profile.index', compact('settings'));
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.profile.index')->with('status', 'Profil institusi berhasil diperbarui.');
    }
}
