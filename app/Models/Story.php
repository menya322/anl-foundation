<?php

namespace App\Models;

use App\Enums\StoryCategory;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Story extends Model
{
    use HasFactory, HasImageUrl, HasSlug;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'published_at', 'is_published'];

    protected function casts(): array
    {
        return [
            'category' => StoryCategory::class,
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    /** Live stories only (flag set and date reached), newest first. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /**
     * Body is Markdown. Raw HTML is escaped (shown as text, never executed) and unsafe links are dropped,
     * so only basic formatting (paragraphs, bold, italics, lists, links, headings) comes through.
     */
    protected function bodyHtml(): Attribute
    {
        return Attribute::get(fn (): string => Str::markdown((string) $this->body, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]));
    }

    /** Estimated minutes to read at 200 words per minute, at least 1. */
    protected function readingTime(): Attribute
    {
        return Attribute::get(fn (): int => max(1, (int) ceil(str_word_count(strip_tags($this->body_html)) / 200)));
    }
}
