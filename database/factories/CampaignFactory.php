<?php

namespace Database\Factories;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Campaign> */
class CampaignFactory extends Factory
{
    public function definition(): array
    {
        $goal = fake()->numberBetween(5, 30) * 1_000_000;

        return [
            'title' => fake()->unique()->sentence(4, false),
            'excerpt' => fake()->sentence(14),
            'body' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'image' => fake()->randomElement([
                'images/campaigns/childrens-home-food-donation.jpg',
                'images/campaigns/food-distribution-bags.jpg',
                'images/campaigns/medical-supplies-donation.jpg',
            ]),
            'goal_amount' => $goal,
            'raised_amount' => fake()->numberBetween(0, $goal / 100_000) * 100_000,
            'ends_at' => null,
            'is_featured' => false,
            'is_published' => true,
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
