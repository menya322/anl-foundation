<?php

namespace App\Content;

/**
 * Events read from resources/content/events.json.
 * Add or edit an event by editing that file; no database is used.
 */
final class Events
{
    /** @var list<array<string, mixed>>|null */
    private static ?array $data = null;

    /** @return list<Event> */
    public static function all(): array
    {
        return array_map(Event::fromArray(...), self::data());
    }

    /** @return list<Event> */
    public static function published(): array
    {
        return array_values(array_filter(self::all(), fn (Event $event) => $event->is_published));
    }

    /** Soonest first. An event stays upcoming until it ends (or starts, when it has no end time). */
    public static function upcoming(): array
    {
        $events = array_values(array_filter(
            self::published(),
            fn (Event $event) => $event->ends_at_or_default->greaterThanOrEqualTo(now())
        ));

        usort($events, fn (Event $a, Event $b) => $a->starts_at <=> $b->starts_at);

        return $events;
    }

    /** Newest first. */
    public static function past(): array
    {
        $events = array_values(array_filter(
            self::published(),
            fn (Event $event) => $event->ends_at_or_default->lessThan(now())
        ));

        usort($events, fn (Event $a, Event $b) => $b->starts_at <=> $a->starts_at);

        return $events;
    }

    public static function find(string $slug): ?Event
    {
        foreach (self::all() as $event) {
            if ($event->slug === $slug) {
                return $event;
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

        $path = resource_path('content/events.json');

        if (! is_file($path)) {
            return self::$data = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return self::$data = is_array($decoded) ? array_values($decoded) : [];
    }
}
