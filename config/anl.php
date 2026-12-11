<?php

// Organisation facts. Source: docs/CONTENT.md "config/anl.php values".
// '[TODO: …]' values are unknown facts: views hide them via fact() and PROGRESS.md lists them.

return [
    'name' => 'ANL Foundation',
    'tagline' => 'Empowering youth. Creating jobs. Transforming communities.',
    'founded' => 'June 2019',
    'founder' => 'Abdul Noor Luttamaguzi',
    'founder_photo' => 'images/people/ceo-portrait-blue-blazer.jpg',   // confirmed by ANL
    'founder_quote' => '[TODO: a short quote from Abdul]',
    'location' => 'Wakiso, Uganda',
    'address' => '[TODO: street / plot, Wakiso]',
    'phone' => '+256 703 821440',         // primary number: shown in the header
    'phones' => ['+256 703 821440'],      // all public numbers, listed in Contact and the footer
    'email' => 'info@anlfoundation.org',
    'hours' => '[TODO: Mon – Fri, 9:00 – 17:00]',
    'notify_email' => env('ANL_NOTIFY_EMAIL', 'admin@example.com'),
    'video_url' => null,                  // YouTube link for "Watch Our Story"
    'whatsapp_join_url' => null,          // if ANL wants a public join link

    'socials' => [
        'linkedin' => 'https://ug.linkedin.com/company/anl-foundation',
        'facebook' => null,
        'x' => null,
        'instagram' => null,
        'youtube' => null,
        'tiktok' => null,
    ],

    'stats' => [
        ['value' => 20000, 'suffix' => '+', 'label' => 'Members across Uganda', 'icon' => 'user-group'],
        ['value' => 1800, 'suffix' => '+', 'label' => 'Members now employed', 'icon' => 'briefcase'],
        ['value' => 18, 'suffix' => '', 'label' => 'Community groups', 'icon' => 'chat-bubble-left-right'],
        ['value' => 6, 'suffix' => '', 'label' => 'Hospitals, homes & schools supported', 'icon' => 'building-library'],
    ],

    'partners' => [],   // ['name' => '', 'logo' => 'images/logo/…']: strip hidden while empty

    'payments' => [
        'mtn' => ['label' => 'MTN Mobile Money', 'number' => '[TODO]', 'name' => '[TODO]'],
        'airtel' => ['label' => 'Airtel Money', 'number' => '[TODO]', 'name' => '[TODO]'],
        'bank' => ['bank' => '[TODO]', 'account_name' => '[TODO]', 'account_number' => '[TODO]', 'branch' => '[TODO]', 'swift' => '[TODO]'],
    ],
];
