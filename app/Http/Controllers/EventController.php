<?php

namespace App\Http\Controllers;

use App\Content\Events;
use App\Support\IcsCalendar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class EventController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';
        $events = $when === 'past' ? Events::past() : Events::upcoming();
        $page = Paginator::resolveCurrentPage();

        return view('events.index', [
            'when' => $when,
            'events' => new LengthAwarePaginator(
                array_slice($events, ($page - 1) * self::PER_PAGE, self::PER_PAGE),
                count($events),
                self::PER_PAGE,
                $page,
                ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()],
            ),
        ]);
    }

    public function show(string $slug): View
    {
        $event = Events::find($slug);

        abort_if($event === null || ! $event->is_published, 404);

        $more = array_values(array_filter(
            Events::upcoming(),
            fn ($other) => $other->slug !== $event->slug
        ));

        return view('events.show', [
            'event' => $event,
            'eventPhotos' => collect(),
            'more' => array_slice($more, 0, 3),
        ]);
    }

    public function ics(string $slug): Response
    {
        $event = Events::find($slug);

        abort_if($event === null || ! $event->is_published, 404);

        return response(IcsCalendar::forEvent($event), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$event->slug.'.ics"',
        ]);
    }
}
