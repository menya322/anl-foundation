<?php

namespace App\Content;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/** One event from resources/content/events.json. */
final class Event
{
    public function __construct(
        public readonly string $title,
        public readonly string $slug,
        public readonly string $excerpt,
        public readonly string $body,
        public readonly ?string $image,
        public readonly string $venue,
        public readonly Carbon $starts_at,
        public readonly ?Carbon $ends_at,
        public readonly ?string $registration_url,
        public readonly bool $is_published,
        public readonly ?string $venue_label,
        public readonly ?string $maps_url,
        public readonly Carbon $ends_at_or_default,
        public readonly ?string $image_url,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = filled($data['ends_at'] ?? null) ? Carbon::parse($data['ends_at']) : null;
        $venueLabel = self::venueLabel((string) ($data['venue'] ?? ''));
        $image = $data['image'] ?? null;

        return new self(
            title: (string) $data['title'],
            slug: (string) $data['slug'],
            excerpt: (string) $data['excerpt'],
            body: (string) ($data['body'] ?? ''),
            image: $image,
            venue: (string) ($data['venue'] ?? ''),
            starts_at: $startsAt,
            ends_at: $endsAt,
            registration_url: filled($data['registration_url'] ?? null) ? $data['registration_url'] : null,
            is_published: (bool) ($data['is_published'] ?? true),
            venue_label: $venueLabel,
            maps_url: $venueLabel
                ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($venueLabel.', Uganda')
                : null,
            ends_at_or_default: $endsAt ?? $startsAt->copy()->addHours(2),
            image_url: self::imageUrl($image),
        );
    }

    /** Venue without any "[TODO…]" placeholder parts, or null when nothing confirmed is left. */
    private static function venueLabel(string $venue): ?string
    {
        $clean = trim(preg_replace('/\[TODO[^\]]*\]\s*,?\s*/i', '', $venue), ' ,');

        return $clean !== '' ? $clean : null;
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
