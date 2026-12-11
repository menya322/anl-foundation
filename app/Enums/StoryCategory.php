<?php

namespace App\Enums;

enum StoryCategory: string
{
    case News = 'news';
    case SuccessStory = 'success-story';
    case Impact = 'impact';
    case Announcement = 'announcement';

    public function label(): string
    {
        return match ($this) {
            self::News => 'News',
            self::SuccessStory => 'Success Story',
            self::Impact => 'Impact',
            self::Announcement => 'Announcement',
        };
    }

    /** Plural label for filter chips, e.g. "Success Stories". */
    public function pluralLabel(): string
    {
        return match ($this) {
            self::News => 'News',
            self::SuccessStory => 'Success Stories',
            self::Impact => 'Impact',
            self::Announcement => 'Announcements',
        };
    }
}
