<?php

namespace App\Content;

use App\Enums\StoryCategory;

/**
 * Stories read from resources/content/stories.json.
 * Add a new story or edit an old one by editing that file; no database is used.
 */
final class Stories
{
    /** @var list<array<string, mixed>>|null */
    private static ?array $data = null;

    /** @return list<Story> */
    public static function all(): array
    {
        return array_map(Story::fromArray(...), self::data());
    }

    /** Live stories only (flag set and date reached), newest first. */
    public static function published(): array
    {
        $stories = array_values(array_filter(
            self::all(),
            fn (Story $story) => $story->is_published && $story->published_at->lessThanOrEqualTo(now())
        ));

        usort($stories, fn (Story $a, Story $b) => $b->published_at <=> $a->published_at);

        return $stories;
    }

    /** @return list<Story> */
    public static function byCategory(StoryCategory $category): array
    {
        return array_values(array_filter(
            self::published(),
            fn (Story $story) => $story->category === $category
        ));
    }

    /** @return list<Story> */
    public static function related(Story $story, int $limit = 3): array
    {
        return array_slice(array_values(array_filter(
            self::byCategory($story->category),
            fn (Story $item) => $item->slug !== $story->slug
        )), 0, $limit);
    }

    public static function find(string $slug): ?Story
    {
        foreach (self::all() as $story) {
            if ($story->slug === $slug) {
                return $story;
            }
        }

        return null;
    }

    /** Live story by slug, or null for drafts, future dates and unknown slugs. */
    public static function findPublished(string $slug): ?Story
    {
        foreach (self::published() as $story) {
            if ($story->slug === $slug) {
                return $story;
            }
        }

        return null;
    }

    /** @return list<array<string, mixed>> */
    private static function data(): array
    {
        if (self::$data !== null) {
            return self::$data;
        }

        $path = resource_path('content/stories.json');

        if (! is_file($path)) {
            return self::$data = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return self::$data = is_array($decoded) ? array_values($decoded) : [];
    }
}
