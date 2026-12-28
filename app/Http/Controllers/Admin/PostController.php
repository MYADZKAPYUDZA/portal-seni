<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PostController extends Controller
{
    public function __construct(private readonly MediaStorage $media) {}

    public function index(Request $request): View
    {
        $query = Post::query()->with('user')->orderByDesc('id');

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->whereLike('title', $term);
        }

        $items = $query->paginate(10)->withQueryString();

        return view('admin.posts.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->media->store($image, 'posts');
        }

        $data['user_id'] = $request->user()->id;

        if (! empty($data['published_at'])) {
            $data['published_at'] = Carbon::parse($data['published_at']);
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', ['item' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->media->store($image, 'posts');
            $this->media->delete($post->image_path);
        }

        if (! empty($data['published_at'])) {
            $data['published_at'] = Carbon::parse($data['published_at']);
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->media->delete($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil dihapus.');
    }
}
