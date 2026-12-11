<?php

namespace App\Support;

use App\Models\Event;

/**
 * Minimal RFC 5545 iCalendar file for one event: CRLF line endings, escaped text, folded long lines, UTC times.
 */
class IcsCalendar
{
    public static function forEvent(Event $event): string
    {
        $utc = fn ($date) => $date->copy()->utc()->format('Ymd\THis\Z');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//'.self::escape(config('anl.name')).'//Events//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:event-'.$event->id.'-'.$event->slug.'@'.(parse_url(config('app.url'), PHP_URL_HOST) ?: 'anl.foundation'),
            'DTSTAMP:'.$utc(now()),
            'DTSTART:'.$utc($event->starts_at),
            'DTEND:'.$utc($event->ends_at_or_default),
            'SUMMARY:'.self::escape($event->title),
            'DESCRIPTION:'.self::escape(trim($event->excerpt."\n\n".route('events.show', $event))),
            'URL:'.route('events.show', $event),
        ];

        if ($event->venue_label) {
            $lines[] = 'LOCATION:'.self::escape($event->venue_label);
        }

        array_push($lines, 'END:VEVENT', 'END:VCALENDAR');

        return implode("\r\n", array_map([self::class, 'fold'], $lines))."\r\n";
    }

    private static function escape(string $text): string
    {
        return str_replace(["\\", ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], $text);
    }

    /** Fold lines longer than 75 octets (continuation lines start with a space). */
    private static function fold(string $line): string
    {
        if (strlen($line) <= 75) {
            return $line;
        }

        $out = [];
        while (strlen($line) > 75) {
            $cut = 75;
            // don't split a multi-byte UTF-8 character
            while ($cut > 0 && (ord($line[$cut]) & 0xC0) === 0x80) {
                $cut--;
            }
            $out[] = substr($line, 0, $cut);
            $line = ' '.substr($line, $cut);
        }
        $out[] = $line;

        return implode("\r\n", $out);
    }
}
