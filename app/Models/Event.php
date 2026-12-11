<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory, HasImageUrl, HasSlug;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'image', 'venue',
        'starts_at', 'ends_at', 'registration_url', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    /** Venue without any "[TODO…]" placeholder parts, or null when nothing confirmed is left. */
    protected function venueLabel(): Attribute
    {
        return Attribute::get(function (): ?string {
            $clean = trim(preg_replace('/\[TODO[^\]]*\]\s*,?\s*/i', '', (string) $this->venue), " ,");

            return $clean !== '' ? $clean : null;
        });
    }

    protected function mapsUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->venue_label
            ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->venue_label.', Uganda')
            : null);
    }

    /** End time for calendars: ends_at, or 2 hours after the start. */
    protected function endsAtOrDefault(): Attribute
    {
        return Attribute::get(fn () => $this->ends_at ?? $this->starts_at?->copy()->addHours(2));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Soonest first. An event stays upcoming until it ends (or starts, when it has no end time). */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q
            ->where('starts_at', '>=', now())
            ->orWhere('ends_at', '>=', now()))
            ->orderBy('starts_at');
    }

    /** Newest first. */
    public function scopePast(Builder $query): Builder
    {
        return $query->where('starts_at', '<', now())
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '<', now()))
            ->orderByDesc('starts_at');
    }
}
