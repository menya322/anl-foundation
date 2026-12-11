<?php

namespace App\Http\Controllers;

use App\Enums\StoryCategory;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function index(Request $request): View
    {
        $category = StoryCategory::tryFrom((string) $request->query('category'));

        return view('stories.index', [
            'category' => $category,
            'stories' => Story::published()
                ->when($category, fn ($q) => $q->where('category', $category))
                ->paginate(9)
                ->withQueryString(),
        ]);
    }

    public function show(Story $story): View
    {
        // Drafts and future-dated stories are not public.
        abort_unless(Story::published()->whereKey($story->getKey())->exists(), 404);

        return view('stories.show', [
            'story' => $story,
            'related' => Story::published()
                ->where('category', $story->category)
                ->whereKeyNot($story->getKey())
                ->take(3)
                ->get(),
        ]);
    }
}
