<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::published()
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherAnnouncements = Announcement::published()
            ->whereKeyNot($announcement->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('public.announcements.show', [
            'announcement' => $announcement,
            'otherAnnouncements' => $otherAnnouncements,
        ]);
    }
}
