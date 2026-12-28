<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $categories = Artwork::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $artworks = Artwork::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->whereLike('title', '%'.$search.'%')
                        ->orWhereLike('artist_name', '%'.$search.'%');
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.artworks.index', [
            'artworks' => $artworks,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $artwork = Artwork::where('slug', $slug)->firstOrFail();

        $relatedArtworks = Artwork::where('category', $artwork->category)
            ->whereKeyNot($artwork->id)
            ->orderByDesc('year')
            ->take(3)
            ->get();

        return view('public.artworks.show', [
            'artwork' => $artwork,
            'relatedArtworks' => $relatedArtworks,
        ]);
    }
}
