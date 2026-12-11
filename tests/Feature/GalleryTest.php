<?php

namespace Tests\Feature;

use App\Enums\GalleryCategory;
use App\Models\Event;
use App\Models\GalleryPhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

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

    public function test_unpublished_photo_not_shown(): void
    {
        $photo = GalleryPhoto::factory()->create([
            'is_published' => false,
            'alt'          => 'Definitely Hidden Secret Photo XYZ123',
        ]);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertDontSee('Definitely Hidden Secret Photo XYZ123', false);
    }

    public function test_gallery_link_in_nav(): void
    {
        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('/gallery', false);
    }

    public function test_event_shows_linked_gallery_photos(): void
    {
        $event = Event::published()->first();
        $photo = GalleryPhoto::published()->first();
        $photo->update(['event_id' => $event->id]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Photos from this event');
    }

    public function test_event_without_photos_has_no_photo_section(): void
    {
        $event = Event::published()->first();

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertDontSee('Photos from this event');
    }
}
