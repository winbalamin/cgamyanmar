<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * CgaSeeder loads the real association content transcribed from the
     * 2026 annual report: organisation facts, patrons, executive committee,
     * committee members, the 2026 seminar series and the milestone timeline.
     * SiteContentSeeder adds the long-form pages, the annual report download
     * and the year's news posts.
     */
    public function run(): void
    {
        $this->call([
            CgaSeeder::class,
            SiteContentSeeder::class,
        ]);
    }
}
