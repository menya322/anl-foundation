<?php

namespace Tests\Feature;

use App\Content\Events;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    public function test_gallery_page_returns_200(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Gallery');
    }

    public function test_gallery_shows_category_chips(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Trainings & Career Clinics')   // assertSee encodes & → &amp; before searching
            ->assertSee('Community Outreach');
    }

    public function test_category_filter_reflects_in_page(): void
    {
        $this->get(route('gallery', ['category' => 'trainings']))
            ->assertOk()
            ->assertSee('category=trainings', false);  // reflected in chip href
    }

    public function test_gallery_renders_static_photos(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Job-seekers in a small coaching session', false);
    }

    public function test_gallery_link_in_nav(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('/gallery', false);
    }

    public function test_event_without_photos_has_no_photo_section(): void
    {
        $event = Events::upcoming()[0] ?? Events::past()[0];

        $this->get(route('events.show', $event->slug))
            ->assertOk()
            ->assertDontSee('Photos from this event');
    }
}
