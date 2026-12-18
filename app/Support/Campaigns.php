<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\CarbonInterface;

/**
 * Fundraising campaigns, fixed in code instead of the database.
 * Copy: docs/CONTENT.md "Campaigns" (EXAMPLE data, see PROGRESS.md).
 */
class Campaigns
{
    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return array_map(self::present(...), self::data());
    }

    /** @return array<string, mixed>|null */
    public static function find(?string $slug): ?array
    {
        foreach (self::data() as $campaign) {
            if ($campaign['slug'] === $slug) {
                return self::present($campaign);
            }
        }

        return null;
    }

    /** @return list<array<string, mixed>> */
    public static function featured(): array
    {
        return array_values(array_filter(self::all(), fn (array $campaign) => $campaign['is_featured']));
    }

    /** @return list<array<string, mixed>> */
    public static function byProgram(string $slug): array
    {
        return array_values(array_filter(self::all(), fn (array $campaign) => $campaign['program_slug'] === $slug));
    }

    /** @return list<array<string, mixed>> */
    private static function data(): array
    {
        $campaigns = [
            [
                'title' => 'Career Readiness in Secondary Schools',
                'slug' => 'career-readiness-in-secondary-schools',
                'program_slug' => 'employment-support',
                'excerpt' => 'CV, interview and career-guidance sessions for students before they leave school.',
                'body' => 'Our members go into secondary schools and run practical sessions on writing a CV, preparing for an interview and choosing what to do after school. Students practise answering interview questions, learn how to search for real vacancies, and leave with a CV they can start using straight away. We run the sessions with the teachers so the guidance continues after we leave.',
                'goal_amount' => 10_000_000,
                'raised_amount' => 4_200_000,
                'ends_at' => null,
                'is_featured' => true,
                'is_published' => true,
                'image' => 'images/programs/secondary-school-talk.jpg',
            ],
            [
                'title' => 'Skills & Start-up Kits for Youth with Disabilities',
                'slug' => 'skills-start-up-kits-for-youth-with-disabilities',
                'program_slug' => 'disability-inclusion',
                'excerpt' => 'Vocational training and start-up tools so young people with disabilities can earn.',
                'body' => 'Young people with disabilities join vocational training in a trade they choose, then receive the tools and materials they need to start working. Our members stay close through the first months of trading, helping with pricing, record keeping and finding customers. The aim is simple: a skill, the equipment to use it, and a steady income.',
                'goal_amount' => 15_000_000,
                'raised_amount' => 6_000_000,
                'ends_at' => null,
                'is_featured' => true,
                'is_published' => true,
                'image' => 'images/campaigns/wheelchair-children-donations.jpg',
            ],
            [
                'title' => "Support Our Partner Children's Homes",
                'slug' => 'support-our-partner-childrens-homes',
                'program_slug' => 'community-development',
                'excerpt' => 'Food, school supplies and care for children in the homes we support.',
                'body' => "We work with children's homes we know well. Members pool food, school supplies, bedding and other basics, then deliver them together and spend time with the children and the staff. The homes tell us what is running low, so each visit carries what is actually needed rather than what is easiest to collect.",
                'goal_amount' => 8_000_000,
                'raised_amount' => 3_100_000,
                'ends_at' => null,
                'is_featured' => true,
                'is_published' => true,
                'image' => 'images/campaigns/childrens-home-food-donation.jpg',
            ],
            [
                'title' => 'Emergency Relief Fund',
                'slug' => 'emergency-relief-fund',
                'program_slug' => 'emergency-response',
                'excerpt' => 'A ready fund so our members can respond fast when crisis hits.',
                'body' => 'When a family loses a home, a hospital runs short of supplies or a community is hit by disaster, our groups need to move the same day. This fund keeps money ready so members can buy food, medicine and other essentials without waiting for a collection to be organised.',
                'goal_amount' => 20_000_000,
                'raised_amount' => 2_500_000,
                'ends_at' => null,
                'is_featured' => false,
                'is_published' => true,
                'image' => 'images/campaigns/food-distribution-bags.jpg',
            ],
        ];

        return array_map(fn (array $campaign) => [
            ...$campaign,
            'body' => '<p>'.e($campaign['body']).'</p>',
        ], $campaigns);
    }

    /** Adds the derived values the views use (percent, days left, image URL, linked program). */
    private static function present(array $campaign): array
    {
        $goal = $campaign['goal_amount'];
        $raised = $campaign['raised_amount'];
        $endsAt = $campaign['ends_at'] ? Carbon::parse($campaign['ends_at']) : null;

        return [
            ...$campaign,
            'percent' => $goal > 0 ? (int) max(0, min(100, floor($raised / $goal * 100))) : 0,
            'days_left' => $endsAt instanceof CarbonInterface
                ? (int) max(0, ceil(now()->diffInDays($endsAt, false)))
                : null,
            'image_url' => $campaign['image'] ? asset($campaign['image']) : null,
            'program' => Programs::find($campaign['program_slug']),
        ];
    }
}
