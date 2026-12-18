<?php

namespace App\Http\Controllers;

use App\Content\Stories;
use App\Enums\StoryCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class StoryController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $category = StoryCategory::tryFrom((string) $request->query('category'));

        $stories = $category ? Stories::byCategory($category) : Stories::published();
        $page = Paginator::resolveCurrentPage();

        return view('stories.index', [
            'category' => $category,
            'stories' => new LengthAwarePaginator(
                array_slice($stories, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
                count($stories),
                self::PER_PAGE,
                $page,
                ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()],
            ),
        ]);
    }

    public function show(string $slug): View
    {
        // Drafts and future-dated stories are not public.
        $story = Stories::findPublished($slug);

        abort_if($story === null, 404);

        return view('stories.show', [
            'story' => $story,
            'related' => Stories::related($story),
        ]);
    }
}
