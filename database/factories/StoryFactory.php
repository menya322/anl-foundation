<?php

namespace Database\Factories;

use App\Enums\StoryCategory;
use App\Models\Story;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Story> */
class StoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(6, false),
            'category' => fake()->randomElement(StoryCategory::cases()),
            'excerpt' => fake()->sentence(16),
            'body' => implode("\n\n", fake()->paragraphs(4)), // Markdown
            'image' => fake()->randomElement([
                'images/events/forest-meeting-speaker.jpg',
                'images/events/seminar-group-photo.jpg',
                'images/campaigns/donated-supplies-yellow-gate.jpg',
            ]),
            'published_at' => now()->subDays(fake()->numberBetween(1, 200)),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }
}
