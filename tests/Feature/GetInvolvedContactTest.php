<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Mail\NewInvolvementRequest;
use App\Models\ContactMessage;
use App\Models\InvolvementRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GetInvolvedContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    // ── Get Involved ────────────────────────────────────────────────────────

    private function validInvolvement(array $overrides = []): array
    {
        return array_merge([
            'type' => 'volunteer',
            'name' => 'Grace Nakato',
            'email' => 'grace@example.com',
            'phone' => '+256 701 234567',
            'district' => 'Wakiso',
            'organisation' => '',
            'message' => 'Happy to help at events.',
            'website' => '',
        ], $overrides);
    }

    public function test_get_involved_page_renders_five_cards(): void
    {
        $this->get(route('get-involved'))
            ->assertOk()
            ->assertSee('Join a Community Group')
            ->assertSee('Volunteer')
            ->assertSee('Become a Mentor')
            ->assertSee('Partner With Us')
            ->assertSee('Give Back');
    }

    public function test_valid_involvement_request_stores_mails_and_thanks(): void
    {
        Mail::fake();

        $this->post(route('get-involved.store'), $this->validInvolvement())
            ->assertRedirect(route('get-involved').'#get-involved-form')
            ->assertSessionHas('involvement');

        $involvement = InvolvementRequest::sole();
        $this->assertSame('volunteer', $involvement->type->value);
        $this->assertSame('Grace Nakato', $involvement->name);

        Mail::assertSent(
            NewInvolvementRequest::class,
            fn ($mail) => $mail->hasTo(config('anl.notify_email'))
                && $mail->involvementRequest->is($involvement),
        );

        $this->followingRedirects()
            ->post(route('get-involved.store'), $this->validInvolvement(['name' => 'Moses Ssali']))
            ->assertSee('Thank you, Moses Ssali!');
    }

    public function test_involvement_honeypot_blocks_submission(): void
    {
        Mail::fake();

        $this->post(route('get-involved.store'), $this->validInvolvement(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, InvolvementRequest::count());
        Mail::assertNothingSent();
    }

    public function test_invalid_involvement_shows_inline_errors(): void
    {
        $this->from(route('get-involved'))->followingRedirects()
            ->post(route('get-involved.store'), $this->validInvolvement([
                'email' => 'not-an-email',
                'phone' => '123',
                'type' => 'unknown',
            ]))
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('Enter a valid phone number');

        $this->assertSame(0, InvolvementRequest::count());
    }

    public function test_partner_type_includes_organisation_field(): void
    {
        $this->get(route('get-involved'))
            ->assertOk()
            ->assertSee('organisation');
    }

    public function test_involvement_requests_are_throttled(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $i) {
            $this->post(route('get-involved.store'), $this->validInvolvement(['email' => "g{$i}@example.com"]))
                ->assertRedirect();
        }

        $this->post(route('get-involved.store'), $this->validInvolvement())->assertStatus(429);
    }

    // ── Contact ─────────────────────────────────────────────────────────────

    private function validContact(array $overrides = []): array
    {
        return array_merge([
            'name' => 'David Mukasa',
            'email' => 'david@example.com',
            'phone' => '+256 702 345678',
            'subject' => 'Partnership enquiry',
            'message' => 'We would like to collaborate with ANL Foundation.',
            'website' => '',
        ], $overrides);
    }

    public function test_contact_page_renders(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Contact Us')
            ->assertSee('Send a Message');
    }

    public function test_valid_contact_message_stores_mails_and_thanks(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->validContact())
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('contact_ok');

        $msg = ContactMessage::sole();
        $this->assertSame('Partnership enquiry', $msg->subject);

        Mail::assertSent(
            NewContactMessage::class,
            fn ($mail) => $mail->hasTo(config('anl.notify_email'))
                && $mail->contactMessage->is($msg),
        );

        $this->followingRedirects()
            ->post(route('contact.store'), $this->validContact(['name' => 'Sarah Auma']))
            ->assertSee('Thanks for reaching out, Sarah Auma!');
    }

    public function test_contact_honeypot_blocks_submission(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), $this->validContact(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_invalid_contact_shows_inline_errors(): void
    {
        $this->from(route('contact'))->followingRedirects()
            ->post(route('contact.store'), $this->validContact([
                'email' => 'not-an-email',
                'subject' => '',
                'message' => '',
            ]))
            ->assertSee('aria-invalid="true"', false);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_requests_are_throttled(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $i) {
            $this->post(route('contact.store'), $this->validContact(['email' => "c{$i}@example.com"]))
                ->assertRedirect();
        }

        $this->post(route('contact.store'), $this->validContact())->assertStatus(429);
    }

    // ── Newsletter ───────────────────────────────────────────────────────────

    public function test_newsletter_subscribe_stores_and_shows_success(): void
    {
        $this->from(url('/'))
            ->post(route('newsletter.store'), ['email' => 'sub@example.com', 'website' => ''])
            ->assertRedirect()
            ->assertSessionHas('newsletter_ok');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'sub@example.com']);

        $this->followingRedirects()
            ->from(url('/'))
            ->post(route('newsletter.store'), ['email' => 'show@example.com', 'website' => ''])
            ->assertSee("You're subscribed", false);
    }

    public function test_duplicate_newsletter_email_still_shows_success(): void
    {
        NewsletterSubscriber::create(['email' => 'repeat@example.com']);

        $this->from(url('/'))
            ->post(route('newsletter.store'), ['email' => 'repeat@example.com', 'website' => ''])
            ->assertRedirect()
            ->assertSessionHas('newsletter_ok');

        $this->assertSame(1, NewsletterSubscriber::where('email', 'repeat@example.com')->count());
    }

    public function test_newsletter_honeypot_blocks_submission(): void
    {
        $this->post(route('newsletter.store'), ['email' => 'bot@example.com', 'website' => 'http://spam.example'])
            ->assertSessionHasErrors('website');

        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_newsletter_requests_are_throttled(): void
    {
        foreach (range(1, 5) as $i) {
            $this->from(url('/'))->post(route('newsletter.store'), ['email' => "n{$i}@example.com", 'website' => ''])
                ->assertRedirect();
        }

        $this->post(route('newsletter.store'), ['email' => 'over@example.com', 'website' => ''])->assertStatus(429);
    }
}
