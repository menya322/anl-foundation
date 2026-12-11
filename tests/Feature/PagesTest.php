<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Event;
use App\Models\Program;
use App\Models\Story;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed inside each test's transaction: $seed only applies to the first migration of the run.
        $this->seed();
    }

    public function test_home_page_loads(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_home_shows_featured_campaigns_stories_programs_and_stats(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('Six Ways We Create Lasting Change')
            ->assertSee('20,000')
            ->assertSee('Be the Reason')
            ->assertDontSee('Watch Our Story')   // video_url is null
            ->assertDontSee('Trusted by');       // partners is empty

        Campaign::featured()->get()->each(fn ($c) => $response->assertSee($c->title));
        $response->assertDontSee('Emergency Relief Fund'); // not featured
        Story::published()->take(3)->get()->each(fn ($s) => $response->assertSee($s->title));
        Program::active()->get()->each(fn ($p) => $response->assertSee($p->title));
    }

    public function test_watch_our_story_and_partners_render_when_configured(): void
    {
        config([
            'anl.video_url' => 'https://www.youtube.com/watch?v=example',
            'anl.partners' => [['name' => 'Partner', 'logo' => 'images/logo/anl-logo.png']],
        ]);

        $this->get('/')->assertSee('Watch Our Story')->assertSee('Trusted by');
    }

    public function test_one_show_url_per_content_type(): void
    {
        $this->get('/programs/employment-support')->assertOk()->assertSee('Employment Support');
        $this->get(route('campaigns.show', Campaign::firstOrFail()))->assertOk()->assertSee(Campaign::first()->title);
        $this->get(route('events.show', Event::firstOrFail()))->assertOk()->assertSee(Event::first()->title);
        $this->get(route('stories.show', Story::firstOrFail()))->assertOk()->assertSee(Story::first()->title);
    }

    public function test_about_page_renders_sections_and_hides_todo_quote(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<title>About Us · ANL Foundation</title>', false)
            ->assertSee('It starts with one group.')
            ->assertSee('Abdul Noor Luttamaguzi')
            ->assertSee('Mission and Vision')
            ->assertSee('Join 20,000 members making a difference')
            ->assertSee(route('programs.show', 'disability-inclusion'))
            ->assertDontSee('<blockquote', false)
            ->assertDontSee('[TODO', false);
    }

    public function test_founder_quote_shows_once_set(): void
    {
        config(['anl.founder_quote' => 'Help the next person.']);

        $this->get(route('about'))->assertSee('Help the next person.');
    }

    public function test_programs_index_and_all_six_program_pages_render(): void
    {
        $index = $this->get(route('programs.index'))->assertOk()->assertSee('<title>Our Programs · ANL Foundation</title>', false);

        $titles = [];
        foreach (Program::active()->get() as $program) {
            $index->assertSee($program->title);

            $html = $this->get(route('programs.show', $program))
                ->assertOk()
                ->assertSee('What we do')
                ->assertSee('Who it’s for')
                ->assertSee('Other Programs')
                ->assertSee('<meta name="description" content="'.e($program->excerpt).'">', false)
                ->getContent();

            preg_match('#<title>(.*?)</title>#', $html, $m);
            $titles[] = $m[1];
        }

        $this->assertCount(6, array_unique($titles));
        $this->get(route('programs.show', 'employment-support'))->assertSee('Related Campaigns')->assertSee('Career Readiness in Secondary Schools');
    }

    public function test_inactive_program_returns_404(): void
    {
        Program::where('slug', 'policy-advocacy')->update(['is_active' => false]);

        $this->get('/programs/policy-advocacy')->assertNotFound();
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/programs/does-not-exist')->assertNotFound();
    }

    public function test_footer_lists_active_programs_from_database(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (Program::active()->get() as $program) {
            $response->assertSee(route('programs.show', $program), false);
        }
    }
}
