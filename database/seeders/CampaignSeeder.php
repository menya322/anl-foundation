<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Program;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $programs = Program::pluck('id', 'slug');

        // EXAMPLE – replace before launch (docs/CONTENT.md "[EXAMPLE] campaigns": titles, goals and amounts are placeholders)
        $campaigns = [
            [
                'title' => 'Career Readiness in Secondary Schools',
                'program' => 'employment-support',
                'excerpt' => 'CV, interview and career-guidance sessions for students before they leave school.',
                'body' => 'Our members go into secondary schools and run practical sessions on writing a CV, preparing for an interview and choosing what to do after school. Students practise answering interview questions, learn how to search for real vacancies, and leave with a CV they can start using straight away. We run the sessions with the teachers so the guidance continues after we leave.',
                'goal_amount' => 10_000_000,
                'raised_amount' => 4_200_000,
                'is_featured' => true,
                'image' => 'images/programs/secondary-school-talk.jpg',
            ],
            [
                'title' => 'Skills & Start-up Kits for Youth with Disabilities',
                'program' => 'disability-inclusion',
                'excerpt' => 'Vocational training and start-up tools so young people with disabilities can earn.',
                'body' => 'Young people with disabilities join vocational training in a trade they choose, then receive the tools and materials they need to start working. Our members stay close through the first months of trading, helping with pricing, record keeping and finding customers. The aim is simple: a skill, the equipment to use it, and a steady income.',
                'goal_amount' => 15_000_000,
                'raised_amount' => 6_000_000,
                'is_featured' => true,
                'image' => 'images/campaigns/wheelchair-children-donations.jpg',
            ],
            [
                'title' => "Support Our Partner Children's Homes",
                'program' => 'community-development',
                'excerpt' => 'Food, school supplies and care for children in the homes we support.',
                'body' => "We work with children's homes we know well. Members pool food, school supplies, bedding and other basics, then deliver them together and spend time with the children and the staff. The homes tell us what is running low, so each visit carries what is actually needed rather than what is easiest to collect.",
                'goal_amount' => 8_000_000,
                'raised_amount' => 3_100_000,
                'is_featured' => true,
                'image' => 'images/campaigns/childrens-home-food-donation.jpg',
            ],
            [
                'title' => 'Emergency Relief Fund',
                'program' => 'emergency-response',
                'excerpt' => 'A ready fund so our members can respond fast when crisis hits.',
                'body' => 'When a family loses a home, a hospital runs short of supplies or a community is hit by disaster, our groups need to move the same day. This fund keeps money ready so members can buy food, medicine and other essentials without waiting for a collection to be organised.',
                'goal_amount' => 20_000_000,
                'raised_amount' => 2_500_000,
                'is_featured' => false,
                'image' => 'images/campaigns/food-distribution-bags.jpg',
            ],
        ];

        foreach ($campaigns as $c) {
            Campaign::updateOrCreate(['title' => $c['title']], [
                'program_id' => $programs[$c['program']] ?? null,
                'excerpt' => $c['excerpt'],
                'body' => '<p>'.e($c['body']).'</p>',
                'image' => $c['image'],
                'goal_amount' => $c['goal_amount'],
                'raised_amount' => $c['raised_amount'],
                'is_featured' => $c['is_featured'],
                'is_published' => true,
            ]);
        }
    }
}
