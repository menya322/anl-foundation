<?php

namespace App\Enums;

enum InvolvementType: string
{
    case Member = 'member';
    case Volunteer = 'volunteer';
    case Mentor = 'mentor';
    case Partner = 'partner';

    public function label(): string
    {
        return match ($this) {
            self::Member => 'Join a community group',
            self::Volunteer => 'Volunteer',
            self::Mentor => 'Become a mentor',
            self::Partner => 'Partner with us',
        };
    }
}
