<?php

namespace App\Enums;

enum GalleryCategory: string
{
    case Trainings  = 'trainings';
    case Outreach   = 'outreach';
    case Health     = 'health';
    case Disability = 'disability';
    case Education  = 'education';
    case Events     = 'events';
    case Team       = 'team';

    public function label(): string
    {
        return match($this) {
            self::Trainings  => 'Trainings & Career Clinics',
            self::Outreach   => 'Community Outreach',
            self::Health     => 'Health & Hospital Support',
            self::Disability => 'Disability Inclusion',
            self::Education  => 'Education & Schools',
            self::Events     => 'Events & Gatherings',
            self::Team       => 'Members & Team',
        };
    }
}
