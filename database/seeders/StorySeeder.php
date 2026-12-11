<?php

namespace Database\Seeders;

use App\Enums\StoryCategory;
use App\Models\Story;
use Illuminate\Database\Seeder;

class StorySeeder extends Seeder
{
    public function run(): void
    {
        // EXAMPLE – replace before launch (docs/CONTENT.md "Seed stories": real facts, [DRAFT] wording; publish dates are placeholders)
        $stories = [
            [
                'title' => 'From 250 to 20,000: How One WhatsApp Group Became a Movement',
                'category' => StoryCategory::Impact,
                'days_ago' => 60,
                'image' => 'images/events/forest-meeting-speaker.jpg',
                'excerpt' => 'In June 2019 one WhatsApp group of 250 members started sharing job adverts. Today there are 18 groups and more than 20,000 members.',
                'body' => [
                    'In June 2019, Abdul Noor Luttamaguzi started a WhatsApp group with 250 members. He shared job adverts there and coached members for free on CVs, cover letters, aptitude tests and job interviews.',
                    'Members who got jobs were encouraged to give back to the community, and many did.',
                    'Today ANL Foundation has more than 20,000 members in 18 WhatsApp groups across Uganda. The groups are where job adverts are shared and where resources for our charity work are mobilised.',
                ],
            ],
            [
                'title' => '1,800 Jobs and Counting',
                'category' => StoryCategory::Impact,
                'days_ago' => 40,
                'image' => 'images/events/seminar-group-photo.jpg',
                'excerpt' => 'More than 1,800 ANL members have found work in the private and public sectors.',
                'body' => [
                    'More than 1,800 ANL members have got jobs in the private and public sectors.',
                    'They found them through job adverts shared in our community groups, free coaching on CVs, cover letters, aptitude tests and interviews, and mentorship from members already in work.',
                    'Are you an employer? Share your openings with ANL Foundation and reach our 20,000+ members across Uganda.',
                ],
            ],
            [
                'title' => "Giving Back: Hospitals, Children's Homes and Schools",
                'category' => StoryCategory::Impact,
                'days_ago' => 25,
                'image' => 'images/campaigns/donated-supplies-yellow-gate.jpg',
                'excerpt' => 'Member contributions have supported 2 hospitals, 2 children’s homes and 2 schools.',
                'body' => [
                    'Members who found work through ANL give back to their communities.',
                    'Their contributions, mobilised through our community groups, have supported 2 hospitals, 2 children’s homes and 2 schools.',
                ],
            ],
            [
                'title' => 'Taking Career Skills to Schools and Rotaract Clubs',
                'category' => StoryCategory::News,
                'days_ago' => 10,
                'image' => 'images/events/rotaract-certificate-presentation.jpg',
                'excerpt' => 'ANL runs trainings in secondary schools and in Rotary and Rotaract clubs on CVs, interviews and preparing for work.',
                'body' => [
                    'ANL runs trainings in secondary schools and in Rotary and Rotaract clubs.',
                    'The sessions cover writing a CV, preparing for interviews and getting ready for work.',
                ],
            ],
        ];

        foreach ($stories as $s) {
            Story::updateOrCreate(['title' => $s['title']], [
                'category' => $s['category'],
                'excerpt' => $s['excerpt'],
                'body' => implode("\n\n", $s['body']), // Markdown paragraphs (rendered by Story::body_html)
                'image' => $s['image'],
                'published_at' => now()->subDays($s['days_ago'])->setTime(9, 0),
                'is_published' => true,
            ]);
        }
    }
}
