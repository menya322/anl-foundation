<?php

namespace Database\Factories;

use App\Enums\GalleryCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryPhotoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'image'       => 'images/programs/employment-coaching-session.jpg',
            'category'    => GalleryCategory::Trainings,
            'alt'         => $this->faker->sentence(6),
            'caption'     => null,
            'event_id'    => null,
            'sort_order'  => 0,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function category(GalleryCategory $cat): static
    {
        return $this->state(['category' => $cat]);
    }
}
