<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(4, false),
            'excerpt' => fake()->sentence(14),
            'body' => '<p>'.implode('</p><p>', fake()->paragraphs(2)).'</p>',
            'image' => fake()->randomElement([
                'images/events/forest-meeting-speaker.jpg',
                'images/events/rotary-evening-group.jpg',
                'images/events/seminar-group-photo.jpg',
            ]),
            'venue' => fake()->city().', Wakiso',
            'starts_at' => now()->addWeeks(2)->setTime(10, 0),
            'ends_at' => null,
            'registration_url' => null,
            'is_published' => true,
        ];
    }

    public function upcoming(): static
    {
        return $this->state(fn () => ['starts_at' => now()->addDays(fake()->numberBetween(1, 60))->setTime(10, 0)]);
    }

    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => now()->subDays(fake()->numberBetween(1, 120))->setTime(10, 0)]);
    }
}
