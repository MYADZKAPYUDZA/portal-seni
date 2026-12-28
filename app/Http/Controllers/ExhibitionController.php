<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', Exhibition::STATUS_UPCOMING);

        if (! in_array($status, [Exhibition::STATUS_UPCOMING, Exhibition::STATUS_ONGOING, Exhibition::STATUS_FINISHED], true)) {
            $status = Exhibition::STATUS_UPCOMING;
        }

        $exhibitions = Exhibition::query()
            ->when($status === Exhibition::STATUS_UPCOMING, fn ($query) => $query->upcoming())
            ->when($status === Exhibition::STATUS_ONGOING, fn ($query) => $query->ongoing())
            ->when($status === Exhibition::STATUS_FINISHED, fn ($query) => $query->finished())
            ->when(
                $status === Exhibition::STATUS_FINISHED,
                fn ($query) => $query->orderByDesc('end_date'),
                fn ($query) => $query->orderBy('start_date')
            )
            ->paginate(9)
            ->withQueryString();

        return view('public.exhibitions.index', [
            'exhibitions' => $exhibitions,
            'status' => $status,
        ]);
    }

    public function show(string $slug): View
    {
        $exhibition = Exhibition::with('artworks')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.exhibitions.show', [
            'exhibition' => $exhibition,
        ]);
    }
}
