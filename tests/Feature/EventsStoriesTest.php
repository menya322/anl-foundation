<?php

namespace Tests\Feature;

use App\Enums\StoryCategory;
use App\Models\Event;
use App\Models\Story;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventsStoriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    // ----- Events -----

    public function test_events_default_to_upcoming_soonest_first(): void
    {
        $response = $this->get(route('events.index'))->assertOk()
            ->assertSeeInOrder(['Career Clinic', 'Employability Talk', 'Community Health Outreach'])
            ->assertDontSee('Secondary School Career Day');

        $this->assertMatchesRegularExpression('#aria-current="page"[^>]*>\s*Upcoming\s*</a>#', $response->getContent());

        // Dropdown highlights Events, not Stories
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('#href="'.preg_quote(url('/events'), '#').'"\s+aria-current="page"#', $html);
        $this->assertDoesNotMatchRegularExpression('#href="'.preg_quote(url('/stories'), '#').'"\s+aria-current="page"#', $html);
    }

    public function test_past_tab_shows_past_events_newest_first(): void
    {
        $this->get(route('events.index', ['when' => 'past']))->assertOk()
            ->assertSee('<title>Past Events · ANL Foundation</title>', false)
            ->assertSeeInOrder(['Secondary School Career Day', "Members&#039; Give-Back Day"], false)
            ->assertDontSee('Career Clinic');
    }

    public function test_events_paginate_nine_per_page_keeping_the_tab(): void
    {
        Event::factory()->count(10)->past()->create();

        $page1 = $this->get(route('events.index', ['when' => 'past']))->assertOk();
        $this->assertSame(9, substr_count($page1->getContent(), '<article'));
        $page1->assertSee('when=past&amp;page=2', false);

        $page2 = $this->get(route('events.index', ['when' => 'past', 'page' => 2]))->assertOk();
        $this->assertSame(3, substr_count($page2->getContent(), '<article'));
    }

    public function test_upcoming_empty_state(): void
    {
        Event::query()->update(['starts_at' => now()->subYear()]);

        $this->get(route('events.index'))
            ->assertSee('No upcoming events right now. Check back soon or')
            ->assertSee('join a community group');
    }

    public function test_event_page_shows_venue_contact_fallback_and_register(): void
    {
        $event = Event::where('title', 'like', 'Career Clinic%')->firstOrFail();

        $this->get(route('events.show', $event))->assertOk()
            ->assertSee('Wakiso')                     // "[TODO: venue], Wakiso" -> "Wakiso"
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=Wakiso', false)
            ->assertSee('Contact us to attend')
            ->assertSee(route('events.ics', $event))
            ->assertSee('More Events')
            ->assertDontSee('[TODO', false);

        $event->update(['registration_url' => 'https://forms.example.com/clinic']);
        $this->get(route('events.show', $event))->assertSee('https://forms.example.com/clinic')->assertDontSee('Contact us to attend');
    }

    public function test_ics_download_is_a_valid_calendar_file(): void
    {
        $event = Event::where('title', 'like', 'Career Clinic%')->firstOrFail();

        $response = $this->get(route('events.ics', $event))->assertOk()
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

    public function test_unpublished_event_returns_404(): void
    {
        $event = Event::factory()->create(['is_published' => false]);

        $this->get(route('events.show', $event))->assertNotFound();
        $this->get(route('events.ics', $event))->assertNotFound();
    }

    // ----- Stories -----

    public function test_stories_category_filter(): void
    {
        $this->get(route('stories.index'))->assertOk()
            ->assertSee('Taking Career Skills to Schools and Rotaract Clubs')
            ->assertSee('1,800 Jobs and Counting');

        $news = $this->get(route('stories.index', ['category' => 'news']))->assertOk()
            ->assertSee('<title>News · Stories · ANL Foundation</title>', false)
            ->assertSee('Taking Career Skills to Schools and Rotaract Clubs')
            ->assertDontSee('1,800 Jobs and Counting');
        $this->assertMatchesRegularExpression('#category=news"\s+aria-current="page"[^>]*>\s*News\s*</a>#', $news->getContent());

        $this->get(route('stories.index', ['category' => 'success-story']))->assertOk()
            ->assertSee('No stories in this category yet.');

        // Unknown category falls back to "All"
        $this->get(route('stories.index', ['category' => 'nope']))->assertOk()->assertSee('1,800 Jobs and Counting');
    }

    public function test_stories_paginate_nine_per_page_keeping_the_filter(): void
    {
        Story::factory()->count(10)->create(['category' => StoryCategory::News]);

        $page1 = $this->get(route('stories.index', ['category' => 'news']))->assertOk();
        $this->assertSame(9, substr_count($page1->getContent(), '<article'));
        $page1->assertSee('category=news&amp;page=2', false);

        $page2 = $this->get(route('stories.index', ['category' => 'news', 'page' => 2]))->assertOk();
        $this->assertSame(2, substr_count($page2->getContent(), '<article')); // 11 news stories in total
    }

    public function test_story_page_escapes_html_and_shows_meta_related_and_cta(): void
    {
        $story = Story::where('title', '1,800 Jobs and Counting')->firstOrFail();
        $story->update(['body' => "Some **bold** text.\n\n<script>alert('x')</script>\n\n[bad](javascript:alert(1))"]);

        $this->get(route('stories.show', $story))->assertOk()
            ->assertSee('<strong>bold</strong>', false)
            ->assertDontSee("<script>alert('x')</script>", false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('href="javascript:', false)
            ->assertSee('1 min read')
            ->assertSee('Related Stories')
            ->assertSee('Giving Back: Hospitals')      // same category (impact)
            ->assertSee('Your gift helps us')
            ->assertSee('https://wa.me/', false);
    }

    public function test_draft_and_future_stories_return_404(): void
    {
        $draft = Story::factory()->draft()->create();
        $future = Story::factory()->create(['published_at' => now()->addWeek()]);

        $this->get(route('stories.show', $draft))->assertNotFound();
        $this->get(route('stories.show', $future))->assertNotFound();
    }
}
