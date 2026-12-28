<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Total Karya',
                'value' => Artwork::query()->count(),
                'note' => Artwork::featured()->count().' karya pilihan',
                'icon' => 'palette',
            ],
            [
                'label' => 'Pameran Aktif',
                'value' => Exhibition::ongoing()->count(),
                'note' => Exhibition::upcoming()->count().' akan datang',
                'icon' => 'museum',
            ],
            [
                'label' => 'Berita Terbit',
                'value' => Post::published()->count(),
                'note' => Announcement::published()->count().' pengumuman',
                'icon' => 'article',
            ],
        ];

        $artworks = Artwork::query()->latest()->limit(6)->get();
        $exhibitions = Exhibition::query()->latest()->limit(5)->get();

        return view('admin.dashboard.index', compact('stats', 'artworks', 'exhibitions'));
    }
}
