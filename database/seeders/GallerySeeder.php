<?php

namespace Database\Seeders;

use App\Enums\GalleryCategory;
use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            // Hero
            ['images/hero/hero-childrens-home-donation-group.jpg',              GalleryCategory::Outreach,   'ANL members and children gathered with donated supplies outside a children\'s home',  null, 1],
            // About
            ['images/about/man-holding-anl-sign.jpg',                           GalleryCategory::Team,       'A man holding the ANL Foundation sign',                                              null, 10],
            ['images/about/rotary-evening-group-photo.jpg',                     GalleryCategory::Events,     'ANL team and Rotary members at an evening event',                                    null, 10],
            ['images/about/community-group-photo-courtyard.jpg',                GalleryCategory::Team,       'A large community group gathered for a photo',                                       null, 11],
            ['images/about/team-at-thumbs-up-uganda-wall.jpg',                  GalleryCategory::Team,       'ANL volunteers at a school wall painted Thumbs Up Uganda',                          null, 12],
            // People
            ['images/people/ceo-portrait-blue-blazer.jpg',                      GalleryCategory::Team,       'Portrait of a smiling man in a blue blazer at a conference',                        null, 20],
            // Programs – trainings
            ['images/programs/employment-coaching-session.jpg',                 GalleryCategory::Trainings,  'Job-seekers in a small coaching session',                                            null, 1],
            ['images/programs/youth-training-classroom.jpg',                    GalleryCategory::Trainings,  'Young people taking notes during a training session',                                null, 2],
            ['images/programs/youth-study-group-library.jpg',                   GalleryCategory::Trainings,  'Young people working together around a library table',                               null, 3],
            ['images/programs/speaker-at-lectern-seminar.jpg',                  GalleryCategory::Trainings,  'A speaker addressing a seminar from a lectern',                                     null, 4],
            ['images/programs/policy-seminar-lecture-room.jpg',                 GalleryCategory::Trainings,  'Participants listening at a policy seminar',                                        null, 5],
            ['images/programs/speaker-training-hall.jpg',                       GalleryCategory::Trainings,  'A speaker with a microphone addressing a seated audience',                          null, 6],
            // Programs – disability
            ['images/programs/disability-therapy-room-toys.jpg',                GalleryCategory::Disability, 'A man showing donated toys in a children\'s therapy room',                          null, 1],
            ['images/programs/disability-donation-mattresses.jpg',              GalleryCategory::Disability, 'Children, some in wheelchairs, receiving donated mattresses and supplies',           null, 2],
            // Programs – outreach
            ['images/programs/water-tank-rural-building.jpg',                   GalleryCategory::Outreach,   'A water tank installed beside a rural building',                                     null, 2],
            ['images/programs/community-outreach-meeting.jpg',                  GalleryCategory::Outreach,   'Community members meeting outside a school building',                                null, 3],
            ['images/programs/water-taps-stock.jpg',                            GalleryCategory::Outreach,   'Water running from outdoor taps',                                                   null, 4],
            // Programs – team
            ['images/programs/water-tanks-team.jpg',                            GalleryCategory::Team,       'Four men standing in front of water tanks',                                         null, 13],
            // Programs – education
            ['images/programs/secondary-school-talk.jpg',                       GalleryCategory::Education,  'A speaker talking to secondary school students in a hall',                          null, 1],
            ['images/programs/school-hall-career-talk.jpg',                     GalleryCategory::Education,  'Students listening to a career talk in a school hall',                              null, 2],
            ['images/programs/scholarship-pupils-faces-hidden.jpg',             GalleryCategory::Education,  'A man with pupils whose faces are hidden for privacy',                               null, 3],
            ['images/programs/pupil-computer-lesson.jpg',                       GalleryCategory::Education,  'A teacher guiding pupils at a computer',                                            null, 4],
            ['images/programs/schoolchildren-at-window.jpg',                    GalleryCategory::Education,  'Smiling schoolchildren crowded at a classroom window',                              null, 5],
            // Campaigns – outreach
            ['images/campaigns/food-distribution-crowd.jpg',                    GalleryCategory::Outreach,   'People collecting bags of food at a distribution',                                  null, 5],
            ['images/campaigns/food-distribution-bags.jpg',                     GalleryCategory::Outreach,   'Women collecting sacks of food at a distribution',                                  null, 6],
            ['images/campaigns/childrens-home-food-donation.jpg',               GalleryCategory::Outreach,   'Children standing beside donated food at a children\'s home',                       null, 7],
            ['images/campaigns/childrens-home-donation-group.jpg',              GalleryCategory::Outreach,   'Volunteers and children with donated supplies at a children\'s home',               null, 8],
            ['images/campaigns/childrens-home-visit-man-child.jpg',             GalleryCategory::Outreach,   'A man holding a young child during a children\'s home visit',                       null, 9],
            ['images/campaigns/donated-supplies-yellow-gate.jpg',               GalleryCategory::Outreach,   'Volunteers with donated food and supplies outside a gate',                          null, 10],
            ['images/campaigns/clothes-donation-women.jpg',                     GalleryCategory::Outreach,   'Women sorting donated clothes outside a building',                                  null, 11],
            ['images/campaigns/bless-a-child-foundation-visit.jpg',             GalleryCategory::Outreach,   'Visitors standing at the Bless a Child Foundation sign',                            null, 12],
            // Campaigns – health
            ['images/campaigns/medical-supplies-donation.jpg',                  GalleryCategory::Health,     'A group presenting donated medical supplies',                                       null, 1],
            ['images/campaigns/nun-holding-child-donation.jpg',                 GalleryCategory::Health,     'A nun holding a young boy during a donation visit',                                 null, 2],
            ['images/campaigns/hospital-donation-women.jpg',                    GalleryCategory::Health,     'Women delivering donated items at a hospital',                                      null, 3],
            ['images/campaigns/nalufenya-childrens-hospital-visit.jpg',         GalleryCategory::Health,     'A man beside the welcome mural at Nalufenya Children\'s Hospital',                  null, 4],
            // Campaigns – disability
            ['images/campaigns/wheelchair-children-donations.jpg',              GalleryCategory::Disability, 'Children, some in wheelchairs, with donated mattresses and food',                   null, 3],
            // Events – events
            ['images/events/forest-meeting-speaker.jpg',                        GalleryCategory::Events,     'A speaker addressing members at an outdoor forest meeting',                         null, 1],
            ['images/events/forest-meeting-women.jpg',                          GalleryCategory::Events,     'Women seated at tables during a forest meetup',                                     null, 2],
            ['images/events/forest-gathering-picnic-tables.jpg',                GalleryCategory::Events,     'Young women talking at picnic tables in a forest',                                  null, 3],
            ['images/events/forest-gathering-shared-meal.jpg',                  GalleryCategory::Events,     'Members sharing a meal at a forest gathering',                                      null, 4],
            ['images/events/rotary-evening-group.jpg',                          GalleryCategory::Events,     'Group photo at a Rotary evening event',                                             null, 5],
            ['images/events/rotaract-certificate-presentation.jpg',             GalleryCategory::Events,     'A man receiving a certificate at a Rotaract event',                                 null, 6],
            ['images/events/seminar-group-photo.jpg',                           GalleryCategory::Events,     'Participants posing for a group photo after a seminar',                             null, 7],
            ['images/events/nun-speaking-at-donation-event.jpg',                GalleryCategory::Events,     'A nun speaking at a donation event',                                                null, 8],
            ['images/events/speaker-under-tent-gathering.jpg',                  GalleryCategory::Events,     'A man addressing a community gathering under a tent',                               null, 9],
            // Events – outreach
            ['images/events/childrens-home-dormitory-visit.jpg',                GalleryCategory::Outreach,   'Visitors touring a dormitory at a children\'s home',                               null, 13],
            ['images/events/donated-item-handover.jpg',                         GalleryCategory::Outreach,   'A man handing over a donated item',                                                 null, 14],
            // Events – education
            ['images/events/school-handover-ceremony.jpg',                      GalleryCategory::Education,  'Volunteers handing over equipment at a rural school',                               null, 6],
        ];

        foreach ($photos as [$image, $category, $alt, $caption, $sort]) {
            GalleryPhoto::updateOrCreate(
                ['image' => $image],
                ['category' => $category, 'alt' => $alt, 'caption' => $caption, 'sort_order' => $sort, 'is_published' => true],
            );
        }
    }
}
