<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whereIn('key', ['sambutan'])->pluck('value', 'key');

        $featuredArtworks = Artwork::featured()
            ->orderByDesc('year')
            ->orderBy('id')
            ->take(4)
            ->get();

        $latestPosts = Post::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestAnnouncements = Announcement::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $upcomingExhibitions = Exhibition::upcoming()
            ->orderBy('start_date')
            ->take(3)
            ->get();

        return view('public.home', [
            'sambutan' => $settings['sambutan'] ?? null,
            'featuredArtworks' => $featuredArtworks,
            'latestPosts' => $latestPosts,
            'latestAnnouncements' => $latestAnnouncements,
            'upcomingExhibitions' => $upcomingExhibitions,
        ]);
    }
}
