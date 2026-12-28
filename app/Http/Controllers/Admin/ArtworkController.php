<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use App\Services\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    public function __construct(private readonly MediaStorage $media) {}

    public function index(Request $request): View
    {
        $query = Artwork::query()->withCount('exhibitions')->orderByDesc('id');

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->whereLike('title', $term)->orWhereLike('artist_name', $term);
        }

        $items = $query->paginate(10)->withQueryString();
        $categories = Artwork::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.artworks.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $categories = Artwork::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.artworks.create', compact('categories'));
    }

    public function store(ArtworkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->media->store($image, 'artworks');
        }

        Artwork::create($data);

        return redirect()->route('admin.artworks.index')->with('status', 'Karya berhasil ditambahkan.');
    }

    public function edit(Artwork $artwork): View
    {
        $categories = Artwork::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.artworks.edit', ['item' => $artwork, 'categories' => $categories]);
    }

    public function update(ArtworkRequest $request, Artwork $artwork): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->media->store($image, 'artworks');
            $this->media->delete($artwork->image_path);
        }

        $artwork->update($data);

        return redirect()->route('admin.artworks.index')->with('status', 'Karya berhasil diperbarui.');
    }

    public function destroy(Artwork $artwork): RedirectResponse
    {
        $this->media->delete($artwork->image_path);
        $artwork->delete();

        return redirect()->route('admin.artworks.index')->with('status', 'Karya berhasil dihapus.');
    }
}
