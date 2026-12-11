<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // EXAMPLE – replace before launch (docs/CONTENT.md "[EXAMPLE] events": dates are relative to today, venues are [TODO])
        $events = [
            [
                'title' => 'Career Clinic: CVs, Cover Letters & Interviews',
                'venue' => '[TODO: venue], Wakiso',
                'starts_at' => now()->addWeeks(2)->setTime(10, 0),
                'excerpt' => 'Bring your CV and leave with a stronger one, plus interview practice.',
                'image' => 'images/programs/youth-study-group-library.jpg',
            ],
            [
                'title' => 'Employability Talk with a Rotaract Club',
                'venue' => '[TODO: venue]',
                'starts_at' => now()->addWeeks(5)->setTime(14, 0),
                'excerpt' => 'How to stand out to employers in today\'s job market.',
                'image' => 'images/events/rotary-evening-group.jpg',
            ],
            [
                'title' => 'Community Health Outreach',
                'venue' => '[TODO: venue]',
                'starts_at' => now()->addWeeks(8)->setTime(9, 0),
                'excerpt' => 'Members and partners bring health services closer to the community.',
                'image' => 'images/campaigns/medical-supplies-donation.jpg',
            ],
            [
                'title' => 'Secondary School Career Day',
                'venue' => '[TODO: venue]',
                'starts_at' => now()->subWeeks(3)->setTime(10, 0),
                'excerpt' => 'Career guidance for students preparing to leave school.',
                'image' => 'images/programs/school-hall-career-talk.jpg',
            ],
            [
                'title' => "Members' Give-Back Day",
                'venue' => '[TODO: venue]',
                'starts_at' => now()->subWeeks(10)->setTime(10, 0),
                'excerpt' => 'Members who found work through ANL came together to give back.',
                'image' => 'images/campaigns/childrens-home-donation-group.jpg',
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate(['title' => $e['title']], [
                'venue' => $e['venue'],
                'starts_at' => $e['starts_at'],
                'excerpt' => $e['excerpt'],
                'body' => '<p>'.e($e['excerpt']).'</p>',
                'image' => $e['image'],
                'is_published' => true,
            ]);
        }
    }
}
