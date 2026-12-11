<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\Program;
use App\Models\Story;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_gives_six_programs_and_three_featured_campaigns(): void
    {
        $this->seed();

        $this->assertSame(6, Program::active()->count());
        $this->assertSame(3, Campaign::featured()->count());
        $this->assertSame(3, Event::published()->upcoming()->count());
        $this->assertSame(2, Event::published()->past()->count());
        $this->assertSame(4, Story::published()->count());
    }

    public function test_slugs_are_generated_and_unique(): void
    {
        $a = Campaign::factory()->create(['title' => 'Same Title']);
        $b = Campaign::factory()->create(['title' => 'Same Title']);

        $this->assertSame('same-title', $a->slug);
        $this->assertSame('same-title-2', $b->slug);

        $a->update(['title' => 'Renamed']);
        $this->assertSame('same-title', $a->fresh()->slug);
    }

    public function test_campaign_percent_is_clamped(): void
    {
        $this->assertSame(42, Campaign::factory()->make(['goal_amount' => 10_000_000, 'raised_amount' => 4_200_000])->percent);
        $this->assertSame(100, Campaign::factory()->make(['goal_amount' => 100, 'raised_amount' => 500])->percent);
        $this->assertSame(0, Campaign::factory()->make(['goal_amount' => 0, 'raised_amount' => 500])->percent);
    }

    public function test_story_reading_time_and_published_scope(): void
    {
        $story = Story::factory()->create(['body' => '<p>'.str_repeat('word ', 450).'</p>']);
        Story::factory()->draft()->create();
        Story::factory()->create(['published_at' => now()->addDay()]);

        $this->assertSame(3, $story->reading_time);
        $this->assertSame([$story->id], Story::published()->pluck('id')->all());
    }

    public function test_image_url_handles_seeded_and_uploaded_files(): void
    {
        $this->assertSame(asset('images/events/rotary-evening-group.jpg'),
            Event::factory()->make(['image' => 'images/events/rotary-evening-group.jpg'])->image_url);
        $this->assertStringEndsWith('/storage/uploads/a.jpg', Event::factory()->make(['image' => 'uploads/a.jpg'])->image_url);
    }

    public function test_saving_a_program_clears_the_footer_cache(): void
    {
        Cache::put(Program::FOOTER_CACHE_KEY, ['stale']);

        Program::create(['title' => 'New Program', 'excerpt' => 'Test']);

        $this->assertFalse(Cache::has(Program::FOOTER_CACHE_KEY));
    }
}
