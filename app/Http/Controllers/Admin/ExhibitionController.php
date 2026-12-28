<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExhibitionRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Services\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function __construct(private readonly MediaStorage $media) {}

    public function index(Request $request): View
    {
        $query = Exhibition::query()->withCount('artworks')->orderByDesc('id');

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->whereLike('title', $term);
        }

        $items = $query->paginate(10)->withQueryString();

        return view('admin.exhibitions.index', compact('items'));
    }

    public function create(): View
    {
        $artworks = Artwork::query()->orderBy('title')->get(['id', 'title', 'artist_name', 'category']);

        return view('admin.exhibitions.create', compact('artworks'));
    }

    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $poster = $data['poster'] ?? null;
        $artworkIds = $data['artworks'] ?? [];
        unset($data['poster'], $data['artworks']);

        if ($poster) {
            $data['poster_path'] = $this->media->store($poster, 'exhibitions');
        }

        $exhibition = Exhibition::create($data);
        $exhibition->artworks()->sync($artworkIds);

        return redirect()->route('admin.exhibitions.index')->with('status', 'Pameran berhasil ditambahkan.');
    }

    public function edit(Exhibition $exhibition): View
    {
        $artworks = Artwork::query()->orderBy('title')->get(['id', 'title', 'artist_name', 'category']);

        return view('admin.exhibitions.edit', ['item' => $exhibition, 'artworks' => $artworks]);
    }

    public function update(ExhibitionRequest $request, Exhibition $exhibition): RedirectResponse
    {
        $data = $request->validated();
        $poster = $data['poster'] ?? null;
        $artworkIds = $data['artworks'] ?? [];
        unset($data['poster'], $data['artworks']);

        if ($poster) {
            $data['poster_path'] = $this->media->store($poster, 'exhibitions');
            $this->media->delete($exhibition->poster_path);
        }

        $exhibition->update($data);
        $exhibition->artworks()->sync($artworkIds);

        return redirect()->route('admin.exhibitions.index')->with('status', 'Pameran berhasil diperbarui.');
    }

    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        $this->media->delete($exhibition->poster_path);
        $exhibition->delete();

        return redirect()->route('admin.exhibitions.index')->with('status', 'Pameran berhasil dihapus.');
    }
}
