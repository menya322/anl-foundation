<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProgramSeeder::class,
            CampaignSeeder::class,   // EXAMPLE data
            EventSeeder::class,      // EXAMPLE data
            StorySeeder::class,      // DRAFT wording
            GallerySeeder::class,    // DRAFT albums
        ]);
    }
}
