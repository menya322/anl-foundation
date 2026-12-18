<?php

namespace Tests\Feature;

use App\Content\Events;
use App\Content\Stories;
use Tests\TestCase;

class EventsStoriesTest extends TestCase
{
    // ----- Events -----

    public function test_events_default_to_upcoming_soonest_first(): void
    {
        $upcoming = Events::upcoming();
        $past = Events::past();

        $this->assertNotEmpty($upcoming);
        $this->assertNotEmpty($past);

        $response = $this->get(route('events.index'))->assertOk()
            ->assertSeeInOrder(array_map(fn ($event) => $event->title, $upcoming))
            ->assertDontSee($past[0]->title);

        $this->assertMatchesRegularExpression('#aria-current="page"[^>]*>\s*Upcoming\s*</a>#', $response->getContent());

        // Dropdown highlights Events, not Stories
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('#href="'.preg_quote(url('/events'), '#').'"\s+aria-current="page"#', $html);
        $this->assertDoesNotMatchRegularExpression('#href="'.preg_quote(url('/stories'), '#').'"\s+aria-current="page"#', $html);
    }

    public function test_past_tab_shows_past_events_newest_first(): void
    {
        $past = Events::past();
        $upcoming = Events::upcoming();

        $this->get(route('events.index', ['when' => 'past']))->assertOk()
            ->assertSee('<title>Past Events · ANL Foundation</title>', false)
            ->assertSeeInOrder(array_map(fn ($event) => $event->title, $past), false)
            ->assertDontSee($upcoming[0]->title);
    }

    public function test_event_page_shows_venue_contact_fallback_and_register(): void
    {
        $event = Events::find('career-clinic-cvs-cover-letters-interviews');
        $this->assertNotNull($event);

        $this->get(route('events.show', $event->slug))->assertOk()
            ->assertSee('Wakiso')                     // "[TODO: venue], Wakiso" -> "Wakiso"
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=Wakiso', false)
            ->assertSee('Contact us to attend')
            ->assertSee(route('events.ics', $event->slug))
            ->assertSee('More Events')
            ->assertDontSee('[TODO', false);
    }

    public function test_ics_download_is_a_valid_calendar_file(): void
    {
        $event = Events::find('career-clinic-cvs-cover-letters-interviews');
        $this->assertNotNull($event);

        $response = $this->get(route('events.ics', $event->slug))->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->assertHeader('Content-Disposition', 'attachment; filename="'.$event->slug.'.ics"');

        $ics = $response->getContent();
        $this->assertStringStartsWith("BEGIN:VCALENDAR\r\nVERSION:2.0\r\n", $ics);
        $this->assertStringEndsWith("END:VEVENT\r\nEND:VCALENDAR\r\n", $ics);
        $this->assertStringContainsString('DTSTART:'.$event->starts_at->copy()->utc()->format('Ymd\THis\Z'), $ics);
        $this->assertStringContainsString('SUMMARY:Career Clinic: CVs\, Cover Letters & Interviews', $ics);
        $this->assertStringContainsString("LOCATION:Wakiso\r\n", $ics);

        foreach (explode("\r\n", $ics) as $line) {
            $this->assertLessThanOrEqual(75, strlen($line), "Line too long: {$line}");
        }
    }

    public function test_unknown_event_returns_404(): void
    {
        $this->get('/events/does-not-exist')->assertNotFound();
        $this->get('/events/does-not-exist/calendar.ics')->assertNotFound();
    }

    // ----- Stories -----

    public function test_stories_category_filter(): void
    {
        $impact = Stories::byCategory(\App\Enums\StoryCategory::Impact);
        $news = Stories::byCategory(\App\Enums\StoryCategory::News);

        $this->assertNotEmpty($impact);
        $this->assertNotEmpty($news);

        $this->get(route('stories.index'))->assertOk()
            ->assertSee($impact[0]->title)
            ->assertSee($news[0]->title);

        $response = $this->get(route('stories.index', ['category' => 'news']))->assertOk()
            ->assertSee('<title>News · Stories · ANL Foundation</title>', false)
            ->assertSee($news[0]->title)
            ->assertDontSee($impact[0]->title);
        $this->assertMatchesRegularExpression('#category=news"\s+aria-current="page"[^>]*>\s*News\s*</a>#', $response->getContent());

        $this->get(route('stories.index', ['category' => 'success-story']))->assertOk()
            ->assertSee('No stories in this category yet.');

        // Unknown category falls back to "All"
        $this->get(route('stories.index', ['category' => 'nope']))->assertOk()->assertSee($impact[0]->title);
    }

    public function test_story_page_renders_markdown_meta_related_and_cta(): void
    {
        $story = Stories::find('1800-jobs-and-counting');
        $this->assertNotNull($story);

        $this->get(route('stories.show', $story->slug))->assertOk()
            ->assertSee('<p>More than 1,800 ANL members have got jobs', false)
            ->assertSee($story->reading_time.' min read')
            ->assertSee('Related Stories')
            ->assertSee("Giving Back: Hospitals")      // same category (impact)
            ->assertSee('Your gift helps us')
            ->assertSee('https://wa.me/', false);
    }

    public function test_unknown_story_returns_404(): void
    {
        $this->get('/stories/does-not-exist')->assertNotFound();
    }
}
