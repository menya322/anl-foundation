<?php

namespace App\Http\Controllers;

use App\Enums\GalleryCategory;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $photos = GalleryPhoto::published()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeCategory = GalleryCategory::tryFrom($request->query('category', ''));

        $photosJson = $photos->map(fn ($p) => [
            'id'      => $p->id,
            'url'     => $p->image_url,
            'cat'     => $p->category->value,
            'alt'     => $p->alt,
            'caption' => $p->caption ?? '',
        ])->values()->all();

        $counts = $photos->groupBy(fn ($p) => $p->category->value)->map->count();

        return view('gallery.index', [
            'photosJson'      => $photosJson,
            'activeCategory'  => $activeCategory?->value ?? 'all',
            'categories'      => GalleryCategory::cases(),
            'counts'          => $counts,
            'totalCount'      => $photos->count(),
        ]);
    }
}
