<?php

namespace Tests\Feature;

use App\Mail\NewDonationPledge;
use App\Models\DonationPledge;
use App\Support\Campaigns;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function validPledge(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jane Namuli',
            'email' => 'jane@example.com',
            'phone' => '+256 700 123456',
            'amount' => '50,000',
            'method' => 'mtn',
            'campaign_slug' => Campaigns::all()[0]['slug'],
            'message' => 'Keep going!',
            'website' => '',
        ], $overrides);
    }

    public function test_valid_pledge_is_stored_mailed_and_thanked(): void
    {
        Mail::fake();

        $this->post(route('donate.store'), $this->validPledge())
            ->assertRedirect(route('donate').'#thank-you')
            ->assertSessionHas('pledge');

        $pledge = DonationPledge::sole();
        $this->assertSame(50000, $pledge->amount);
        $this->assertSame('pending', $pledge->status);

        Mail::assertSent(NewDonationPledge::class, fn ($mail) => $mail->hasTo(config('anl.notify_email')) && $mail->pledge->is($pledge));

        $this->followingRedirects()->post(route('donate.store'), $this->validPledge(['name' => 'Second Donor']))
            ->assertSee('Thank you, Second Donor!')
            ->assertSee('MTN Mobile Money');
    }

    public function test_honeypot_blocks_submission(): void
    {
        Mail::fake();

        $this->post(route('donate.store'), $this->validPledge(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, DonationPledge::count());
        Mail::assertNothingSent();
    }

    public function test_invalid_pledge_shows_inline_errors(): void
    {
        $this->from(route('donate'))->followingRedirects()
            ->post(route('donate.store'), $this->validPledge(['email' => 'not-an-email', 'amount' => '200', 'method' => 'cash']))
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('The minimum pledge is UGX 1,000.');

        $this->assertSame(0, DonationPledge::count());
    }

    public function test_donate_preselects_campaign_from_query_string(): void
    {
        $slug = 'emergency-relief-fund';

        $this->get(route('donate', ['campaign' => $slug]))
            ->assertOk()
            ->assertSee('<option value="'.$slug.'" selected', false)
            ->assertSee('Card &amp; international giving', false)
            ->assertDontSee('[TODO', false);
    }

    public function test_pledges_are_throttled(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $i) {
            $this->post(route('donate.store'), $this->validPledge(['email' => "d{$i}@example.com"]))->assertRedirect();
        }

        $this->post(route('donate.store'), $this->validPledge())->assertStatus(429);
    }

    public function test_campaign_pages_render_with_progress_and_sharing(): void
    {
        $this->get(route('campaigns.index'))->assertOk()->assertSee('<title>Our Campaigns · ANL Foundation</title>', false);

        $slug = 'career-readiness-in-secondary-schools';

        $this->get(route('campaigns.show', $slug))
            ->assertOk()
            ->assertSee('UGX 4,200,000')
            ->assertSee('42%')
            ->assertSee('How to Give')
            ->assertSee(route('donate', ['campaign' => $slug]), false)
            ->assertSee('https://wa.me/', false);
    }

    public function test_unknown_campaign_returns_404(): void
    {
        $this->get('/campaigns/does-not-exist')->assertNotFound();
    }
}
