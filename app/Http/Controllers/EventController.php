<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Support\IcsCalendar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';

        return view('events.index', [
            'when' => $when,
            'events' => Event::published()->{$when}()->paginate(9)->withQueryString(),
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $eventPhotos = GalleryPhoto::published()
            ->where('event_id', $event->getKey())
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        return view('events.show', [
            'event'       => $event,
            'eventPhotos' => $eventPhotos,
            'more'        => Event::published()->upcoming()->whereKeyNot($event->getKey())->take(3)->get(),
        ]);
    }

    public function ics(Event $event): Response
    {
        abort_unless($event->is_published, 404);

        return response(IcsCalendar::forEvent($event), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$event->slug.'.ics"',
        ]);
    }
}
