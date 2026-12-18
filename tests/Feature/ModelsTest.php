<?php

namespace Tests\Feature;

use App\Content\Event;
use App\Content\Events;
use App\Content\Stories;
use App\Support\Campaigns;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    public function test_static_events_and_stories_are_loaded(): void
    {
        $this->assertCount(5, Events::all());
        $this->assertNotEmpty(Events::upcoming());
        $this->assertNotEmpty(Events::past());
        $this->assertCount(4, Stories::published());
    }

    public function test_campaign_percent_is_clamped(): void
    {
        $this->assertSame(42, Campaigns::find('career-readiness-in-secondary-schools')['percent']);
        $this->assertCount(3, Campaigns::featured());
        $this->assertSame(4, count(Campaigns::all()));
    }

    public function test_story_reading_time_is_at_least_one_minute(): void
    {
        $story = Stories::find('1800-jobs-and-counting');

        $this->assertNotNull($story);
        $this->assertGreaterThanOrEqual(1, $story->reading_time);
        $this->assertStringContainsString('<p>', $story->body_html);
    }

    public function test_image_url_handles_seeded_and_uploaded_files(): void
    {
        $base = [
            'title' => 'Test', 'slug' => 'test', 'excerpt' => 'Test', 'body' => '<p>Test</p>',
            'venue' => 'Kampala', 'starts_at' => '2027-01-01 10:00:00',
            'ends_at' => null, 'registration_url' => null, 'is_published' => true,
        ];

        $this->assertSame(asset('images/events/rotary-evening-group.jpg'),
            Event::fromArray($base + ['image' => 'images/events/rotary-evening-group.jpg'])->image_url);
        $this->assertStringEndsWith('/storage/uploads/a.jpg',
            Event::fromArray($base + ['image' => 'uploads/a.jpg'])->image_url);
    }
}
