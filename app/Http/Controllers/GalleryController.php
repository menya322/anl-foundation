<?php

namespace App\Http\Controllers;

use App\Enums\GalleryCategory;
use App\Support\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $photos = Gallery::all();

        $activeCategory = GalleryCategory::tryFrom($request->query('category', ''));

        $photosJson = array_map(fn (array $p) => [
            'id'      => $p['id'],
            'url'     => $p['url'],
            'cat'     => $p['cat'],
            'alt'     => $p['alt'],
            'caption' => $p['caption'],
        ], $photos);

        $counts = collect($photos)->countBy('cat')->all();

        return view('gallery.index', [
            'photosJson'      => $photosJson,
            'activeCategory'  => $activeCategory?->value ?? 'all',
            'categories'      => GalleryCategory::cases(),
            'counts'          => $counts,
            'totalCount'      => count($photos),
        ]);
    }
}
