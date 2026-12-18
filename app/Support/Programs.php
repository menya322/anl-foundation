<?php

namespace App\Support;

/**
 * The six focus areas, fixed in code instead of the database.
 * Copy: docs/CONTENT.md "Programs". Images: docs/IMAGE_MAP.md.
 */
class Programs
{
    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return self::data();
    }

    /** @return array<string, mixed>|null */
    public static function find(?string $slug): ?array
    {
        foreach (self::data() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }

    /** @return list<array<string, mixed>> */
    public static function others(string $slug): array
    {
        return array_values(array_filter(self::data(), fn (array $program) => $program['slug'] !== $slug));
    }

    /** @return list<array{title: string, slug: string}> */
    public static function footer(): array
    {
        return array_map(
            fn (array $program) => ['title' => $program['title'], 'slug' => $program['slug']],
            self::data()
        );
    }

    /** @return list<array<string, mixed>> */
    private static function data(): array
    {
        $programs = [
            [
                'title' => 'Employment Support',
                'slug' => 'employment-support',
                'icon' => 'briefcase',
                'excerpt' => 'Capacity building, training and mentorship that help young people find and keep jobs.',
                'image' => 'images/programs/employment-coaching-session.jpg',
                'what' => [
                    'Share verified job adverts across our 18 community groups',
                    'CV and cover-letter clinics',
                    'Aptitude-test and interview preparation',
                    'Mentorship from members already in work',
                ],
                'who' => 'Graduates, school leavers and young job-seekers anywhere in Uganda.',
            ],
            [
                'title' => 'Youth Livelihoods & Enterprise',
                'slug' => 'youth-livelihoods',
                'icon' => 'building-storefront',
                'excerpt' => 'Business skills, vocational training and support for small businesses.',
                'image' => 'images/programs/youth-training-classroom.jpg',
                'what' => [
                    'Business-skills training',
                    'Vocational training',
                    'Support for youth-run small businesses',
                ],
                'who' => 'Young people who want to start or grow a business, or learn a trade.',
            ],
            [
                'title' => 'Policy Advocacy',
                'slug' => 'policy-advocacy',
                'icon' => 'megaphone',
                'excerpt' => 'Advocating for policies that promote youth economic growth and job creation.',
                'image' => 'images/programs/policy-seminar-lecture-room.jpg',
                'what' => 'Raise the voices of young job-seekers. Engage leaders and institutions on youth employment and job creation.',
                'who' => 'Young people, policymakers and partner organisations.',
            ],
            [
                'title' => 'Disability Inclusion',
                'slug' => 'disability-inclusion',
                'icon' => 'hand-raised',
                'excerpt' => 'Supporting the employment of persons with disabilities, with a focus on inclusion, equality and empowerment.',
                'image' => 'images/programs/disability-donation-mattresses.jpg',
                'what' => [
                    'Job-readiness support for persons with disabilities',
                    'Work with employers on inclusion',
                    'Advocacy for equal opportunity',
                ],
                'who' => 'Persons with disabilities, their families and employers.',
            ],
            [
                'title' => 'Community Development',
                'slug' => 'community-development',
                'icon' => 'home-modern',
                'excerpt' => 'Better living standards through health, water, education and sustainable agriculture.',
                'image' => 'images/programs/community-outreach-meeting.jpg',
                'what' => "Support for health facilities, schools and children's homes, plus water and sustainable agriculture projects. So far ANL has supported 2 hospitals, 2 children's homes and 2 schools.",
                'who' => 'Communities, institutions and families in need.',
            ],
            [
                'title' => 'Emergency Response',
                'slug' => 'emergency-response',
                'icon' => 'lifebuoy',
                'excerpt' => 'Relief support for people in areas of crisis.',
                'image' => 'images/campaigns/food-distribution-crowd.jpg',
                'what' => 'Mobilise our members to deliver relief to people affected by crises.',
                'who' => 'Families and communities hit by emergencies.',
            ],
        ];

        return array_map(fn (array $program) => [
            'title' => $program['title'],
            'slug' => $program['slug'],
            'icon' => $program['icon'],
            'excerpt' => $program['excerpt'],
            'image' => $program['image'],
            'body' => self::body($program['what'], $program['who']),
        ], $programs);
    }

    /** Body HTML with the "What we do" and "Who it's for" sections. */
    private static function body(string|array $what, string $who): string
    {
        $whatHtml = is_array($what)
            ? '<ul>'.collect($what)->map(fn ($line) => '<li>'.e($line).'</li>')->implode('').'</ul>'
            : '<p>'.e($what).'</p>';

        return '<h2>What we do</h2>'.$whatHtml.'<h2>Who it’s for</h2><p>'.e($who).'</p>';
    }
}
