<?php

namespace App\Content;

use App\Enums\StoryCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** One story from resources/content/stories.json. Body is Markdown. */
final class Story
{
    public function __construct(
        public readonly string $title,
        public readonly string $slug,
        public readonly StoryCategory $category,
        public readonly string $excerpt,
        public readonly string $body,
        public readonly ?string $image,
        public readonly Carbon $published_at,
        public readonly bool $is_published,
        public readonly string $body_html,
        public readonly int $reading_time,
        public readonly ?string $image_url,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $body = (string) ($data['body'] ?? '');
        $bodyHtml = Str::markdown($body, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
        $image = $data['image'] ?? null;

        return new self(
            title: (string) $data['title'],
            slug: (string) $data['slug'],
            category: StoryCategory::from((string) $data['category']),
            excerpt: (string) $data['excerpt'],
            body: $body,
            image: $image,
            published_at: Carbon::parse($data['published_at']),
            is_published: (bool) ($data['is_published'] ?? true),
            body_html: $bodyHtml,
            reading_time: max(1, (int) ceil(str_word_count(strip_tags($bodyHtml)) / 200)),
            image_url: self::imageUrl($image),
        );
    }

    private static function imageUrl(?string $image): ?string
    {
        if (blank($image)) {
            return null;
        }

        return str_starts_with($image, 'images/')
            ? asset($image)
            : Storage::disk('public')->url($image);
    }
}
